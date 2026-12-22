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
 * The settings for webhook notifications
 */
class WebhookSettings implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'WebhookSettings';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'hmacKey' => 'bool',
        'username' => 'string',
        'password' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'hmacKey' => null,
        'username' => null,
        'password' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'hmacKey' => false,
        'username' => false,
        'password' => false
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
        'hmacKey' => 'hmacKey',
        'username' => 'username',
        'password' => 'password'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'hmacKey' => 'setHmacKey',
        'username' => 'setUsername',
        'password' => 'setPassword'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'hmacKey' => 'getHmacKey',
        'username' => 'getUsername',
        'password' => 'getPassword'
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
     * Pass what to set by name - `new WebhookSettings(hmacKey: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param bool|null $hmacKey Whether an HMAC key has been generated
     * @param string|null $username The username for authenticating webhook requests
     * @param string|null $password The password for authenticating webhook requests
     */
    public function __construct(
        ?bool $hmacKey = null,
        ?string $username = null,
        ?string $password = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['hmacKey'] ??= null;
        $this->container['username'] ??= null;
        $this->container['password'] ??= null;
        if ($hmacKey !== null) {
            $this->setHmacKey($hmacKey);
        }
        if ($username !== null) {
            $this->setUsername($username);
        }
        if ($password !== null) {
            $this->setPassword($password);
        }
    }


    /**
     * Whether an HMAC key has been generated
     *
     * @return bool
     * @throws \LogicException when the model holds no hmacKey, which only a model built
     *         without it can lack
     */
    public function getHmacKey(): bool
    {
        
        return $this->container['hmacKey'] ?? throw new \LogicException(sprintf('this %s holds no hmacKey, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets hmacKey.
     *
     * @param bool $hmacKey Whether an HMAC key has been generated
     *
     * @return $this
     */
    public function setHmacKey(bool $hmacKey): static
    {
        if ($hmacKey === null) {
            throw new InvalidArgumentException('hmacKey of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['hmacKey'] = $hmacKey;

        return $this;
    }

    /**
     * The username for authenticating webhook requests
     *
     * @return string|null
     */
    public function getUsername(): ?string
    {
        
        return $this->container['username'];
        
    }

    /**
     * Sets username; null unsets it, and it is not sent.
     *
     * @param string|null $username The username for authenticating webhook requests
     *
     * @return $this
     */
    public function setUsername(?string $username): static
    {
        if ($username === null) {
            // unset: left out of what is sent
            $this->container['username'] = null;
            return $this;
        }
        $this->container['username'] = $username;

        return $this;
    }

    /**
     * The password for authenticating webhook requests
     *
     * @return string|null
     */
    public function getPassword(): ?string
    {
        
        return $this->container['password'];
        
    }

    /**
     * Sets password; null unsets it, and it is not sent.
     *
     * @param string|null $password The password for authenticating webhook requests
     *
     * @return $this
     */
    public function setPassword(?string $password): static
    {
        if ($password === null) {
            // unset: left out of what is sent
            $this->container['password'] = null;
            return $this;
        }
        $this->container['password'] = $password;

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


