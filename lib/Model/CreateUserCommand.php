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
 * The command of a user create process.
 */
class CreateUserCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateUserCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'fullName' => 'string',
        'email' => 'string',
        'language' => '\RealtimeRegister\Model\Language',
        'api' => 'bool',
        'web' => 'bool',
        'isproxy' => 'bool',
        'roles' => 'string[]',
        'whitelist' => 'string[]',
        'mfaForced' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'fullName' => null,
        'email' => null,
        'language' => null,
        'api' => null,
        'web' => null,
        'isproxy' => null,
        'roles' => null,
        'whitelist' => null,
        'mfaForced' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'fullName' => false,
        'email' => false,
        'language' => false,
        'api' => false,
        'web' => false,
        'isproxy' => false,
        'roles' => false,
        'whitelist' => false,
        'mfaForced' => false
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
        'fullName',
        'email',
        'language',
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
        'fullName' => 'fullName',
        'email' => 'email',
        'language' => 'language',
        'api' => 'api',
        'web' => 'web',
        'isproxy' => 'isproxy',
        'roles' => 'roles',
        'whitelist' => 'whitelist',
        'mfaForced' => 'mfaForced'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'fullName' => 'setFullName',
        'email' => 'setEmail',
        'language' => 'setLanguage',
        'api' => 'setApi',
        'web' => 'setWeb',
        'isproxy' => 'setIsproxy',
        'roles' => 'setRoles',
        'whitelist' => 'setWhitelist',
        'mfaForced' => 'setMfaForced'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'fullName' => 'getFullName',
        'email' => 'getEmail',
        'language' => 'getLanguage',
        'api' => 'getApi',
        'web' => 'getWeb',
        'isproxy' => 'getIsproxy',
        'roles' => 'getRoles',
        'whitelist' => 'getWhitelist',
        'mfaForced' => 'getMfaForced'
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
     * Pass what to set by name - `new CreateUserCommand(fullName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $fullName
     * @param string|null $email
     * @param \RealtimeRegister\Model\Language|null $language
     * @param bool|null $api
     * @param bool|null $web
     * @param bool|null $isproxy
     * @param string[]|null $roles
     * @param string[]|null $whitelist
     * @param bool|null $mfaForced
     */
    public function __construct(
        ?string $fullName = null,
        ?string $email = null,
        ?\RealtimeRegister\Model\Language $language = null,
        ?bool $api = null,
        ?bool $web = null,
        ?bool $isproxy = null,
        ?array $roles = null,
        ?array $whitelist = null,
        ?bool $mfaForced = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['fullName'] ??= null;
        $this->container['email'] ??= null;
        $this->container['language'] ??= null;
        $this->container['api'] ??= null;
        $this->container['web'] ??= null;
        $this->container['isproxy'] ??= null;
        $this->container['roles'] ??= null;
        $this->container['whitelist'] ??= null;
        $this->container['mfaForced'] ??= null;
        if ($fullName !== null) {
            $this->setFullName($fullName);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($language !== null) {
            $this->setLanguage($language);
        }
        if ($api !== null) {
            $this->setApi($api);
        }
        if ($web !== null) {
            $this->setWeb($web);
        }
        if ($isproxy !== null) {
            $this->setIsproxy($isproxy);
        }
        if ($roles !== null) {
            $this->setRoles($roles);
        }
        if ($whitelist !== null) {
            $this->setWhitelist($whitelist);
        }
        if ($mfaForced !== null) {
            $this->setMfaForced($mfaForced);
        }
    }


    /**
     * @return string
     * @throws \LogicException when the model holds no fullName, which only a model built
     *         without it can lack
     */
    public function getFullName(): string
    {
        
        return $this->container['fullName'] ?? throw new \LogicException(sprintf('this %s holds no fullName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets fullName.
     *
     * @param string $fullName
     *
     * @return $this
     */
    public function setFullName(string $fullName): static
    {
        if ($fullName === null) {
            throw new InvalidArgumentException('fullName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['fullName'] = $fullName;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no email, which only a model built
     *         without it can lack
     */
    public function getEmail(): string
    {
        
        return $this->container['email'] ?? throw new \LogicException(sprintf('this %s holds no email, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets email.
     *
     * @param string $email
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of CreateUserCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CreateUserCommand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\Language
     * @throws \LogicException when the model holds no language, which only a model built
     *         without it can lack
     */
    public function getLanguage(): \RealtimeRegister\Model\Language
    {
        
        return $this->container['language'] ?? throw new \LogicException(sprintf('this %s holds no language, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets language.
     *
     * @param \RealtimeRegister\Model\Language $language
     *
     * @return $this
     */
    public function setLanguage(\RealtimeRegister\Model\Language $language): static
    {
        if ($language === null) {
            throw new InvalidArgumentException('language of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['language'] = $language;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getApi(): ?bool
    {
        
        return $this->container['api'];
        
    }

    /**
     * Sets api; null unsets it, and it is not sent.
     *
     * @param bool|null $api
     *
     * @return $this
     */
    public function setApi(?bool $api): static
    {
        if ($api === null) {
            // unset: left out of what is sent
            $this->container['api'] = null;
            return $this;
        }
        $this->container['api'] = $api;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getWeb(): ?bool
    {
        
        return $this->container['web'];
        
    }

    /**
     * Sets web; null unsets it, and it is not sent.
     *
     * @param bool|null $web
     *
     * @return $this
     */
    public function setWeb(?bool $web): static
    {
        if ($web === null) {
            // unset: left out of what is sent
            $this->container['web'] = null;
            return $this;
        }
        $this->container['web'] = $web;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getIsproxy(): ?bool
    {
        
        return $this->container['isproxy'];
        
    }

    /**
     * Sets isproxy; null unsets it, and it is not sent.
     *
     * @param bool|null $isproxy
     *
     * @return $this
     */
    public function setIsproxy(?bool $isproxy): static
    {
        if ($isproxy === null) {
            // unset: left out of what is sent
            $this->container['isproxy'] = null;
            return $this;
        }
        $this->container['isproxy'] = $isproxy;

        return $this;
    }

    /**
     * @return string[]|null
     */
    public function getRoles(): ?array
    {
        
        return $this->container['roles'];
        
    }

    /**
     * Sets roles; null unsets it, and it is not sent.
     *
     * @param string[]|null $roles
     *
     * @return $this
     */
    public function setRoles(?array $roles): static
    {
        if ($roles === null) {
            // unset: left out of what is sent
            $this->container['roles'] = null;
            return $this;
        }

        $this->container['roles'] = $roles;

        return $this;
    }

    /**
     * @return string[]|null
     */
    public function getWhitelist(): ?array
    {
        
        return $this->container['whitelist'];
        
    }

    /**
     * Sets whitelist; null unsets it, and it is not sent.
     *
     * @param string[]|null $whitelist
     *
     * @return $this
     */
    public function setWhitelist(?array $whitelist): static
    {
        if ($whitelist === null) {
            // unset: left out of what is sent
            $this->container['whitelist'] = null;
            return $this;
        }
        if ((count($whitelist) > 5)) {
            throw new InvalidArgumentException('invalid value for $whitelist of CreateUserCommand, number of items must be less than or equal to 5.');
        }
        $this->container['whitelist'] = $whitelist;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getMfaForced(): ?bool
    {
        
        return $this->container['mfaForced'];
        
    }

    /**
     * Sets mfaForced; null unsets it, and it is not sent.
     *
     * @param bool|null $mfaForced
     *
     * @return $this
     */
    public function setMfaForced(?bool $mfaForced): static
    {
        if ($mfaForced === null) {
            // unset: left out of what is sent
            $this->container['mfaForced'] = null;
            return $this;
        }
        $this->container['mfaForced'] = $mfaForced;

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


