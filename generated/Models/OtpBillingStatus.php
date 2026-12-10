<?php

namespace KOtp\Sdk\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OtpBillingStatus extends Enum {
    public const DEBIT_PENDING = "debit_pending";
    public const DEBITED = "debited";
    public const RELEASE_PENDING = "release_pending";
    public const RELEASED = "released";
    public const RESERVED = "reserved";
}
