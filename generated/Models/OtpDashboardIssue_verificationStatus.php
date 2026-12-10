<?php

namespace KOtp\Sdk\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OtpDashboardIssue_verificationStatus extends Enum {
    public const EXPIRED = "expired";
    public const ISSUED = "issued";
    public const MAX_ATTEMPTS = "max_attempts";
    public const REPLACED = "replaced";
    public const VERIFIED = "verified";
}
