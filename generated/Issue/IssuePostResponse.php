<?php

namespace KOtp\Sdk\Generated\Issue;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Result of `POST /v1/issue`. The OTP code itself is never returned.
*/
class IssuePostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attemptsRemaining Verification attempts left for this issue.
    */
    private ?float $attemptsRemaining = null;
    
    /**
     * @var string|null $expiresAt When the OTP stops being verifiable (RFC 3339).
    */
    private ?string $expiresAt = null;
    
    /**
     * @var string|null $issueId Identifier of the issued OTP; pass it to `POST /v1/verify`.
    */
    private ?string $issueId = null;
    
    /**
     * @var IssuePostResponse_mode|null $mode Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
    */
    private ?IssuePostResponse_mode $mode = null;
    
    /**
     * @var string|null $queuedAt When delivery was queued (RFC 3339).
    */
    private ?string $queuedAt = null;
    
    /**
     * Instantiates a new IssuePostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IssuePostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IssuePostResponse {
        return new IssuePostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attemptsRemaining property value. Verification attempts left for this issue.
     * @return float|null
    */
    public function getAttemptsRemaining(): ?float {
        return $this->attemptsRemaining;
    }

    /**
     * Gets the expiresAt property value. When the OTP stops being verifiable (RFC 3339).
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
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(IssuePostResponse_mode::class)),
            'queuedAt' => fn(ParseNode $n) => $o->setQueuedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the issueId property value. Identifier of the issued OTP; pass it to `POST /v1/verify`.
     * @return string|null
    */
    public function getIssueId(): ?string {
        return $this->issueId;
    }

    /**
     * Gets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @return IssuePostResponse_mode|null
    */
    public function getMode(): ?IssuePostResponse_mode {
        return $this->mode;
    }

    /**
     * Gets the queuedAt property value. When delivery was queued (RFC 3339).
     * @return string|null
    */
    public function getQueuedAt(): ?string {
        return $this->queuedAt;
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
        $writer->writeStringValue('queuedAt', $this->getQueuedAt());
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
     * Sets the attemptsRemaining property value. Verification attempts left for this issue.
     * @param float|null $value Value to set for the attemptsRemaining property.
    */
    public function setAttemptsRemaining(?float $value): void {
        $this->attemptsRemaining = $value;
    }

    /**
     * Sets the expiresAt property value. When the OTP stops being verifiable (RFC 3339).
     * @param string|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?string $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the issueId property value. Identifier of the issued OTP; pass it to `POST /v1/verify`.
     * @param string|null $value Value to set for the issueId property.
    */
    public function setIssueId(?string $value): void {
        $this->issueId = $value;
    }

    /**
     * Sets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @param IssuePostResponse_mode|null $value Value to set for the mode property.
    */
    public function setMode(?IssuePostResponse_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the queuedAt property value. When delivery was queued (RFC 3339).
     * @param string|null $value Value to set for the queuedAt property.
    */
    public function setQueuedAt(?string $value): void {
        $this->queuedAt = $value;
    }

}
