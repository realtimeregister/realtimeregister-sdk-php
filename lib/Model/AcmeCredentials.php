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
 * The ACME external account binding credentials
 */
class AcmeCredentials implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'AcmeCredentials';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'directoryUrl' => 'string',
        'accountKey' => 'string',
        'hmacKey' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'directoryUrl' => null,
        'accountKey' => null,
        'hmacKey' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'directoryUrl' => false,
        'accountKey' => false,
        'hmacKey' => false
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
        'directoryUrl',
        'accountKey',
        'hmacKey',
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
        'directoryUrl' => 'directoryUrl',
        'accountKey' => 'accountKey',
        'hmacKey' => 'hmacKey'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'directoryUrl' => 'setDirectoryUrl',
        'accountKey' => 'setAccountKey',
        'hmacKey' => 'setHmacKey'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'directoryUrl' => 'getDirectoryUrl',
        'accountKey' => 'getAccountKey',
        'hmacKey' => 'getHmacKey'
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
     * Pass what to set by name - `new AcmeCredentials(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The ID of the subscription, only returned when the subscription is created
     * @param string|null $directoryUrl The ACME directory URL
     * @param string|null $accountKey Key identifier for the external account binding. Securely store this credential, it is only returned in this call.
     * @param string|null $hmacKey HMAC key for the external account binding. Securely store this credential, it is only returned in this call.
     */
    public function __construct(
        ?int $id = null,
        ?string $directoryUrl = null,
        ?string $accountKey = null,
        ?string $hmacKey = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['directoryUrl'] ??= null;
        $this->container['accountKey'] ??= null;
        $this->container['hmacKey'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($directoryUrl !== null) {
            $this->setDirectoryUrl($directoryUrl);
        }
        if ($accountKey !== null) {
            $this->setAccountKey($accountKey);
        }
        if ($hmacKey !== null) {
            $this->setHmacKey($hmacKey);
        }
    }


    /**
     * The ID of the subscription, only returned when the subscription is created
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        
        return $this->container['id'];
        
    }

    /**
     * Sets id; null unsets it, and it is not sent.
     *
     * @param int|null $id The ID of the subscription, only returned when the subscription is created
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        if ($id === null) {
            // unset: left out of what is sent
            $this->container['id'] = null;
            return $this;
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The ACME directory URL
     *
     * @return string
     * @throws \LogicException when the model holds no directoryUrl, which only a model built
     *         without it can lack
     */
    public function getDirectoryUrl(): string
    {
        
        return $this->container['directoryUrl'] ?? throw new \LogicException(sprintf('this %s holds no directoryUrl, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets directoryUrl.
     *
     * @param string $directoryUrl The ACME directory URL
     *
     * @return $this
     */
    public function setDirectoryUrl(string $directoryUrl): static
    {
        if ($directoryUrl === null) {
            throw new InvalidArgumentException('directoryUrl of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['directoryUrl'] = $directoryUrl;

        return $this;
    }

    /**
     * Key identifier for the external account binding. Securely store this credential, it is only returned in this call.
     *
     * @return string
     * @throws \LogicException when the model holds no accountKey, which only a model built
     *         without it can lack
     */
    public function getAccountKey(): string
    {
        
        return $this->container['accountKey'] ?? throw new \LogicException(sprintf('this %s holds no accountKey, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets accountKey.
     *
     * @param string $accountKey Key identifier for the external account binding. Securely store this credential, it is only returned in this call.
     *
     * @return $this
     */
    public function setAccountKey(string $accountKey): static
    {
        if ($accountKey === null) {
            throw new InvalidArgumentException('accountKey of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['accountKey'] = $accountKey;

        return $this;
    }

    /**
     * HMAC key for the external account binding. Securely store this credential, it is only returned in this call.
     *
     * @return string
     * @throws \LogicException when the model holds no hmacKey, which only a model built
     *         without it can lack
     */
    public function getHmacKey(): string
    {
        
        return $this->container['hmacKey'] ?? throw new \LogicException(sprintf('this %s holds no hmacKey, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets hmacKey.
     *
     * @param string $hmacKey HMAC key for the external account binding. Securely store this credential, it is only returned in this call.
     *
     * @return $this
     */
    public function setHmacKey(string $hmacKey): static
    {
        if ($hmacKey === null) {
            throw new InvalidArgumentException('hmacKey of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['hmacKey'] = $hmacKey;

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


