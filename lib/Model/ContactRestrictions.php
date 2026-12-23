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
 * Restrictions on a domain contact
 */
class ContactRestrictions implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactRestrictions';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'min' => 'int',
        'max' => 'int',
        'required' => 'bool',
        'organizationRequired' => 'bool',
        'organizationAllowed' => 'bool',
        'allowedCountries' => 'string[]',
        'scope' => '\RealtimeRegister\Model\ContactScope'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'min' => 'int32',
        'max' => 'int32',
        'required' => null,
        'organizationRequired' => null,
        'organizationAllowed' => null,
        'allowedCountries' => null,
        'scope' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'min' => false,
        'max' => false,
        'required' => false,
        'organizationRequired' => false,
        'organizationAllowed' => false,
        'allowedCountries' => false,
        'scope' => false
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
        'min',
        'max',
        'required',
        'organizationRequired',
        'organizationAllowed',
        'scope',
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
        'min' => 'min',
        'max' => 'max',
        'required' => 'required',
        'organizationRequired' => 'organizationRequired',
        'organizationAllowed' => 'organizationAllowed',
        'allowedCountries' => 'allowedCountries',
        'scope' => 'scope'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'min' => 'setMin',
        'max' => 'setMax',
        'required' => 'setRequired',
        'organizationRequired' => 'setOrganizationRequired',
        'organizationAllowed' => 'setOrganizationAllowed',
        'allowedCountries' => 'setAllowedCountries',
        'scope' => 'setScope'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'min' => 'getMin',
        'max' => 'getMax',
        'required' => 'getRequired',
        'organizationRequired' => 'getOrganizationRequired',
        'organizationAllowed' => 'getOrganizationAllowed',
        'allowedCountries' => 'getAllowedCountries',
        'scope' => 'getScope'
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
     * Pass what to set by name - `new ContactRestrictions(min: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $min Minimum amount of contacts to be supplied
     * @param int|null $max Maximum amount of contacts to be supplied
     * @param bool|null $required Whether the contact is required
     * @param bool|null $organizationRequired Is the contact required to be an organization
     * @param bool|null $organizationAllowed Is the contact allowed to be an organization
     * @param string[]|null $allowedCountries The countries allowed for the contact
     * @param \RealtimeRegister\Model\ContactScope|null $scope The scope for the usage of this contact
     */
    public function __construct(
        ?int $min = null,
        ?int $max = null,
        ?bool $required = null,
        ?bool $organizationRequired = null,
        ?bool $organizationAllowed = null,
        ?array $allowedCountries = null,
        ?\RealtimeRegister\Model\ContactScope $scope = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['min'] ??= null;
        $this->container['max'] ??= null;
        $this->container['required'] ??= null;
        $this->container['organizationRequired'] ??= null;
        $this->container['organizationAllowed'] ??= null;
        $this->container['allowedCountries'] ??= null;
        $this->container['scope'] ??= null;
        if ($min !== null) {
            $this->setMin($min);
        }
        if ($max !== null) {
            $this->setMax($max);
        }
        if ($required !== null) {
            $this->setRequired($required);
        }
        if ($organizationRequired !== null) {
            $this->setOrganizationRequired($organizationRequired);
        }
        if ($organizationAllowed !== null) {
            $this->setOrganizationAllowed($organizationAllowed);
        }
        if ($allowedCountries !== null) {
            $this->setAllowedCountries($allowedCountries);
        }
        if ($scope !== null) {
            $this->setScope($scope);
        }
    }


    /**
     * Minimum amount of contacts to be supplied
     *
     * @return int
     * @throws \LogicException when the model holds no min, which only a model built
     *         without it can lack
     */
    public function getMin(): int
    {
        
        return $this->container['min'] ?? throw new \LogicException(sprintf('this %s holds no min, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets min.
     *
     * @param int $min Minimum amount of contacts to be supplied
     *
     * @return $this
     */
    public function setMin(int $min): static
    {
        if ($min === null) {
            throw new InvalidArgumentException('min of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['min'] = $min;

        return $this;
    }

    /**
     * Maximum amount of contacts to be supplied
     *
     * @return int
     * @throws \LogicException when the model holds no max, which only a model built
     *         without it can lack
     */
    public function getMax(): int
    {
        
        return $this->container['max'] ?? throw new \LogicException(sprintf('this %s holds no max, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets max.
     *
     * @param int $max Maximum amount of contacts to be supplied
     *
     * @return $this
     */
    public function setMax(int $max): static
    {
        if ($max === null) {
            throw new InvalidArgumentException('max of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['max'] = $max;

        return $this;
    }

    /**
     * Whether the contact is required
     *
     * @return bool
     * @throws \LogicException when the model holds no required, which only a model built
     *         without it can lack
     */
    public function getRequired(): bool
    {
        
        return $this->container['required'] ?? throw new \LogicException(sprintf('this %s holds no required, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets required.
     *
     * @param bool $required Whether the contact is required
     *
     * @return $this
     */
    public function setRequired(bool $required): static
    {
        if ($required === null) {
            throw new InvalidArgumentException('required of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['required'] = $required;

        return $this;
    }

    /**
     * Is the contact required to be an organization
     *
     * @return bool
     * @throws \LogicException when the model holds no organizationRequired, which only a model built
     *         without it can lack
     */
    public function getOrganizationRequired(): bool
    {
        
        return $this->container['organizationRequired'] ?? throw new \LogicException(sprintf('this %s holds no organizationRequired, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets organizationRequired.
     *
     * @param bool $organizationRequired Is the contact required to be an organization
     *
     * @return $this
     */
    public function setOrganizationRequired(bool $organizationRequired): static
    {
        if ($organizationRequired === null) {
            throw new InvalidArgumentException('organizationRequired of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['organizationRequired'] = $organizationRequired;

        return $this;
    }

    /**
     * Is the contact allowed to be an organization
     *
     * @return bool
     * @throws \LogicException when the model holds no organizationAllowed, which only a model built
     *         without it can lack
     */
    public function getOrganizationAllowed(): bool
    {
        
        return $this->container['organizationAllowed'] ?? throw new \LogicException(sprintf('this %s holds no organizationAllowed, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets organizationAllowed.
     *
     * @param bool $organizationAllowed Is the contact allowed to be an organization
     *
     * @return $this
     */
    public function setOrganizationAllowed(bool $organizationAllowed): static
    {
        if ($organizationAllowed === null) {
            throw new InvalidArgumentException('organizationAllowed of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['organizationAllowed'] = $organizationAllowed;

        return $this;
    }

    /**
     * The countries allowed for the contact
     *
     * @return string[]|null
     */
    public function getAllowedCountries(): ?array
    {
        
        return $this->container['allowedCountries'];
        
    }

    /**
     * Sets allowedCountries; null unsets it, and it is not sent.
     *
     * @param string[]|null $allowedCountries The countries allowed for the contact
     *
     * @return $this
     */
    public function setAllowedCountries(?array $allowedCountries): static
    {
        if ($allowedCountries === null) {
            // unset: left out of what is sent
            $this->container['allowedCountries'] = null;
            return $this;
        }

        $this->container['allowedCountries'] = $allowedCountries;

        return $this;
    }

    /**
     * The scope for the usage of this contact
     *
     * @return \RealtimeRegister\Model\ContactScope
     * @throws \LogicException when the model holds no scope, which only a model built
     *         without it can lack
     */
    public function getScope(): \RealtimeRegister\Model\ContactScope
    {
        
        return $this->container['scope'] ?? throw new \LogicException(sprintf('this %s holds no scope, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets scope.
     *
     * @param \RealtimeRegister\Model\ContactScope $scope The scope for the usage of this contact
     *
     * @return $this
     */
    public function setScope(\RealtimeRegister\Model\ContactScope $scope): static
    {
        if ($scope === null) {
            throw new InvalidArgumentException('scope of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['scope'] = $scope;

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


