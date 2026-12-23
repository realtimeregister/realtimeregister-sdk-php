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
 * DNS zone associated with the domain
 */
class DomainZone implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DomainZone';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'service' => '\RealtimeRegister\Model\DnsService',
        'dnssec' => 'bool',
        'template' => 'string',
        'master' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'service' => null,
        'dnssec' => null,
        'template' => null,
        'master' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'service' => false,
        'dnssec' => false,
        'template' => false,
        'master' => false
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
        'service',
        'dnssec',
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
        'service' => 'service',
        'dnssec' => 'dnssec',
        'template' => 'template',
        'master' => 'master'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'service' => 'setService',
        'dnssec' => 'setDnssec',
        'template' => 'setTemplate',
        'master' => 'setMaster'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'service' => 'getService',
        'dnssec' => 'getDnssec',
        'template' => 'getTemplate',
        'master' => 'getMaster'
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
     * Pass what to set by name - `new DomainZone(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id ID of the DNS zone
     * @param \RealtimeRegister\Model\DnsService|null $service Service associated with the DNS zone
     * @param bool|null $dnssec DNSSEC status of the DNS zone
     * @param string|null $template Name of the template
     * @param string|null $master IP address of the (hidden) master
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\DnsService $service = null,
        ?bool $dnssec = null,
        ?string $template = null,
        ?string $master = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['service'] ??= null;
        $this->container['dnssec'] ??= null;
        $this->container['template'] ??= null;
        $this->container['master'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($service !== null) {
            $this->setService($service);
        }
        if ($dnssec !== null) {
            $this->setDnssec($dnssec);
        }
        if ($template !== null) {
            $this->setTemplate($template);
        }
        if ($master !== null) {
            $this->setMaster($master);
        }
    }


    /**
     * ID of the DNS zone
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
     * @param int $id ID of the DNS zone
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
     * Service associated with the DNS zone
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
     * @param \RealtimeRegister\Model\DnsService $service Service associated with the DNS zone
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
     * DNSSEC status of the DNS zone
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
     * @param bool $dnssec DNSSEC status of the DNS zone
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
     * Name of the template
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
     * @param string|null $template Name of the template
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


