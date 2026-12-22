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
 * A registry specific contact property
 */
class MetadataProperty implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'MetadataProperty';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'type' => 'string',
        'name' => 'string',
        'label' => 'string',
        'description' => 'string',
        'mandatory' => 'bool',
        'values' => 'array<string,string>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'type' => null,
        'name' => null,
        'label' => null,
        'description' => null,
        'mandatory' => null,
        'values' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'type' => false,
        'name' => false,
        'label' => false,
        'description' => false,
        'mandatory' => false,
        'values' => false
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
        'type',
        'name',
        'label',
        'description',
        'mandatory',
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
        'type' => 'type',
        'name' => 'name',
        'label' => 'label',
        'description' => 'description',
        'mandatory' => 'mandatory',
        'values' => 'values'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'type' => 'setType',
        'name' => 'setName',
        'label' => 'setLabel',
        'description' => 'setDescription',
        'mandatory' => 'setMandatory',
        'values' => 'setValues'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'type' => 'getType',
        'name' => 'getName',
        'label' => 'getLabel',
        'description' => 'getDescription',
        'mandatory' => 'getMandatory',
        'values' => 'getValues'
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
     * Pass what to set by name - `new MetadataProperty(type: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $type Data type of property, one of `String`, `Date` or `Integer`
     * @param string|null $name The name of the property
     * @param string|null $label The textual label for the property
     * @param string|null $description The textual description of the property
     * @param bool|null $mandatory Whether or not the property is mandatory
     * @param array<string, mixed>|object|null $values When restricted to a fixed set of values, a map of the allowed values with their textual description
     */
    public function __construct(
        ?string $type = null,
        ?string $name = null,
        ?string $label = null,
        ?string $description = null,
        ?bool $mandatory = null,
        array|object|null $values = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['type'] ??= null;
        $this->container['name'] ??= null;
        $this->container['label'] ??= null;
        $this->container['description'] ??= null;
        $this->container['mandatory'] ??= null;
        $this->container['values'] ??= null;
        if ($type !== null) {
            $this->setType($type);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($label !== null) {
            $this->setLabel($label);
        }
        if ($description !== null) {
            $this->setDescription($description);
        }
        if ($mandatory !== null) {
            $this->setMandatory($mandatory);
        }
        if ($values !== null) {
            $this->setValues($values);
        }
    }


    /**
     * Data type of property, one of `String`, `Date` or `Integer`
     *
     * @return string
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): string
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param string $type Data type of property, one of `String`, `Date` or `Integer`
     *
     * @return $this
     */
    public function setType(string $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The name of the property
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
     * @param string $name The name of the property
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
     * The textual label for the property
     *
     * @return string
     * @throws \LogicException when the model holds no label, which only a model built
     *         without it can lack
     */
    public function getLabel(): string
    {
        
        return $this->container['label'] ?? throw new \LogicException(sprintf('this %s holds no label, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets label.
     *
     * @param string $label The textual label for the property
     *
     * @return $this
     */
    public function setLabel(string $label): static
    {
        if ($label === null) {
            throw new InvalidArgumentException('label of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['label'] = $label;

        return $this;
    }

    /**
     * The textual description of the property
     *
     * @return string
     * @throws \LogicException when the model holds no description, which only a model built
     *         without it can lack
     */
    public function getDescription(): string
    {
        
        return $this->container['description'] ?? throw new \LogicException(sprintf('this %s holds no description, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets description.
     *
     * @param string $description The textual description of the property
     *
     * @return $this
     */
    public function setDescription(string $description): static
    {
        if ($description === null) {
            throw new InvalidArgumentException('description of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['description'] = $description;

        return $this;
    }

    /**
     * Whether or not the property is mandatory
     *
     * @return bool
     * @throws \LogicException when the model holds no mandatory, which only a model built
     *         without it can lack
     */
    public function getMandatory(): bool
    {
        
        return $this->container['mandatory'] ?? throw new \LogicException(sprintf('this %s holds no mandatory, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets mandatory.
     *
     * @param bool $mandatory Whether or not the property is mandatory
     *
     * @return $this
     */
    public function setMandatory(bool $mandatory): static
    {
        if ($mandatory === null) {
            throw new InvalidArgumentException('mandatory of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['mandatory'] = $mandatory;

        return $this;
    }

    /**
     * When restricted to a fixed set of values, a map of the allowed values with their textual description
     *
     * @return array<string, mixed>|object|null
     */
    public function getValues(): array|object|null
    {
        
        return $this->container['values'];
        
    }

    /**
     * Sets values; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $values When restricted to a fixed set of values, a map of the allowed values with their textual description
     *
     * @return $this
     */
    public function setValues(array|object|null $values): static
    {
        if ($values === null) {
            // unset: left out of what is sent
            $this->container['values'] = null;
            return $this;
        }
        $this->container['values'] = $values;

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


