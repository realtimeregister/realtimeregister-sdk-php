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
 * TLD metadata
 */
class TldInfo implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'TldInfo';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'metadata' => '\RealtimeRegister\Model\TldMetadata',
        'provider' => 'string',
        'applicableFor' => 'string[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'metadata' => null,
        'provider' => null,
        'applicableFor' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'metadata' => false,
        'provider' => false,
        'applicableFor' => false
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
        'metadata',
        'provider',
        'applicableFor',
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
        'metadata' => 'metadata',
        'provider' => 'provider',
        'applicableFor' => 'applicableFor'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'metadata' => 'setMetadata',
        'provider' => 'setProvider',
        'applicableFor' => 'setApplicableFor'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'metadata' => 'getMetadata',
        'provider' => 'getProvider',
        'applicableFor' => 'getApplicableFor'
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
     * Pass what to set by name - `new TldInfo(metadata: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\TldMetadata|null $metadata The metadata for the TLD
     * @param string|null $provider The provider which offers this tld
     * @param string[]|null $applicableFor Domain extensions which have the same metadata, may contain multiple levels (e.g. "es" and "com.es")
     */
    public function __construct(
        ?\RealtimeRegister\Model\TldMetadata $metadata = null,
        ?string $provider = null,
        ?array $applicableFor = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['metadata'] ??= null;
        $this->container['provider'] ??= null;
        $this->container['applicableFor'] ??= null;
        if ($metadata !== null) {
            $this->setMetadata($metadata);
        }
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($applicableFor !== null) {
            $this->setApplicableFor($applicableFor);
        }
    }


    /**
     * The metadata for the TLD
     *
     * @return \RealtimeRegister\Model\TldMetadata
     * @throws \LogicException when the model holds no metadata, which only a model built
     *         without it can lack
     */
    public function getMetadata(): \RealtimeRegister\Model\TldMetadata
    {
        
        return $this->container['metadata'] ?? throw new \LogicException(sprintf('this %s holds no metadata, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets metadata.
     *
     * @param \RealtimeRegister\Model\TldMetadata $metadata The metadata for the TLD
     *
     * @return $this
     */
    public function setMetadata(\RealtimeRegister\Model\TldMetadata $metadata): static
    {
        if ($metadata === null) {
            throw new InvalidArgumentException('metadata of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['metadata'] = $metadata;

        return $this;
    }

    /**
     * The provider which offers this tld
     *
     * @return string
     * @throws \LogicException when the model holds no provider, which only a model built
     *         without it can lack
     */
    public function getProvider(): string
    {
        
        return $this->container['provider'] ?? throw new \LogicException(sprintf('this %s holds no provider, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets provider.
     *
     * @param string $provider The provider which offers this tld
     *
     * @return $this
     */
    public function setProvider(string $provider): static
    {
        if ($provider === null) {
            throw new InvalidArgumentException('provider of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['provider'] = $provider;

        return $this;
    }

    /**
     * Domain extensions which have the same metadata, may contain multiple levels (e.g. "es" and "com.es")
     *
     * @return string[]
     * @throws \LogicException when the model holds no applicableFor, which only a model built
     *         without it can lack
     */
    public function getApplicableFor(): array
    {
        
        return $this->container['applicableFor'] ?? throw new \LogicException(sprintf('this %s holds no applicableFor, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets applicableFor.
     *
     * @param string[] $applicableFor Domain extensions which have the same metadata, may contain multiple levels (e.g. "es" and "com.es")
     *
     * @return $this
     */
    public function setApplicableFor(array $applicableFor): static
    {
        if ($applicableFor === null) {
            throw new InvalidArgumentException('applicableFor of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['applicableFor'] = $applicableFor;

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


