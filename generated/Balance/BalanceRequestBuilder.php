<?php

namespace KOtp\Sdk\Generated\Balance;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /balance
*/
class BalanceRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new BalanceRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/balance');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns the current balance of the credit wallet the authenticated app spends from: the organization wallet shared by every app of the organization (`walletScope: organization`). The `app` value of `walletScope` (the former per-app wallet) is deprecated and no longer returned. `balance` is a credit quantity (not money) and `currency` is `CREDIT`. Reading the balance never affects OTP issue status.**Test mode.** A `sk_test_` key never reads the real wallet: it gets a fixed simulated balance (`walletScope: test`, `walletId: test:<appId>`, `balance: 1000000`, `promoBalance: 0`, `promoNextExpiry: null`, `mode: test`) that test issues never reduce. Scenarios `07`/`08` of `POST /issue` simulate the insufficient-credit paths.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param BalanceRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<BalanceGetResponse|null>
     * @throws Exception
    */
    public function get(?BalanceRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [BalanceGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns the current balance of the credit wallet the authenticated app spends from: the organization wallet shared by every app of the organization (`walletScope: organization`). The `app` value of `walletScope` (the former per-app wallet) is deprecated and no longer returned. `balance` is a credit quantity (not money) and `currency` is `CREDIT`. Reading the balance never affects OTP issue status.**Test mode.** A `sk_test_` key never reads the real wallet: it gets a fixed simulated balance (`walletScope: test`, `walletId: test:<appId>`, `balance: 1000000`, `promoBalance: 0`, `promoNextExpiry: null`, `mode: test`) that test issues never reduce. Scenarios `07`/`08` of `POST /issue` simulate the insufficient-credit paths.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
     * @param BalanceRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?BalanceRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return BalanceRequestBuilder
    */
    public function withUrl(string $rawUrl): BalanceRequestBuilder {
        return new BalanceRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
