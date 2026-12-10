<?php

namespace KOtp\Sdk\Generated\Verify;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Request body for `POST /v1/verify`.
*/
class VerifyPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $code The 6-digit numeric code the end user received.
    */
    private ?string $code = null;
    
    /**
     * @var string|null $issueId `issueId` returned by `POST /v1/issue`.
    */
    private ?string $issueId = null;
    
    /**
     * Instantiates a new VerifyPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VerifyPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VerifyPostRequestBody {
        return new VerifyPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the code property value. The 6-digit numeric code the end user received.
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'issueId' => fn(ParseNode $n) => $o->setIssueId($n->getStringValue()),
        ];
    }

    /**
     * Gets the issueId property value. `issueId` returned by `POST /v1/issue`.
     * @return string|null
    */
    public function getIssueId(): ?string {
        return $this->issueId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeStringValue('issueId', $this->getIssueId());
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
     * Sets the code property value. The 6-digit numeric code the end user received.
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the issueId property value. `issueId` returned by `POST /v1/issue`.
     * @param string|null $value Value to set for the issueId property.
    */
    public function setIssueId(?string $value): void {
        $this->issueId = $value;
    }

}
