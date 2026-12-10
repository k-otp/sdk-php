<?php

namespace KOtp\Sdk\Generated\Issue;

use Exception;
use Http\Promise\Promise;
use KOtp\Sdk\Generated\Models\KotpErrorEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /issue
*/
class IssueRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new IssueRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/issue');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Generates a 6-digit OTP, applies quota admission, records the issue, and queues delivery by KakaoTalk AlimTalk. If AlimTalk cannot be delivered, the messaging provider may deliver the same text by SMS under its fallback policy. The plaintext code is never returned; only `issueId`, expiry, and attempt metadata are.**Provider fallback.** `smsFallback` allows the messaging provider's fallback delivery and is on by default (omitted or `true`): if AlimTalk cannot be delivered, the provider may deliver the same OTP text by SMS under its fallback policy. K-OTP does not offer SMS as a product. Set `smsFallback: false` for AlimTalk only: a failed AlimTalk delivery is then not handed to the provider's fallback. One issue request costs 1 credit either way. An explicit `false` is part of the idempotency fingerprint (omitted and `true` are the same request).**Delivery channel.** An issue is always delivered by KakaoTalk AlimTalk; `channel` accepts only `alimtalk` (also the default). Direct SMS was removed: `channel: "sms"` is 400 `CHANNEL_NOT_SUPPORTED`. A template without an approved AlimTalk code cannot be issued (400 `TEMPLATE_NOT_AVAILABLE`; `channelSupport` of `GET /v1/templates` is empty for it). SMS appears only as the messaging provider's fallback after a failed AlimTalk delivery, and the `channel` of `GET /v1/issues` items (and delivery records) still reports `sms` as the delivered channel after a fallback; `GET /v1/status` has no channel field. **Service name.** If your app has an approved service name, the message reads `[K-OTP] <service name> 인증번호는 ...` instead of `[K-OTP] 인증번호는 ...`. You keep passing the same `templateId`; the named text is used once its AlimTalk template is approved and otherwise the plain text is sent. The name is a property of your app (set in the console, never a request field) and a change applies within about a minute.**Idempotency.** An idempotency key is required, either in the `Idempotency-Key` header or the body `idempotencyKey` field (both must match when both are sent). A retry with the same key and payload returns the original response without re-sending or re-debiting. When the outcome of the first attempt is unknown (timeout, 503), retry only with the same key.**Replacement.** Issuing again for the same phone number and purpose (with a new key) marks the previous `issued` OTP as `replaced`. Phone numbers are compared in canonical form: a Korean mobile number is the same number in any spelling (`010-1234-5678`, `01012345678`, `+82 10 1234 5678`); other numbers are compared by their digits only (`+1 415-555-2671` = `14155552671`).**Removed options.** `webOtp` (WebOTP needed a direct SMS) is no longer supported: a request that sets it to anything but `false` is 400 `WEB_OTP_NOT_SUPPORTED`; the response no longer carries `webOtp`.**Billing.** Credit is reserved at admission and finalized asynchronously after send processing; the response does not include balance or debit amounts. The charged amount is decided server-side: one issue request costs 1 credit; the deprecated `cost` field is ignored for billing for every key type. Quota rejection returns 402 with `data.code`.Accepts `pk_` public keys (browser, `Origin` must exactly match an allowed origin) or `sk_` secret keys.**Test mode.** A `pk_test_`/`sk_test_` key never sends a message and never uses credits: the issue is simulated and kept for 7 days, separately from live data (idempotency keys, issue ids and rate limits of test and live keys never mix; a live key cannot read a test issue and vice versa). Test keys only accept test phone numbers (anything else is 400 `TEST_NUMBER_REQUIRED`), and live keys reject them (400 `TEST_NUMBER_IN_LIVE_MODE`); both codes are the first token of `message` and are also in `data.code`. Test numbers: Korean `010-0000-00xx` (`+82 10-0000-00xx`), UK `+44 7700 9000xx` and US `+1 NXX 555-01xx`; the last two digits `xx` pick the scenario. Every test issue that is created verifies with the fixed code `000000` (except `05`), and responses carry `mode: 'test'`.| `xx` | Issue response and delivery (`GET /status`) | Verify || --- | --- | --- || `00` | 200; `sent` after 1s, `delivered` after 2s | `000000` verifies || `01` | 200; `sent` after 1s, `failed` after 3s | `000000` verifies (delivery and verification are independent) || `02` | 200; `queued`/`sent` until 30s, then `delivered` (polling) | `000000` verifies || `03` | 200; stays `sent` with `providerOutcomeAmbiguous: true` (provider outcome unknown) | `000000` verifies || `04` | 200 with `expiresAt` = issue + 10s; `delivered` | `EXPIRED` after that || `05` | 200; `delivered` | every code is `MISMATCH`; the last attempt is `MAX_ATTEMPTS` || `06` | 429 `TOO_MANY_REQUESTS` (`perPhone`, `Retry-After: 60`) | - || `07` | 402 `INSUFFICIENT_CREDIT` | - || `08` | 402 `TRIAL_DAILY_LIMIT_EXCEEDED` | - || `09` | 503 `SERVICE_UNAVAILABLE` (`Retry-After: 2`) | - || `10` | 200; with AlimTalk delivery the AlimTalk send fails and the provider's SMS fallback is `delivered` after 4s | `000000` verifies || `11-99` | reserved; behave like `00` | `000000` verifies |Test keys use a fixed platform rate limit instead of the key policy: `perKey` 120 requests per minute and `perKeyDaily` 5,000 requests per day, counted per key and separately for issue, verify and reads (status, issues, balance, credit ledger). New test issues also share daily budgets per organization (`perOrgDaily`, 10,000 by default) and platform-wide (`testModeDaily`), reset at 00:00 UTC; an exhausted budget returns 429 with `Retry-After`.**Rate limits.** The key's `perKey`, `perIp` and `perPhone` rules are enforced after validation. For `pk_` keys the platform default covers `perKey`/`perIp` the key does not set and its `perPhone` default always applies; `perKey`/`perIp` never exceed the platform ceiling. An exceeded rule returns 429 with `Retry-After` and `data.retryAfterMs`.
     * @param IssuePostRequestBody $body Request body for `POST /v1/issue`.
     * @param IssueRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<IssuePostResponse|null>
     * @throws Exception
    */
    public function post(IssuePostRequestBody $body, ?IssueRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '401' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '402' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '403' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '409' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '429' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '500' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
                '503' => [KotpErrorEnvelope::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [IssuePostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Generates a 6-digit OTP, applies quota admission, records the issue, and queues delivery by KakaoTalk AlimTalk. If AlimTalk cannot be delivered, the messaging provider may deliver the same text by SMS under its fallback policy. The plaintext code is never returned; only `issueId`, expiry, and attempt metadata are.**Provider fallback.** `smsFallback` allows the messaging provider's fallback delivery and is on by default (omitted or `true`): if AlimTalk cannot be delivered, the provider may deliver the same OTP text by SMS under its fallback policy. K-OTP does not offer SMS as a product. Set `smsFallback: false` for AlimTalk only: a failed AlimTalk delivery is then not handed to the provider's fallback. One issue request costs 1 credit either way. An explicit `false` is part of the idempotency fingerprint (omitted and `true` are the same request).**Delivery channel.** An issue is always delivered by KakaoTalk AlimTalk; `channel` accepts only `alimtalk` (also the default). Direct SMS was removed: `channel: "sms"` is 400 `CHANNEL_NOT_SUPPORTED`. A template without an approved AlimTalk code cannot be issued (400 `TEMPLATE_NOT_AVAILABLE`; `channelSupport` of `GET /v1/templates` is empty for it). SMS appears only as the messaging provider's fallback after a failed AlimTalk delivery, and the `channel` of `GET /v1/issues` items (and delivery records) still reports `sms` as the delivered channel after a fallback; `GET /v1/status` has no channel field. **Service name.** If your app has an approved service name, the message reads `[K-OTP] <service name> 인증번호는 ...` instead of `[K-OTP] 인증번호는 ...`. You keep passing the same `templateId`; the named text is used once its AlimTalk template is approved and otherwise the plain text is sent. The name is a property of your app (set in the console, never a request field) and a change applies within about a minute.**Idempotency.** An idempotency key is required, either in the `Idempotency-Key` header or the body `idempotencyKey` field (both must match when both are sent). A retry with the same key and payload returns the original response without re-sending or re-debiting. When the outcome of the first attempt is unknown (timeout, 503), retry only with the same key.**Replacement.** Issuing again for the same phone number and purpose (with a new key) marks the previous `issued` OTP as `replaced`. Phone numbers are compared in canonical form: a Korean mobile number is the same number in any spelling (`010-1234-5678`, `01012345678`, `+82 10 1234 5678`); other numbers are compared by their digits only (`+1 415-555-2671` = `14155552671`).**Removed options.** `webOtp` (WebOTP needed a direct SMS) is no longer supported: a request that sets it to anything but `false` is 400 `WEB_OTP_NOT_SUPPORTED`; the response no longer carries `webOtp`.**Billing.** Credit is reserved at admission and finalized asynchronously after send processing; the response does not include balance or debit amounts. The charged amount is decided server-side: one issue request costs 1 credit; the deprecated `cost` field is ignored for billing for every key type. Quota rejection returns 402 with `data.code`.Accepts `pk_` public keys (browser, `Origin` must exactly match an allowed origin) or `sk_` secret keys.**Test mode.** A `pk_test_`/`sk_test_` key never sends a message and never uses credits: the issue is simulated and kept for 7 days, separately from live data (idempotency keys, issue ids and rate limits of test and live keys never mix; a live key cannot read a test issue and vice versa). Test keys only accept test phone numbers (anything else is 400 `TEST_NUMBER_REQUIRED`), and live keys reject them (400 `TEST_NUMBER_IN_LIVE_MODE`); both codes are the first token of `message` and are also in `data.code`. Test numbers: Korean `010-0000-00xx` (`+82 10-0000-00xx`), UK `+44 7700 9000xx` and US `+1 NXX 555-01xx`; the last two digits `xx` pick the scenario. Every test issue that is created verifies with the fixed code `000000` (except `05`), and responses carry `mode: 'test'`.| `xx` | Issue response and delivery (`GET /status`) | Verify || --- | --- | --- || `00` | 200; `sent` after 1s, `delivered` after 2s | `000000` verifies || `01` | 200; `sent` after 1s, `failed` after 3s | `000000` verifies (delivery and verification are independent) || `02` | 200; `queued`/`sent` until 30s, then `delivered` (polling) | `000000` verifies || `03` | 200; stays `sent` with `providerOutcomeAmbiguous: true` (provider outcome unknown) | `000000` verifies || `04` | 200 with `expiresAt` = issue + 10s; `delivered` | `EXPIRED` after that || `05` | 200; `delivered` | every code is `MISMATCH`; the last attempt is `MAX_ATTEMPTS` || `06` | 429 `TOO_MANY_REQUESTS` (`perPhone`, `Retry-After: 60`) | - || `07` | 402 `INSUFFICIENT_CREDIT` | - || `08` | 402 `TRIAL_DAILY_LIMIT_EXCEEDED` | - || `09` | 503 `SERVICE_UNAVAILABLE` (`Retry-After: 2`) | - || `10` | 200; with AlimTalk delivery the AlimTalk send fails and the provider's SMS fallback is `delivered` after 4s | `000000` verifies || `11-99` | reserved; behave like `00` | `000000` verifies |Test keys use a fixed platform rate limit instead of the key policy: `perKey` 120 requests per minute and `perKeyDaily` 5,000 requests per day, counted per key and separately for issue, verify and reads (status, issues, balance, credit ledger). New test issues also share daily budgets per organization (`perOrgDaily`, 10,000 by default) and platform-wide (`testModeDaily`), reset at 00:00 UTC; an exhausted budget returns 429 with `Retry-After`.**Rate limits.** The key's `perKey`, `perIp` and `perPhone` rules are enforced after validation. For `pk_` keys the platform default covers `perKey`/`perIp` the key does not set and its `perPhone` default always applies; `perKey`/`perIp` never exceed the platform ceiling. An exceeded rule returns 429 with `Retry-After` and `data.retryAfterMs`.
     * @param IssuePostRequestBody $body Request body for `POST /v1/issue`.
     * @param IssueRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(IssuePostRequestBody $body, ?IssueRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return IssueRequestBuilder
    */
    public function withUrl(string $rawUrl): IssueRequestBuilder {
        return new IssueRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
