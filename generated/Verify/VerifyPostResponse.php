<?php

namespace KOtp\Sdk\Generated\Verify;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Result of `POST /v1/verify`. A failed verification is still a 200 responsewith `verified: false` and a `reasonCode`.
*/
class VerifyPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attemptsRemaining Verification attempts left after this call.
    */
    private ?float $attemptsRemaining = null;
    
    /**
     * @var string|null $expiresAt Expiry of the issue (RFC 3339).
    */
    private ?string $expiresAt = null;
    
    /**
     * @var string|null $issueId The issueId property
    */
    private ?string $issueId = null;
    
    /**
     * @var VerifyPostResponse_mode|null $mode Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
    */
    private ?VerifyPostResponse_mode $mode = null;
    
    /**
     * @var VerifyPostResponse_reasonCode|null $reasonCode Present when `verified` is `false`.
    */
    private ?VerifyPostResponse_reasonCode $reasonCode = null;
    
    /**
     * @var bool|null $verified `true` only when the code matched an active, unexpired issue.
    */
    private ?bool $verified = null;
    
    /**
     * @var string|null $verifiedAt When the issue was verified (RFC 3339), if it has been.
    */
    private ?string $verifiedAt = null;
    
    /**
     * Instantiates a new VerifyPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VerifyPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VerifyPostResponse {
        return new VerifyPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attemptsRemaining property value. Verification attempts left after this call.
     * @return float|null
    */
    public function getAttemptsRemaining(): ?float {
        return $this->attemptsRemaining;
    }

    /**
     * Gets the expiresAt property value. Expiry of the issue (RFC 3339).
     * @return string|null
    */
    public function getExpiresAt(): ?string {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attemptsRemaining' => fn(ParseNode $n) => $o->setAttemptsRemaining($n->getFloatValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getStringValue()),
            'issueId' => fn(ParseNode $n) => $o->setIssueId($n->getStringValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(VerifyPostResponse_mode::class)),
            'reasonCode' => fn(ParseNode $n) => $o->setReasonCode($n->getEnumValue(VerifyPostResponse_reasonCode::class)),
            'verified' => fn(ParseNode $n) => $o->setVerified($n->getBooleanValue()),
            'verifiedAt' => fn(ParseNode $n) => $o->setVerifiedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the issueId property value. The issueId property
     * @return string|null
    */
    public function getIssueId(): ?string {
        return $this->issueId;
    }

    /**
     * Gets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @return VerifyPostResponse_mode|null
    */
    public function getMode(): ?VerifyPostResponse_mode {
        return $this->mode;
    }

    /**
     * Gets the reasonCode property value. Present when `verified` is `false`.
     * @return VerifyPostResponse_reasonCode|null
    */
    public function getReasonCode(): ?VerifyPostResponse_reasonCode {
        return $this->reasonCode;
    }

    /**
     * Gets the verified property value. `true` only when the code matched an active, unexpired issue.
     * @return bool|null
    */
    public function getVerified(): ?bool {
        return $this->verified;
    }

    /**
     * Gets the verifiedAt property value. When the issue was verified (RFC 3339), if it has been.
     * @return string|null
    */
    public function getVerifiedAt(): ?string {
        return $this->verifiedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('attemptsRemaining', $this->getAttemptsRemaining());
        $writer->writeStringValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('issueId', $this->getIssueId());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeEnumValue('reasonCode', $this->getReasonCode());
        $writer->writeBooleanValue('verified', $this->getVerified());
        $writer->writeStringValue('verifiedAt', $this->getVerifiedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the attemptsRemaining property value. Verification attempts left after this call.
     * @param float|null $value Value to set for the attemptsRemaining property.
    */
    public function setAttemptsRemaining(?float $value): void {
        $this->attemptsRemaining = $value;
    }

    /**
     * Sets the expiresAt property value. Expiry of the issue (RFC 3339).
     * @param string|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?string $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the issueId property value. The issueId property
     * @param string|null $value Value to set for the issueId property.
    */
    public function setIssueId(?string $value): void {
        $this->issueId = $value;
    }

    /**
     * Sets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @param VerifyPostResponse_mode|null $value Value to set for the mode property.
    */
    public function setMode(?VerifyPostResponse_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the reasonCode property value. Present when `verified` is `false`.
     * @param VerifyPostResponse_reasonCode|null $value Value to set for the reasonCode property.
    */
    public function setReasonCode(?VerifyPostResponse_reasonCode $value): void {
        $this->reasonCode = $value;
    }

    /**
     * Sets the verified property value. `true` only when the code matched an active, unexpired issue.
     * @param bool|null $value Value to set for the verified property.
    */
    public function setVerified(?bool $value): void {
        $this->verified = $value;
    }

    /**
     * Sets the verifiedAt property value. When the issue was verified (RFC 3339), if it has been.
     * @param string|null $value Value to set for the verifiedAt property.
    */
    public function setVerifiedAt(?string $value): void {
        $this->verifiedAt = $value;
    }

}
