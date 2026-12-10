<?php

namespace KOtp\Sdk\Generated\Templates\Item;

use KOtp\Sdk\Generated\Models\TemplateVariableSchema;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Template detail returned by `GET /v1/templates/{templateId}`.
*/
class WithTemplateGetResponse implements AdditionalDataHolder, Parsable 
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
     * @var array<WithTemplateGetResponse_channelSupport>|null $channelSupport Channels this template can be sent on: `['alimtalk']` when the template has anapproved AlimTalk code, otherwise `[]` (such a template cannot be issued: 400`TEMPLATE_NOT_AVAILABLE`). SMS appears only when the messaging provider fallsback after a failed AlimTalk delivery. `'sms'` stays in the item type only for compatibility: it isdeprecated, has not been returned since 2.0.0, and will be removed from the typein the next major version.
    */
    private ?array $channelSupport = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $templateId The templateId property
    */
    private ?string $templateId = null;
    
    /**
     * @var TemplateVariableSchema|null $variables Variables accepted in `templateVariables` when issuing with this template.
    */
    private ?TemplateVariableSchema $variables = null;
    
    /**
     * Instantiates a new WithTemplateGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithTemplateGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithTemplateGetResponse {
        return new WithTemplateGetResponse();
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
     * @return array<WithTemplateGetResponse_channelSupport>|null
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
            'channelSupport' => fn(ParseNode $n) => $o->setChannelSupport($n->getCollectionOfEnumValues(WithTemplateGetResponse_channelSupport::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getObjectValue([TemplateVariableSchema::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the templateId property value. The templateId property
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Gets the variables property value. Variables accepted in `templateVariables` when issuing with this template.
     * @return TemplateVariableSchema|null
    */
    public function getVariables(): ?TemplateVariableSchema {
        return $this->variables;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeCollectionOfEnumValues('channelSupport', $this->getChannelSupport());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeObjectValue('variables', $this->getVariables());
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
     * @param array<WithTemplateGetResponse_channelSupport>|null $value Value to set for the channelSupport property.
    */
    public function setChannelSupport(?array $value): void {
        $this->channelSupport = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the templateId property value. The templateId property
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the variables property value. Variables accepted in `templateVariables` when issuing with this template.
     * @param TemplateVariableSchema|null $value Value to set for the variables property.
    */
    public function setVariables(?TemplateVariableSchema $value): void {
        $this->variables = $value;
    }

}
