<?php

namespace KOtp\Sdk\Generated\Issues;

use DateTime;

/**
 * Returns a PII-free dashboard projection of OTP issues. The tenant is always derived from the bearer credential. Phone numbers, OTP material, provider payloads, idempotency keys, and free-form metadata are never included.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `verificationStatus` filters by effective status: `issued` matches only unexpired issues, and `expired` also includes `issued` rows whose expiry has passed.`deliveryStatus` is read from the delivery tracker and falls back to `unknown` if the tracker is temporarily unavailable.**Test mode.** A `sk_test_` key lists only its simulated test issues of the last 7 days (never charged: `billingStatus: released`, `debitedAmount: 0`), and a live key never lists them. Each item carries `mode`. A test-key page can hold fewer items than `limit` (even none) while `nextCursor` is present: keep paging until it is absent.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
*/
class IssuesRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $createdFrom Inclusive lower bound on `createdAt`.
    */
    public ?DateTime $createdFrom = null;
    
    /**
     * @var DateTime|null $createdTo Exclusive upper bound on `createdAt`; must be later than `createdFrom`.
    */
    public ?DateTime $createdTo = null;
    
    /**
     * @var string|null $cursor `nextCursor` from the previous page.
    */
    public ?string $cursor = null;
    
    /**
     * @var int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
    */
    public ?int $limit = null;
    
    /**
     * @var GetVerificationStatusQueryParameterType|null $verificationStatus Filter by effective verification status. `issued` matches only unexpiredissues; `expired` also matches `issued` rows whose expiry has passed.
    */
    public ?GetVerificationStatusQueryParameterType $verificationStatus = null;
    
    /**
     * Instantiates a new IssuesRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $createdFrom Inclusive lower bound on `createdAt`.
     * @param DateTime|null $createdTo Exclusive upper bound on `createdAt`; must be later than `createdFrom`.
     * @param string|null $cursor `nextCursor` from the previous page.
     * @param int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
     * @param GetVerificationStatusQueryParameterType|null $verificationStatus Filter by effective verification status. `issued` matches only unexpiredissues; `expired` also matches `issued` rows whose expiry has passed.
    */
    public function __construct(?DateTime $createdFrom = null, ?DateTime $createdTo = null, ?string $cursor = null, ?int $limit = null, ?GetVerificationStatusQueryParameterType $verificationStatus = null) {
        $this->createdFrom = $createdFrom;
        $this->createdTo = $createdTo;
        $this->cursor = $cursor;
        $this->limit = $limit;
        $this->verificationStatus = $verificationStatus;
    }

}
