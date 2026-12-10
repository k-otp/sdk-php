<?php

namespace KOtp\Sdk\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Audit-safe wallet mutation projection for the authenticated tenant.
*/
class OtpCreditLedgerItem implements Parsable 
{
    /**
     * @var int|null $amountDelta Signed wallet delta: debit, clawback, promo_expire and promo_revoke arenegative; credit, refund and promo_credit are positive.
    */
    private ?int $amountDelta = null;
    
    /**
     * @var string|null $appId Attribution app. Always the calling app for `debit`/`refund`; present onorganization-wallet `credit`/`clawback`/`promo_credit` entries only whenthe purchase or grant was attributed to an app.
    */
    private ?string $appId = null;
    
    /**
     * @var int|null $balanceAfter Wallet balance after the entry (the organization wallet when shared). Maybe negative when the quota policy permits overdraft. Entries of other appsof the organization are not listed, so consecutive `balanceAfter` valuescan differ by more than `amountDelta`.
    */
    private ?int $balanceAfter = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency Credit unit, currently `CREDIT`.
    */
    private ?string $currency = null;
    
    /**
     * @var OtpCreditLedgerEntryType|null $entryType Wallet ledger entry type: `credit` (purchased top-up), `debit` (issuecharge), `refund` (issue charge returned), `clawback` (purchased creditsremoved, e.g. after a credit-pack refund), `promo_credit` (free promotionalcredits granted, with `expiresAt`), `promo_expire` (unused promotionalcredits expired) or `promo_revoke` (unused promotional credits taken back).New types may be added; treat unknown values as other adjustments.
    */
    private ?OtpCreditLedgerEntryType $entryType = null;
    
    /**
     * @var DateTime|null $expiresAt `promo_credit` only: when the unused part of these promotional credits expires.
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $issueId Related issue for `debit`/`refund` entries; absent for `credit` top-ups and `clawback`.
    */
    private ?string $issueId = null;
    
    /**
     * @var string|null $ledgerId The ledgerId property
    */
    private ?string $ledgerId = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OtpCreditLedgerItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OtpCreditLedgerItem {
        return new OtpCreditLedgerItem();
    }

    /**
     * Gets the amountDelta property value. Signed wallet delta: debit, clawback, promo_expire and promo_revoke arenegative; credit, refund and promo_credit are positive.
     * @return int|null
    */
    public function getAmountDelta(): ?int {
        return $this->amountDelta;
    }

    /**
     * Gets the appId property value. Attribution app. Always the calling app for `debit`/`refund`; present onorganization-wallet `credit`/`clawback`/`promo_credit` entries only whenthe purchase or grant was attributed to an app.
     * @return string|null
    */
    public function getAppId(): ?string {
        return $this->appId;
    }

    /**
     * Gets the balanceAfter property value. Wallet balance after the entry (the organization wallet when shared). Maybe negative when the quota policy permits overdraft. Entries of other appsof the organization are not listed, so consecutive `balanceAfter` valuescan differ by more than `amountDelta`.
     * @return int|null
    */
    public function getBalanceAfter(): ?int {
        return $this->balanceAfter;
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
     * Gets the entryType property value. Wallet ledger entry type: `credit` (purchased top-up), `debit` (issuecharge), `refund` (issue charge returned), `clawback` (purchased creditsremoved, e.g. after a credit-pack refund), `promo_credit` (free promotionalcredits granted, with `expiresAt`), `promo_expire` (unused promotionalcredits expired) or `promo_revoke` (unused promotional credits taken back).New types may be added; treat unknown values as other adjustments.
     * @return OtpCreditLedgerEntryType|null
    */
    public function getEntryType(): ?OtpCreditLedgerEntryType {
        return $this->entryType;
    }

    /**
     * Gets the expiresAt property value. `promo_credit` only: when the unused part of these promotional credits expires.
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
            'amountDelta' => fn(ParseNode $n) => $o->setAmountDelta($n->getIntegerValue()),
            'appId' => fn(ParseNode $n) => $o->setAppId($n->getStringValue()),
            'balanceAfter' => fn(ParseNode $n) => $o->setBalanceAfter($n->getIntegerValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'entryType' => fn(ParseNode $n) => $o->setEntryType($n->getEnumValue(OtpCreditLedgerEntryType::class)),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'issueId' => fn(ParseNode $n) => $o->setIssueId($n->getStringValue()),
            'ledgerId' => fn(ParseNode $n) => $o->setLedgerId($n->getStringValue()),
        ];
    }

    /**
     * Gets the issueId property value. Related issue for `debit`/`refund` entries; absent for `credit` top-ups and `clawback`.
     * @return string|null
    */
    public function getIssueId(): ?string {
        return $this->issueId;
    }

    /**
     * Gets the ledgerId property value. The ledgerId property
     * @return string|null
    */
    public function getLedgerId(): ?string {
        return $this->ledgerId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amountDelta', $this->getAmountDelta());
        $writer->writeStringValue('appId', $this->getAppId());
        $writer->writeIntegerValue('balanceAfter', $this->getBalanceAfter());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeEnumValue('entryType', $this->getEntryType());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('issueId', $this->getIssueId());
        $writer->writeStringValue('ledgerId', $this->getLedgerId());
    }

    /**
     * Sets the amountDelta property value. Signed wallet delta: debit, clawback, promo_expire and promo_revoke arenegative; credit, refund and promo_credit are positive.
     * @param int|null $value Value to set for the amountDelta property.
    */
    public function setAmountDelta(?int $value): void {
        $this->amountDelta = $value;
    }

    /**
     * Sets the appId property value. Attribution app. Always the calling app for `debit`/`refund`; present onorganization-wallet `credit`/`clawback`/`promo_credit` entries only whenthe purchase or grant was attributed to an app.
     * @param string|null $value Value to set for the appId property.
    */
    public function setAppId(?string $value): void {
        $this->appId = $value;
    }

    /**
     * Sets the balanceAfter property value. Wallet balance after the entry (the organization wallet when shared). Maybe negative when the quota policy permits overdraft. Entries of other appsof the organization are not listed, so consecutive `balanceAfter` valuescan differ by more than `amountDelta`.
     * @param int|null $value Value to set for the balanceAfter property.
    */
    public function setBalanceAfter(?int $value): void {
        $this->balanceAfter = $value;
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
     * Sets the entryType property value. Wallet ledger entry type: `credit` (purchased top-up), `debit` (issuecharge), `refund` (issue charge returned), `clawback` (purchased creditsremoved, e.g. after a credit-pack refund), `promo_credit` (free promotionalcredits granted, with `expiresAt`), `promo_expire` (unused promotionalcredits expired) or `promo_revoke` (unused promotional credits taken back).New types may be added; treat unknown values as other adjustments.
     * @param OtpCreditLedgerEntryType|null $value Value to set for the entryType property.
    */
    public function setEntryType(?OtpCreditLedgerEntryType $value): void {
        $this->entryType = $value;
    }

    /**
     * Sets the expiresAt property value. `promo_credit` only: when the unused part of these promotional credits expires.
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the issueId property value. Related issue for `debit`/`refund` entries; absent for `credit` top-ups and `clawback`.
     * @param string|null $value Value to set for the issueId property.
    */
    public function setIssueId(?string $value): void {
        $this->issueId = $value;
    }

    /**
     * Sets the ledgerId property value. The ledgerId property
     * @param string|null $value Value to set for the ledgerId property.
    */
    public function setLedgerId(?string $value): void {
        $this->ledgerId = $value;
    }

}
