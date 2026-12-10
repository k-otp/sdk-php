# K-OTP SDK for PHP

Install the server client with Composer on PHP 8.2 or later.

```sh
composer require k-otp/sdk
```

```php
require __DIR__ . '/vendor/autoload.php';

use KOtp\KotpClient;

$client = new KotpClient(getenv('K_OTP_SECRET_KEY'));
$balance = $client->balance();
```

Keep the secret key on your server. The [PHP SDK guide](https://github.com/k-otp/sdk/blob/main/sdks/php/README.md)
covers issuing and verifying codes, handling errors, and retrying requests.

This repository distributes the PHP sources from verified [K-OTP server SDK releases](https://github.com/k-otp/sdk/releases).
Each version tag records the upstream release and the SHA-256 digest of its archive.
