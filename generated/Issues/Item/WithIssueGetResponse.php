<?php

namespace KOtp\Sdk\Generated\Issues\Item;

use DateTime;
use KOtp\Sdk\Generated\Models\OtpBillingStatus;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * PII-free dashboard projection. Phone identifiers, OTP material, providerpayloads, idempotency values, and free-form metadata are intentionally absent.
*/
class WithIssueGetResponse implements Parsable 
{
    /**
     * @var int|null $attemptsRemaining The attemptsRemaining property
    */
    private ?int $attemptsRemaining = null;
    
    /**
     * @var int|null $attemptsUsed The attemptsUsed property
    */
    private ?int $attemptsUsed = null;
    
    /**
     * @var OtpBillingStatus|null $billingStatus Billing lifecycle of an issue: credit is `reserved` at admission, then eitherdebited (`debit_pending` -> `debited`) or released (`release_pending` ->`released`) once send processing finishes.
    */
    private ?OtpBillingStatus $billingStatus = null;
    
    /**
     * @var WithIssueGetResponse_channel|null $channel The channel property
    */
    private ?WithIssueGetResponse_channel $channel = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency Credit unit, currently `CREDIT`.
    */
    private ?string $currency = null;
    
    /**
     * @var int|null $debitedAmount Credits debited for this issue so far.
    */
    private ?int $debitedAmount = null;
    
    /**
     * @var WithIssueGetResponse_deliveryStatus|null $deliveryStatus Latest tracked delivery status; `unknown` when the tracker has no record or is unavailable.
    */
    private ?WithIssueGetResponse_deliveryStatus $deliveryStatus = null;
    
    /**
     * @var DateTime|null $expiresAt Undefined only for legacy records that predate persisted expiry timestamps.
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $issueId The issueId property
    */
    private ?string $issueId = null;
    
    /**
     * @var int|null $maxAttempts The maxAttempts property
    */
    private ?int $maxAttempts = null;
    
    /**
     * @var WithIssueGetResponse_mode|null $mode Mode of the API key that made the request. Test-mode keys list onlysimulated test issues (never charged: `billingStatus` `released`,`debitedAmount` 0); live keys never see them.
    */
    private ?WithIssueGetResponse_mode $mode = null;
    
    /**
     * @var WithIssueGetResponse_overallStatus|null $overallStatus Same derivation as `GET /v1/status`.
    */
    private ?WithIssueGetResponse_overallStatus $overallStatus = null;
    
    /**
     * @var string|null $purpose The purpose property
    */
    private ?string $purpose = null;
    
    /**
     * @var string|null $templateId The templateId property
    */
    private ?string $templateId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var WithIssueGetResponse_verificationStatus|null $verificationStatus Effective status: an `issued` row past its expiry is reported as `expired`.
    */
    private ?WithIssueGetResponse_verificationStatus $verificationStatus = null;
    
    /**
     * @var DateTime|null $verifiedAt Present once the issue was verified.
    */
    private ?DateTime $verifiedAt = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithIssueGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithIssueGetResponse {
        return new WithIssueGetResponse();
    }

    /**
     * Gets the attemptsRemaining property value. The attemptsRemaining property
     * @return int|null
    */
    public function getAttemptsRemaining(): ?int {
        return $this->attemptsRemaining;
    }

    /**
     * Gets the attemptsUsed property value. The attemptsUsed property
     * @return int|null
    */
    public function getAttemptsUsed(): ?int {
        return $this->attemptsUsed;
    }

    /**
     * Gets the billingStatus property value. Billing lifecycle of an issue: credit is `reserved` at admission, then eitherdebited (`debit_pending` -> `debited`) or released (`release_pending` ->`released`) once send processing finishes.
     * @return OtpBillingStatus|null
    */
    public function getBillingStatus(): ?OtpBillingStatus {
        return $this->billingStatus;
    }

