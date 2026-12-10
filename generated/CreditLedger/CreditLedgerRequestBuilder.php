<?php

namespace KOtp\Sdk\Generated\CreditLedger;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /credit-ledger
*/
class CreditLedgerRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new CreditLedgerRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/credit-ledger{?createdFrom*,createdTo*,cursor*,entryType*,limit*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns an audit projection of mutations of the wallet the key spends from: for an organization wallet, its `credit` top-ups and `clawback`s plus only the authenticated app's per-issue `debit`s and `refund`s (`appId` attributes app-level entries). `amountDelta` is signed (debits are negative) and `balanceAfter` is the wallet balance after the entry. Internal billing references, external payment references, and initiator metadata are omitted; `issueId` is present only for issue-linked entries.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `entryType` filters by entry type.A `sk_test_` key never reads the real ledger: it always gets an empty page (`items: []`).Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param CreditLedgerRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CreditLedgerGetResponse|null>
     * @throws Exception
    */
    public function get(?CreditLedgerRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '401' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '403' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '409' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '429' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '500' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '503' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CreditLedgerGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns an audit projection of mutations of the wallet the key spends from: for an organization wallet, its `credit` top-ups and `clawback`s plus only the authenticated app's per-issue `debit`s and `refund`s (`appId` attributes app-level entries). `amountDelta` is signed (debits are negative) and `balanceAfter` is the wallet balance after the entry. Internal billing references, external payment references, and initiator metadata are omitted; `issueId` is present only for issue-linked entries.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `entryType` filters by entry type.A `sk_test_` key never reads the real ledger: it always gets an empty page (`items: []`).Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param CreditLedgerRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CreditLedgerRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return CreditLedgerRequestBuilder
    */
    public function withUrl(string $rawUrl): CreditLedgerRequestBuilder {
        return new CreditLedgerRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
