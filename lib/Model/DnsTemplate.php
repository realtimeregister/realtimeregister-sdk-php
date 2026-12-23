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
 * A DNS template
 */
class DnsTemplate implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DnsTemplate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'name' => 'string',
        'customer' => 'string',
        'hostMaster' => 'string',
        'refresh' => 'int',
        'retry' => 'int',
        'expire' => 'int',
        'ttl' => 'int',
        'defaultRecords' => '\RealtimeRegister\Model\DnsRecord[]',
        'records' => '\RealtimeRegister\Model\DnsRecord[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'name' => null,
        'customer' => null,
        'hostMaster' => null,
        'refresh' => 'int32',
        'retry' => 'int32',
        'expire' => 'int32',
        'ttl' => 'int32',
        'defaultRecords' => null,
        'records' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'createdDate' => false,
        'updatedDate' => false,
        'name' => false,
        'customer' => false,
        'hostMaster' => false,
        'refresh' => false,
        'retry' => false,
        'expire' => false,
        'ttl' => false,
        'defaultRecords' => false,
        'records' => false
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
        'name',
        'customer',
        'hostMaster',
        'refresh',
        'retry',
        'expire',
        'ttl',
        'defaultRecords',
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
        'name' => 'name',
        'customer' => 'customer',
        'hostMaster' => 'hostMaster',
        'refresh' => 'refresh',
        'retry' => 'retry',
        'expire' => 'expire',
        'ttl' => 'ttl',
        'defaultRecords' => 'defaultRecords',
        'records' => 'records'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'name' => 'setName',
        'customer' => 'setCustomer',
        'hostMaster' => 'setHostMaster',
        'refresh' => 'setRefresh',
        'retry' => 'setRetry',
        'expire' => 'setExpire',
        'ttl' => 'setTtl',
        'defaultRecords' => 'setDefaultRecords',
        'records' => 'setRecords'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'name' => 'getName',
        'customer' => 'getCustomer',
        'hostMaster' => 'getHostMaster',
        'refresh' => 'getRefresh',
        'retry' => 'getRetry',
        'expire' => 'getExpire',
        'ttl' => 'getTtl',
        'defaultRecords' => 'getDefaultRecords',
        'records' => 'getRecords'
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
     * Pass what to set by name - `new DnsTemplate(createdDate: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $createdDate The date the template was created
     * @param \DateTimeInterface|null $updatedDate The date the template was last updated
     * @param string|null $name Name of the template
     * @param string|null $customer The customer handle
     * @param string|null $hostMaster The email address of the hostmaster
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds
     * @param int|null $ttl The duration that the record may be cached, in seconds
     * @param \RealtimeRegister\Model\DnsRecord[]|null $defaultRecords Default DNS records
     * @param \RealtimeRegister\Model\DnsRecord[]|null $records DNS records
     */
    public function __construct(
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?string $name = null,
        ?string $customer = null,
        ?string $hostMaster = null,
        ?int $refresh = null,
        ?int $retry = null,
        ?int $expire = null,
        ?int $ttl = null,
        ?array $defaultRecords = null,
        ?array $records = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['name'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['hostMaster'] ??= null;
        $this->container['refresh'] ??= null;
        $this->container['retry'] ??= null;
        $this->container['expire'] ??= null;
        $this->container['ttl'] ??= null;
        $this->container['defaultRecords'] ??= null;
        $this->container['records'] ??= null;
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($hostMaster !== null) {
            $this->setHostMaster($hostMaster);
        }
        if ($refresh !== null) {
            $this->setRefresh($refresh);
        }
        if ($retry !== null) {
            $this->setRetry($retry);
        }
        if ($expire !== null) {
            $this->setExpire($expire);
        }
        if ($ttl !== null) {
            $this->setTtl($ttl);
        }
        if ($defaultRecords !== null) {
            $this->setDefaultRecords($defaultRecords);
        }
        if ($records !== null) {
            $this->setRecords($records);
        }
    }


    /**
     * The date the template was created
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
     * @param \DateTimeInterface $createdDate The date the template was created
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
     * The date the template was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the template was last updated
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
     * Name of the template
     *
     * @return string
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): string
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param string $name Name of the template
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The customer handle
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
     * @param string $customer The customer handle
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of DnsTemplate, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of DnsTemplate, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The email address of the hostmaster
     *
     * @return string
     * @throws \LogicException when the model holds no hostMaster, which only a model built
     *         without it can lack
     */
    public function getHostMaster(): string
    {
        
        return $this->container['hostMaster'] ?? throw new \LogicException(sprintf('this %s holds no hostMaster, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets hostMaster.
     *
     * @param string $hostMaster The email address of the hostmaster
     *
     * @return $this
     */
    public function setHostMaster(string $hostMaster): static
    {
        if ($hostMaster === null) {
            throw new InvalidArgumentException('hostMaster of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['hostMaster'] = $hostMaster;

        return $this;
    }

    /**
     * The time when the slave will try to refresh the zone from the master, in seconds
     *
     * @return int
     * @throws \LogicException when the model holds no refresh, which only a model built
     *         without it can lack
     */
    public function getRefresh(): int
    {
        
        return $this->container['refresh'] ?? throw new \LogicException(sprintf('this %s holds no refresh, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets refresh.
     *
     * @param int $refresh The time when the slave will try to refresh the zone from the master, in seconds
     *
     * @return $this
     */
    public function setRefresh(int $refresh): static
    {
        if ($refresh === null) {
            throw new InvalidArgumentException('refresh of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['refresh'] = $refresh;

        return $this;
    }

    /**
     * The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
     *
     * @return int
     * @throws \LogicException when the model holds no retry, which only a model built
     *         without it can lack
     */
    public function getRetry(): int
    {
        
        return $this->container['retry'] ?? throw new \LogicException(sprintf('this %s holds no retry, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets retry.
     *
     * @param int $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
     *
     * @return $this
     */
    public function setRetry(int $retry): static
    {
        if ($retry === null) {
            throw new InvalidArgumentException('retry of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['retry'] = $retry;

        return $this;
    }

    /**
     * Indicates when the zone data is no longer authoritative, in seconds
     *
     * @return int
     * @throws \LogicException when the model holds no expire, which only a model built
     *         without it can lack
     */
    public function getExpire(): int
    {
        
        return $this->container['expire'] ?? throw new \LogicException(sprintf('this %s holds no expire, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets expire.
     *
     * @param int $expire Indicates when the zone data is no longer authoritative, in seconds
     *
     * @return $this
     */
    public function setExpire(int $expire): static
    {
        if ($expire === null) {
            throw new InvalidArgumentException('expire of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['expire'] = $expire;

        return $this;
    }

    /**
     * The duration that the record may be cached, in seconds
     *
     * @return int
     * @throws \LogicException when the model holds no ttl, which only a model built
     *         without it can lack
     */
    public function getTtl(): int
    {
        
        return $this->container['ttl'] ?? throw new \LogicException(sprintf('this %s holds no ttl, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets ttl.
     *
     * @param int $ttl The duration that the record may be cached, in seconds
     *
     * @return $this
     */
    public function setTtl(int $ttl): static
    {
        if ($ttl === null) {
            throw new InvalidArgumentException('ttl of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['ttl'] = $ttl;

        return $this;
    }

    /**
     * Default DNS records
     *
     * @return \RealtimeRegister\Model\DnsRecord[]
     * @throws \LogicException when the model holds no defaultRecords, which only a model built
     *         without it can lack
     */
    public function getDefaultRecords(): array
    {
        
        return $this->container['defaultRecords'] ?? throw new \LogicException(sprintf('this %s holds no defaultRecords, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets defaultRecords.
     *
     * @param \RealtimeRegister\Model\DnsRecord[] $defaultRecords Default DNS records
     *
     * @return $this
     */
    public function setDefaultRecords(array $defaultRecords): static
    {
        if ($defaultRecords === null) {
            throw new InvalidArgumentException('defaultRecords of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['defaultRecords'] = $defaultRecords;

        return $this;
    }

    /**
     * DNS records
     *
     * @return \RealtimeRegister\Model\DnsRecord[]|null
     */
    public function getRecords(): ?array
    {
        
        return $this->container['records'];
        
    }

    /**
     * Sets records; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsRecord[]|null $records DNS records
     *
     * @return $this
     */
    public function setRecords(?array $records): static
    {
        if ($records === null) {
            // unset: left out of what is sent
            $this->container['records'] = null;
            return $this;
        }
        $this->container['records'] = $records;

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