    /**
     * Gets the channel property value. The channel property
     * @return WithIssueGetResponse_channel|null
    */
    public function getChannel(): ?WithIssueGetResponse_channel {
        return $this->channel;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currency property value. Credit unit, currently `CREDIT`.
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the debitedAmount property value. Credits debited for this issue so far.
     * @return int|null
    */
    public function getDebitedAmount(): ?int {
        return $this->debitedAmount;
    }

    /**
     * Gets the deliveryStatus property value. Latest tracked delivery status; `unknown` when the tracker has no record or is unavailable.
     * @return WithIssueGetResponse_deliveryStatus|null
    */
    public function getDeliveryStatus(): ?WithIssueGetResponse_deliveryStatus {
        return $this->deliveryStatus;
    }

    /**
     * Gets the expiresAt property value. Undefined only for legacy records that predate persisted expiry timestamps.
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attemptsRemaining' => fn(ParseNode $n) => $o->setAttemptsRemaining($n->getIntegerValue()),
            'attemptsUsed' => fn(ParseNode $n) => $o->setAttemptsUsed($n->getIntegerValue()),
            'billingStatus' => fn(ParseNode $n) => $o->setBillingStatus($n->getEnumValue(OtpBillingStatus::class)),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(WithIssueGetResponse_channel::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'debitedAmount' => fn(ParseNode $n) => $o->setDebitedAmount($n->getIntegerValue()),
            'deliveryStatus' => fn(ParseNode $n) => $o->setDeliveryStatus($n->getEnumValue(WithIssueGetResponse_deliveryStatus::class)),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'issueId' => fn(ParseNode $n) => $o->setIssueId($n->getStringValue()),
            'maxAttempts' => fn(ParseNode $n) => $o->setMaxAttempts($n->getIntegerValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(WithIssueGetResponse_mode::class)),
            'overallStatus' => fn(ParseNode $n) => $o->setOverallStatus($n->getEnumValue(WithIssueGetResponse_overallStatus::class)),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'verificationStatus' => fn(ParseNode $n) => $o->setVerificationStatus($n->getEnumValue(WithIssueGetResponse_verificationStatus::class)),
            'verifiedAt' => fn(ParseNode $n) => $o->setVerifiedAt($n->getDateTimeValue()),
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
     * @return int|null
    */
    public function getMaxAttempts(): ?int {
        return $this->maxAttempts;
    }

    /**
     * Gets the mode property value. Mode of the API key that made the request. Test-mode keys list onlysimulated test issues (never charged: `billingStatus` `released`,`debitedAmount` 0); live keys never see them.
     * @return WithIssueGetResponse_mode|null
    */
    public function getMode(): ?WithIssueGetResponse_mode {
        return $this->mode;
    }

    /**
     * Gets the overallStatus property value. Same derivation as `GET /v1/status`.
     * @return WithIssueGetResponse_overallStatus|null
    */
    public function getOverallStatus(): ?WithIssueGetResponse_overallStatus {
        return $this->overallStatus;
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
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the verificationStatus property value. Effective status: an `issued` row past its expiry is reported as `expired`.
     * @return WithIssueGetResponse_verificationStatus|null
    */
    public function getVerificationStatus(): ?WithIssueGetResponse_verificationStatus {
        return $this->verificationStatus;
    }

    /**
     * Gets the verifiedAt property value. Present once the issue was verified.
     * @return DateTime|null
    */
    public function getVerifiedAt(): ?DateTime {
        return $this->verifiedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('attemptsRemaining', $this->getAttemptsRemaining());
        $writer->writeIntegerValue('attemptsUsed', $this->getAttemptsUsed());
        $writer->writeEnumValue('billingStatus', $this->getBillingStatus());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeIntegerValue('debitedAmount', $this->getDebitedAmount());
        $writer->writeEnumValue('deliveryStatus', $this->getDeliveryStatus());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('issueId', $this->getIssueId());
        $writer->writeIntegerValue('maxAttempts', $this->getMaxAttempts());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeEnumValue('overallStatus', $this->getOverallStatus());
        $writer->writeStringValue('purpose', $this->getPurpose());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeEnumValue('verificationStatus', $this->getVerificationStatus());
        $writer->writeDateTimeValue('verifiedAt', $this->getVerifiedAt());
    }

    /**
     * Sets the attemptsRemaining property value. The attemptsRemaining property
     * @param int|null $value Value to set for the attemptsRemaining property.
    */
    public function setAttemptsRemaining(?int $value): void {
        $this->attemptsRemaining = $value;
    }

    /**
     * Sets the attemptsUsed property value. The attemptsUsed property
     * @param int|null $value Value to set for the attemptsUsed property.
    */
    public function setAttemptsUsed(?int $value): void {
        $this->attemptsUsed = $value;
    }

    /**
     * Sets the billingStatus property value. Billing lifecycle of an issue: credit is `reserved` at admission, then eitherdebited (`debit_pending` -> `debited`) or released (`release_pending` ->`released`) once send processing finishes.
     * @param OtpBillingStatus|null $value Value to set for the billingStatus property.
    */
    public function setBillingStatus(?OtpBillingStatus $value): void {
        $this->billingStatus = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param WithIssueGetResponse_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?WithIssueGetResponse_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currency property value. Credit unit, currently `CREDIT`.
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the debitedAmount property value. Credits debited for this issue so far.
     * @param int|null $value Value to set for the debitedAmount property.
    */
    public function setDebitedAmount(?int $value): void {
        $this->debitedAmount = $value;
    }

    /**
     * Sets the deliveryStatus property value. Latest tracked delivery status; `unknown` when the tracker has no record or is unavailable.
     * @param WithIssueGetResponse_deliveryStatus|null $value Value to set for the deliveryStatus property.
    */
    public function setDeliveryStatus(?WithIssueGetResponse_deliveryStatus $value): void {
        $this->deliveryStatus = $value;
    }

    /**
     * Sets the expiresAt property value. Undefined only for legacy records that predate persisted expiry timestamps.
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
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
     * @param int|null $value Value to set for the maxAttempts property.
    */
    public function setMaxAttempts(?int $value): void {
        $this->maxAttempts = $value;
    }

    /**
     * Sets the mode property value. Mode of the API key that made the request. Test-mode keys list onlysimulated test issues (never charged: `billingStatus` `released`,`debitedAmount` 0); live keys never see them.
     * @param WithIssueGetResponse_mode|null $value Value to set for the mode property.
    */
    public function setMode(?WithIssueGetResponse_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the overallStatus property value. Same derivation as `GET /v1/status`.
     * @param WithIssueGetResponse_overallStatus|null $value Value to set for the overallStatus property.
    */
    public function setOverallStatus(?WithIssueGetResponse_overallStatus $value): void {
        $this->overallStatus = $value;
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
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the verificationStatus property value. Effective status: an `issued` row past its expiry is reported as `expired`.
     * @param WithIssueGetResponse_verificationStatus|null $value Value to set for the verificationStatus property.
    */
    public function setVerificationStatus(?WithIssueGetResponse_verificationStatus $value): void {
        $this->verificationStatus = $value;
    }

    /**
     * Sets the verifiedAt property value. Present once the issue was verified.
     * @param DateTime|null $value Value to set for the verifiedAt property.
    */
    public function setVerifiedAt(?DateTime $value): void {
        $this->verifiedAt = $value;
    }

}
