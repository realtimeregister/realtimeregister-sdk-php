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
 * A validation category the contact has validated
 */
class ContactValidation implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactValidation';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'validatedOn' => '\DateTime',
        'validatedBy' => 'string',
        'validatedFrom' => 'string',
        'version' => 'int',
        'category' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'validatedOn' => 'date-time',
        'validatedBy' => null,
        'validatedFrom' => null,
        'version' => 'int32',
        'category' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'validatedOn' => false,
        'validatedBy' => false,
        'validatedFrom' => false,
        'version' => false,
        'category' => false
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
        'validatedOn',
        'version',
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
        'validatedOn' => 'validatedOn',
        'validatedBy' => 'validatedBy',
        'validatedFrom' => 'validatedFrom',
        'version' => 'version',
        'category' => 'category'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'validatedOn' => 'setValidatedOn',
        'validatedBy' => 'setValidatedBy',
        'validatedFrom' => 'setValidatedFrom',
        'version' => 'setVersion',
        'category' => 'setCategory'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'validatedOn' => 'getValidatedOn',
        'validatedBy' => 'getValidatedBy',
        'validatedFrom' => 'getValidatedFrom',
        'version' => 'getVersion',
        'category' => 'getCategory'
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
     * Pass what to set by name - `new ContactValidation(validatedOn: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $validatedOn The date the contact has validated this category
     * @param string|null $validatedBy Who validated the category
     * @param string|null $validatedFrom The address the validation was performed from
     * @param int|null $version The version of the category terms the contact has validated
     * @param string|null $category The validation category
     */
    public function __construct(
        ?\DateTimeInterface $validatedOn = null,
        ?string $validatedBy = null,
        ?string $validatedFrom = null,
        ?int $version = null,
        ?string $category = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['validatedOn'] ??= null;
        $this->container['validatedBy'] ??= null;
        $this->container['validatedFrom'] ??= null;
        $this->container['version'] ??= null;
        $this->container['category'] ??= null;
        if ($validatedOn !== null) {
            $this->setValidatedOn($validatedOn);
        }
        if ($validatedBy !== null) {
            $this->setValidatedBy($validatedBy);
        }
        if ($validatedFrom !== null) {
            $this->setValidatedFrom($validatedFrom);
        }
        if ($version !== null) {
            $this->setVersion($version);
        }
        if ($category !== null) {
            $this->setCategory($category);
        }
    }


    /**
     * The date the contact has validated this category
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no validatedOn, which only a model built
     *         without it can lack
     */
    public function getValidatedOn(): \DateTimeImmutable
    {
        
        return $this->container['validatedOn'] ?? throw new \LogicException(sprintf('this %s holds no validatedOn, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets validatedOn.
     *
     * @param \DateTimeInterface $validatedOn The date the contact has validated this category
     *
     * @return $this
     */
    public function setValidatedOn(\DateTimeInterface $validatedOn): static
    {
        if ($validatedOn === null) {
            throw new InvalidArgumentException('validatedOn of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $validatedOn = $validatedOn === null ? null : \DateTimeImmutable::createFromInterface($validatedOn);
        $this->container['validatedOn'] = $validatedOn;

        return $this;
    }

    /**
     * Who validated the category
     *
     * @return string|null
     */
    public function getValidatedBy(): ?string
    {
        
        return $this->container['validatedBy'];
        
    }

    /**
     * Sets validatedBy; null unsets it, and it is not sent.
     *
     * @param string|null $validatedBy Who validated the category
     *
     * @return $this
     */
    public function setValidatedBy(?string $validatedBy): static
    {
        if ($validatedBy === null) {
            // unset: left out of what is sent
            $this->container['validatedBy'] = null;
            return $this;
        }
        $this->container['validatedBy'] = $validatedBy;

        return $this;
    }

    /**
     * The address the validation was performed from
     *
     * @return string|null
     */
    public function getValidatedFrom(): ?string
    {
        
        return $this->container['validatedFrom'];
        
    }

    /**
     * Sets validatedFrom; null unsets it, and it is not sent.
     *
     * @param string|null $validatedFrom The address the validation was performed from
     *
     * @return $this
     */
    public function setValidatedFrom(?string $validatedFrom): static
    {
        if ($validatedFrom === null) {
            // unset: left out of what is sent
            $this->container['validatedFrom'] = null;
            return $this;
        }
        $this->container['validatedFrom'] = $validatedFrom;

        return $this;
    }

    /**
     * The version of the category terms the contact has validated
     *
     * @return int
     * @throws \LogicException when the model holds no version, which only a model built
     *         without it can lack
     */
    public function getVersion(): int
    {
        
        return $this->container['version'] ?? throw new \LogicException(sprintf('this %s holds no version, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets version.
     *
     * @param int $version The version of the category terms the contact has validated
     *
     * @return $this
     */
    public function setVersion(int $version): static
    {
        if ($version === null) {
            throw new InvalidArgumentException('version of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['version'] = $version;

        return $this;
    }

    /**
     * The validation category
     *
     * @return string|null
     */
    public function getCategory(): ?string
    {
        
        return $this->container['category'];
        
    }

    /**
     * Sets category; null unsets it, and it is not sent.
     *
     * @param string|null $category The validation category
     *
     * @return $this
     */
    public function setCategory(?string $category): static
    {
        if ($category === null) {
            // unset: left out of what is sent
            $this->container['category'] = null;
            return $this;
        }
        $this->container['category'] = $category;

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


