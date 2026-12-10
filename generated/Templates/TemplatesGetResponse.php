<?php

namespace KOtp\Sdk\Generated\Templates;

use KOtp\Sdk\Generated\Models\TemplateSummary;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * All templates available to the authenticated app.
*/
class TemplatesGetResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultTemplateId Template used when `POST /v1/issue` omits `templateId`.
    */
    private ?string $defaultTemplateId = null;
    
    /**
     * @var string|null $note Human-readable policy note.
    */
    private ?string $note = null;
    
    /**
     * @var array<TemplateSummary>|null $templates The templates property
    */
    private ?array $templates = null;
    
    /**
     * Instantiates a new TemplatesGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TemplatesGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TemplatesGetResponse {
        return new TemplatesGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultTemplateId property value. Template used when `POST /v1/issue` omits `templateId`.
     * @return string|null
    */
    public function getDefaultTemplateId(): ?string {
        return $this->defaultTemplateId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultTemplateId' => fn(ParseNode $n) => $o->setDefaultTemplateId($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'templates' => fn(ParseNode $n) => $o->setTemplates($n->getCollectionOfObjectValues([TemplateSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the note property value. Human-readable policy note.
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the templates property value. The templates property
     * @return array<TemplateSummary>|null
    */
    public function getTemplates(): ?array {
        return $this->templates;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultTemplateId', $this->getDefaultTemplateId());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeCollectionOfObjectValues('templates', $this->getTemplates());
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
     * Sets the defaultTemplateId property value. Template used when `POST /v1/issue` omits `templateId`.
     * @param string|null $value Value to set for the defaultTemplateId property.
    */
    public function setDefaultTemplateId(?string $value): void {
        $this->defaultTemplateId = $value;
    }

    /**
     * Sets the note property value. Human-readable policy note.
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the templates property value. The templates property
     * @param array<TemplateSummary>|null $value Value to set for the templates property.
    */
    public function setTemplates(?array $value): void {
        $this->templates = $value;
    }

}
