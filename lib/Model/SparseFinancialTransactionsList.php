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
 * The response follows the generic listing response format, each item in the entities element is in the response format of the get request
 *
 * The shape a `fields` selection answers with: FinancialTransactionsList with every property optional. Only the guarantee differs - the properties, their types and their documentation are the same. Ask without `fields` to get a full FinancialTransactionsList and its guarantees back.
 */
class SparseFinancialTransactionsList implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SparseFinancialTransactionsList';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'pagination' => '\RealtimeRegister\Model\Pagination',
        'entities' => '\RealtimeRegister\Model\SparseFinancialTransaction[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'pagination' => null,
        'entities' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'pagination' => false,
        'entities' => false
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
        'pagination',
        'entities',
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
        'pagination' => 'pagination',
        'entities' => 'entities'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'pagination' => 'setPagination',
        'entities' => 'setEntities'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'pagination' => 'getPagination',
        'entities' => 'getEntities'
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
     * Pass what to set by name - `new SparseFinancialTransactionsList(pagination: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\Pagination|null $pagination
     * @param \RealtimeRegister\Model\SparseFinancialTransaction[]|null $entities The financial transactions matching the request
     */
    public function __construct(
        ?\RealtimeRegister\Model\Pagination $pagination = null,
        ?array $entities = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['pagination'] ??= null;
        $this->container['entities'] ??= null;
        if ($pagination !== null) {
            $this->setPagination($pagination);
        }
        if ($entities !== null) {
            $this->setEntities($entities);
        }
        // the api leaves it out when a listing asks for no rows: that reads as no rows
        $this->container['entities'] ??= [];
    }


    /**
     * @return \RealtimeRegister\Model\Pagination
     * @throws \LogicException when the model holds no pagination, which only a model built
     *         without it can lack
     */
    public function getPagination(): \RealtimeRegister\Model\Pagination
    {
        
        return $this->container['pagination'] ?? throw new \LogicException(sprintf('this %s holds no pagination, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets pagination.
     *
     * @param \RealtimeRegister\Model\Pagination $pagination
     *
     * @return $this
     */
    public function setPagination(\RealtimeRegister\Model\Pagination $pagination): static
    {
        if ($pagination === null) {
            throw new InvalidArgumentException('pagination of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['pagination'] = $pagination;

        return $this;
    }

    /**
     * The financial transactions matching the request
     *
     * @return \RealtimeRegister\Model\SparseFinancialTransaction[]
     * @throws \LogicException when the model holds no entities, which only a model built
     *         without it can lack
     */
    public function getEntities(): array
    {
        
        return $this->container['entities'] ?? throw new \LogicException(sprintf('this %s holds no entities, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets entities.
     *
     * @param \RealtimeRegister\Model\SparseFinancialTransaction[] $entities The financial transactions matching the request
     *
     * @return $this
     */
    public function setEntities(array $entities): static
    {
        if ($entities === null) {
            throw new InvalidArgumentException('entities of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['entities'] = $entities;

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


