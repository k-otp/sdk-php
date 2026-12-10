<?php

namespace KOtp\Sdk\Generated\Status;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Status of a single issue. The phone number is never included.
*/
class StatusGetResponse implements Parsable 
{
    /**
     * @var float|null $attemptsRemaining The attemptsRemaining property
    */
    private ?float $attemptsRemaining = null;
    
    /**
     * @var float|null $attemptsUsed The attemptsUsed property
    */
    private ?float $attemptsUsed = null;
    
    /**
     * @var string|null $createdAt RFC 3339 timestamp.
    */
    private ?string $createdAt = null;
    
    /**
     * @var StatusGetResponse_deliveryStatus|null $deliveryStatus The deliveryStatus property
    */
    private ?StatusGetResponse_deliveryStatus $deliveryStatus = null;
    
    /**
     * @var string|null $expiresAt RFC 3339 timestamp.
    */
    private ?string $expiresAt = null;
    
    /**
     * @var string|null $issueId The issueId property
    */
    private ?string $issueId = null;
    
    /**
     * @var float|null $maxAttempts The maxAttempts property
    */
    private ?float $maxAttempts = null;
    
    /**
     * @var string|null $messageId Identifier of the outbound message used for delivery tracking.
    */
    private ?string $messageId = null;
    
    /**
     * @var StatusGetResponse_mode|null $mode Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
    */
    private ?StatusGetResponse_mode $mode = null;
    
    /**
     * @var StatusGetResponse_overallStatus|null $overallStatus `verificationStatus` unless it is `issued`; otherwise derived from`deliveryStatus` for user-facing display.
    */
    private ?StatusGetResponse_overallStatus $overallStatus = null;
    
    /**
     * @var bool|null $providerOutcomeAmbiguous `true` when the provider outcome of the send is unknown (for example aprovider timeout). Such sends are never retried automatically.
    */
    private ?bool $providerOutcomeAmbiguous = null;
    
    /**
     * @var string|null $providerOutcomeCode Provider result code, when available.
    */
    private ?string $providerOutcomeCode = null;
    
    /**
     * @var string|null $purpose The purpose property
    */
    private ?string $purpose = null;
    
    /**
     * @var string|null $templateId The templateId property
    */
    private ?string $templateId = null;
    
    /**
     * @var string|null $updatedAt RFC 3339 timestamp.
    */
    private ?string $updatedAt = null;
    
    /**
     * @var StatusGetResponse_verificationStatus|null $verificationStatus The verificationStatus property
    */
    private ?StatusGetResponse_verificationStatus $verificationStatus = null;
    
    /**
     * @var string|null $verifiedAt RFC 3339 timestamp, present once verified.
    */
    private ?string $verifiedAt = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StatusGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StatusGetResponse {
        return new StatusGetResponse();
    }

    /**
     * Gets the attemptsRemaining property value. The attemptsRemaining property
     * @return float|null
    */
    public function getAttemptsRemaining(): ?float {
        return $this->attemptsRemaining;
    }

    /**
     * Gets the attemptsUsed property value. The attemptsUsed property
     * @return float|null
    */
    public function getAttemptsUsed(): ?float {
        return $this->attemptsUsed;
    }

    /**
     * Gets the createdAt property value. RFC 3339 timestamp.
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the deliveryStatus property value. The deliveryStatus property
     * @return StatusGetResponse_deliveryStatus|null
    */
    public function getDeliveryStatus(): ?StatusGetResponse_deliveryStatus {
        return $this->deliveryStatus;
    }

    /**
     * Gets the expiresAt property value. RFC 3339 timestamp.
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
            'attemptsUsed' => fn(ParseNode $n) => $o->setAttemptsUsed($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'deliveryStatus' => fn(ParseNode $n) => $o->setDeliveryStatus($n->getEnumValue(StatusGetResponse_deliveryStatus::class)),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getStringValue()),
            'issueId' => fn(ParseNode $n) => $o->setIssueId($n->getStringValue()),
            'maxAttempts' => fn(ParseNode $n) => $o->setMaxAttempts($n->getFloatValue()),
            'messageId' => fn(ParseNode $n) => $o->setMessageId($n->getStringValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(StatusGetResponse_mode::class)),
            'overallStatus' => fn(ParseNode $n) => $o->setOverallStatus($n->getEnumValue(StatusGetResponse_overallStatus::class)),
            'providerOutcomeAmbiguous' => fn(ParseNode $n) => $o->setProviderOutcomeAmbiguous($n->getBooleanValue()),
            'providerOutcomeCode' => fn(ParseNode $n) => $o->setProviderOutcomeCode($n->getStringValue()),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'verificationStatus' => fn(ParseNode $n) => $o->setVerificationStatus($n->getEnumValue(StatusGetResponse_verificationStatus::class)),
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
     * Gets the maxAttempts property value. The maxAttempts property
     * @return float|null
    */
    public function getMaxAttempts(): ?float {
        return $this->maxAttempts;
    }

    /**
     * Gets the messageId property value. Identifier of the outbound message used for delivery tracking.
     * @return string|null
    */
    public function getMessageId(): ?string {
        return $this->messageId;
    }

    /**
     * Gets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @return StatusGetResponse_mode|null
    */
    public function getMode(): ?StatusGetResponse_mode {
        return $this->mode;
    }

    /**
     * Gets the overallStatus property value. `verificationStatus` unless it is `issued`; otherwise derived from`deliveryStatus` for user-facing display.
     * @return StatusGetResponse_overallStatus|null
    */
    public function getOverallStatus(): ?StatusGetResponse_overallStatus {
        return $this->overallStatus;
    }

