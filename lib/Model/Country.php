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
 * A country
 */
class Country implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Country';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'postalCodePattern' => 'string',
        'postalCodeExample' => 'string',
        'code' => 'string',
        'name' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'postalCodePattern' => null,
        'postalCodeExample' => null,
        'code' => null,
        'name' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'postalCodePattern' => false,
        'postalCodeExample' => false,
        'code' => false,
        'name' => false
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
        'code',
        'name',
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
        'postalCodePattern' => 'postalCodePattern',
        'postalCodeExample' => 'postalCodeExample',
        'code' => 'code',
        'name' => 'name'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'postalCodePattern' => 'setPostalCodePattern',
        'postalCodeExample' => 'setPostalCodeExample',
        'code' => 'setCode',
        'name' => 'setName'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'postalCodePattern' => 'getPostalCodePattern',
        'postalCodeExample' => 'getPostalCodeExample',
        'code' => 'getCode',
        'name' => 'getName'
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
     * Pass what to set by name - `new Country(postalCodePattern: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $postalCodePattern The postal code validation regular expression pattern
     * @param string|null $postalCodeExample A example postal code
     * @param string|null $code The ISO 3166-1 alpha-2 country code
     * @param string|null $name The ISO 3166-1 english country name
     */
    public function __construct(
        ?string $postalCodePattern = null,
        ?string $postalCodeExample = null,
        ?string $code = null,
        ?string $name = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['postalCodePattern'] ??= null;
        $this->container['postalCodeExample'] ??= null;
        $this->container['code'] ??= null;
        $this->container['name'] ??= null;
        if ($postalCodePattern !== null) {
            $this->setPostalCodePattern($postalCodePattern);
        }
        if ($postalCodeExample !== null) {
            $this->setPostalCodeExample($postalCodeExample);
        }
        if ($code !== null) {
            $this->setCode($code);
        }
        if ($name !== null) {
            $this->setName($name);
        }
    }


    /**
     * The postal code validation regular expression pattern
     *
     * @return string|null
     */
    public function getPostalCodePattern(): ?string
    {
        
        return $this->container['postalCodePattern'];
        
    }

    /**
     * Sets postalCodePattern; null unsets it, and it is not sent.
     *
     * @param string|null $postalCodePattern The postal code validation regular expression pattern
     *
     * @return $this
     */
    public function setPostalCodePattern(?string $postalCodePattern): static
    {
        if ($postalCodePattern === null) {
            // unset: left out of what is sent
            $this->container['postalCodePattern'] = null;
            return $this;
        }
        $this->container['postalCodePattern'] = $postalCodePattern;

        return $this;
    }

    /**
     * A example postal code
     *
     * @return string|null
     */
    public function getPostalCodeExample(): ?string
    {
        
        return $this->container['postalCodeExample'];
        
    }

    /**
     * Sets postalCodeExample; null unsets it, and it is not sent.
     *
     * @param string|null $postalCodeExample A example postal code
     *
     * @return $this
     */
    public function setPostalCodeExample(?string $postalCodeExample): static
    {
        if ($postalCodeExample === null) {
            // unset: left out of what is sent
            $this->container['postalCodeExample'] = null;
            return $this;
        }
        $this->container['postalCodeExample'] = $postalCodeExample;

        return $this;
    }

    /**
     * The ISO 3166-1 alpha-2 country code
     *
     * @return string
     * @throws \LogicException when the model holds no code, which only a model built
     *         without it can lack
     */
    public function getCode(): string
    {
        
        return $this->container['code'] ?? throw new \LogicException(sprintf('this %s holds no code, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets code.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     *
     * @return $this
     */
    public function setCode(string $code): static
    {
        if ($code === null) {
            throw new InvalidArgumentException('code of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($code) > 2)) {
            throw new InvalidArgumentException('invalid length for $code of Country, must be smaller than or equal to 2.');
        }
        if ((mb_strlen($code) < 2)) {
            throw new InvalidArgumentException('invalid length for $code of Country, must be bigger than or equal to 2.');
        }

        $this->container['code'] = $code;

        return $this;
    }

    /**
     * The ISO 3166-1 english country name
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
     * @param string $name The ISO 3166-1 english country name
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


