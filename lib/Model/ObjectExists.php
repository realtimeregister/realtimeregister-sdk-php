<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * An object with the same name already exists.
 */
class ObjectExists extends SrsError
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
    protected static string $openAPIModelName = 'ObjectExists';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'objectType' => 'string',
        'identifier' => 'string',
        'processId' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'objectType' => null,
        'identifier' => null,
        'processId' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'objectType' => false,
        'identifier' => false,
        'processId' => false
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
        return self::$openAPITypes + parent::openAPITypes();
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats + parent::openAPIFormats();
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables + parent::openAPINullables();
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
        'objectType',
        'identifier',
    ];

    /**
     * The properties the api always sends, the inherited ones included.
     *
     * @return string[]
     */
    protected static function openAPIRequired(): array
    {
        return array_values(array_unique(array_merge(parent::openAPIRequired(), self::$openAPIRequired)));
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
        'objectType' => 'objectType',
        'identifier' => 'identifier',
        'processId' => 'processId'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'objectType' => 'setObjectType',
        'identifier' => 'setIdentifier',
        'processId' => 'setProcessId'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'objectType' => 'getObjectType',
        'identifier' => 'getIdentifier',
        'processId' => 'getProcessId'
    ];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function attributeMap(): array
    {
        return parent::attributeMap() + self::$attributeMap;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function setters(): array
    {
        return parent::setters() + self::$setters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function getters(): array
    {
        return parent::getters() + self::$getters;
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
     * Pass what to set by name - `new ObjectExists(type: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $type The type of error
     * @param string|null $message The textual error message
     * @param string|null $objectType The type of object that already exist
     * @param string|null $identifier The identifier of the object that already exist
     * @param int|null $processId The id of the conflicting process, when the existing object is a process of the same customer
     */
    public function __construct(
        ?string $type = null,
        ?string $message = null,
        ?string $objectType = null,
        ?string $identifier = null,
        ?int $processId = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['objectType'] ??= null;
        $this->container['identifier'] ??= null;
        $this->container['processId'] ??= null;
        if ($type !== null) {
            $this->setType($type);
        }
        if ($message !== null) {
            $this->setMessage($message);
        }
        if ($objectType !== null) {
            $this->setObjectType($objectType);
        }
        if ($identifier !== null) {
            $this->setIdentifier($identifier);
        }
        if ($processId !== null) {
            $this->setProcessId($processId);
        }
    }


    /**
     * The type of object that already exist
     *
     * @return string
     * @throws \LogicException when the model holds no objectType, which only a model built
     *         without it can lack
     */
    public function getObjectType(): string
    {
        
        return $this->container['objectType'] ?? throw new \LogicException(sprintf('this %s holds no objectType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets objectType.
     *
     * @param string $objectType The type of object that already exist
     *
     * @return $this
     */
    public function setObjectType(string $objectType): static
    {
        if ($objectType === null) {
            throw new InvalidArgumentException('objectType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['objectType'] = $objectType;

        return $this;
    }

    /**
     * The identifier of the object that already exist
     *
     * @return string
     * @throws \LogicException when the model holds no identifier, which only a model built
     *         without it can lack
     */
    public function getIdentifier(): string
    {
        
        return $this->container['identifier'] ?? throw new \LogicException(sprintf('this %s holds no identifier, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets identifier.
     *
     * @param string $identifier The identifier of the object that already exist
     *
     * @return $this
     */
    public function setIdentifier(string $identifier): static
    {
        if ($identifier === null) {
            throw new InvalidArgumentException('identifier of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['identifier'] = $identifier;

        return $this;
    }

    /**
     * The id of the conflicting process, when the existing object is a process of the same customer
     *
     * @return int|null
     */
    public function getProcessId(): ?int
    {
        
        return $this->container['processId'];
        
    }

    /**
     * Sets processId; null unsets it, and it is not sent.
     *
     * @param int|null $processId The id of the conflicting process, when the existing object is a process of the same customer
     *
     * @return $this
     */
    public function setProcessId(?int $processId): static
    {
        if ($processId === null) {
            // unset: left out of what is sent
            $this->container['processId'] = null;
            return $this;
        }
        $this->container['processId'] = $processId;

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


