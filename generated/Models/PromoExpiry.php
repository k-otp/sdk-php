<?php

namespace KOtp\Sdk\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * The earliest-expiring promotional credits of a wallet.
*/
class PromoExpiry implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount How many credits expire then (at most `promoBalance`).
    */
    private ?int $amount = null;
    
    /**
     * @var DateTime|null $at When these credits expire (RFC 3339).
    */
    private ?DateTime $at = null;
    
    /**
     * Instantiates a new PromoExpiry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoExpiry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoExpiry {
        return new PromoExpiry();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. How many credits expire then (at most `promoBalance`).
     * @return int|null
    */
    public function getAmount(): ?int {
        return $this->amount;
    }

    /**
     * Gets the at property value. When these credits expire (RFC 3339).
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getIntegerValue()),
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount', $this->getAmount());
        $writer->writeDateTimeValue('at', $this->getAt());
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
     * Sets the amount property value. How many credits expire then (at most `promoBalance`).
     * @param int|null $value Value to set for the amount property.
    */
    public function setAmount(?int $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the at property value. When these credits expire (RFC 3339).
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

}
