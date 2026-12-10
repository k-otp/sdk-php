<?php

namespace KOtp\Sdk\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * JSON-schema-like variable definition. `code` is always filled in by the server and must not be sent in `templateVariables`.
*/
class TemplateVariableSchema implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $additionalProperties The additionalProperties property
    */
    private ?bool $additionalProperties = null;
    
    /**
     * @var RecordstringTemplateVariableProperty|null $properties The properties property
    */
    private ?RecordstringTemplateVariableProperty $properties = null;
    
    /**
     * @var array<string>|null $required Variable names that must be supplied.
    */
    private ?array $required = null;
    
    /**
     * Instantiates a new TemplateVariableSchema and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TemplateVariableSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TemplateVariableSchema {
        return new TemplateVariableSchema();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the additionalProperties property value. The additionalProperties property
     * @return bool|null
    */
    public function getAdditionalProperties(): ?bool {
        return $this->additionalProperties;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'additionalProperties' => fn(ParseNode $n) => $o->setAdditionalProperties($n->getBooleanValue()),
            'properties' => fn(ParseNode $n) => $o->setProperties($n->getObjectValue([RecordstringTemplateVariableProperty::class, 'createFromDiscriminatorValue'])),
            'required' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRequired($val);
            },
        ];
    }

    /**
     * Gets the properties property value. The properties property
     * @return RecordstringTemplateVariableProperty|null
    */
    public function getProperties(): ?RecordstringTemplateVariableProperty {
        return $this->properties;
    }

    /**
     * Gets the required property value. Variable names that must be supplied.
     * @return array<string>|null
    */
    public function getRequired(): ?array {
        return $this->required;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('additionalProperties', $this->getAdditionalProperties());
        $writer->writeObjectValue('properties', $this->getProperties());
        $writer->writeCollectionOfPrimitiveValues('required', $this->getRequired());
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
     * Sets the additionalProperties property value. The additionalProperties property
     * @param bool|null $value Value to set for the additionalProperties property.
    */
    public function setAdditionalProperties(?bool $value): void {
        $this->additionalProperties = $value;
    }

    /**
     * Sets the properties property value. The properties property
     * @param RecordstringTemplateVariableProperty|null $value Value to set for the properties property.
    */
    public function setProperties(?RecordstringTemplateVariableProperty $value): void {
        $this->properties = $value;
    }

    /**
     * Sets the required property value. Variable names that must be supplied.
     * @param array<string>|null $value Value to set for the required property.
    */
    public function setRequired(?array $value): void {
        $this->required = $value;
    }

}
