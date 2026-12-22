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
 * The command of a contact sync process.
 */
class SyncContactCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SyncContactCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'registryName' => 'string',
        'registryAccountLoginName' => 'string',
        'registryAccountContactId' => 'string',
        'brand' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'registryName' => null,
        'registryAccountLoginName' => null,
        'registryAccountContactId' => null,
        'brand' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'registryName' => false,
        'registryAccountLoginName' => false,
        'registryAccountContactId' => false,
        'brand' => false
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
        'registryName' => 'registryName',
        'registryAccountLoginName' => 'registryAccountLoginName',
        'registryAccountContactId' => 'registryAccountContactId',
        'brand' => 'brand'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'registryName' => 'setRegistryName',
        'registryAccountLoginName' => 'setRegistryAccountLoginName',
        'registryAccountContactId' => 'setRegistryAccountContactId',
        'brand' => 'setBrand'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'registryName' => 'getRegistryName',
        'registryAccountLoginName' => 'getRegistryAccountLoginName',
        'registryAccountContactId' => 'getRegistryAccountContactId',
        'brand' => 'getBrand'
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
     * Pass what to set by name - `new SyncContactCommand(registryName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $registryName
     * @param string|null $registryAccountLoginName
     * @param string|null $registryAccountContactId
     * @param string|null $brand
     */
    public function __construct(
        ?string $registryName = null,
        ?string $registryAccountLoginName = null,
        ?string $registryAccountContactId = null,
        ?string $brand = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['registryName'] ??= null;
        $this->container['registryAccountLoginName'] ??= null;
        $this->container['registryAccountContactId'] ??= null;
        $this->container['brand'] ??= null;
        if ($registryName !== null) {
            $this->setRegistryName($registryName);
        }
        if ($registryAccountLoginName !== null) {
            $this->setRegistryAccountLoginName($registryAccountLoginName);
        }
        if ($registryAccountContactId !== null) {
            $this->setRegistryAccountContactId($registryAccountContactId);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
    }


    /**
     * @return string|null
     */
    public function getRegistryName(): ?string
    {
        
        return $this->container['registryName'];
        
    }

    /**
     * Sets registryName; null unsets it, and it is not sent.
     *
     * @param string|null $registryName
     *
     * @return $this
     */
    public function setRegistryName(?string $registryName): static
    {
        if ($registryName === null) {
            // unset: left out of what is sent
            $this->container['registryName'] = null;
            return $this;
        }
        $this->container['registryName'] = $registryName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistryAccountLoginName(): ?string
    {
        
        return $this->container['registryAccountLoginName'];
        
    }

    /**
     * Sets registryAccountLoginName; null unsets it, and it is not sent.
     *
     * @param string|null $registryAccountLoginName
     *
     * @return $this
     */
    public function setRegistryAccountLoginName(?string $registryAccountLoginName): static
    {
        if ($registryAccountLoginName === null) {
            // unset: left out of what is sent
            $this->container['registryAccountLoginName'] = null;
            return $this;
        }
        $this->container['registryAccountLoginName'] = $registryAccountLoginName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRegistryAccountContactId(): ?string
    {
        
        return $this->container['registryAccountContactId'];
        
    }

    /**
     * Sets registryAccountContactId; null unsets it, and it is not sent.
     *
     * @param string|null $registryAccountContactId
     *
     * @return $this
     */
    public function setRegistryAccountContactId(?string $registryAccountContactId): static
    {
        if ($registryAccountContactId === null) {
            // unset: left out of what is sent
            $this->container['registryAccountContactId'] = null;
            return $this;
        }
        $this->container['registryAccountContactId'] = $registryAccountContactId;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBrand(): ?string
    {
        
        return $this->container['brand'];
        
    }

    /**
     * Sets brand; null unsets it, and it is not sent.
     *
     * @param string|null $brand
     *
     * @return $this
     */
    public function setBrand(?string $brand): static
    {
        if ($brand === null) {
            // unset: left out of what is sent
            $this->container['brand'] = null;
            return $this;
        }
        if ((mb_strlen($brand) > 40)) {
            throw new InvalidArgumentException('invalid length for $brand of SyncContactCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($brand) < 3)) {
            throw new InvalidArgumentException('invalid length for $brand of SyncContactCommand, must be bigger than or equal to 3.');
        }

        $this->container['brand'] = $brand;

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


