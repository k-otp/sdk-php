"""Validate a public K-OTP release and stage its Composer library in an empty directory."""

import hashlib
import json
import os
import re
import shutil
import stat
import subprocess
import sys
import zipfile
from pathlib import Path
from tempfile import TemporaryDirectory

UPSTREAM = "k-otp/sdk"
VERSION = re.compile(r"(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)")
FIRST_VERSION = (0, 2, 0)
FIRST_ARCHIVE = "4eb6f651350c6a3f09a24fed5d73a12cb579fce24b3c01f113ed0710cc05cd4a"
PACKAGE = "k-otp/sdk"


def gh(*args):
    return subprocess.check_output(["gh", *args], text=True)


def version_number(version):
    if not VERSION.fullmatch(version):
        raise ValueError(f"Invalid stable version: {version!r}")
    return tuple(map(int, version.split(".")))


def versions_to_sync(requested, existing_tags):
    if requested:
        if version_number(requested) < FIRST_VERSION:
            raise ValueError("The PHP distribution starts at 0.2.0")
        return [requested]
    pages = json.loads(
        gh("api", "--paginate", "--slurp", f"repos/{UPSTREAM}/releases?per_page=100")
    )
    missing = []
    for page in pages:
        for release in page:
            prefix = "server-sdk-v"
            tag = release["tag_name"]
            version = tag.removeprefix(prefix)
            if (
                tag.startswith(prefix)
                and VERSION.fullmatch(version)
                and not release["draft"]
                and not release["prerelease"]
                and version_number(version) >= FIRST_VERSION
                and f"v{version}" not in existing_tags
            ):
                missing.append(version)
    return sorted(missing, key=version_number)


def stage(version, metadata, download, output):
    version_number(version)
    tag = f"server-sdk-v{version}"
    archive = f"kotp-sdk-php-{version}.zip"
    if metadata["tag_name"] != tag or metadata["draft"] or metadata["prerelease"]:
        raise ValueError("Expected a published stable native SDK release")
    assets = {a["name"]: a for a in metadata["assets"]}
    for name in (archive, "index.json", "SHA256SUMS", "PHP-validation.json"):
        digest = hashlib.sha256((download / name).read_bytes()).hexdigest()
        if (
            assets[name]["state"] != "uploaded"
            or assets[name]["digest"] != f"sha256:{digest}"
        ):
            raise ValueError(f"GitHub release digest mismatch for {name}")

    digest = assets[archive]["digest"].removeprefix("sha256:")
    index = json.loads((download / "index.json").read_bytes())
    sums = {
        name: sha
        for sha, name in (
            line.split() for line in (download / "SHA256SUMS").read_text().splitlines()
        )
    }
    source = index["sourceCommit"]
    if (
        index["tag"] != tag
        or index["version"] != version
        or not re.fullmatch(r"[0-9a-f]{40}", source)
        or metadata["target_commitish"] != source
        or index["assets"][archive] != digest
        or sums[archive] != digest
        or (version == "0.2.0" and digest != FIRST_ARCHIVE)
    ):
        raise ValueError("Release identity or archive checksum mismatch")
    [coordinate] = [p for p in index["packages"] if p["target"] == "PHP"]
    evidence = json.loads((download / "PHP-validation.json").read_bytes())
    if (
        coordinate["version"] != version
        or coordinate["package"] != PACKAGE
        or coordinate["artifacts"] != [archive]
        or evidence["sourceCommit"] != source
        or evidence["target"] != "PHP"
        or evidence["runId"] != index["runId"]
        or evidence["previewPackage"]["version"] != version
        or evidence["previewPackage"]["package"] != PACKAGE
        or evidence["previewPackage"]["sourceHash"] != coordinate["sourceHash"]
        or evidence["packageArtifacts"].get(f"k-otp-sdk-{version}.zip") != digest
        or any(
            evidence[stage]["status"] != "passed"
            for stage in ("buildOrLoad", "packageConsumer", "wireContract")
        )
    ):
        raise ValueError("PHP consumer evidence does not match the release")

    output.mkdir()
    with zipfile.ZipFile(download / archive) as bundle:
        manifest = json.loads(bundle.read("composer.json"))
        if (
            manifest["name"] != PACKAGE
            or manifest.pop("version", None) != version
            or manifest["type"] != "library"
        ):
            raise ValueError("Unexpected Composer identity")
        (output / "composer.json").write_text(
            json.dumps(manifest, indent=4, ensure_ascii=False) + "\n"
        )
        for item in bundle.infolist():
            name = item.filename
            if name != "LICENSE" and not (
                name.startswith(("generated/", "preview/")) and name.endswith(".php")
            ):
                continue
            if (
                any(not p or p.startswith(".") for p in name.split("/"))
                or "\\" in name
                or stat.S_ISLNK(item.external_attr >> 16)
            ):
                raise ValueError(f"Unsafe package file {name!r}")
            destination = output / name
            destination.parent.mkdir(parents=True, exist_ok=True)
            with bundle.open(item) as src, destination.open("xb") as dest:
                shutil.copyfileobj(src, dest)
    required = ("LICENSE", "preview/KotpClient.php", "generated/KOtpApiClient.php")
    if not all((output / name).is_file() for name in required):
        raise ValueError("Incomplete PHP package")
    if (
        len(list((output / "generated").rglob("*.php")))
        != evidence["generatedSourceFiles"]
    ):
        raise ValueError("Generated source count differs from the validation report")
    return source, digest


