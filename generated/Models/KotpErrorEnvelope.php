<?php

namespace KOtp\Sdk\Generated\Models;

use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Generation-only common K-OTP error view. Branch-specific const/data validation remains in the raw contract; this projection deliberately relaxes that discrimination.
*/
class KotpErrorEnvelope extends ApiException implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $defined The defined property
    */
    private ?bool $defined = null;
    
    /**
     * @var string|null $escapedCode The code property
    */
    private ?string $escapedCode = null;
    
    /**
     * @var string|null $escapedMessage The message property
    */
    private ?string $escapedMessage = null;
    
    /**
     * @var float|null $status The status property
    */
    private ?float $status = null;
    
    /**
     * Instantiates a new KotpErrorEnvelope and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KotpErrorEnvelope
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KotpErrorEnvelope {
        return new KotpErrorEnvelope();
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function escapedGetCode(): ?string {
        return $this->escapedCode;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function escapedGetMessage(): ?string {
        return $this->escapedMessage;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defined property value. The defined property
     * @return bool|null
    */
    public function getDefined(): ?bool {
        return $this->defined;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defined' => fn(ParseNode $n) => $o->setDefined($n->getBooleanValue()),
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getFloatValue()),
        ];
    }

    /**
     * The primary error message.
     * @return string
    */
    public function getPrimaryErrorMessage(): string {
        return parent::getMessage();
    }

    /**
     * Gets the status property value. The status property
     * @return float|null
    */
    public function getStatus(): ?float {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('defined', $this->getDefined());
        $writer->writeStringValue('code', $this->escapedGetCode());
        $writer->writeStringValue('message', $this->escapedGetMessage());
        $writer->writeFloatValue('status', $this->getStatus());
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
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->escapedCode = $value;
    }

    /**
     * Sets the defined property value. The defined property
     * @param bool|null $value Value to set for the defined property.
    */
    public function setDefined(?bool $value): void {
        $this->defined = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->escapedMessage = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param float|null $value Value to set for the status property.
    */
    public function setStatus(?float $value): void {
        $this->status = $value;
    }

}
