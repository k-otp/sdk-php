"""Check the public Packagist tag reference, then install the release with Composer."""

import json
import subprocess
import sys
import time
from pathlib import Path
from tempfile import TemporaryDirectory
from urllib.error import HTTPError
from urllib.request import urlopen


def main(version):
    tag = f"v{version}"
    commit = subprocess.check_output(
        ["git", "rev-parse", "--verify", f"refs/tags/{tag}^{{commit}}"], text=True
    ).strip()
    url = "https://repo.packagist.org/p2/k-otp/sdk.json"
    for attempt in range(30):
        try:
            with urlopen(url, timeout=15) as response:
                # Composer's p2 records can inherit fields from the preceding
                # version. Check the advertised version here and its installed
                # source reference below.
                records = json.load(response)["packages"]["k-otp/sdk"]
            if any(record["version"] in (version, tag) for record in records):
                break
        except HTTPError as error:
            if error.code not in (404, 429, 502, 503, 504):
                raise
        if attempt < 29:
            time.sleep(15)
    else:
        raise RuntimeError(f"Composer metadata does not advertise {tag} yet")

    with TemporaryDirectory(prefix="php-consumer-") as directory:
        app = Path(directory)
        (app / "composer.json").write_text(
            json.dumps({"name": "example/consumer", "require": {}})
        )
        subprocess.run(
            [
                "composer",
                "require",
                "--no-interaction",
                "--no-plugins",
                "--no-scripts",
                "--prefer-dist",
                "--no-progress",
                f"k-otp/sdk:{version}",
            ],
            cwd=app,
            check=True,
        )
        packages = json.loads((app / "composer.lock").read_text())["packages"]
        package = next(item for item in packages if item["name"] == "k-otp/sdk")
        if (
            package["source"]["url"] != "https://github.com/k-otp/sdk-php.git"
            or package["source"]["reference"] != commit
            or package["version"] not in (version, tag)
        ):
            raise ValueError(f"Unexpected installed source for {tag}")

        subprocess.run(
            ["composer", "check-platform-reqs", "--no-dev"], cwd=app, check=True
        )
        subprocess.run(
            [
                "php",
                "-r",
                r"""
require 'vendor/autoload.php';
if (Composer\InstalledVersions::getReference('k-otp/sdk') !== $argv[1]) exit(1);
new KOtp\KotpClient('sk_local_smoke', 'http://127.0.0.1/v1');
""",
                commit,
            ],
            cwd=app,
            check=True,
        )
    print(f"Installed k-otp/sdk {tag} from public Packagist at {commit}")


if __name__ == "__main__":
    main(sys.argv[1])