def git(*args, cwd=None):
    return subprocess.check_output(["git", *args], cwd=cwd, text=True).strip()


LIBRARY_PATHS = ("composer.json", "LICENSE", "generated", "preview")


def verify_tag(tag, package, source, digest):
    files = sorted(
        path.relative_to(package).as_posix()
        for path in package.rglob("*")
        if path.is_file()
    )
    hashes = git("hash-object", "--no-filters", "--", *files, cwd=package).splitlines()
    expected = dict(zip(files, hashes, strict=True))
    tagged = {}
    for record in git("ls-tree", "-rz", tag, "--", *LIBRARY_PATHS).split("\0"):
        if record:
            metadata, path = record.split("\t", 1)
            mode, kind, blob = metadata.split()
            if (mode, kind) != ("100644", "blob"):
                raise ValueError(f"Unexpected file mode in {tag}: {path}")
            tagged[path] = blob
    trailers = git("log", "-1", "--format=%B", tag).splitlines()
    if (
        tagged != expected
        or f"Archive-SHA256: {digest}" not in trailers
        or f"Upstream-Commit: {source}" not in trailers
    ):
        raise ValueError(f"Existing tag {tag} disagrees with the verified release")


def publish(version):
    tag = f"v{version}"
    release_tag = f"server-sdk-v{version}"
    with TemporaryDirectory() as work:
        download = Path(work) / "release"
        output = Path(work) / "package"
        metadata = json.loads(
            gh("api", f"repos/{UPSTREAM}/releases/tags/{release_tag}")
        )
        gh(
            "release",
            "download",
            release_tag,
            "--repo",
            UPSTREAM,
            "--dir",
            str(download),
            "-p",
            "index.json",
            "-p",
            "SHA256SUMS",
            "-p",
            "PHP-validation.json",
            "-p",
            f"kotp-sdk-php-{version}.zip",
        )
        source, digest = stage(version, metadata, download, output)
        subprocess.run(
            [
                "composer",
                "validate",
                "--no-interaction",
                "--no-plugins",
                "--no-scripts",
                "--no-check-all",
                str(output / "composer.json"),
            ],
            check=True,
        )
        existing = git("tag", "--list", "v*").splitlines()
        if tag in existing:
            verify_tag(tag, output, source, digest)
            print(f"Verified existing {tag}", flush=True)
            return
        if any(
            version_number(t[1:]) > version_number(version)
            for t in existing
            if VERSION.fullmatch(t[1:])
        ):
            raise ValueError(f"Refusing to roll main back to {tag}")
        for name in LIBRARY_PATHS:
            target = Path(name)
            if target.is_dir():
                shutil.rmtree(target)
            elif target.exists():
                target.unlink()
            shutil.move(output / name, target)
        git("add", "--", *LIBRARY_PATHS)
        git(
            "commit",
            "--allow-empty",
            "-m",
            f"Publish PHP SDK {version}",
            "-m",
            f"Upstream-Release: https://github.com/{UPSTREAM}/releases/tag/{release_tag}\n"
            f"Upstream-Commit: {source}\nArchive-SHA256: {digest}",
        )
        git("tag", tag)
        git("push", "--atomic", "origin", "HEAD:refs/heads/main", f"refs/tags/{tag}")
        print(f"Published {tag} from {release_tag} ({digest})", flush=True)


if __name__ == "__main__":
    versions = versions_to_sync(
        sys.argv[1] if len(sys.argv) > 1 else "", set(git("tag", "--list").splitlines())
    )
    for version in versions:
        publish(version)
    if not versions:
        print("All published native PHP versions already have distribution tags")
    if os.getenv("GITHUB_OUTPUT"):
        # A later scheduled run retries a registry check even when every tag already exists.
        latest = max(
            (
                t[1:]
                for t in git("tag", "--list", "v*").splitlines()
                if VERSION.fullmatch(t[1:])
            ),
            key=version_number,
        )
        with open(os.environ["GITHUB_OUTPUT"], "a") as f:
            print(f"versions={json.dumps(versions or [latest])}", file=f)
