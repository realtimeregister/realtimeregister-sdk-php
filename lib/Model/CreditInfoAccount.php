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
 * The credit for one currency account
 */
class CreditInfoAccount implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreditInfoAccount';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'currency' => 'string',
        'balance' => 'int',
        'reservation' => 'int',
        'locked' => 'int',
        'primary' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'currency' => null,
        'balance' => 'int64',
        'reservation' => 'int64',
        'locked' => 'int64',
        'primary' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'currency' => false,
        'balance' => false,
        'reservation' => false,
        'locked' => false,
        'primary' => false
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
        'currency',
        'balance',
        'reservation',
        'locked',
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
        'currency' => 'currency',
        'balance' => 'balance',
        'reservation' => 'reservation',
        'locked' => 'locked',
        'primary' => 'primary'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'currency' => 'setCurrency',
        'balance' => 'setBalance',
        'reservation' => 'setReservation',
        'locked' => 'setLocked',
        'primary' => 'setPrimary'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'currency' => 'getCurrency',
        'balance' => 'getBalance',
        'reservation' => 'getReservation',
        'locked' => 'getLocked',
        'primary' => 'getPrimary'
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
     * Pass what to set by name - `new CreditInfoAccount(currency: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $currency The currency
     * @param int|null $balance The balance in the specified currency account, in cents
     * @param int|null $reservation The reservation in the specified currency account, in cents. This corresponds to funds reserved for in-process transactions
     * @param int|null $locked The locked funds in the specified currency, in cents. This will get credited to the customers account when it gets approved by the authorised person
     * @param bool|null $primary Whether this is the primary currency account
     */
    public function __construct(
        ?string $currency = null,
        ?int $balance = null,
        ?int $reservation = null,
        ?int $locked = null,
        ?bool $primary = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['currency'] ??= null;
        $this->container['balance'] ??= null;
        $this->container['reservation'] ??= null;
        $this->container['locked'] ??= null;
        $this->container['primary'] ??= null;
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($balance !== null) {
            $this->setBalance($balance);
        }
        if ($reservation !== null) {
            $this->setReservation($reservation);
        }
        if ($locked !== null) {
            $this->setLocked($locked);
        }
        if ($primary !== null) {
            $this->setPrimary($primary);
        }
    }


    /**
     * The currency
     *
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
     * @param string $currency The currency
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
     * The balance in the specified currency account, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no balance, which only a model built
     *         without it can lack
     */
    public function getBalance(): int
    {
        
        return $this->container['balance'] ?? throw new \LogicException(sprintf('this %s holds no balance, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets balance.
     *
     * @param int $balance The balance in the specified currency account, in cents
     *
     * @return $this
     */
    public function setBalance(int $balance): static
    {
        if ($balance === null) {
            throw new InvalidArgumentException('balance of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['balance'] = $balance;

        return $this;
    }

    /**
     * The reservation in the specified currency account, in cents. This corresponds to funds reserved for in-process transactions
     *
     * @return int
     * @throws \LogicException when the model holds no reservation, which only a model built
     *         without it can lack
     */
    public function getReservation(): int
    {
        
        return $this->container['reservation'] ?? throw new \LogicException(sprintf('this %s holds no reservation, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets reservation.
     *
     * @param int $reservation The reservation in the specified currency account, in cents. This corresponds to funds reserved for in-process transactions
     *
     * @return $this
     */
    public function setReservation(int $reservation): static
    {
        if ($reservation === null) {
            throw new InvalidArgumentException('reservation of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['reservation'] = $reservation;

        return $this;
    }

    /**
     * The locked funds in the specified currency, in cents. This will get credited to the customers account when it gets approved by the authorised person
     *
     * @return int
     * @throws \LogicException when the model holds no locked, which only a model built
     *         without it can lack
     */
    public function getLocked(): int
    {
        
        return $this->container['locked'] ?? throw new \LogicException(sprintf('this %s holds no locked, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets locked.
     *
     * @param int $locked The locked funds in the specified currency, in cents. This will get credited to the customers account when it gets approved by the authorised person
     *
     * @return $this
     */
    public function setLocked(int $locked): static
    {
        if ($locked === null) {
            throw new InvalidArgumentException('locked of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['locked'] = $locked;

        return $this;
    }

    /**
     * Whether this is the primary currency account
     *
     * @return bool|null
     */
    public function getPrimary(): ?bool
    {
        
        return $this->container['primary'];
        
    }

    /**
     * Sets primary; null unsets it, and it is not sent.
     *
     * @param bool|null $primary Whether this is the primary currency account
     *
     * @return $this
     */
    public function setPrimary(?bool $primary): static
    {
        if ($primary === null) {
            // unset: left out of what is sent
            $this->container['primary'] = null;
            return $this;
        }
        $this->container['primary'] = $primary;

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


