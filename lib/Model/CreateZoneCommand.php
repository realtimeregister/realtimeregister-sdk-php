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
 * Command to create a DNS zone.
 */
class CreateZoneCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateZoneCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'name' => 'string',
        'service' => '\RealtimeRegister\Model\DnsService',
        'template' => 'string',
        'link' => 'bool',
        'master' => 'string',
        'ns' => 'string[]',
        'hostMaster' => 'string',
        'refresh' => 'int',
        'retry' => 'int',
        'expire' => 'int',
        'ttl' => 'int',
        'dnssec' => 'bool',
        'records' => '\RealtimeRegister\Model\DnsRecordCommand[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'name' => null,
        'service' => null,
        'template' => null,
        'link' => null,
        'master' => null,
        'ns' => null,
        'hostMaster' => null,
        'refresh' => 'int32',
        'retry' => 'int32',
        'expire' => 'int32',
        'ttl' => 'int32',
        'dnssec' => null,
        'records' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'name' => false,
        'service' => false,
        'template' => false,
        'link' => false,
        'master' => false,
        'ns' => false,
        'hostMaster' => false,
        'refresh' => false,
        'retry' => false,
        'expire' => false,
        'ttl' => false,
        'dnssec' => false,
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
        'name',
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
        'name' => 'name',
        'service' => 'service',
        'template' => 'template',
        'link' => 'link',
        'master' => 'master',
        'ns' => 'ns',
        'hostMaster' => 'hostMaster',
        'refresh' => 'refresh',
        'retry' => 'retry',
        'expire' => 'expire',
        'ttl' => 'ttl',
        'dnssec' => 'dnssec',
        'records' => 'records'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'name' => 'setName',
        'service' => 'setService',
        'template' => 'setTemplate',
        'link' => 'setLink',
        'master' => 'setMaster',
        'ns' => 'setNs',
        'hostMaster' => 'setHostMaster',
        'refresh' => 'setRefresh',
        'retry' => 'setRetry',
        'expire' => 'setExpire',
        'ttl' => 'setTtl',
        'dnssec' => 'setDnssec',
        'records' => 'setRecords'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'name' => 'getName',
        'service' => 'getService',
        'template' => 'getTemplate',
        'link' => 'getLink',
        'master' => 'getMaster',
        'ns' => 'getNs',
        'hostMaster' => 'getHostMaster',
        'refresh' => 'getRefresh',
        'retry' => 'getRetry',
        'expire' => 'getExpire',
        'ttl' => 'getTtl',
        'dnssec' => 'getDnssec',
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
     * Pass what to set by name - `new CreateZoneCommand(name: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $name Name of the DNS zone
     * @param \RealtimeRegister\Model\DnsService|null $service The DNS service to provision, defaults to BASIC
     * @param string|null $template Name of the template to use
     * @param bool|null $link Unless false, the zone is linked to the template
     * @param string|null $master IP address of the (hidden) master
     * @param string[]|null $ns List of name servers for the DNS zone
     * @param string|null $hostMaster The email address of the hostmaster
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds
     * @param int|null $ttl The duration that the record may be cached, in seconds
     * @param bool|null $dnssec Provision zone with DNSSEC
     * @param \RealtimeRegister\Model\DnsRecordCommand[]|null $records The DNS records of the zone
     */
    public function __construct(
        ?string $name = null,
        ?\RealtimeRegister\Model\DnsService $service = null,
        ?string $template = null,
        ?bool $link = null,
        ?string $master = null,
        ?array $ns = null,
        ?string $hostMaster = null,
        ?int $refresh = null,
        ?int $retry = null,
        ?int $expire = null,
        ?int $ttl = null,
        ?bool $dnssec = null,
        ?array $records = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['name'] ??= null;
        $this->container['service'] ??= null;
        $this->container['template'] ??= null;
        $this->container['link'] ??= null;
        $this->container['master'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['hostMaster'] ??= null;
        $this->container['refresh'] ??= null;
        $this->container['retry'] ??= null;
        $this->container['expire'] ??= null;
        $this->container['ttl'] ??= null;
        $this->container['dnssec'] ??= null;
        $this->container['records'] ??= null;
        if ($name !== null) {
            $this->setName($name);
        }
        if ($service !== null) {
            $this->setService($service);
        }
        if ($template !== null) {
            $this->setTemplate($template);
        }
        if ($link !== null) {
            $this->setLink($link);
        }
        if ($master !== null) {
            $this->setMaster($master);
        }
        if ($ns !== null) {
            $this->setNs($ns);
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
        if ($dnssec !== null) {
            $this->setDnssec($dnssec);
        }
        if ($records !== null) {
            $this->setRecords($records);
        }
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
            throw new InvalidArgumentException('invalid length for $name of CreateZoneCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($name) < 3)) {
            throw new InvalidArgumentException('invalid length for $name of CreateZoneCommand, must be bigger than or equal to 3.');
        }

        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The DNS service to provision, defaults to BASIC
     *
     * @return \RealtimeRegister\Model\DnsService|null
     */
    public function getService(): ?\RealtimeRegister\Model\DnsService
    {
        
        return $this->container['service'];
        
    }

    /**
     * Sets service; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsService|null $service The DNS service to provision, defaults to BASIC
     *
     * Left unset, it is not sent, and the api applies its default: DnsService::BASIC
     *
     * @return $this
     */
    public function setService(?\RealtimeRegister\Model\DnsService $service): static
    {
        if ($service === null) {
            // unset: left out of what is sent
            $this->container['service'] = null;
            return $this;
        }
        $this->container['service'] = $service;

        return $this;
    }

    /**
     * Name of the template to use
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
     * @param string|null $template Name of the template to use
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
        if ((mb_strlen($template) > 40)) {
            throw new InvalidArgumentException('invalid length for $template of CreateZoneCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($template) < 3)) {
            throw new InvalidArgumentException('invalid length for $template of CreateZoneCommand, must be bigger than or equal to 3.');
        }

        $this->container['template'] = $template;

        return $this;
    }

    /**
     * Unless false, the zone is linked to the template
     *
     * @return bool|null
     */
    public function getLink(): ?bool
    {
        
        return $this->container['link'];
        
    }

    /**
     * Sets link; null unsets it, and it is not sent.
     *
     * @param bool|null $link Unless false, the zone is linked to the template
     *
     * @return $this
     */
    public function setLink(?bool $link): static
    {
        if ($link === null) {
            // unset: left out of what is sent
            $this->container['link'] = null;
            return $this;
        }
        $this->container['link'] = $link;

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

        if ((count($ns) < 2)) {
            throw new InvalidArgumentException('invalid length for $ns of CreateZoneCommand, number of items must be greater than or equal to 2.');
        }
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * The email address of the hostmaster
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
     * @param string|null $hostMaster The email address of the hostmaster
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
     * The time when the slave will try to refresh the zone from the master, in seconds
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
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds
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
     * The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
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
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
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
        if (($retry < 1)) {
            throw new InvalidArgumentException('invalid value for $retry of CreateZoneCommand, must be bigger than or equal to 1.');
        }

        $this->container['retry'] = $retry;

        return $this;
    }

    /**
     * Indicates when the zone data is no longer authoritative, in seconds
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
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds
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
        if (($expire > 4838400)) {
            throw new InvalidArgumentException('invalid value for $expire of CreateZoneCommand, must be smaller than or equal to 4838400.');
        }
        if (($expire < 86400)) {
            throw new InvalidArgumentException('invalid value for $expire of CreateZoneCommand, must be bigger than or equal to 86400.');
        }

        $this->container['expire'] = $expire;

        return $this;
    }

    /**
     * The duration that the record may be cached, in seconds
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
     * @param int|null $ttl The duration that the record may be cached, in seconds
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
        if (($ttl > 2419200)) {
            throw new InvalidArgumentException('invalid value for $ttl of CreateZoneCommand, must be smaller than or equal to 2419200.');
        }
        if (($ttl < 60)) {
            throw new InvalidArgumentException('invalid value for $ttl of CreateZoneCommand, must be bigger than or equal to 60.');
        }

        $this->container['ttl'] = $ttl;

        return $this;
    }

    /**
     * Provision zone with DNSSEC
     *
     * @return bool|null
     */
    public function getDnssec(): ?bool
    {
        
        return $this->container['dnssec'];
        
    }

    /**
     * Sets dnssec; null unsets it, and it is not sent.
     *
     * @param bool|null $dnssec Provision zone with DNSSEC
     *
     * @return $this
     */
    public function setDnssec(?bool $dnssec): static
    {
        if ($dnssec === null) {
            // unset: left out of what is sent
            $this->container['dnssec'] = null;
            return $this;
        }
        $this->container['dnssec'] = $dnssec;

        return $this;
    }

    /**
     * The DNS records of the zone
     *
     * @return \RealtimeRegister\Model\DnsRecordCommand[]|null
     */
    public function getRecords(): ?array
    {
        
        return $this->container['records'];
        
    }

    /**
     * Sets records; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsRecordCommand[]|null $records The DNS records of the zone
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