    /**
     * Gets the providerOutcomeAmbiguous property value. `true` when the provider outcome of the send is unknown (for example aprovider timeout). Such sends are never retried automatically.
     * @return bool|null
    */
    public function getProviderOutcomeAmbiguous(): ?bool {
        return $this->providerOutcomeAmbiguous;
    }

    /**
     * Gets the providerOutcomeCode property value. Provider result code, when available.
     * @return string|null
    */
    public function getProviderOutcomeCode(): ?string {
        return $this->providerOutcomeCode;
    }

    /**
     * Gets the purpose property value. The purpose property
     * @return string|null
    */
    public function getPurpose(): ?string {
        return $this->purpose;
    }

    /**
     * Gets the templateId property value. The templateId property
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Gets the updatedAt property value. RFC 3339 timestamp.
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the verificationStatus property value. The verificationStatus property
     * @return StatusGetResponse_verificationStatus|null
    */
    public function getVerificationStatus(): ?StatusGetResponse_verificationStatus {
        return $this->verificationStatus;
    }

    /**
     * Gets the verifiedAt property value. RFC 3339 timestamp, present once verified.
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
        $writer->writeFloatValue('attemptsUsed', $this->getAttemptsUsed());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeEnumValue('deliveryStatus', $this->getDeliveryStatus());
        $writer->writeStringValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('issueId', $this->getIssueId());
        $writer->writeFloatValue('maxAttempts', $this->getMaxAttempts());
        $writer->writeStringValue('messageId', $this->getMessageId());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeEnumValue('overallStatus', $this->getOverallStatus());
        $writer->writeBooleanValue('providerOutcomeAmbiguous', $this->getProviderOutcomeAmbiguous());
        $writer->writeStringValue('providerOutcomeCode', $this->getProviderOutcomeCode());
        $writer->writeStringValue('purpose', $this->getPurpose());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeEnumValue('verificationStatus', $this->getVerificationStatus());
        $writer->writeStringValue('verifiedAt', $this->getVerifiedAt());
    }

    /**
     * Sets the attemptsRemaining property value. The attemptsRemaining property
     * @param float|null $value Value to set for the attemptsRemaining property.
    */
    public function setAttemptsRemaining(?float $value): void {
        $this->attemptsRemaining = $value;
    }

    /**
     * Sets the attemptsUsed property value. The attemptsUsed property
     * @param float|null $value Value to set for the attemptsUsed property.
    */
    public function setAttemptsUsed(?float $value): void {
        $this->attemptsUsed = $value;
    }

    /**
     * Sets the createdAt property value. RFC 3339 timestamp.
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deliveryStatus property value. The deliveryStatus property
     * @param StatusGetResponse_deliveryStatus|null $value Value to set for the deliveryStatus property.
    */
    public function setDeliveryStatus(?StatusGetResponse_deliveryStatus $value): void {
        $this->deliveryStatus = $value;
    }

    /**
     * Sets the expiresAt property value. RFC 3339 timestamp.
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
     * Sets the maxAttempts property value. The maxAttempts property
     * @param float|null $value Value to set for the maxAttempts property.
    */
    public function setMaxAttempts(?float $value): void {
        $this->maxAttempts = $value;
    }

    /**
     * Sets the messageId property value. Identifier of the outbound message used for delivery tracking.
     * @param string|null $value Value to set for the messageId property.
    */
    public function setMessageId(?string $value): void {
        $this->messageId = $value;
    }

    /**
     * Sets the mode property value. Mode of the API key that made the request: `live`, or `test` for a`pk_test_`/`sk_test_` key (simulated, no message sent, no credit used).
     * @param StatusGetResponse_mode|null $value Value to set for the mode property.
    */
    public function setMode(?StatusGetResponse_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the overallStatus property value. `verificationStatus` unless it is `issued`; otherwise derived from`deliveryStatus` for user-facing display.
     * @param StatusGetResponse_overallStatus|null $value Value to set for the overallStatus property.
    */
    public function setOverallStatus(?StatusGetResponse_overallStatus $value): void {
        $this->overallStatus = $value;
    }

    /**
     * Sets the providerOutcomeAmbiguous property value. `true` when the provider outcome of the send is unknown (for example aprovider timeout). Such sends are never retried automatically.
     * @param bool|null $value Value to set for the providerOutcomeAmbiguous property.
    */
    public function setProviderOutcomeAmbiguous(?bool $value): void {
        $this->providerOutcomeAmbiguous = $value;
    }

    /**
     * Sets the providerOutcomeCode property value. Provider result code, when available.
     * @param string|null $value Value to set for the providerOutcomeCode property.
    */
    public function setProviderOutcomeCode(?string $value): void {
        $this->providerOutcomeCode = $value;
    }

    /**
     * Sets the purpose property value. The purpose property
     * @param string|null $value Value to set for the purpose property.
    */
    public function setPurpose(?string $value): void {
        $this->purpose = $value;
    }

    /**
     * Sets the templateId property value. The templateId property
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the updatedAt property value. RFC 3339 timestamp.
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the verificationStatus property value. The verificationStatus property
     * @param StatusGetResponse_verificationStatus|null $value Value to set for the verificationStatus property.
    */
    public function setVerificationStatus(?StatusGetResponse_verificationStatus $value): void {
        $this->verificationStatus = $value;
    }

    /**
     * Sets the verifiedAt property value. RFC 3339 timestamp, present once verified.
     * @param string|null $value Value to set for the verifiedAt property.
    */
    public function setVerifiedAt(?string $value): void {
        $this->verifiedAt = $value;
    }

}
