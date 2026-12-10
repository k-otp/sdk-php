<?php

namespace KOtp\Sdk\Generated\Balance;

use KOtp\Sdk\Generated\Models\PromoExpiry;
use KOtp\Sdk\Generated\Models\WalletScope;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Credit wallet balance visible to the authenticated app. For an app of anorganization this is the organization wallet shared by all of its apps.
*/
class BalanceGetResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $appId The calling app.
    */
    private ?string $appId = null;
    
    /**
     * @var float|null $balance Current total balance as a credit quantity (not money): purchased pluspromotional credits.
    */
    private ?float $balance = null;
    
    /**
     * @var string|null $currency Unit of `balance`; currently always `CREDIT`.
    */
    private ?string $currency = null;
    
    /**
     * @var BalanceGetResponse_mode|null $mode Mode of the API key that made the request. A `test` key gets a fixedsimulated balance (`walletScope: 'test'`, `walletId: 'test:<appId>'`) thatnever changes; the real wallet is never read.
    */
    private ?BalanceGetResponse_mode $mode = null;
    
    /**
     * @var string|null $organizationId Owning organization, present when `walletScope` is `organization`.
    */
    private ?string $organizationId = null;
    
    /**
     * @var int|null $promoBalance Unused, unexpired promotional (free) credits included in `balance`.Purchased credits are roughly `balance - promoBalance`. Computed from thepromotional lot summary, which can lag recent sends by about 10 minutes;never more than `balance`.
    */
    private ?int $promoBalance = null;
    
    /**
     * @var PromoExpiry|null $promoNextExpiry The promotional credits that expire first, or `null` when there are none.
    */
    private ?PromoExpiry $promoNextExpiry = null;
    
    /**
     * @var string|null $updatedAt When the wallet last changed (RFC 3339).
    */
    private ?string $updatedAt = null;
    
    /**
     * @var string|null $walletId `org:<organizationId>` for the organization wallet; `test:<appId>` for thesimulated wallet of a test-mode key. (`app:<appId>` ids of the formerper-app wallet are no longer returned.)
    */
    private ?string $walletId = null;
    
    /**
     * @var WalletScope|null $walletScope `organization` when the balance is shared by every app of the organization;`test` for the simulated wallet of a test-mode key. `app` is deprecated andno longer returned.
    */
    private ?WalletScope $walletScope = null;
    
    /**
     * Instantiates a new BalanceGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BalanceGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BalanceGetResponse {
        return new BalanceGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appId property value. The calling app.
     * @return string|null
    */
    public function getAppId(): ?string {
        return $this->appId;
    }

    /**
     * Gets the balance property value. Current total balance as a credit quantity (not money): purchased pluspromotional credits.
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * Gets the currency property value. Unit of `balance`; currently always `CREDIT`.
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appId' => fn(ParseNode $n) => $o->setAppId($n->getStringValue()),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(BalanceGetResponse_mode::class)),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'promoBalance' => fn(ParseNode $n) => $o->setPromoBalance($n->getIntegerValue()),
            'promoNextExpiry' => fn(ParseNode $n) => $o->setPromoNextExpiry($n->getObjectValue([PromoExpiry::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'walletId' => fn(ParseNode $n) => $o->setWalletId($n->getStringValue()),
            'walletScope' => fn(ParseNode $n) => $o->setWalletScope($n->getEnumValue(WalletScope::class)),
        ];
    }

    /**
     * Gets the mode property value. Mode of the API key that made the request. A `test` key gets a fixedsimulated balance (`walletScope: 'test'`, `walletId: 'test:<appId>'`) thatnever changes; the real wallet is never read.
     * @return BalanceGetResponse_mode|null
    */
    public function getMode(): ?BalanceGetResponse_mode {
        return $this->mode;
    }

    /**
     * Gets the organizationId property value. Owning organization, present when `walletScope` is `organization`.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the promoBalance property value. Unused, unexpired promotional (free) credits included in `balance`.Purchased credits are roughly `balance - promoBalance`. Computed from thepromotional lot summary, which can lag recent sends by about 10 minutes;never more than `balance`.
     * @return int|null
    */
    public function getPromoBalance(): ?int {
        return $this->promoBalance;
    }

    /**
     * Gets the promoNextExpiry property value. The promotional credits that expire first, or `null` when there are none.
     * @return PromoExpiry|null
    */
    public function getPromoNextExpiry(): ?PromoExpiry {
        return $this->promoNextExpiry;
    }

    /**
     * Gets the updatedAt property value. When the wallet last changed (RFC 3339).
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the walletId property value. `org:<organizationId>` for the organization wallet; `test:<appId>` for thesimulated wallet of a test-mode key. (`app:<appId>` ids of the formerper-app wallet are no longer returned.)
     * @return string|null
    */
    public function getWalletId(): ?string {
        return $this->walletId;
    }

    /**
     * Gets the walletScope property value. `organization` when the balance is shared by every app of the organization;`test` for the simulated wallet of a test-mode key. `app` is deprecated andno longer returned.
     * @return WalletScope|null
    */
    public function getWalletScope(): ?WalletScope {
        return $this->walletScope;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('appId', $this->getAppId());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeIntegerValue('promoBalance', $this->getPromoBalance());
        $writer->writeObjectValue('promoNextExpiry', $this->getPromoNextExpiry());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('walletId', $this->getWalletId());
        $writer->writeEnumValue('walletScope', $this->getWalletScope());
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
     * Sets the appId property value. The calling app.
     * @param string|null $value Value to set for the appId property.
    */
    public function setAppId(?string $value): void {
        $this->appId = $value;
    }

    /**
     * Sets the balance property value. Current total balance as a credit quantity (not money): purchased pluspromotional credits.
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the currency property value. Unit of `balance`; currently always `CREDIT`.
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the mode property value. Mode of the API key that made the request. A `test` key gets a fixedsimulated balance (`walletScope: 'test'`, `walletId: 'test:<appId>'`) thatnever changes; the real wallet is never read.
     * @param BalanceGetResponse_mode|null $value Value to set for the mode property.
    */
    public function setMode(?BalanceGetResponse_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the organizationId property value. Owning organization, present when `walletScope` is `organization`.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the promoBalance property value. Unused, unexpired promotional (free) credits included in `balance`.Purchased credits are roughly `balance - promoBalance`. Computed from thepromotional lot summary, which can lag recent sends by about 10 minutes;never more than `balance`.
     * @param int|null $value Value to set for the promoBalance property.
    */
    public function setPromoBalance(?int $value): void {
        $this->promoBalance = $value;
    }

    /**
     * Sets the promoNextExpiry property value. The promotional credits that expire first, or `null` when there are none.
     * @param PromoExpiry|null $value Value to set for the promoNextExpiry property.
    */
    public function setPromoNextExpiry(?PromoExpiry $value): void {
        $this->promoNextExpiry = $value;
    }

    /**
     * Sets the updatedAt property value. When the wallet last changed (RFC 3339).
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the walletId property value. `org:<organizationId>` for the organization wallet; `test:<appId>` for thesimulated wallet of a test-mode key. (`app:<appId>` ids of the formerper-app wallet are no longer returned.)
     * @param string|null $value Value to set for the walletId property.
    */
    public function setWalletId(?string $value): void {
        $this->walletId = $value;
    }

    /**
     * Sets the walletScope property value. `organization` when the balance is shared by every app of the organization;`test` for the simulated wallet of a test-mode key. `app` is deprecated andno longer returned.
     * @param WalletScope|null $value Value to set for the walletScope property.
    */
    public function setWalletScope(?WalletScope $value): void {
        $this->walletScope = $value;
    }

}
