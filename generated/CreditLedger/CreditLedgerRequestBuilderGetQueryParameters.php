<?php

namespace KOtp\Sdk\Generated\CreditLedger;

use DateTime;

/**
 * Returns an audit projection of mutations of the wallet the key spends from: for an organization wallet, its `credit` top-ups and `clawback`s plus only the authenticated app's per-issue `debit`s and `refund`s (`appId` attributes app-level entries). `amountDelta` is signed (debits are negative) and `balanceAfter` is the wallet balance after the entry. Internal billing references, external payment references, and initiator metadata are omitted; `issueId` is present only for issue-linked entries.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `entryType` filters by entry type.A `sk_test_` key never reads the real ledger: it always gets an empty page (`items: []`).Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
*/
class CreditLedgerRequestBuilderGetQueryParameters 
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
     * @var GetEntryTypeQueryParameterType|null $entryType Filter by entry type.
    */
    public ?GetEntryTypeQueryParameterType $entryType = null;
    
    /**
     * @var int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
    */
    public ?int $limit = null;
    
    /**
     * Instantiates a new CreditLedgerRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $createdFrom Inclusive lower bound on `createdAt`.
     * @param DateTime|null $createdTo Exclusive upper bound on `createdAt`; must be later than `createdFrom`.
     * @param string|null $cursor `nextCursor` from the previous page.
     * @param GetEntryTypeQueryParameterType|null $entryType Filter by entry type.
     * @param int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
    */
    public function __construct(?DateTime $createdFrom = null, ?DateTime $createdTo = null, ?string $cursor = null, ?GetEntryTypeQueryParameterType $entryType = null, ?int $limit = null) {
        $this->createdFrom = $createdFrom;
        $this->createdTo = $createdTo;
        $this->cursor = $cursor;
        $this->entryType = $entryType;
        $this->limit = $limit;
    }

}
