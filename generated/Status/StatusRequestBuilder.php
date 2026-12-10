<?php

namespace KOtp\Sdk\Generated\Status;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /status
*/
class StatusRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new StatusRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/status?issueId={issueId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns verification state, delivery state, and the computed `overallStatus` for one issue owned by the authenticated app. `overallStatus` equals `verificationStatus` unless it is `issued`; while `issued` it is derived from `deliveryStatus` (`delivered` -> `delivered`, `failed` -> `delivery_failed`, `queued`/`sent` -> `in_progress`, `unknown` -> `pending_lookup`).Immediately after `POST /issue` the issue row may still be persisting asynchronously; for up to 60 seconds such an issue is reported as `pending_lookup` instead of 404. The phone number is never returned.**Test mode.** A `sk_test_` key reads only its simulated test issues; the delivery state follows the scenario timeline of the test number (see `POST /issue`). Live and test issue ids never resolve across modes (404). Responses carry `mode`.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param StatusRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<StatusGetResponse|null>
     * @throws Exception
    */
    public function get(?StatusRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '401' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '403' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '404' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '409' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '429' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '500' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '503' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [StatusGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns verification state, delivery state, and the computed `overallStatus` for one issue owned by the authenticated app. `overallStatus` equals `verificationStatus` unless it is `issued`; while `issued` it is derived from `deliveryStatus` (`delivered` -> `delivered`, `failed` -> `delivery_failed`, `queued`/`sent` -> `in_progress`, `unknown` -> `pending_lookup`).Immediately after `POST /issue` the issue row may still be persisting asynchronously; for up to 60 seconds such an issue is reported as `pending_lookup` instead of 404. The phone number is never returned.**Test mode.** A `sk_test_` key reads only its simulated test issues; the delivery state follows the scenario timeline of the test number (see `POST /issue`). Live and test issue ids never resolve across modes (404). Responses carry `mode`.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param StatusRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?StatusRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return StatusRequestBuilder
    */
    public function withUrl(string $rawUrl): StatusRequestBuilder {
        return new StatusRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
