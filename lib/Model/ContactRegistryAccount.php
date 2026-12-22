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
 * The contact object at a registry
 */
class ContactRegistryAccount implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactRegistryAccount';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'string',
        'authCode' => 'string',
        'roid' => 'string',
        'intendedUsage' => 'string[]',
        'registry' => 'string',
        'registryAccount' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => null,
        'authCode' => null,
        'roid' => null,
        'intendedUsage' => null,
        'registry' => null,
        'registryAccount' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'authCode' => false,
        'roid' => false,
        'intendedUsage' => false,
        'registry' => false,
        'registryAccount' => false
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
        'id',
        'registry',
        'registryAccount',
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
        'id' => 'id',
        'authCode' => 'authCode',
        'roid' => 'roid',
        'intendedUsage' => 'intendedUsage',
        'registry' => 'registry',
        'registryAccount' => 'registryAccount'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'authCode' => 'setAuthCode',
        'roid' => 'setRoid',
        'intendedUsage' => 'setIntendedUsage',
        'registry' => 'setRegistry',
        'registryAccount' => 'setRegistryAccount'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'authCode' => 'getAuthCode',
        'roid' => 'getRoid',
        'intendedUsage' => 'getIntendedUsage',
        'registry' => 'getRegistry',
        'registryAccount' => 'getRegistryAccount'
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
     * Pass what to set by name - `new ContactRegistryAccount(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $id The contact ID at the registry
     * @param string|null $authCode The auth code of the contact
     * @param string|null $roid The registry Repository Object Identifier
     * @param string[]|null $intendedUsage The allowed usages for this contact
     * @param string|null $registry The registry
     * @param string|null $registryAccount The registry account
     */
    public function __construct(
        ?string $id = null,
        ?string $authCode = null,
        ?string $roid = null,
        ?array $intendedUsage = null,
        ?string $registry = null,
        ?string $registryAccount = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['authCode'] ??= null;
        $this->container['roid'] ??= null;
        $this->container['intendedUsage'] ??= null;
        $this->container['registry'] ??= null;
        $this->container['registryAccount'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($authCode !== null) {
            $this->setAuthCode($authCode);
        }
        if ($roid !== null) {
            $this->setRoid($roid);
        }
        if ($intendedUsage !== null) {
            $this->setIntendedUsage($intendedUsage);
        }
        if ($registry !== null) {
            $this->setRegistry($registry);
        }
        if ($registryAccount !== null) {
            $this->setRegistryAccount($registryAccount);
        }
    }


    /**
     * The contact ID at the registry
     *
     * @return string
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): string
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param string $id The contact ID at the registry
     *
     * @return $this
     */
    public function setId(string $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The auth code of the contact
     *
     * @return string|null
     */
    public function getAuthCode(): ?string
    {
        
        return $this->container['authCode'];
        
    }

    /**
     * Sets authCode; null unsets it, and it is not sent.
     *
     * @param string|null $authCode The auth code of the contact
     *
     * @return $this
     */
    public function setAuthCode(?string $authCode): static
    {
        if ($authCode === null) {
            // unset: left out of what is sent
            $this->container['authCode'] = null;
            return $this;
        }
        $this->container['authCode'] = $authCode;

        return $this;
    }

    /**
     * The registry Repository Object Identifier
     *
     * @return string|null
     */
    public function getRoid(): ?string
    {
        
        return $this->container['roid'];
        
    }

    /**
     * Sets roid; null unsets it, and it is not sent.
     *
     * @param string|null $roid The registry Repository Object Identifier
     *
     * @return $this
     */
    public function setRoid(?string $roid): static
    {
        if ($roid === null) {
            // unset: left out of what is sent
            $this->container['roid'] = null;
            return $this;
        }
        $this->container['roid'] = $roid;

        return $this;
    }

    /**
     * The allowed usages for this contact
     *
     * @return string[]|null
     */
    public function getIntendedUsage(): ?array
    {
        
        return $this->container['intendedUsage'];
        
    }

    /**
     * Sets intendedUsage; null unsets it, and it is not sent.
     *
     * @param string[]|null $intendedUsage The allowed usages for this contact
     *
     * @return $this
     */
    public function setIntendedUsage(?array $intendedUsage): static
    {
        if ($intendedUsage === null) {
            // unset: left out of what is sent
            $this->container['intendedUsage'] = null;
            return $this;
        }
        $this->container['intendedUsage'] = $intendedUsage;

        return $this;
    }

    /**
     * The registry
     *
     * @return string
     * @throws \LogicException when the model holds no registry, which only a model built
     *         without it can lack
     */
    public function getRegistry(): string
    {
        
        return $this->container['registry'] ?? throw new \LogicException(sprintf('this %s holds no registry, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registry.
     *
     * @param string $registry The registry
     *
     * @return $this
     */
    public function setRegistry(string $registry): static
    {
        if ($registry === null) {
            throw new InvalidArgumentException('registry of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registry'] = $registry;

        return $this;
    }

    /**
     * The registry account
     *
     * @return string
     * @throws \LogicException when the model holds no registryAccount, which only a model built
     *         without it can lack
     */
    public function getRegistryAccount(): string
    {
        
        return $this->container['registryAccount'] ?? throw new \LogicException(sprintf('this %s holds no registryAccount, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registryAccount.
     *
     * @param string $registryAccount The registry account
     *
     * @return $this
     */
    public function setRegistryAccount(string $registryAccount): static
    {
        if ($registryAccount === null) {
            throw new InvalidArgumentException('registryAccount of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registryAccount'] = $registryAccount;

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


