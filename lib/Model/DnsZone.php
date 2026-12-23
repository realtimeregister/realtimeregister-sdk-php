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
 * A DNS zone
 */
class DnsZone implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DnsZone';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'deletionDate' => '\DateTime',
        'customer' => 'string',
        'name' => 'string',
        'service' => '\RealtimeRegister\Model\DnsService',
        'template' => 'string',
        'master' => 'string',
        'ns' => 'string[]',
        'keyData' => '\RealtimeRegister\Model\KeyData[]',
        'dnssec' => 'bool',
        'managed' => 'bool',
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
        'id' => 'int64',
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'deletionDate' => 'date-time',
        'customer' => null,
        'name' => null,
        'service' => null,
        'template' => null,
        'master' => null,
        'ns' => null,
        'keyData' => null,
        'dnssec' => null,
        'managed' => null,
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
        'id' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'deletionDate' => false,
        'customer' => false,
        'name' => false,
        'service' => false,
        'template' => false,
        'master' => false,
        'ns' => false,
        'keyData' => false,
        'dnssec' => false,
        'managed' => false,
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
        'id',
        'createdDate',
        'customer',
        'name',
        'service',
        'dnssec',
        'managed',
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
        'id' => 'id',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'deletionDate' => 'deletionDate',
        'customer' => 'customer',
        'name' => 'name',
        'service' => 'service',
        'template' => 'template',
        'master' => 'master',
        'ns' => 'ns',
        'keyData' => 'keyData',
        'dnssec' => 'dnssec',
        'managed' => 'managed',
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
        'id' => 'setId',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'deletionDate' => 'setDeletionDate',
        'customer' => 'setCustomer',
        'name' => 'setName',
        'service' => 'setService',
        'template' => 'setTemplate',
        'master' => 'setMaster',
        'ns' => 'setNs',
        'keyData' => 'setKeyData',
        'dnssec' => 'setDnssec',
        'managed' => 'setManaged',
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
        'id' => 'getId',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'deletionDate' => 'getDeletionDate',
        'customer' => 'getCustomer',
        'name' => 'getName',
        'service' => 'getService',
        'template' => 'getTemplate',
        'master' => 'getMaster',
        'ns' => 'getNs',
        'keyData' => 'getKeyData',
        'dnssec' => 'getDnssec',
        'managed' => 'getManaged',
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
     * Pass what to set by name - `new DnsZone(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The DNS zone ID
     * @param \DateTimeInterface|null $createdDate The date the zone was created
     * @param \DateTimeInterface|null $updatedDate The date the zone was last updated
     * @param \DateTimeInterface|null $deletionDate The date the (previously managed) zone will be removed
     * @param string|null $customer The customer handle
     * @param string|null $name Name of the DNS zone
     * @param \RealtimeRegister\Model\DnsService|null $service The DNS service of the zone
     * @param string|null $template Name of the template the zone is linked to
     * @param string|null $master IP address of the (hidden) master
     * @param string[]|null $ns List of name servers for the DNS zone
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC key data for the zone
     * @param bool|null $dnssec Whether or not the zone is signed with DNSSEC
     * @param bool|null $managed Whether or not the zone is managed through the domain
     * @param string|null $hostMaster The email address of the hostmaster, absent on a zone with a master when records have not yet been synced
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds, absent on a zone with a master when records have not yet been synced
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds, absent on a zone with a master when records have not yet been synced
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds, absent on a zone with a master when records have not yet been synced
     * @param int|null $ttl The duration that the record may be cached, in seconds, absent on a zone with a master when records have not yet been synced
     * @param \RealtimeRegister\Model\DnsRecord[]|null $defaultRecords The default DNS records of the zone, absent on a zone with a master when records have not yet been synced
     * @param \RealtimeRegister\Model\DnsRecord[]|null $records The DNS records of the zone
     */
    public function __construct(
        ?int $id = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $deletionDate = null,
        ?string $customer = null,
        ?string $name = null,
        ?\RealtimeRegister\Model\DnsService $service = null,
        ?string $template = null,
        ?string $master = null,
        ?array $ns = null,
        ?array $keyData = null,
        ?bool $dnssec = null,
        ?bool $managed = null,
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
        $this->container['id'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['deletionDate'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['name'] ??= null;
        $this->container['service'] ??= null;
        $this->container['template'] ??= null;
        $this->container['master'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['keyData'] ??= null;
        $this->container['dnssec'] ??= null;
        $this->container['managed'] ??= null;
        $this->container['hostMaster'] ??= null;
        $this->container['refresh'] ??= null;
        $this->container['retry'] ??= null;
        $this->container['expire'] ??= null;
        $this->container['ttl'] ??= null;
        $this->container['defaultRecords'] ??= null;
        $this->container['records'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($deletionDate !== null) {
            $this->setDeletionDate($deletionDate);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($service !== null) {
            $this->setService($service);
        }
        if ($template !== null) {
            $this->setTemplate($template);
        }
        if ($master !== null) {
            $this->setMaster($master);
        }
        if ($ns !== null) {
            $this->setNs($ns);
        }
        if ($keyData !== null) {
            $this->setKeyData($keyData);
        }
        if ($dnssec !== null) {
            $this->setDnssec($dnssec);
        }
        if ($managed !== null) {
            $this->setManaged($managed);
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
     * The DNS zone ID
     *
     * @return int
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): int
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param int $id The DNS zone ID
     *
     * @return $this
     */
    public function setId(int $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The date the zone was created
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
     * @param \DateTimeInterface $createdDate The date the zone was created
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
     * The date the zone was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the zone was last updated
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
     * The date the (previously managed) zone will be removed
     *
     * @return \DateTimeImmutable|null
     */
    public function getDeletionDate(): ?\DateTimeImmutable
    {
        
        return $this->container['deletionDate'];
        
    }

    /**
     * Sets deletionDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $deletionDate The date the (previously managed) zone will be removed
     *
     * @return $this
     */
    public function setDeletionDate(?\DateTimeInterface $deletionDate): static
    {
        if ($deletionDate === null) {
            // unset: left out of what is sent
            $this->container['deletionDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $deletionDate = $deletionDate === null ? null : \DateTimeImmutable::createFromInterface($deletionDate);
        $this->container['deletionDate'] = $deletionDate;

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
            throw new InvalidArgumentException('invalid length for $customer of DnsZone, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of DnsZone, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * Name of the DNS zone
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
     * @param string $name Name of the DNS zone
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($name) > 255)) {
            throw new InvalidArgumentException('invalid length for $name of DnsZone, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($name) < 3)) {
            throw new InvalidArgumentException('invalid length for $name of DnsZone, must be bigger than or equal to 3.');
        }

        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The DNS service of the zone
     *
     * @return \RealtimeRegister\Model\DnsService
     * @throws \LogicException when the model holds no service, which only a model built
     *         without it can lack
     */
    public function getService(): \RealtimeRegister\Model\DnsService
    {
        
        return $this->container['service'] ?? throw new \LogicException(sprintf('this %s holds no service, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets service.
     *
     * @param \RealtimeRegister\Model\DnsService $service The DNS service of the zone
     *
     * @return $this
     */
    public function setService(\RealtimeRegister\Model\DnsService $service): static
    {
        if ($service === null) {
            throw new InvalidArgumentException('service of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['service'] = $service;

        return $this;
    }

    /**
     * Name of the template the zone is linked to
     *
     * @return string|null
     */
    public function getTemplate(): ?string
    {
        
        return $this->container['template'];
        
    }

    /**
     * Sets template; null unsets it, and it is not sent.
     *
     * @param string|null $template Name of the template the zone is linked to
     *
     * @return $this
     */
    public function setTemplate(?string $template): static
    {
        if ($template === null) {
            // unset: left out of what is sent
            $this->container['template'] = null;
            return $this;
        }
        $this->container['template'] = $template;

        return $this;
    }

    /**
     * IP address of the (hidden) master
     *
     * @return string|null
     */
    public function getMaster(): ?string
    {
        
        return $this->container['master'];
        
    }

    /**
     * Sets master; null unsets it, and it is not sent.
     *
     * @param string|null $master IP address of the (hidden) master
     *
     * @return $this
     */
    public function setMaster(?string $master): static
    {
        if ($master === null) {
            // unset: left out of what is sent
            $this->container['master'] = null;
            return $this;
        }
        $this->container['master'] = $master;

        return $this;
    }

    /**
     * List of name servers for the DNS zone
     *
     * @return string[]|null
     */
    public function getNs(): ?array
    {
        
        return $this->container['ns'];
        
    }

    /**
     * Sets ns; null unsets it, and it is not sent.
     *
     * @param string[]|null $ns List of name servers for the DNS zone
     *
     * @return $this
     */
    public function setNs(?array $ns): static
    {
        if ($ns === null) {
            // unset: left out of what is sent
            $this->container['ns'] = null;
            return $this;
        }
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * DNSSEC key data for the zone
     *
     * @return \RealtimeRegister\Model\KeyData[]|null
     */
    public function getKeyData(): ?array
    {
        
        return $this->container['keyData'];
        
    }

    /**
     * Sets keyData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC key data for the zone
     *
     * @return $this
     */
    public function setKeyData(?array $keyData): static
    {
        if ($keyData === null) {
            // unset: left out of what is sent
            $this->container['keyData'] = null;
            return $this;
        }

        $this->container['keyData'] = $keyData;

        return $this;
    }

    /**
     * Whether or not the zone is signed with DNSSEC
     *
     * @return bool
     * @throws \LogicException when the model holds no dnssec, which only a model built
     *         without it can lack
     */
    public function getDnssec(): bool
    {
        
        return $this->container['dnssec'] ?? throw new \LogicException(sprintf('this %s holds no dnssec, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets dnssec.
     *
     * @param bool $dnssec Whether or not the zone is signed with DNSSEC
     *
     * @return $this
     */
    public function setDnssec(bool $dnssec): static
    {
        if ($dnssec === null) {
            throw new InvalidArgumentException('dnssec of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['dnssec'] = $dnssec;

        return $this;
    }

    /**
     * Whether or not the zone is managed through the domain
     *
     * @return bool
     * @throws \LogicException when the model holds no managed, which only a model built
     *         without it can lack
     */
    public function getManaged(): bool
    {
        
        return $this->container['managed'] ?? throw new \LogicException(sprintf('this %s holds no managed, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets managed.
     *
     * @param bool $managed Whether or not the zone is managed through the domain
     *
     * @return $this
     */
    public function setManaged(bool $managed): static
    {
        if ($managed === null) {
            throw new InvalidArgumentException('managed of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['managed'] = $managed;

        return $this;
    }

    /**
     * The email address of the hostmaster, absent on a zone with a master when records have not yet been synced
     *
     * @return string|null
     */
    public function getHostMaster(): ?string
    {
        
        return $this->container['hostMaster'];
        
    }

    /**
     * Sets hostMaster; null unsets it, and it is not sent.
     *
     * @param string|null $hostMaster The email address of the hostmaster, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setHostMaster(?string $hostMaster): static
    {
        if ($hostMaster === null) {
            // unset: left out of what is sent
            $this->container['hostMaster'] = null;
            return $this;
        }
        $this->container['hostMaster'] = $hostMaster;

        return $this;
    }

    /**
     * The time when the slave will try to refresh the zone from the master, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return int|null
     */
    public function getRefresh(): ?int
    {
        
        return $this->container['refresh'];
        
    }

    /**
     * Sets refresh; null unsets it, and it is not sent.
     *
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setRefresh(?int $refresh): static
    {
        if ($refresh === null) {
            // unset: left out of what is sent
            $this->container['refresh'] = null;
            return $this;
        }
        $this->container['refresh'] = $refresh;

        return $this;
    }

    /**
     * The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return int|null
     */
    public function getRetry(): ?int
    {
        
        return $this->container['retry'];
        
    }

    /**
     * Sets retry; null unsets it, and it is not sent.
     *
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setRetry(?int $retry): static
    {
        if ($retry === null) {
            // unset: left out of what is sent
            $this->container['retry'] = null;
            return $this;
        }
        $this->container['retry'] = $retry;

        return $this;
    }

    /**
     * Indicates when the zone data is no longer authoritative, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return int|null
     */
    public function getExpire(): ?int
    {
        
        return $this->container['expire'];
        
    }

    /**
     * Sets expire; null unsets it, and it is not sent.
     *
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setExpire(?int $expire): static
    {
        if ($expire === null) {
            // unset: left out of what is sent
            $this->container['expire'] = null;
            return $this;
        }
        $this->container['expire'] = $expire;

        return $this;
    }

    /**
     * The duration that the record may be cached, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return int|null
     */
    public function getTtl(): ?int
    {
        
        return $this->container['ttl'];
        
    }

    /**
     * Sets ttl; null unsets it, and it is not sent.
     *
     * @param int|null $ttl The duration that the record may be cached, in seconds, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setTtl(?int $ttl): static
    {
        if ($ttl === null) {
            // unset: left out of what is sent
            $this->container['ttl'] = null;
            return $this;
        }
        $this->container['ttl'] = $ttl;

        return $this;
    }

    /**
     * The default DNS records of the zone, absent on a zone with a master when records have not yet been synced
     *
     * @return \RealtimeRegister\Model\DnsRecord[]|null
     */
    public function getDefaultRecords(): ?array
    {
        
        return $this->container['defaultRecords'];
        
    }

    /**
     * Sets defaultRecords; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsRecord[]|null $defaultRecords The default DNS records of the zone, absent on a zone with a master when records have not yet been synced
     *
     * @return $this
     */
    public function setDefaultRecords(?array $defaultRecords): static
    {
        if ($defaultRecords === null) {
            // unset: left out of what is sent
            $this->container['defaultRecords'] = null;
            return $this;
        }
        $this->container['defaultRecords'] = $defaultRecords;

        return $this;
    }

    /**
     * The DNS records of the zone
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
     * @param \RealtimeRegister\Model\DnsRecord[]|null $records The DNS records of the zone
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


