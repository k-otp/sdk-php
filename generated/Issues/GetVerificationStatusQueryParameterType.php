<?php

namespace KOtp\Sdk\Generated\Issues;

use Microsoft\Kiota\Abstractions\Enum;

class GetVerificationStatusQueryParameterType extends Enum {
    public const EXPIRED = "expired";
    public const ISSUED = "issued";
    public const MAX_ATTEMPTS = "max_attempts";
    public const REPLACED = "replaced";
    public const VERIFIED = "verified";
}
