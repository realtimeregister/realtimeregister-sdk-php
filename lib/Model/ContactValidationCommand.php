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
 * A validated category
 */
class ContactValidationCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactValidationCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'category' => 'string',
        'termsVersion' => 'int',
        'validatedOn' => '\DateTime',
        'validatedBy' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'category' => null,
        'termsVersion' => 'int32',
        'validatedOn' => 'date-time',
        'validatedBy' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'category' => false,
        'termsVersion' => false,
        'validatedOn' => false,
        'validatedBy' => false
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
        'category',
        'termsVersion',
        'validatedBy',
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
        'category' => 'category',
        'termsVersion' => 'termsVersion',
        'validatedOn' => 'validatedOn',
        'validatedBy' => 'validatedBy'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'category' => 'setCategory',
        'termsVersion' => 'setTermsVersion',
        'validatedOn' => 'setValidatedOn',
        'validatedBy' => 'setValidatedBy'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'category' => 'getCategory',
        'termsVersion' => 'getTermsVersion',
        'validatedOn' => 'getValidatedOn',
        'validatedBy' => 'getValidatedBy'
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
     * Pass what to set by name - `new ContactValidationCommand(category: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $category The validated category
     * @param int|null $termsVersion The version of the terms presented to the end user during validation
     * @param \DateTimeInterface|null $validatedOn The date contact data was validated, defaults to current date and time
     * @param string|null $validatedBy The IP address of the client used to validate the contact
     */
    public function __construct(
        ?string $category = null,
        ?int $termsVersion = null,
        ?\DateTimeInterface $validatedOn = null,
        ?string $validatedBy = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['category'] ??= null;
        $this->container['termsVersion'] ??= null;
        $this->container['validatedOn'] ??= null;
        $this->container['validatedBy'] ??= null;
        if ($category !== null) {
            $this->setCategory($category);
        }
        if ($termsVersion !== null) {
            $this->setTermsVersion($termsVersion);
        }
        if ($validatedOn !== null) {
            $this->setValidatedOn($validatedOn);
        }
        if ($validatedBy !== null) {
            $this->setValidatedBy($validatedBy);
        }
    }


    /**
     * The validated category
     *
     * @return string
     * @throws \LogicException when the model holds no category, which only a model built
     *         without it can lack
     */
    public function getCategory(): string
    {
        
        return $this->container['category'] ?? throw new \LogicException(sprintf('this %s holds no category, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets category.
     *
     * @param string $category The validated category
     *
     * @return $this
     */
    public function setCategory(string $category): static
    {
        if ($category === null) {
            throw new InvalidArgumentException('category of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['category'] = $category;

        return $this;
    }

    /**
     * The version of the terms presented to the end user during validation
     *
     * @return int
     * @throws \LogicException when the model holds no termsVersion, which only a model built
     *         without it can lack
     */
    public function getTermsVersion(): int
    {
        
        return $this->container['termsVersion'] ?? throw new \LogicException(sprintf('this %s holds no termsVersion, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets termsVersion.
     *
     * @param int $termsVersion The version of the terms presented to the end user during validation
     *
     * @return $this
     */
    public function setTermsVersion(int $termsVersion): static
    {
        if ($termsVersion === null) {
            throw new InvalidArgumentException('termsVersion of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['termsVersion'] = $termsVersion;

        return $this;
    }

    /**
     * The date contact data was validated, defaults to current date and time
     *
     * @return \DateTimeImmutable|null
     */
    public function getValidatedOn(): ?\DateTimeImmutable
    {
        
        return $this->container['validatedOn'];
        
    }

    /**
     * Sets validatedOn; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $validatedOn The date contact data was validated, defaults to current date and time
     *
     * @return $this
     */
    public function setValidatedOn(?\DateTimeInterface $validatedOn): static
    {
        if ($validatedOn === null) {
            // unset: left out of what is sent
            $this->container['validatedOn'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $validatedOn = $validatedOn === null ? null : \DateTimeImmutable::createFromInterface($validatedOn);
        $this->container['validatedOn'] = $validatedOn;

        return $this;
    }

    /**
     * The IP address of the client used to validate the contact
     *
     * @return string
     * @throws \LogicException when the model holds no validatedBy, which only a model built
     *         without it can lack
     */
    public function getValidatedBy(): string
    {
        
        return $this->container['validatedBy'] ?? throw new \LogicException(sprintf('this %s holds no validatedBy, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets validatedBy.
     *
     * @param string $validatedBy The IP address of the client used to validate the contact
     *
     * @return $this
     */
    public function setValidatedBy(string $validatedBy): static
    {
        if ($validatedBy === null) {
            throw new InvalidArgumentException('validatedBy of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['validatedBy'] = $validatedBy;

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


