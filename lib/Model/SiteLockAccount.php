<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * A SiteLock account
 */
class SiteLockAccount implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SiteLockAccount';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'customer' => 'string',
        'brand' => 'string',
        'username' => 'string',
        'sites' => '\RealtimeRegister\Model\SiteLockSite[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'customer' => null,
        'brand' => null,
        'username' => null,
        'sites' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'createdDate' => false,
        'updatedDate' => false,
        'customer' => false,
        'brand' => false,
        'username' => false,
        'sites' => false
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
        'createdDate',
        'customer',
        'username',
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
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'customer' => 'customer',
        'brand' => 'brand',
        'username' => 'username',
        'sites' => 'sites'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'customer' => 'setCustomer',
        'brand' => 'setBrand',
        'username' => 'setUsername',
        'sites' => 'setSites'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'customer' => 'getCustomer',
        'brand' => 'getBrand',
        'username' => 'getUsername',
        'sites' => 'getSites'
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
     * Pass what to set by name - `new SiteLockAccount(createdDate: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $createdDate The date the account was created
     * @param \DateTimeInterface|null $updatedDate The date the account was last updated
     * @param string|null $customer The customer the account belongs to
     * @param string|null $brand The brand the account belongs to, absent on some older accounts
     * @param string|null $username The username of the account
     * @param \RealtimeRegister\Model\SiteLockSite[]|null $sites The sites of the account
     */
    public function __construct(
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?string $customer = null,
        ?string $brand = null,
        ?string $username = null,
        ?array $sites = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['username'] ??= null;
        $this->container['sites'] ??= null;
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($username !== null) {
            $this->setUsername($username);
        }
        if ($sites !== null) {
            $this->setSites($sites);
        }
    }


    /**
     * The date the account was created
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no createdDate, which only a model built
     *         without it can lack
     */
    public function getCreatedDate(): \DateTimeImmutable
    {
        
        return $this->container['createdDate'] ?? throw new \LogicException(sprintf('this %s holds no createdDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets createdDate.
     *
     * @param \DateTimeInterface $createdDate The date the account was created
     *
     * @return $this
     */
    public function setCreatedDate(\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            throw new InvalidArgumentException('createdDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $createdDate = $createdDate === null ? null : \DateTimeImmutable::createFromInterface($createdDate);
        $this->container['createdDate'] = $createdDate;

        return $this;
    }

    /**
     * The date the account was last updated
     *
     * @return \DateTimeImmutable|null
     */
    public function getUpdatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['updatedDate'];
        
    }

    /**
     * Sets updatedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $updatedDate The date the account was last updated
     *
     * @return $this
     */
    public function setUpdatedDate(?\DateTimeInterface $updatedDate): static
    {
        if ($updatedDate === null) {
            // unset: left out of what is sent
            $this->container['updatedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $updatedDate = $updatedDate === null ? null : \DateTimeImmutable::createFromInterface($updatedDate);
        $this->container['updatedDate'] = $updatedDate;

        return $this;
    }

    /**
     * The customer the account belongs to
     *
     * @return string
     * @throws \LogicException when the model holds no customer, which only a model built
     *         without it can lack
     */
    public function getCustomer(): string
    {
        
        return $this->container['customer'] ?? throw new \LogicException(sprintf('this %s holds no customer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customer.
     *
     * @param string $customer The customer the account belongs to
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of SiteLockAccount, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of SiteLockAccount, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The brand the account belongs to, absent on some older accounts
     *
     * @return string|null
     */
    public function getBrand(): ?string
    {
        
        return $this->container['brand'];
        
    }

    /**
     * Sets brand; null unsets it, and it is not sent.
     *
     * @param string|null $brand The brand the account belongs to, absent on some older accounts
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
        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * The username of the account
     *
     * @return string
     * @throws \LogicException when the model holds no username, which only a model built
     *         without it can lack
     */
    public function getUsername(): string
    {
        
        return $this->container['username'] ?? throw new \LogicException(sprintf('this %s holds no username, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets username.
     *
     * @param string $username The username of the account
     *
     * @return $this
     */
    public function setUsername(string $username): static
    {
        if ($username === null) {
            throw new InvalidArgumentException('username of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['username'] = $username;

        return $this;
    }

    /**
     * The sites of the account
     *
     * @return \RealtimeRegister\Model\SiteLockSite[]|null
     */
    public function getSites(): ?array
    {
        
        return $this->container['sites'];
        
    }

    /**
     * Sets sites; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SiteLockSite[]|null $sites The sites of the account
     *
     * @return $this
     */
    public function setSites(?array $sites): static
    {
        if ($sites === null) {
            // unset: left out of what is sent
            $this->container['sites'] = null;
            return $this;
        }

        $this->container['sites'] = $sites;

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


