<?php

namespace KOtp\Sdk\Generated\Issues;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Issues\Item\WithIssueItemRequestBuilder;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /issues
*/
class IssuesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the KOtp/Sdk/Generated.issues.item collection
     * @param string $issueId `issueId` returned by `POST /v1/issue`.
     * @return WithIssueItemRequestBuilder
    */
    public function byIssueId(string $issueId): WithIssueItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['issueId'] = $issueId;
        return new WithIssueItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new IssuesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/issues{?createdFrom*,createdTo*,cursor*,limit*,verificationStatus*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns a PII-free dashboard projection of OTP issues. The tenant is always derived from the bearer credential. Phone numbers, OTP material, provider payloads, idempotency keys, and free-form metadata are never included.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `verificationStatus` filters by effective status: `issued` matches only unexpired issues, and `expired` also includes `issued` rows whose expiry has passed.`deliveryStatus` is read from the delivery tracker and falls back to `unknown` if the tracker is temporarily unavailable.**Test mode.** A `sk_test_` key lists only its simulated test issues of the last 7 days (never charged: `billingStatus: released`, `debitedAmount: 0`), and a live key never lists them. Each item carries `mode`. A test-key page can hold fewer items than `limit` (even none) while `nextCursor` is present: keep paging until it is absent.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param IssuesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<IssuesGetResponse|null>
     * @throws Exception
    */
    public function get(?IssuesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [IssuesGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns a PII-free dashboard projection of OTP issues. The tenant is always derived from the bearer credential. Phone numbers, OTP material, provider payloads, idempotency keys, and free-form metadata are never included.Results are ordered newest first (`createdAt` descending, ties broken by id) and keyset-paginated. Pass `limit` (1-100, default 50) and, for subsequent pages, the opaque `cursor` returned as `nextCursor`; `nextCursor` is omitted on the last page. Cursors are bound to the endpoint that issued them and must be sent unchanged. Keep the same filters while paging.Optional `createdFrom`/`createdTo` (RFC 3339 date-time) select the half-open range `[createdFrom, createdTo)`; when both are given `createdFrom` must be earlier than `createdTo`. `verificationStatus` filters by effective status: `issued` matches only unexpired issues, and `expired` also includes `issued` rows whose expiry has passed.`deliveryStatus` is read from the delivery tracker and falls back to `unknown` if the tracker is temporarily unavailable.**Test mode.** A `sk_test_` key lists only its simulated test issues of the last 7 days (never charged: `billingStatus: released`, `debitedAmount: 0`), and a live key never lists them. Each item carries `mode`. A test-key page can hold fewer items than `limit` (even none) while `nextCursor` is present: keep paging until it is absent.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param IssuesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?IssuesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return IssuesRequestBuilder
    */
    public function withUrl(string $rawUrl): IssuesRequestBuilder {
        return new IssuesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
