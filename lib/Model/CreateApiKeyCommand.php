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
 * The command of a user createapikey process.
 */
class CreateApiKeyCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateApiKeyCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'loginName' => 'string',
        'description' => 'string',
        'api' => 'bool',
        'isproxy' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'loginName' => null,
        'description' => null,
        'api' => null,
        'isproxy' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'loginName' => false,
        'description' => false,
        'api' => false,
        'isproxy' => false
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
        'customer',
        'loginName',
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
        'customer' => 'customer',
        'loginName' => 'loginName',
        'description' => 'description',
        'api' => 'api',
        'isproxy' => 'isproxy'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'loginName' => 'setLoginName',
        'description' => 'setDescription',
        'api' => 'setApi',
        'isproxy' => 'setIsproxy'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'loginName' => 'getLoginName',
        'description' => 'getDescription',
        'api' => 'getApi',
        'isproxy' => 'getIsproxy'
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
     * Pass what to set by name - `new CreateApiKeyCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer
     * @param string|null $loginName
     * @param string|null $description
     * @param bool|null $api
     * @param bool|null $isproxy
     */
    public function __construct(
        ?string $customer = null,
        ?string $loginName = null,
        ?string $description = null,
        ?bool $api = null,
        ?bool $isproxy = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['loginName'] ??= null;
        $this->container['description'] ??= null;
        $this->container['api'] ??= null;
        $this->container['isproxy'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($loginName !== null) {
            $this->setLoginName($loginName);
        }
        if ($description !== null) {
            $this->setDescription($description);
        }
        if ($api !== null) {
            $this->setApi($api);
        }
        if ($isproxy !== null) {
            $this->setIsproxy($isproxy);
        }
    }


    /**
     * @return string
     * @throws \LogicException when the model holds no customer, which only a model built
     *         without it can lack
     */
    public function getCustomer(): string
    {
        
        return $this->container['customer'] ?? throw new \LogicException(sprintf('this %s holds no customer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customer.
     *
     * @param string $customer
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of CreateApiKeyCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of CreateApiKeyCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no loginName, which only a model built
     *         without it can lack
     */
    public function getLoginName(): string
    {
        
        return $this->container['loginName'] ?? throw new \LogicException(sprintf('this %s holds no loginName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets loginName.
     *
     * @param string $loginName
     *
     * @return $this
     */
    public function setLoginName(string $loginName): static
    {
        if ($loginName === null) {
            throw new InvalidArgumentException('loginName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($loginName) > 40)) {
            throw new InvalidArgumentException('invalid length for $loginName of CreateApiKeyCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($loginName) < 3)) {
            throw new InvalidArgumentException('invalid length for $loginName of CreateApiKeyCommand, must be bigger than or equal to 3.');
        }

        $this->container['loginName'] = $loginName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        
        return $this->container['description'];
        
    }

    /**
     * Sets description; null unsets it, and it is not sent.
     *
     * @param string|null $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        if ($description === null) {
            // unset: left out of what is sent
            $this->container['description'] = null;
            return $this;
        }
        $this->container['description'] = $description;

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


