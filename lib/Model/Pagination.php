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
 * Pagination metadata
 */
class Pagination implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Pagination';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'total' => 'int',
        'offset' => 'int',
        'limit' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'total' => 'int64',
        'offset' => 'int32',
        'limit' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'total' => false,
        'offset' => false,
        'limit' => false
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
        'total' => 'total',
        'offset' => 'offset',
        'limit' => 'limit'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'total' => 'setTotal',
        'offset' => 'setOffset',
        'limit' => 'setLimit'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'total' => 'getTotal',
        'offset' => 'getOffset',
        'limit' => 'getLimit'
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
     * Pass what to set by name - `new Pagination(total: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $total The total number of matched entities. Returned by default, absent when the request sets total=false
     * @param int|null $offset The offset applied. Absent on an export (export=true)
     * @param int|null $limit The maximum number of entities returned. Absent on an export (export=true)
     */
    public function __construct(
        ?int $total = null,
        ?int $offset = null,
        ?int $limit = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['total'] ??= null;
        $this->container['offset'] ??= null;
        $this->container['limit'] ??= null;
        if ($total !== null) {
            $this->setTotal($total);
        }
        if ($offset !== null) {
            $this->setOffset($offset);
        }
        if ($limit !== null) {
            $this->setLimit($limit);
        }
    }


    /**
     * The total number of matched entities. Returned by default, absent when the request sets total=false
     *
     * @return int|null
     */
    public function getTotal(): ?int
    {
        
        return $this->container['total'];
        
    }

    /**
     * Sets total; null unsets it, and it is not sent.
     *
     * @param int|null $total The total number of matched entities. Returned by default, absent when the request sets total=false
     *
     * @return $this
     */
    public function setTotal(?int $total): static
    {
        if ($total === null) {
            // unset: left out of what is sent
            $this->container['total'] = null;
            return $this;
        }
        $this->container['total'] = $total;

        return $this;
    }

    /**
     * The offset applied. Absent on an export (export=true)
     *
     * @return int|null
     */
    public function getOffset(): ?int
    {
        
        return $this->container['offset'];
        
    }

    /**
     * Sets offset; null unsets it, and it is not sent.
     *
     * @param int|null $offset The offset applied. Absent on an export (export=true)
     *
     * @return $this
     */
    public function setOffset(?int $offset): static
    {
        if ($offset === null) {
            // unset: left out of what is sent
            $this->container['offset'] = null;
            return $this;
        }
        $this->container['offset'] = $offset;

        return $this;
    }

    /**
     * The maximum number of entities returned. Absent on an export (export=true)
     *
     * @return int|null
     */
    public function getLimit(): ?int
    {
        
        return $this->container['limit'];
        
    }

    /**
     * Sets limit; null unsets it, and it is not sent.
     *
     * @param int|null $limit The maximum number of entities returned. Absent on an export (export=true)
     *
     * @return $this
     */
    public function setLimit(?int $limit): static
    {
        if ($limit === null) {
            // unset: left out of what is sent
            $this->container['limit'] = null;
            return $this;
        }
        $this->container['limit'] = $limit;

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


