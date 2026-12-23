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
 * A contact validation category
 */
class ValidationCategory implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ValidationCategory';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'name' => 'string',
        'description' => 'string',
        'fields' => 'string[]',
        'terms' => '\RealtimeRegister\Model\ValidationTerms[]',
        'maxAge' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'name' => null,
        'description' => null,
        'fields' => null,
        'terms' => null,
        'maxAge' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'name' => false,
        'description' => false,
        'fields' => false,
        'terms' => false,
        'maxAge' => false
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
        'description',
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
        'description' => 'description',
        'fields' => 'fields',
        'terms' => 'terms',
        'maxAge' => 'maxAge'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'name' => 'setName',
        'description' => 'setDescription',
        'fields' => 'setFields',
        'terms' => 'setTerms',
        'maxAge' => 'setMaxAge'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'name' => 'getName',
        'description' => 'getDescription',
        'fields' => 'getFields',
        'terms' => 'getTerms',
        'maxAge' => 'getMaxAge'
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
     * Pass what to set by name - `new ValidationCategory(name: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $name The validation category name
     * @param string|null $description The description of the validation category
     * @param string[]|null $fields The contact fields which have to be validated, left out for a category that only requires accepting its terms
     * @param \RealtimeRegister\Model\ValidationTerms[]|null $terms The terms and conditions for the validation category
     * @param int|null $maxAge The maximum age of a validation in days, after which the contact has to be validated again
     */
    public function __construct(
        ?string $name = null,
        ?string $description = null,
        ?array $fields = null,
        ?array $terms = null,
        ?int $maxAge = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['name'] ??= null;
        $this->container['description'] ??= null;
        $this->container['fields'] ??= null;
        $this->container['terms'] ??= null;
        $this->container['maxAge'] ??= null;
        if ($name !== null) {
            $this->setName($name);
        }
        if ($description !== null) {
            $this->setDescription($description);
        }
        if ($fields !== null) {
            $this->setFields($fields);
        }
        if ($terms !== null) {
            $this->setTerms($terms);
        }
        if ($maxAge !== null) {
            $this->setMaxAge($maxAge);
        }
    }


    /**
     * The validation category name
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
     * @param string $name The validation category name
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
     * The description of the validation category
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
     * @param string $description The description of the validation category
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
     * The contact fields which have to be validated, left out for a category that only requires accepting its terms
     *
     * @return string[]|null
     */
    public function getFields(): ?array
    {
        
        return $this->container['fields'];
        
    }

    /**
     * Sets fields; null unsets it, and it is not sent.
     *
     * @param string[]|null $fields The contact fields which have to be validated, left out for a category that only requires accepting its terms
     *
     * @return $this
     */
    public function setFields(?array $fields): static
    {
        if ($fields === null) {
            // unset: left out of what is sent
            $this->container['fields'] = null;
            return $this;
        }

        $this->container['fields'] = $fields;

        return $this;
    }

    /**
     * The terms and conditions for the validation category
     *
     * @return \RealtimeRegister\Model\ValidationTerms[]|null
     */
    public function getTerms(): ?array
    {
        
        return $this->container['terms'];
        
    }

    /**
     * Sets terms; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationTerms[]|null $terms The terms and conditions for the validation category
     *
     * @return $this
     */
    public function setTerms(?array $terms): static
    {
        if ($terms === null) {
            // unset: left out of what is sent
            $this->container['terms'] = null;
            return $this;
        }

        $this->container['terms'] = $terms;

        return $this;
    }

    /**
     * The maximum age of a validation in days, after which the contact has to be validated again
     *
     * @return int|null
     */
    public function getMaxAge(): ?int
    {
        
        return $this->container['maxAge'];
        
    }

    /**
     * Sets maxAge; null unsets it, and it is not sent.
     *
     * @param int|null $maxAge The maximum age of a validation in days, after which the contact has to be validated again
     *
     * @return $this
     */
    public function setMaxAge(?int $maxAge): static
    {
        if ($maxAge === null) {
            // unset: left out of what is sent
            $this->container['maxAge'] = null;
            return $this;
        }
        $this->container['maxAge'] = $maxAge;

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


