<?php

namespace KOtp\Sdk\Generated\Issues\Item;

use Microsoft\Kiota\Abstractions\Enum;

class WithIssueGetResponse_overallStatus extends Enum {
    public const DELIVERED = "delivered";
    public const DELIVERY_FAILED = "delivery_failed";
    public const EXPIRED = "expired";
    public const IN_PROGRESS = "in_progress";
    public const MAX_ATTEMPTS = "max_attempts";
    public const PENDING_LOOKUP = "pending_lookup";
    public const REPLACED = "replaced";
    public const VERIFIED = "verified";
}
