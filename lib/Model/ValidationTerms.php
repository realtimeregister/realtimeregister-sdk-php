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
 * Terms and conditions for a validation category
 */
class ValidationTerms implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ValidationTerms';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'version' => 'int',
        'validUntil' => '\DateTime',
        'terms' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'version' => 'int32',
        'validUntil' => 'date-time',
        'terms' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'version' => false,
        'validUntil' => false,
        'terms' => false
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
        'version',
        'terms',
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
        'version' => 'version',
        'validUntil' => 'validUntil',
        'terms' => 'terms'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'version' => 'setVersion',
        'validUntil' => 'setValidUntil',
        'terms' => 'setTerms'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'version' => 'getVersion',
        'validUntil' => 'getValidUntil',
        'terms' => 'getTerms'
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
     * Pass what to set by name - `new ValidationTerms(version: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $version The version of the terms and conditions
     * @param \DateTimeInterface|null $validUntil Expiry date of the terms and conditions
     * @param string|null $terms The content of the terms and conditions
     */
    public function __construct(
        ?int $version = null,
        ?\DateTimeInterface $validUntil = null,
        ?string $terms = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['version'] ??= null;
        $this->container['validUntil'] ??= null;
        $this->container['terms'] ??= null;
        if ($version !== null) {
            $this->setVersion($version);
        }
        if ($validUntil !== null) {
            $this->setValidUntil($validUntil);
        }
        if ($terms !== null) {
            $this->setTerms($terms);
        }
    }


    /**
     * The version of the terms and conditions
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
     * @param int $version The version of the terms and conditions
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
     * Expiry date of the terms and conditions
     *
     * @return \DateTimeImmutable|null
     */
    public function getValidUntil(): ?\DateTimeImmutable
    {
        
        return $this->container['validUntil'];
        
    }

    /**
     * Sets validUntil; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $validUntil Expiry date of the terms and conditions
     *
     * @return $this
     */
    public function setValidUntil(?\DateTimeInterface $validUntil): static
    {
        if ($validUntil === null) {
            // unset: left out of what is sent
            $this->container['validUntil'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $validUntil = $validUntil === null ? null : \DateTimeImmutable::createFromInterface($validUntil);
        $this->container['validUntil'] = $validUntil;

        return $this;
    }

    /**
     * The content of the terms and conditions
     *
     * @return string
     * @throws \LogicException when the model holds no terms, which only a model built
     *         without it can lack
     */
    public function getTerms(): string
    {
        
        return $this->container['terms'] ?? throw new \LogicException(sprintf('this %s holds no terms, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets terms.
     *
     * @param string $terms The content of the terms and conditions
     *
     * @return $this
     */
    public function setTerms(string $terms): static
    {
        if ($terms === null) {
            throw new InvalidArgumentException('terms of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['terms'] = $terms;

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


