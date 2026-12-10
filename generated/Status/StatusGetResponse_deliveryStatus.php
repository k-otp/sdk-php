<?php

namespace KOtp\Sdk\Generated\Status;

use Microsoft\Kiota\Abstractions\Enum;

class StatusGetResponse_deliveryStatus extends Enum {
    public const DELIVERED = "delivered";
    public const FAILED = "failed";
    public const QUEUED = "queued";
    public const SENT = "sent";
    public const UNKNOWN = "unknown";
}
