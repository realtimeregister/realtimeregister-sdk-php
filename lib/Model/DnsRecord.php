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
 * A DNS record
 */
class DnsRecord implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DnsRecord';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'name' => 'string',
        'content' => 'string',
        'type' => '\RealtimeRegister\Model\DnsRecordType',
        'ttl' => 'int',
        'prio' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'name' => null,
        'content' => null,
        'type' => null,
        'ttl' => 'int32',
        'prio' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'name' => false,
        'content' => false,
        'type' => false,
        'ttl' => false,
        'prio' => false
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
        'content',
        'type',
        'ttl',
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
        'content' => 'content',
        'type' => 'type',
        'ttl' => 'ttl',
        'prio' => 'prio'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'name' => 'setName',
        'content' => 'setContent',
        'type' => 'setType',
        'ttl' => 'setTtl',
        'prio' => 'setPrio'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'name' => 'getName',
        'content' => 'getContent',
        'type' => 'getType',
        'ttl' => 'getTtl',
        'prio' => 'getPrio'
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
     * Pass what to set by name - `new DnsRecord(name: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $name The full record name.
     * @param string|null $content Type specific content of the record
     * @param \RealtimeRegister\Model\DnsRecordType|null $type The record type
     * @param int|null $ttl The duration that the record may be cached, in seconds
     * @param int|null $prio The priority, mandatory if "type" is MX or SRV
     */
    public function __construct(
        ?string $name = null,
        ?string $content = null,
        ?\RealtimeRegister\Model\DnsRecordType $type = null,
        ?int $ttl = null,
        ?int $prio = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['name'] ??= null;
        $this->container['content'] ??= null;
        $this->container['type'] ??= null;
        $this->container['ttl'] ??= null;
        $this->container['prio'] ??= null;
        if ($name !== null) {
            $this->setName($name);
        }
        if ($content !== null) {
            $this->setContent($content);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($ttl !== null) {
            $this->setTtl($ttl);
        }
        if ($prio !== null) {
            $this->setPrio($prio);
        }
    }


    /**
     * The full record name.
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
     * @param string $name The full record name.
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
     * Type specific content of the record
     *
     * @return string
     * @throws \LogicException when the model holds no content, which only a model built
     *         without it can lack
     */
    public function getContent(): string
    {
        
        return $this->container['content'] ?? throw new \LogicException(sprintf('this %s holds no content, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets content.
     *
     * @param string $content Type specific content of the record
     *
     * @return $this
     */
    public function setContent(string $content): static
    {
        if ($content === null) {
            throw new InvalidArgumentException('content of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['content'] = $content;

        return $this;
    }

    /**
     * The record type
     *
     * @return \RealtimeRegister\Model\DnsRecordType
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): \RealtimeRegister\Model\DnsRecordType
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param \RealtimeRegister\Model\DnsRecordType $type The record type
     *
     * @return $this
     */
    public function setType(\RealtimeRegister\Model\DnsRecordType $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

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
     * The priority, mandatory if "type" is MX or SRV
     *
     * @return int|null
     */
    public function getPrio(): ?int
    {
        
        return $this->container['prio'];
        
    }

    /**
     * Sets prio; null unsets it, and it is not sent.
     *
     * @param int|null $prio The priority, mandatory if "type" is MX or SRV
     *
     * @return $this
     */
    public function setPrio(?int $prio): static
    {
        if ($prio === null) {
            // unset: left out of what is sent
            $this->container['prio'] = null;
            return $this;
        }
        $this->container['prio'] = $prio;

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


