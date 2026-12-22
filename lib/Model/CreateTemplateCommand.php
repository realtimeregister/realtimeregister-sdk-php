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
 * Command to create a DNS template.
 */
class CreateTemplateCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateTemplateCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'hostMaster' => 'string',
        'refresh' => 'int',
        'retry' => 'int',
        'expire' => 'int',
        'ttl' => 'int',
        'records' => '\RealtimeRegister\Model\DnsRecordCommand[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'hostMaster' => null,
        'refresh' => 'int32',
        'retry' => 'int32',
        'expire' => 'int32',
        'ttl' => 'int32',
        'records' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'hostMaster' => false,
        'refresh' => false,
        'retry' => false,
        'expire' => false,
        'ttl' => false,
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
        'hostMaster' => 'hostMaster',
        'refresh' => 'refresh',
        'retry' => 'retry',
        'expire' => 'expire',
        'ttl' => 'ttl',
        'records' => 'records'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'hostMaster' => 'setHostMaster',
        'refresh' => 'setRefresh',
        'retry' => 'setRetry',
        'expire' => 'setExpire',
        'ttl' => 'setTtl',
        'records' => 'setRecords'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'hostMaster' => 'getHostMaster',
        'refresh' => 'getRefresh',
        'retry' => 'getRetry',
        'expire' => 'getExpire',
        'ttl' => 'getTtl',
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
     * Pass what to set by name - `new CreateTemplateCommand(hostMaster: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $hostMaster The email address of the hostmaster
     * @param int|null $refresh The time when the slave will try to refresh the zone from the master, in seconds
     * @param int|null $retry The time between retries if the slave (secondary) fails to contact the master when refresh has expired, in seconds
     * @param int|null $expire Indicates when the zone data is no longer authoritative, in seconds
     * @param int|null $ttl The duration that the record may be cached, in seconds
     * @param \RealtimeRegister\Model\DnsRecordCommand[]|null $records DNS records
     */
    public function __construct(
        ?string $hostMaster = null,
        ?int $refresh = null,
        ?int $retry = null,
        ?int $expire = null,
        ?int $ttl = null,
        ?array $records = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['hostMaster'] ??= null;
        $this->container['refresh'] ??= null;
        $this->container['retry'] ??= null;
        $this->container['expire'] ??= null;
        $this->container['ttl'] ??= null;
        $this->container['records'] ??= null;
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
        if ($records !== null) {
            $this->setRecords($records);
        }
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
     * Left unset, it is not sent, and the api applies its default: 'hostmaster@##DOMAIN##'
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
     * Left unset, it is not sent, and the api applies its default: 3600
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
     * Left unset, it is not sent, and the api applies its default: 3600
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
            throw new InvalidArgumentException('invalid value for $retry of CreateTemplateCommand, must be bigger than or equal to 1.');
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
     * Left unset, it is not sent, and the api applies its default: 1209600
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
            throw new InvalidArgumentException('invalid value for $expire of CreateTemplateCommand, must be smaller than or equal to 4838400.');
        }
        if (($expire < 86400)) {
            throw new InvalidArgumentException('invalid value for $expire of CreateTemplateCommand, must be bigger than or equal to 86400.');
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
     * Left unset, it is not sent, and the api applies its default: 3600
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
            throw new InvalidArgumentException('invalid value for $ttl of CreateTemplateCommand, must be smaller than or equal to 2419200.');
        }
        if (($ttl < 60)) {
            throw new InvalidArgumentException('invalid value for $ttl of CreateTemplateCommand, must be bigger than or equal to 60.');
        }

        $this->container['ttl'] = $ttl;

        return $this;
    }

    /**
     * DNS records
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
     * @param \RealtimeRegister\Model\DnsRecordCommand[]|null $records DNS records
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


