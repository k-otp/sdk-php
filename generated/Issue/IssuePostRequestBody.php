<?php

namespace KOtp\Sdk\Generated\Issue;

use KOtp\Sdk\Generated\Models\TrackMetadata;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Request body for `POST /v1/issue`.
*/
class IssuePostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $channel Delivery channel: only `alimtalk` (KakaoTalk AlimTalk), which is also thedefault when omitted. If AlimTalk cannot be delivered, the messaging provider may deliver the same OTPtext by SMS under its fallback policy (see `smsFallback`). Direct SMS (`sms`) is no longer offered: an explicit`sms` is refused with 400 `CHANNEL_NOT_SUPPORTED` (in `data.code`). A templatewithout an approved AlimTalk code cannot be issued (400 `TEMPLATE_NOT_AVAILABLE`).`GET /v1/issues` items and delivery records still report `sms` as thedelivered channel after a provider fallback (`GET /v1/status` has no channel field).
    */
    private ?string $channel = null;
    
    /**
     * @var float|null $cost Deprecated and ignored for billing. The credit amount reserved and debitedis always decided server-side from the delivery channel and cannot beoverridden by any key type. Still accepted forcompatibility: when sent it must be an integer from 1 to 100000, and itremains part of the idempotency fingerprint.
    */
    private ?float $cost = null;
    
    /**
     * @var float|null $expiresInSec OTP lifetime in seconds: an integer from 30 to 600. Defaults to 180.
    */
    private ?float $expiresInSec = null;
    
    /**
     * @var string|null $from Optional sender identity override (at most 64 characters after trimming).
    */
    private ?string $from = null;
    
    /**
     * @var string|null $idempotencyKey Idempotency key; alternative to the `Idempotency-Key` header. One of the twois required, and they must match when both are sent. 1-128 visible ASCIIcharacters without spaces after trimming. Reuse the same key when retrying.
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var float|null $maxAttempts Maximum verification attempts: an integer from 1 to 10. Defaults to 5.
    */
    private ?float $maxAttempts = null;
    
    /**
     * @var IssuePostRequestBody_messageType|null $messageType Ignored: AlimTalk delivery and the provider's fallback delivery do not use it, and direct SMS isno longer offered. Still accepted for compatibility.
    */
    private ?IssuePostRequestBody_messageType $messageType = null;
    
    /**
     * @var TrackMetadata|null $metadata Free-form string key/value tags stored with the issue. Subject to aserver-side size budget and never returned by dashboard endpoints.
    */
    private ?TrackMetadata $metadata = null;
    
    /**
     * @var string|null $phoneNumber Recipient mobile number (at most 32 characters after trimming, with at leastone digit). Handled in canonical form: a Korean mobile number in any spelling(`010-1234-5678`, `+82 10 1234 5678`) is `01012345678`; other numbers aretheir digits only (`+1 415-555-2671` is `14155552671`). A Korean number inthe landline ranges (`02-…`, `031-…` and every other `03x`-`06x` numberexcept personal `050x`, also as `+82 2 …`) is refusedwith 400 `PHONE_NUMBER_NOT_MOBILE` (in `data.code`): it can receive neitherKakaoTalk nor SMS. Stored only as a hash and never returned by any endpoint.
    */
    private ?string $phoneNumber = null;
    
    /**
     * @var string|null $purpose Caller-defined purpose label (1-64 characters after trimming). A new issuefor the same phone number and purpose replaces the previous active issue.
    */
    private ?string $purpose = null;
    
    /**
     * @var bool|null $smsFallback Allows the messaging provider's fallback delivery. Omitted or `true` (thedefault): if AlimTalk cannot be delivered, the messaging provider may deliver thesame OTP text by SMS under its fallback policy. `false`: AlimTalk only; a failedAlimTalk delivery is not handed to the provider's SMS fallback. K-OTP does not sellSMS: one issue request costs 1 credit either way. Has noeffect on the idempotency fingerprint unless `false`: an explicit `false` ispart of it (reusing a key with a different value is a 409); omitted and`true` are the same request.
    */
    private ?bool $smsFallback = null;
    
    /**
     * @var string|null $templateId Whitelisted template id from `GET /v1/templates`. The default template isused when omitted.
    */
    private ?string $templateId = null;
    
    /**
     * @var TrackMetadata|null $templateVariables Values for the template's declared variables (see`GET /v1/templates/{templateId}`). `code` is always supplied by the serverand must not be included.
    */
    private ?TrackMetadata $templateVariables = null;
    
    /**
     * Instantiates a new IssuePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IssuePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IssuePostRequestBody {
        return new IssuePostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. Delivery channel: only `alimtalk` (KakaoTalk AlimTalk), which is also thedefault when omitted. If AlimTalk cannot be delivered, the messaging provider may deliver the same OTPtext by SMS under its fallback policy (see `smsFallback`). Direct SMS (`sms`) is no longer offered: an explicit`sms` is refused with 400 `CHANNEL_NOT_SUPPORTED` (in `data.code`). A templatewithout an approved AlimTalk code cannot be issued (400 `TEMPLATE_NOT_AVAILABLE`).`GET /v1/issues` items and delivery records still report `sms` as thedelivered channel after a provider fallback (`GET /v1/status` has no channel field).
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the cost property value. Deprecated and ignored for billing. The credit amount reserved and debitedis always decided server-side from the delivery channel and cannot beoverridden by any key type. Still accepted forcompatibility: when sent it must be an integer from 1 to 100000, and itremains part of the idempotency fingerprint.
     * @return float|null
    */
    public function getCost(): ?float {
        return $this->cost;
    }

    /**
     * Gets the expiresInSec property value. OTP lifetime in seconds: an integer from 30 to 600. Defaults to 180.
     * @return float|null
    */
    public function getExpiresInSec(): ?float {
        return $this->expiresInSec;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'cost' => fn(ParseNode $n) => $o->setCost($n->getFloatValue()),
            'expiresInSec' => fn(ParseNode $n) => $o->setExpiresInSec($n->getFloatValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'maxAttempts' => fn(ParseNode $n) => $o->setMaxAttempts($n->getFloatValue()),
            'messageType' => fn(ParseNode $n) => $o->setMessageType($n->getEnumValue(IssuePostRequestBody_messageType::class)),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([TrackMetadata::class, 'createFromDiscriminatorValue'])),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getStringValue()),
            'smsFallback' => fn(ParseNode $n) => $o->setSmsFallback($n->getBooleanValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'templateVariables' => fn(ParseNode $n) => $o->setTemplateVariables($n->getObjectValue([TrackMetadata::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the from property value. Optional sender identity override (at most 64 characters after trimming).
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the idempotencyKey property value. Idempotency key; alternative to the `Idempotency-Key` header. One of the twois required, and they must match when both are sent. 1-128 visible ASCIIcharacters without spaces after trimming. Reuse the same key when retrying.
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the maxAttempts property value. Maximum verification attempts: an integer from 1 to 10. Defaults to 5.
     * @return float|null
    */
    public function getMaxAttempts(): ?float {
        return $this->maxAttempts;
    }

    /**
     * Gets the messageType property value. Ignored: AlimTalk delivery and the provider's fallback delivery do not use it, and direct SMS isno longer offered. Still accepted for compatibility.
     * @return IssuePostRequestBody_messageType|null
    */
    public function getMessageType(): ?IssuePostRequestBody_messageType {
        return $this->messageType;
    }

    /**
     * Gets the metadata property value. Free-form string key/value tags stored with the issue. Subject to aserver-side size budget and never returned by dashboard endpoints.
     * @return TrackMetadata|null
    */
    public function getMetadata(): ?TrackMetadata {
        return $this->metadata;
    }

    /**
     * Gets the phoneNumber property value. Recipient mobile number (at most 32 characters after trimming, with at leastone digit). Handled in canonical form: a Korean mobile number in any spelling(`010-1234-5678`, `+82 10 1234 5678`) is `01012345678`; other numbers aretheir digits only (`+1 415-555-2671` is `14155552671`). A Korean number inthe landline ranges (`02-…`, `031-…` and every other `03x`-`06x` numberexcept personal `050x`, also as `+82 2 …`) is refusedwith 400 `PHONE_NUMBER_NOT_MOBILE` (in `data.code`): it can receive neitherKakaoTalk nor SMS. Stored only as a hash and never returned by any endpoint.
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        return $this->phoneNumber;
    }

    /**
     * Gets the purpose property value. Caller-defined purpose label (1-64 characters after trimming). A new issuefor the same phone number and purpose replaces the previous active issue.
     * @return string|null
    */
    public function getPurpose(): ?string {
        return $this->purpose;
    }

    /**
     * Gets the smsFallback property value. Allows the messaging provider's fallback delivery. Omitted or `true` (thedefault): if AlimTalk cannot be delivered, the messaging provider may deliver thesame OTP text by SMS under its fallback policy. `false`: AlimTalk only; a failedAlimTalk delivery is not handed to the provider's SMS fallback. K-OTP does not sellSMS: one issue request costs 1 credit either way. Has noeffect on the idempotency fingerprint unless `false`: an explicit `false` ispart of it (reusing a key with a different value is a 409); omitted and`true` are the same request.
     * @return bool|null
    */
    public function getSmsFallback(): ?bool {
        return $this->smsFallback;
    }

    /**
     * Gets the templateId property value. Whitelisted template id from `GET /v1/templates`. The default template isused when omitted.
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Gets the templateVariables property value. Values for the template's declared variables (see`GET /v1/templates/{templateId}`). `code` is always supplied by the serverand must not be included.
     * @return TrackMetadata|null
    */
    public function getTemplateVariables(): ?TrackMetadata {
        return $this->templateVariables;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeFloatValue('cost', $this->getCost());
        $writer->writeFloatValue('expiresInSec', $this->getExpiresInSec());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeFloatValue('maxAttempts', $this->getMaxAttempts());
        $writer->writeEnumValue('messageType', $this->getMessageType());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('purpose', $this->getPurpose());
        $writer->writeBooleanValue('smsFallback', $this->getSmsFallback());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeObjectValue('templateVariables', $this->getTemplateVariables());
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
     * Sets the channel property value. Delivery channel: only `alimtalk` (KakaoTalk AlimTalk), which is also thedefault when omitted. If AlimTalk cannot be delivered, the messaging provider may deliver the same OTPtext by SMS under its fallback policy (see `smsFallback`). Direct SMS (`sms`) is no longer offered: an explicit`sms` is refused with 400 `CHANNEL_NOT_SUPPORTED` (in `data.code`). A templatewithout an approved AlimTalk code cannot be issued (400 `TEMPLATE_NOT_AVAILABLE`).`GET /v1/issues` items and delivery records still report `sms` as thedelivered channel after a provider fallback (`GET /v1/status` has no channel field).
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the cost property value. Deprecated and ignored for billing. The credit amount reserved and debitedis always decided server-side from the delivery channel and cannot beoverridden by any key type. Still accepted forcompatibility: when sent it must be an integer from 1 to 100000, and itremains part of the idempotency fingerprint.
     * @param float|null $value Value to set for the cost property.
    */
    public function setCost(?float $value): void {
        $this->cost = $value;
    }

    /**
     * Sets the expiresInSec property value. OTP lifetime in seconds: an integer from 30 to 600. Defaults to 180.
     * @param float|null $value Value to set for the expiresInSec property.
    */
    public function setExpiresInSec(?float $value): void {
        $this->expiresInSec = $value;
    }

    /**
     * Sets the from property value. Optional sender identity override (at most 64 characters after trimming).
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the idempotencyKey property value. Idempotency key; alternative to the `Idempotency-Key` header. One of the twois required, and they must match when both are sent. 1-128 visible ASCIIcharacters without spaces after trimming. Reuse the same key when retrying.
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the maxAttempts property value. Maximum verification attempts: an integer from 1 to 10. Defaults to 5.
     * @param float|null $value Value to set for the maxAttempts property.
    */
    public function setMaxAttempts(?float $value): void {
        $this->maxAttempts = $value;
    }

    /**
     * Sets the messageType property value. Ignored: AlimTalk delivery and the provider's fallback delivery do not use it, and direct SMS isno longer offered. Still accepted for compatibility.
     * @param IssuePostRequestBody_messageType|null $value Value to set for the messageType property.
    */
    public function setMessageType(?IssuePostRequestBody_messageType $value): void {
        $this->messageType = $value;
    }

    /**
     * Sets the metadata property value. Free-form string key/value tags stored with the issue. Subject to aserver-side size budget and never returned by dashboard endpoints.
     * @param TrackMetadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?TrackMetadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the phoneNumber property value. Recipient mobile number (at most 32 characters after trimming, with at leastone digit). Handled in canonical form: a Korean mobile number in any spelling(`010-1234-5678`, `+82 10 1234 5678`) is `01012345678`; other numbers aretheir digits only (`+1 415-555-2671` is `14155552671`). A Korean number inthe landline ranges (`02-…`, `031-…` and every other `03x`-`06x` numberexcept personal `050x`, also as `+82 2 …`) is refusedwith 400 `PHONE_NUMBER_NOT_MOBILE` (in `data.code`): it can receive neitherKakaoTalk nor SMS. Stored only as a hash and never returned by any endpoint.
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->phoneNumber = $value;
    }

    /**
     * Sets the purpose property value. Caller-defined purpose label (1-64 characters after trimming). A new issuefor the same phone number and purpose replaces the previous active issue.
     * @param string|null $value Value to set for the purpose property.
    */
    public function setPurpose(?string $value): void {
        $this->purpose = $value;
    }

    /**
     * Sets the smsFallback property value. Allows the messaging provider's fallback delivery. Omitted or `true` (thedefault): if AlimTalk cannot be delivered, the messaging provider may deliver thesame OTP text by SMS under its fallback policy. `false`: AlimTalk only; a failedAlimTalk delivery is not handed to the provider's SMS fallback. K-OTP does not sellSMS: one issue request costs 1 credit either way. Has noeffect on the idempotency fingerprint unless `false`: an explicit `false` ispart of it (reusing a key with a different value is a 409); omitted and`true` are the same request.
     * @param bool|null $value Value to set for the smsFallback property.
    */
    public function setSmsFallback(?bool $value): void {
        $this->smsFallback = $value;
    }

    /**
     * Sets the templateId property value. Whitelisted template id from `GET /v1/templates`. The default template isused when omitted.
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the templateVariables property value. Values for the template's declared variables (see`GET /v1/templates/{templateId}`). `code` is always supplied by the serverand must not be included.
     * @param TrackMetadata|null $value Value to set for the templateVariables property.
    */
    public function setTemplateVariables(?TrackMetadata $value): void {
        $this->templateVariables = $value;
    }

}
