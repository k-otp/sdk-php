<?php

namespace KOtp\Sdk\Generated\Status;

/**
 * Returns verification state, delivery state, and the computed `overallStatus` for one issue owned by the authenticated app. `overallStatus` equals `verificationStatus` unless it is `issued`; while `issued` it is derived from `deliveryStatus` (`delivered` -> `delivered`, `failed` -> `delivery_failed`, `queued`/`sent` -> `in_progress`, `unknown` -> `pending_lookup`).Immediately after `POST /issue` the issue row may still be persisting asynchronously; for up to 60 seconds such an issue is reported as `pending_lookup` instead of 404. The phone number is never returned.**Test mode.** A `sk_test_` key reads only its simulated test issues; the delivery state follows the scenario timeline of the test number (see `POST /issue`). Live and test issue ids never resolve across modes (404). Responses carry `mode`.Requires an `sk_` secret key; `pk_` public keys are rejected with 403.
*/
class StatusRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $issueId `issueId` returned by `POST /v1/issue`.
    */
    public ?string $issueId = null;
    
    /**
     * Instantiates a new StatusRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $issueId `issueId` returned by `POST /v1/issue`.
    */
    public function __construct(?string $issueId = null) {
        $this->issueId = $issueId;
    }

}
