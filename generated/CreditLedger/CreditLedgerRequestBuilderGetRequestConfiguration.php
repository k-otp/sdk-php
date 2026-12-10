<?php

namespace KOtp\Sdk\Generated\CreditLedger;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CreditLedgerRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CreditLedgerRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CreditLedgerRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CreditLedgerRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CreditLedgerRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CreditLedgerRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CreditLedgerRequestBuilderGetQueryParameters.
     * @param DateTime|null $createdFrom Inclusive lower bound on `createdAt`.
     * @param DateTime|null $createdTo Exclusive upper bound on `createdAt`; must be later than `createdFrom`.
     * @param string|null $cursor `nextCursor` from the previous page.
     * @param GetEntryTypeQueryParameterType|null $entryType Filter by entry type.
     * @param int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
     * @return CreditLedgerRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $createdFrom = null, ?DateTime $createdTo = null, ?string $cursor = null, ?GetEntryTypeQueryParameterType $entryType = null, ?int $limit = null): CreditLedgerRequestBuilderGetQueryParameters {
        return new CreditLedgerRequestBuilderGetQueryParameters($createdFrom, $createdTo, $cursor, $entryType, $limit);
    }

}
