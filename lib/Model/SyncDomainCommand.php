<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * The command of a domain sync process.
 */
class SyncDomainCommand implements ModelInterface, JsonSerializable
{
    /** @internal the property whose value names the subtype, read by the deserializer */
    public const DISCRIMINATOR = null;

    /** @internal the model each value of DISCRIMINATOR maps to, read by the deserializer */
    public const DISCRIMINATOR_MAPPING = [];

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static string $openAPIModelName = 'SyncDomainCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'registryName' => 'string',
        'registryAccountLoginName' => 'string',
        'expiryDate' => '\DateTime',
        'registryAccountContactId' => 'string',
        'allowDeleteUnregisteredDomains' => 'bool',
        'registrant' => 'string',
        'privacyProtect' => 'bool',
        'brand' => 'string',
        'redemptionPeriodEndDate' => '\DateTime',
        'pendingDeletePeriodEndDate' => '\DateTime',
        'autoRenew' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'registryName' => null,
        'registryAccountLoginName' => null,
        'expiryDate' => 'date-time',
        'registryAccountContactId' => null,
        'allowDeleteUnregisteredDomains' => null,
        'registrant' => null,
        'privacyProtect' => null,
        'brand' => null,
        'redemptionPeriodEndDate' => 'date-time',
        'pendingDeletePeriodEndDate' => 'date-time',
        'autoRenew' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'registryName' => false,
        'registryAccountLoginName' => false,
        'expiryDate' => false,
        'registryAccountContactId' => false,
        'allowDeleteUnregisteredDomains' => false,
        'registrant' => false,
        'privacyProtect' => false,
        'brand' => false,
        'redemptionPeriodEndDate' => false,
        'pendingDeletePeriodEndDate' => false,
        'autoRenew' => false
    ];

    /**
     * If a nullable field gets set to null, insert it here
     *
     * @var array<string, bool>
     */
    protected array $openAPINullablesSetToNull = [];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPITypes(): array
    {
        return self::$openAPITypes;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return array<string, bool>
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param array<string, bool> $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * The properties the api always sends: required, and not nullable.
     *
     * @var string[]
     */
    protected static array $openAPIRequired = [
    ];

    /**
     * The properties the api always sends, the inherited ones included.
     *
     * @return string[]
     */
    protected static function openAPIRequired(): array
    {
        return self::$openAPIRequired;
    }

    /**
     * The properties the api always sends that this model holds no value for, by wire name:
     * what a read refuses (ObjectSerializer::deserialize).
     *
     * @internal
     *
     * @return string[]
     */
    public function listMissingRequired(): array
    {
        $missing = [];
        foreach (static::openAPIRequired() as $property) {
            if (($this->container[$property] ?? null) === null) {
                $missing[] = static::attributeMap()[$property];
            }
        }
        return $missing;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var array<string, string>
     */
    protected static array $attributeMap = [
        'customer' => 'customer',
        'registryName' => 'registryName',
        'registryAccountLoginName' => 'registryAccountLoginName',
        'expiryDate' => 'expiryDate',
        'registryAccountContactId' => 'registryAccountContactId',
        'allowDeleteUnregisteredDomains' => 'allowDeleteUnregisteredDomains',
        'registrant' => 'registrant',
        'privacyProtect' => 'privacyProtect',
        'brand' => 'brand',
        'redemptionPeriodEndDate' => 'redemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'pendingDeletePeriodEndDate',
        'autoRenew' => 'autoRenew'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'registryName' => 'setRegistryName',
        'registryAccountLoginName' => 'setRegistryAccountLoginName',
        'expiryDate' => 'setExpiryDate',
        'registryAccountContactId' => 'setRegistryAccountContactId',
        'allowDeleteUnregisteredDomains' => 'setAllowDeleteUnregisteredDomains',
        'registrant' => 'setRegistrant',
        'privacyProtect' => 'setPrivacyProtect',
        'brand' => 'setBrand',
        'redemptionPeriodEndDate' => 'setRedemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'setPendingDeletePeriodEndDate',
        'autoRenew' => 'setAutoRenew'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'registryName' => 'getRegistryName',
        'registryAccountLoginName' => 'getRegistryAccountLoginName',
        'expiryDate' => 'getExpiryDate',
        'registryAccountContactId' => 'getRegistryAccountContactId',
        'allowDeleteUnregisteredDomains' => 'getAllowDeleteUnregisteredDomains',
        'registrant' => 'getRegistrant',
        'privacyProtect' => 'getPrivacyProtect',
        'brand' => 'getBrand',
        'redemptionPeriodEndDate' => 'getRedemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'getPendingDeletePeriodEndDate',
        'autoRenew' => 'getAutoRenew'
    ];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function attributeMap(): array
    {
        return self::$attributeMap;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function setters(): array
    {
        return self::$setters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function getters(): array
    {
        return self::$getters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public function getModelName(): string
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var array
     */
    protected array $container = [];

    /**
     * Pass what to set by name - `new SyncDomainCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer
     * @param string|null $registryName
     * @param string|null $registryAccountLoginName
     * @param \DateTimeInterface|null $expiryDate
     * @param string|null $registryAccountContactId
     * @param bool|null $allowDeleteUnregisteredDomains
     * @param string|null $registrant
     * @param bool|null $privacyProtect
     * @param string|null $brand
     * @param \DateTimeInterface|null $redemptionPeriodEndDate
     * @param \DateTimeInterface|null $pendingDeletePeriodEndDate
     * @param bool|null $autoRenew
     */
    public function __construct(
        ?string $customer = null,
        ?string $registryName = null,
        ?string $registryAccountLoginName = null,
        ?\DateTimeInterface $expiryDate = null,
        ?string $registryAccountContactId = null,
        ?bool $allowDeleteUnregisteredDomains = null,
        ?string $registrant = null,
        ?bool $privacyProtect = null,
        ?string $brand = null,
        ?\DateTimeInterface $redemptionPeriodEndDate = null,
        ?\DateTimeInterface $pendingDeletePeriodEndDate = null,
        ?bool $autoRenew = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['registryName'] ??= null;
        $this->container['registryAccountLoginName'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['registryAccountContactId'] ??= null;
        $this->container['allowDeleteUnregisteredDomains'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['privacyProtect'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['redemptionPeriodEndDate'] ??= null;
        $this->container['pendingDeletePeriodEndDate'] ??= null;
        $this->container['autoRenew'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($registryName !== null) {
            $this->setRegistryName($registryName);
        }
        if ($registryAccountLoginName !== null) {
            $this->setRegistryAccountLoginName($registryAccountLoginName);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($registryAccountContactId !== null) {
            $this->setRegistryAccountContactId($registryAccountContactId);
        }
        if ($allowDeleteUnregisteredDomains !== null) {
            $this->setAllowDeleteUnregisteredDomains($allowDeleteUnregisteredDomains);
        }
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($privacyProtect !== null) {
            $this->setPrivacyProtect($privacyProtect);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($redemptionPeriodEndDate !== null) {
            $this->setRedemptionPeriodEndDate($redemptionPeriodEndDate);
        }
        if ($pendingDeletePeriodEndDate !== null) {
            $this->setPendingDeletePeriodEndDate($pendingDeletePeriodEndDate);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
    }


    /**
     * @return string|null
     */
    public function getCustomer(): ?string
    {
        
        return $this->container['customer'];
        
    }

    /**
     * Sets customer; null unsets it, and it is not sent.
     *
     * @param string|null $customer
     *
     * @return $this
     */
    public function setCustomer(?string $customer): static
    {
        if ($customer === null) {
            // unset: left out of what is sent
            $this->container['customer'] = null;
            return $this;
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of SyncDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of SyncDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistryName(): ?string
    {
        
        return $this->container['registryName'];
        
    }

    /**
     * Sets registryName; null unsets it, and it is not sent.
     *
     * @param string|null $registryName
     *
     * @return $this
     */
    public function setRegistryName(?string $registryName): static
    {
        if ($registryName === null) {
            // unset: left out of what is sent
            $this->container['registryName'] = null;
            return $this;
        }
        $this->container['registryName'] = $registryName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistryAccountLoginName(): ?string
    {
        
        return $this->container['registryAccountLoginName'];
        
    }

    /**
     * Sets registryAccountLoginName; null unsets it, and it is not sent.
     *
     * @param string|null $registryAccountLoginName
     *
     * @return $this
     */
    public function setRegistryAccountLoginName(?string $registryAccountLoginName): static
    {
        if ($registryAccountLoginName === null) {
            // unset: left out of what is sent
            $this->container['registryAccountLoginName'] = null;
            return $this;
        }
        $this->container['registryAccountLoginName'] = $registryAccountLoginName;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getExpiryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['expiryDate'];
        
    }

    /**
     * Sets expiryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $expiryDate
     *
     * @return $this
     */
    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            // unset: left out of what is sent
            $this->container['expiryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistryAccountContactId(): ?string
    {
        
        return $this->container['registryAccountContactId'];
        
    }

    /**
     * Sets registryAccountContactId; null unsets it, and it is not sent.
     *
     * @param string|null $registryAccountContactId
     *
     * @return $this
     */
    public function setRegistryAccountContactId(?string $registryAccountContactId): static
    {
        if ($registryAccountContactId === null) {
            // unset: left out of what is sent
            $this->container['registryAccountContactId'] = null;
            return $this;
        }
        $this->container['registryAccountContactId'] = $registryAccountContactId;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getAllowDeleteUnregisteredDomains(): ?bool
    {
        
        return $this->container['allowDeleteUnregisteredDomains'];
        
    }

    /**
     * Sets allowDeleteUnregisteredDomains; null unsets it, and it is not sent.
     *
     * @param bool|null $allowDeleteUnregisteredDomains
     *
     * @return $this
     */
    public function setAllowDeleteUnregisteredDomains(?bool $allowDeleteUnregisteredDomains): static
    {
        if ($allowDeleteUnregisteredDomains === null) {
            // unset: left out of what is sent
            $this->container['allowDeleteUnregisteredDomains'] = null;
            return $this;
        }
        $this->container['allowDeleteUnregisteredDomains'] = $allowDeleteUnregisteredDomains;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistrant(): ?string
    {
        
        return $this->container['registrant'];
        
    }

    /**
     * Sets registrant; null unsets it, and it is not sent.
     *
     * @param string|null $registrant
     *
     * @return $this
     */
    public function setRegistrant(?string $registrant): static
    {
        if ($registrant === null) {
            // unset: left out of what is sent
            $this->container['registrant'] = null;
            return $this;
        }
        if ((mb_strlen($registrant) > 40)) {
            throw new InvalidArgumentException('invalid length for $registrant of SyncDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($registrant) < 3)) {
            throw new InvalidArgumentException('invalid length for $registrant of SyncDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getPrivacyProtect(): ?bool
    {
        
        return $this->container['privacyProtect'];
        
    }

    /**
     * Sets privacyProtect; null unsets it, and it is not sent.
     *
     * @param bool|null $privacyProtect
     *
     * @return $this
     */
    public function setPrivacyProtect(?bool $privacyProtect): static
    {
        if ($privacyProtect === null) {
            // unset: left out of what is sent
            $this->container['privacyProtect'] = null;
            return $this;
        }
        $this->container['privacyProtect'] = $privacyProtect;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBrand(): ?string
    {
        
        return $this->container['brand'];
        
    }

    /**
     * Sets brand; null unsets it, and it is not sent.
     *
     * @param string|null $brand
     *
     * @return $this
     */
    public function setBrand(?string $brand): static
    {
        if ($brand === null) {
            // unset: left out of what is sent
            $this->container['brand'] = null;
            return $this;
        }
        if ((mb_strlen($brand) > 40)) {
            throw new InvalidArgumentException('invalid length for $brand of SyncDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($brand) < 3)) {
            throw new InvalidArgumentException('invalid length for $brand of SyncDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getRedemptionPeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['redemptionPeriodEndDate'];
        
    }

    /**
     * Sets redemptionPeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $redemptionPeriodEndDate
     *
     * @return $this
     */
    public function setRedemptionPeriodEndDate(?\DateTimeInterface $redemptionPeriodEndDate): static
    {
        if ($redemptionPeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['redemptionPeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $redemptionPeriodEndDate = $redemptionPeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($redemptionPeriodEndDate);
        $this->container['redemptionPeriodEndDate'] = $redemptionPeriodEndDate;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getPendingDeletePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['pendingDeletePeriodEndDate'];
        
    }

    /**
     * Sets pendingDeletePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $pendingDeletePeriodEndDate
     *
     * @return $this
     */
    public function setPendingDeletePeriodEndDate(?\DateTimeInterface $pendingDeletePeriodEndDate): static
    {
        if ($pendingDeletePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['pendingDeletePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $pendingDeletePeriodEndDate = $pendingDeletePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($pendingDeletePeriodEndDate);
        $this->container['pendingDeletePeriodEndDate'] = $pendingDeletePeriodEndDate;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getAutoRenew(): ?bool
    {
        
        return $this->container['autoRenew'];
        
    }

    /**
     * Sets autoRenew; null unsets it, and it is not sent.
     *
     * @param bool|null $autoRenew
     *
     * @return $this
     */
    public function setAutoRenew(?bool $autoRenew): static
    {
        if ($autoRenew === null) {
            // unset: left out of what is sent
            $this->container['autoRenew'] = null;
            return $this;
        }
        $this->container['autoRenew'] = $autoRenew;

        return $this;
    }
    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[ReturnTypeWillChange]
    public function jsonSerialize(): mixed
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString(): string
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }
}


