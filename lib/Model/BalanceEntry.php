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
 * The balance of a registry account
 */
class BalanceEntry implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'BalanceEntry';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'loginName' => 'string',
        'provider' => 'string',
        'currency' => 'string',
        'currentBalance' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'loginName' => null,
        'provider' => null,
        'currency' => null,
        'currentBalance' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'loginName' => false,
        'provider' => false,
        'currency' => false,
        'currentBalance' => false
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
        'loginName' => 'loginName',
        'provider' => 'provider',
        'currency' => 'currency',
        'currentBalance' => 'currentBalance'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'loginName' => 'setLoginName',
        'provider' => 'setProvider',
        'currency' => 'setCurrency',
        'currentBalance' => 'setCurrentBalance'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'loginName' => 'getLoginName',
        'provider' => 'getProvider',
        'currency' => 'getCurrency',
        'currentBalance' => 'getCurrentBalance'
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
     * Pass what to set by name - `new BalanceEntry(loginName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $loginName The login name of the registry account
     * @param string|null $provider The provider of the registry account
     * @param string|null $currency The currency of the balance
     * @param int|null $currentBalance The current balance, in cents
     */
    public function __construct(
        ?string $loginName = null,
        ?string $provider = null,
        ?string $currency = null,
        ?int $currentBalance = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['loginName'] ??= null;
        $this->container['provider'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['currentBalance'] ??= null;
        if ($loginName !== null) {
            $this->setLoginName($loginName);
        }
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($currentBalance !== null) {
            $this->setCurrentBalance($currentBalance);
        }
    }


    /**
     * The login name of the registry account
     *
     * @return string|null
     */
    public function getLoginName(): ?string
    {
        
        return $this->container['loginName'];
        
    }

    /**
     * Sets loginName; null unsets it, and it is not sent.
     *
     * @param string|null $loginName The login name of the registry account
     *
     * @return $this
     */
    public function setLoginName(?string $loginName): static
    {
        if ($loginName === null) {
            // unset: left out of what is sent
            $this->container['loginName'] = null;
            return $this;
        }
        $this->container['loginName'] = $loginName;

        return $this;
    }

    /**
     * The provider of the registry account
     *
     * @return string|null
     */
    public function getProvider(): ?string
    {
        
        return $this->container['provider'];
        
    }

    /**
     * Sets provider; null unsets it, and it is not sent.
     *
     * @param string|null $provider The provider of the registry account
     *
     * @return $this
     */
    public function setProvider(?string $provider): static
    {
        if ($provider === null) {
            // unset: left out of what is sent
            $this->container['provider'] = null;
            return $this;
        }
        $this->container['provider'] = $provider;

        return $this;
    }

    /**
     * The currency of the balance
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        
        return $this->container['currency'];
        
    }

    /**
     * Sets currency; null unsets it, and it is not sent.
     *
     * @param string|null $currency The currency of the balance
     *
     * @return $this
     */
    public function setCurrency(?string $currency): static
    {
        if ($currency === null) {
            // unset: left out of what is sent
            $this->container['currency'] = null;
            return $this;
        }
        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * The current balance, in cents
     *
     * @return int|null
     */
    public function getCurrentBalance(): ?int
    {
        
        return $this->container['currentBalance'];
        
    }

    /**
     * Sets currentBalance; null unsets it, and it is not sent.
     *
     * @param int|null $currentBalance The current balance, in cents
     *
     * @return $this
     */
    public function setCurrentBalance(?int $currentBalance): static
    {
        if ($currentBalance === null) {
            // unset: left out of what is sent
            $this->container['currentBalance'] = null;
            return $this;
        }
        $this->container['currentBalance'] = $currentBalance;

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


