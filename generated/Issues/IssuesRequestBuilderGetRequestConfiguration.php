<?php

namespace KOtp\Sdk\Generated\Issues;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class IssuesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var IssuesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?IssuesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new IssuesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param IssuesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?IssuesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new IssuesRequestBuilderGetQueryParameters.
     * @param DateTime|null $createdFrom Inclusive lower bound on `createdAt`.
     * @param DateTime|null $createdTo Exclusive upper bound on `createdAt`; must be later than `createdFrom`.
     * @param string|null $cursor `nextCursor` from the previous page.
     * @param int|null $limit Page size: 1-100 items. Defaults to 50 when omitted.
     * @param GetVerificationStatusQueryParameterType|null $verificationStatus Filter by effective verification status. `issued` matches only unexpiredissues; `expired` also matches `issued` rows whose expiry has passed.
     * @return IssuesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $createdFrom = null, ?DateTime $createdTo = null, ?string $cursor = null, ?int $limit = null, ?GetVerificationStatusQueryParameterType $verificationStatus = null): IssuesRequestBuilderGetQueryParameters {
        return new IssuesRequestBuilderGetQueryParameters($createdFrom, $createdTo, $cursor, $limit, $verificationStatus);
    }

}
