<?php

namespace KOtp\Sdk\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TemplateSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body Message body; `#{code}` is replaced with the OTP and other `#{variable}` placeholders with `templateVariables`.
    */
    private ?string $body = null;
    
    /**
     * @var array<TemplateSummary_channelSupport>|null $channelSupport Channels this template can be sent on: `['alimtalk']` when the template has anapproved AlimTalk code, otherwise `[]` (such a template cannot be issued: 400`TEMPLATE_NOT_AVAILABLE`). SMS appears only when the messaging provider fallsback after a failed AlimTalk delivery. `'sms'` stays in the item type only for compatibility: it isdeprecated, has not been returned since 2.0.0, and will be removed from the typein the next major version.
    */
    private ?array $channelSupport = null;
    
    /**
     * @var bool|null $isDefault `true` for the template used when `templateId` is omitted.
    */
    private ?bool $isDefault = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $providerTemplateCode Pre-registered provider (AlimTalk) template code; empty when the template has no AlimTalk.
    */
    private ?string $providerTemplateCode = null;
    
    /**
     * @var string|null $templateId Value to pass as `templateId` on `POST /v1/issue`.
    */
    private ?string $templateId = null;
    
    /**
     * Instantiates a new TemplateSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TemplateSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TemplateSummary {
        return new TemplateSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. Message body; `#{code}` is replaced with the OTP and other `#{variable}` placeholders with `templateVariables`.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the channelSupport property value. Channels this template can be sent on: `['alimtalk']` when the template has anapproved AlimTalk code, otherwise `[]` (such a template cannot be issued: 400`TEMPLATE_NOT_AVAILABLE`). SMS appears only when the messaging provider fallsback after a failed AlimTalk delivery. `'sms'` stays in the item type only for compatibility: it isdeprecated, has not been returned since 2.0.0, and will be removed from the typein the next major version.
     * @return array<TemplateSummary_channelSupport>|null
    */
    public function getChannelSupport(): ?array {
        return $this->channelSupport;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'channelSupport' => fn(ParseNode $n) => $o->setChannelSupport($n->getCollectionOfEnumValues(TemplateSummary_channelSupport::class)),
            'isDefault' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'providerTemplateCode' => fn(ParseNode $n) => $o->setProviderTemplateCode($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
        ];
    }

    /**
     * Gets the isDefault property value. `true` for the template used when `templateId` is omitted.
     * @return bool|null
    */
    public function getIsDefault(): ?bool {
        return $this->isDefault;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the providerTemplateCode property value. Pre-registered provider (AlimTalk) template code; empty when the template has no AlimTalk.
     * @return string|null
    */
    public function getProviderTemplateCode(): ?string {
        return $this->providerTemplateCode;
    }

    /**
     * Gets the templateId property value. Value to pass as `templateId` on `POST /v1/issue`.
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeCollectionOfEnumValues('channelSupport', $this->getChannelSupport());
        $writer->writeBooleanValue('isDefault', $this->getIsDefault());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('providerTemplateCode', $this->getProviderTemplateCode());
        $writer->writeStringValue('templateId', $this->getTemplateId());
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
     * Sets the body property value. Message body; `#{code}` is replaced with the OTP and other `#{variable}` placeholders with `templateVariables`.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the channelSupport property value. Channels this template can be sent on: `['alimtalk']` when the template has anapproved AlimTalk code, otherwise `[]` (such a template cannot be issued: 400`TEMPLATE_NOT_AVAILABLE`). SMS appears only when the messaging provider fallsback after a failed AlimTalk delivery. `'sms'` stays in the item type only for compatibility: it isdeprecated, has not been returned since 2.0.0, and will be removed from the typein the next major version.
     * @param array<TemplateSummary_channelSupport>|null $value Value to set for the channelSupport property.
    */
    public function setChannelSupport(?array $value): void {
        $this->channelSupport = $value;
    }

    /**
     * Sets the isDefault property value. `true` for the template used when `templateId` is omitted.
     * @param bool|null $value Value to set for the isDefault property.
    */
    public function setIsDefault(?bool $value): void {
        $this->isDefault = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the providerTemplateCode property value. Pre-registered provider (AlimTalk) template code; empty when the template has no AlimTalk.
     * @param string|null $value Value to set for the providerTemplateCode property.
    */
    public function setProviderTemplateCode(?string $value): void {
        $this->providerTemplateCode = $value;
    }

    /**
     * Sets the templateId property value. Value to pass as `templateId` on `POST /v1/issue`.
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

}
