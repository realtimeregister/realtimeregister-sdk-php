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
 * The command of a billing deposit process.
 */
class CreateDepositCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateDepositCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'amount' => 'int',
        'currency' => 'string',
        'method' => '\RealtimeRegister\Model\PaymentMethod',
        'reference' => 'string',
        'userIp' => 'string',
        'paymentCurrency' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'amount' => 'int64',
        'currency' => null,
        'method' => null,
        'reference' => null,
        'userIp' => null,
        'paymentCurrency' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'amount' => false,
        'currency' => false,
        'method' => false,
        'reference' => false,
        'userIp' => false,
        'paymentCurrency' => false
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
        'amount',
        'currency',
        'method',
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
        'amount' => 'amount',
        'currency' => 'currency',
        'method' => 'method',
        'reference' => 'reference',
        'userIp' => 'userIp',
        'paymentCurrency' => 'paymentCurrency'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'amount' => 'setAmount',
        'currency' => 'setCurrency',
        'method' => 'setMethod',
        'reference' => 'setReference',
        'userIp' => 'setUserIp',
        'paymentCurrency' => 'setPaymentCurrency'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'amount' => 'getAmount',
        'currency' => 'getCurrency',
        'method' => 'getMethod',
        'reference' => 'getReference',
        'userIp' => 'getUserIp',
        'paymentCurrency' => 'getPaymentCurrency'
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
     * Pass what to set by name - `new CreateDepositCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer
     * @param int|null $amount The amount to deposit, in cents
     * @param string|null $currency
     * @param \RealtimeRegister\Model\PaymentMethod|null $method
     * @param string|null $reference
     * @param string|null $userIp
     * @param string|null $paymentCurrency
     */
    public function __construct(
        ?string $customer = null,
        ?int $amount = null,
        ?string $currency = null,
        ?\RealtimeRegister\Model\PaymentMethod $method = null,
        ?string $reference = null,
        ?string $userIp = null,
        ?string $paymentCurrency = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['amount'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['method'] ??= null;
        $this->container['reference'] ??= null;
        $this->container['userIp'] ??= null;
        $this->container['paymentCurrency'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($amount !== null) {
            $this->setAmount($amount);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($method !== null) {
            $this->setMethod($method);
        }
        if ($reference !== null) {
            $this->setReference($reference);
        }
        if ($userIp !== null) {
            $this->setUserIp($userIp);
        }
        if ($paymentCurrency !== null) {
            $this->setPaymentCurrency($paymentCurrency);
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
            throw new InvalidArgumentException('invalid length for $customer of CreateDepositCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of CreateDepositCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The amount to deposit, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no amount, which only a model built
     *         without it can lack
     */
    public function getAmount(): int
    {
        
        return $this->container['amount'] ?? throw new \LogicException(sprintf('this %s holds no amount, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets amount.
     *
     * @param int $amount The amount to deposit, in cents
     *
     * @return $this
     */
    public function setAmount(int $amount): static
    {
        if ($amount === null) {
            throw new InvalidArgumentException('amount of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($amount > 9223372036854775807)) {
            throw new InvalidArgumentException('invalid value for $amount of CreateDepositCommand, must be smaller than or equal to 9223372036854775807.');
        }
        if (($amount < 1)) {
            throw new InvalidArgumentException('invalid value for $amount of CreateDepositCommand, must be bigger than or equal to 1.');
        }

        $this->container['amount'] = $amount;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no currency, which only a model built
     *         without it can lack
     */
    public function getCurrency(): string
    {
        
        return $this->container['currency'] ?? throw new \LogicException(sprintf('this %s holds no currency, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets currency.
     *
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency(string $currency): static
    {
        if ($currency === null) {
            throw new InvalidArgumentException('currency of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\PaymentMethod
     * @throws \LogicException when the model holds no method, which only a model built
     *         without it can lack
     */
    public function getMethod(): \RealtimeRegister\Model\PaymentMethod
    {
        
        return $this->container['method'] ?? throw new \LogicException(sprintf('this %s holds no method, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets method.
     *
     * @param \RealtimeRegister\Model\PaymentMethod $method
     *
     * @return $this
     */
    public function setMethod(\RealtimeRegister\Model\PaymentMethod $method): static
    {
        if ($method === null) {
            throw new InvalidArgumentException('method of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['method'] = $method;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        
        return $this->container['reference'];
        
    }

    /**
     * Sets reference; null unsets it, and it is not sent.
     *
     * @param string|null $reference
     *
     * @return $this
     */
    public function setReference(?string $reference): static
    {
        if ($reference === null) {
            // unset: left out of what is sent
            $this->container['reference'] = null;
            return $this;
        }
        $this->container['reference'] = $reference;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getUserIp(): ?string
    {
        
        return $this->container['userIp'];
        
    }

    /**
     * Sets userIp; null unsets it, and it is not sent.
     *
     * @param string|null $userIp
     *
     * @return $this
     */
    public function setUserIp(?string $userIp): static
    {
        if ($userIp === null) {
            // unset: left out of what is sent
            $this->container['userIp'] = null;
            return $this;
        }
        $this->container['userIp'] = $userIp;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPaymentCurrency(): ?string
    {
        
        return $this->container['paymentCurrency'];
        
    }

    /**
     * Sets paymentCurrency; null unsets it, and it is not sent.
     *
     * @param string|null $paymentCurrency
     *
     * @return $this
     */
    public function setPaymentCurrency(?string $paymentCurrency): static
    {
        if ($paymentCurrency === null) {
            // unset: left out of what is sent
            $this->container['paymentCurrency'] = null;
            return $this;
        }
        $this->container['paymentCurrency'] = $paymentCurrency;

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


