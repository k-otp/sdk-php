<?php

namespace KOtp\Sdk\Generated\CreditLedger;

use KOtp\Sdk\Generated\Models\OtpCreditLedgerItem;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * One page of `GET /v1/credit-ledger`, newest first.
*/
class CreditLedgerGetResponse implements Parsable 
{
    /**
     * @var array<OtpCreditLedgerItem>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var string|null $nextCursor Cursor for the next page; absent on the last page.
    */
    private ?string $nextCursor = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreditLedgerGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreditLedgerGetResponse {
        return new CreditLedgerGetResponse();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([OtpCreditLedgerItem::class, 'createFromDiscriminatorValue'])),
            'nextCursor' => fn(ParseNode $n) => $o->setNextCursor($n->getStringValue()),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<OtpCreditLedgerItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the nextCursor property value. Cursor for the next page; absent on the last page.
     * @return string|null
    */
    public function getNextCursor(): ?string {
        return $this->nextCursor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeStringValue('nextCursor', $this->getNextCursor());
    }

    /**
     * Sets the items property value. The items property
     * @param array<OtpCreditLedgerItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the nextCursor property value. Cursor for the next page; absent on the last page.
     * @param string|null $value Value to set for the nextCursor property.
    */
    public function setNextCursor(?string $value): void {
        $this->nextCursor = $value;
    }

}
