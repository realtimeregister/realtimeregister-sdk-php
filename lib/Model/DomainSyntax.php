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
 * Syntax restrictions on the domain name
 */
class DomainSyntax implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DomainSyntax';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'minLength' => 'int',
        'maxLength' => 'int',
        'idnType' => '\RealtimeRegister\Model\IdnType',
        'allowedCharacters' => 'string',
        'languageCodes' => 'array<string,\RealtimeRegister\Model\LanguageCode>',
        'idnSupport' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'minLength' => 'int32',
        'maxLength' => 'int32',
        'idnType' => null,
        'allowedCharacters' => null,
        'languageCodes' => null,
        'idnSupport' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'minLength' => false,
        'maxLength' => false,
        'idnType' => false,
        'allowedCharacters' => false,
        'languageCodes' => false,
        'idnSupport' => false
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
        'minLength',
        'maxLength',
        'idnSupport',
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
        'minLength' => 'minLength',
        'maxLength' => 'maxLength',
        'idnType' => 'idnType',
        'allowedCharacters' => 'allowedCharacters',
        'languageCodes' => 'languageCodes',
        'idnSupport' => 'idnSupport'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'minLength' => 'setMinLength',
        'maxLength' => 'setMaxLength',
        'idnType' => 'setIdnType',
        'allowedCharacters' => 'setAllowedCharacters',
        'languageCodes' => 'setLanguageCodes',
        'idnSupport' => 'setIdnSupport'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'minLength' => 'getMinLength',
        'maxLength' => 'getMaxLength',
        'idnType' => 'getIdnType',
        'allowedCharacters' => 'getAllowedCharacters',
        'languageCodes' => 'getLanguageCodes',
        'idnSupport' => 'getIdnSupport'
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
     * Pass what to set by name - `new DomainSyntax(minLength: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $minLength The minimum length of the domain name
     * @param int|null $maxLength The maximum length of the domain name
     * @param \RealtimeRegister\Model\IdnType|null $idnType The IDN standard the TLD applies
     * @param string|null $allowedCharacters The characters allowed in the domain name
     * @param array<string, mixed>|object|null $languageCodes The language codes supported by the TLD, keyed by language code
     * @param bool|null $idnSupport Whether the TLD supports internationalized domain names
     */
    public function __construct(
        ?int $minLength = null,
        ?int $maxLength = null,
        ?\RealtimeRegister\Model\IdnType $idnType = null,
        ?string $allowedCharacters = null,
        array|object|null $languageCodes = null,
        ?bool $idnSupport = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['minLength'] ??= null;
        $this->container['maxLength'] ??= null;
        $this->container['idnType'] ??= null;
        $this->container['allowedCharacters'] ??= null;
        $this->container['languageCodes'] ??= null;
        $this->container['idnSupport'] ??= null;
        if ($minLength !== null) {
            $this->setMinLength($minLength);
        }
        if ($maxLength !== null) {
            $this->setMaxLength($maxLength);
        }
        if ($idnType !== null) {
            $this->setIdnType($idnType);
        }
        if ($allowedCharacters !== null) {
            $this->setAllowedCharacters($allowedCharacters);
        }
        if ($languageCodes !== null) {
            $this->setLanguageCodes($languageCodes);
        }
        if ($idnSupport !== null) {
            $this->setIdnSupport($idnSupport);
        }
    }


    /**
     * The minimum length of the domain name
     *
     * @return int
     * @throws \LogicException when the model holds no minLength, which only a model built
     *         without it can lack
     */
    public function getMinLength(): int
    {
        
        return $this->container['minLength'] ?? throw new \LogicException(sprintf('this %s holds no minLength, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets minLength.
     *
     * @param int $minLength The minimum length of the domain name
     *
     * @return $this
     */
    public function setMinLength(int $minLength): static
    {
        if ($minLength === null) {
            throw new InvalidArgumentException('minLength of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['minLength'] = $minLength;

        return $this;
    }

    /**
     * The maximum length of the domain name
     *
     * @return int
     * @throws \LogicException when the model holds no maxLength, which only a model built
     *         without it can lack
     */
    public function getMaxLength(): int
    {
        
        return $this->container['maxLength'] ?? throw new \LogicException(sprintf('this %s holds no maxLength, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets maxLength.
     *
     * @param int $maxLength The maximum length of the domain name
     *
     * @return $this
     */
    public function setMaxLength(int $maxLength): static
    {
        if ($maxLength === null) {
            throw new InvalidArgumentException('maxLength of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['maxLength'] = $maxLength;

        return $this;
    }

    /**
     * The IDN standard the TLD applies
     *
     * @return \RealtimeRegister\Model\IdnType|null
     */
    public function getIdnType(): ?\RealtimeRegister\Model\IdnType
    {
        
        return $this->container['idnType'];
        
    }

    /**
     * Sets idnType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\IdnType|null $idnType The IDN standard the TLD applies
     *
     * @return $this
     */
    public function setIdnType(?\RealtimeRegister\Model\IdnType $idnType): static
    {
        if ($idnType === null) {
            // unset: left out of what is sent
            $this->container['idnType'] = null;
            return $this;
        }
        $this->container['idnType'] = $idnType;

        return $this;
    }

    /**
     * The characters allowed in the domain name
     *
     * @return string|null
     */
    public function getAllowedCharacters(): ?string
    {
        
        return $this->container['allowedCharacters'];
        
    }

    /**
     * Sets allowedCharacters; null unsets it, and it is not sent.
     *
     * @param string|null $allowedCharacters The characters allowed in the domain name
     *
     * @return $this
     */
    public function setAllowedCharacters(?string $allowedCharacters): static
    {
        if ($allowedCharacters === null) {
            // unset: left out of what is sent
            $this->container['allowedCharacters'] = null;
            return $this;
        }
        $this->container['allowedCharacters'] = $allowedCharacters;

        return $this;
    }

    /**
     * The language codes supported by the TLD, keyed by language code
     *
     * @return array<string, mixed>|object|null
     */
    public function getLanguageCodes(): array|object|null
    {
        
        return $this->container['languageCodes'];
        
    }

    /**
     * Sets languageCodes; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $languageCodes The language codes supported by the TLD, keyed by language code
     *
     * @return $this
     */
    public function setLanguageCodes(array|object|null $languageCodes): static
    {
        if ($languageCodes === null) {
            // unset: left out of what is sent
            $this->container['languageCodes'] = null;
            return $this;
        }
        $this->container['languageCodes'] = $languageCodes;

        return $this;
    }

    /**
     * Whether the TLD supports internationalized domain names
     *
     * @return bool
     * @throws \LogicException when the model holds no idnSupport, which only a model built
     *         without it can lack
     */
    public function getIdnSupport(): bool
    {
        
        return $this->container['idnSupport'] ?? throw new \LogicException(sprintf('this %s holds no idnSupport, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets idnSupport.
     *
     * @param bool $idnSupport Whether the TLD supports internationalized domain names
     *
     * @return $this
     */
    public function setIdnSupport(bool $idnSupport): static
    {
        if ($idnSupport === null) {
            throw new InvalidArgumentException('idnSupport of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['idnSupport'] = $idnSupport;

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


