<?php

namespace KOtp\Sdk\Generated\CreditLedger;

use Microsoft\Kiota\Abstractions\Enum;

class GetEntryTypeQueryParameterType extends Enum {
    public const CLAWBACK = "clawback";
    public const CREDIT = "credit";
    public const DEBIT = "debit";
    public const PROMO_CREDIT = "promo_credit";
    public const PROMO_EXPIRE = "promo_expire";
    public const PROMO_REVOKE = "promo_revoke";
    public const REFUND = "refund";
}
