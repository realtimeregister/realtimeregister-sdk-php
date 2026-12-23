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
 * The command of a registry-contact delete process.
 */
class DeleteContactRegistryAccountCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DeleteContactRegistryAccountCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'registry' => 'string',
        'registryAccount' => 'string',
        'registryAccountContactId' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'registry' => null,
        'registryAccount' => null,
        'registryAccountContactId' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'registry' => false,
        'registryAccount' => false,
        'registryAccountContactId' => false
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
        'registry',
        'registryAccount',
        'registryAccountContactId',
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
        'registry' => 'registry',
        'registryAccount' => 'registryAccount',
        'registryAccountContactId' => 'registryAccountContactId'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'registry' => 'setRegistry',
        'registryAccount' => 'setRegistryAccount',
        'registryAccountContactId' => 'setRegistryAccountContactId'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'registry' => 'getRegistry',
        'registryAccount' => 'getRegistryAccount',
        'registryAccountContactId' => 'getRegistryAccountContactId'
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
     * Pass what to set by name - `new DeleteContactRegistryAccountCommand(registry: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $registry
     * @param string|null $registryAccount
     * @param string|null $registryAccountContactId
     */
    public function __construct(
        ?string $registry = null,
        ?string $registryAccount = null,
        ?string $registryAccountContactId = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['registry'] ??= null;
        $this->container['registryAccount'] ??= null;
        $this->container['registryAccountContactId'] ??= null;
        if ($registry !== null) {
            $this->setRegistry($registry);
        }
        if ($registryAccount !== null) {
            $this->setRegistryAccount($registryAccount);
        }
        if ($registryAccountContactId !== null) {
            $this->setRegistryAccountContactId($registryAccountContactId);
        }
    }


    /**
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
     * @param string $registry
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
     * @param string $registryAccount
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
     * @return string
     * @throws \LogicException when the model holds no registryAccountContactId, which only a model built
     *         without it can lack
     */
    public function getRegistryAccountContactId(): string
    {
        
        return $this->container['registryAccountContactId'] ?? throw new \LogicException(sprintf('this %s holds no registryAccountContactId, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registryAccountContactId.
     *
     * @param string $registryAccountContactId
     *
     * @return $this
     */
    public function setRegistryAccountContactId(string $registryAccountContactId): static
    {
        if ($registryAccountContactId === null) {
            throw new InvalidArgumentException('registryAccountContactId of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registryAccountContactId'] = $registryAccountContactId;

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


