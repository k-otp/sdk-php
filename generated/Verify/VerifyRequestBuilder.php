<?php

namespace KOtp\Sdk\Generated\Verify;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /verify
*/
class VerifyRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new VerifyRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/verify');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Checks a 6-digit `code` against `issueId` with one-time semantics. On success the issue transitions to `verified` and cannot be verified again. A wrong code consumes one attempt. Verification failures are returned as 200 with `verified: false` and a `reasonCode` (`MISMATCH`, `MAX_ATTEMPTS`, `EXPIRED`, `ALREADY_VERIFIED`, `REPLACED`, `NOT_FOUND`), not as HTTP errors.Accepts `pk_` public keys (browser, `Origin` must exactly match an allowed origin) or `sk_` secret keys.**Test mode.** A test issue (`pk_test_`/`sk_test_` key) verifies with the fixed code `000000`, except scenario `05`, where every code is `MISMATCH`; scenario `04` expires 10 seconds after issue. Responses carry `mode: 'test'`.**Rate limits.** The key's `perKey` rule (for `pk_` keys the platform default when the key sets none), capped at the platform ceiling, is enforced after validation; an exceeded rule returns 429 with `Retry-After` and `data.retryAfterMs`.
     * @param VerifyPostRequestBody $body Request body for `POST /v1/verify`.
     * @param VerifyRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<VerifyPostResponse|null>
     * @throws Exception
    */
    public function post(VerifyPostRequestBody $body, ?VerifyRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '401' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '403' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '409' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '429' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '500' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '503' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [VerifyPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Checks a 6-digit `code` against `issueId` with one-time semantics. On success the issue transitions to `verified` and cannot be verified again. A wrong code consumes one attempt. Verification failures are returned as 200 with `verified: false` and a `reasonCode` (`MISMATCH`, `MAX_ATTEMPTS`, `EXPIRED`, `ALREADY_VERIFIED`, `REPLACED`, `NOT_FOUND`), not as HTTP errors.Accepts `pk_` public keys (browser, `Origin` must exactly match an allowed origin) or `sk_` secret keys.**Test mode.** A test issue (`pk_test_`/`sk_test_` key) verifies with the fixed code `000000`, except scenario `05`, where every code is `MISMATCH`; scenario `04` expires 10 seconds after issue. Responses carry `mode: 'test'`.**Rate limits.** The key's `perKey` rule (for `pk_` keys the platform default when the key sets none), capped at the platform ceiling, is enforced after validation; an exceeded rule returns 429 with `Retry-After` and `data.retryAfterMs`.
     * @param VerifyPostRequestBody $body Request body for `POST /v1/verify`.
     * @param VerifyRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(VerifyPostRequestBody $body, ?VerifyRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return VerifyRequestBuilder
    */
    public function withUrl(string $rawUrl): VerifyRequestBuilder {
        return new VerifyRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
