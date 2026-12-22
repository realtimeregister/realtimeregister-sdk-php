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
 * The command of a billing credit process.
 */
class CreditPaymentCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreditPaymentCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'reason' => 'string',
        'chargeback' => 'bool',
        'amount' => 'int',
        'costs' => 'int',
        'allowNegativeBalance' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'reason' => null,
        'chargeback' => null,
        'amount' => 'int64',
        'costs' => 'int64',
        'allowNegativeBalance' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'reason' => false,
        'chargeback' => false,
        'amount' => false,
        'costs' => false,
        'allowNegativeBalance' => false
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
        'reason',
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
        'reason' => 'reason',
        'chargeback' => 'chargeback',
        'amount' => 'amount',
        'costs' => 'costs',
        'allowNegativeBalance' => 'allowNegativeBalance'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'reason' => 'setReason',
        'chargeback' => 'setChargeback',
        'amount' => 'setAmount',
        'costs' => 'setCosts',
        'allowNegativeBalance' => 'setAllowNegativeBalance'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'reason' => 'getReason',
        'chargeback' => 'getChargeback',
        'amount' => 'getAmount',
        'costs' => 'getCosts',
        'allowNegativeBalance' => 'getAllowNegativeBalance'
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
     * Pass what to set by name - `new CreditPaymentCommand(reason: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $reason
     * @param bool|null $chargeback
     * @param int|null $amount The amount to credit, in cents
     * @param int|null $costs The costs of the credit, in cents
     * @param bool|null $allowNegativeBalance
     */
    public function __construct(
        ?string $reason = null,
        ?bool $chargeback = null,
        ?int $amount = null,
        ?int $costs = null,
        ?bool $allowNegativeBalance = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['reason'] ??= null;
        $this->container['chargeback'] ??= null;
        $this->container['amount'] ??= null;
        $this->container['costs'] ??= null;
        $this->container['allowNegativeBalance'] ??= null;
        if ($reason !== null) {
            $this->setReason($reason);
        }
        if ($chargeback !== null) {
            $this->setChargeback($chargeback);
        }
        if ($amount !== null) {
            $this->setAmount($amount);
        }
        if ($costs !== null) {
            $this->setCosts($costs);
        }
        if ($allowNegativeBalance !== null) {
            $this->setAllowNegativeBalance($allowNegativeBalance);
        }
    }


    /**
     * @return string
     * @throws \LogicException when the model holds no reason, which only a model built
     *         without it can lack
     */
    public function getReason(): string
    {
        
        return $this->container['reason'] ?? throw new \LogicException(sprintf('this %s holds no reason, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets reason.
     *
     * @param string $reason
     *
     * @return $this
     */
    public function setReason(string $reason): static
    {
        if ($reason === null) {
            throw new InvalidArgumentException('reason of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['reason'] = $reason;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getChargeback(): ?bool
    {
        
        return $this->container['chargeback'];
        
    }

    /**
     * Sets chargeback; null unsets it, and it is not sent.
     *
     * @param bool|null $chargeback
     *
     * @return $this
     */
    public function setChargeback(?bool $chargeback): static
    {
        if ($chargeback === null) {
            // unset: left out of what is sent
            $this->container['chargeback'] = null;
            return $this;
        }
        $this->container['chargeback'] = $chargeback;

        return $this;
    }

    /**
     * The amount to credit, in cents
     *
     * @return int|null
     */
    public function getAmount(): ?int
    {
        
        return $this->container['amount'];
        
    }

    /**
     * Sets amount; null unsets it, and it is not sent.
     *
     * @param int|null $amount The amount to credit, in cents
     *
     * @return $this
     */
    public function setAmount(?int $amount): static
    {
        if ($amount === null) {
            // unset: left out of what is sent
            $this->container['amount'] = null;
            return $this;
        }
        $this->container['amount'] = $amount;

        return $this;
    }

    /**
     * The costs of the credit, in cents
     *
     * @return int|null
     */
    public function getCosts(): ?int
    {
        
        return $this->container['costs'];
        
    }

    /**
     * Sets costs; null unsets it, and it is not sent.
     *
     * @param int|null $costs The costs of the credit, in cents
     *
     * @return $this
     */
    public function setCosts(?int $costs): static
    {
        if ($costs === null) {
            // unset: left out of what is sent
            $this->container['costs'] = null;
            return $this;
        }
        $this->container['costs'] = $costs;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getAllowNegativeBalance(): ?bool
    {
        
        return $this->container['allowNegativeBalance'];
        
    }

    /**
     * Sets allowNegativeBalance; null unsets it, and it is not sent.
     *
     * @param bool|null $allowNegativeBalance
     *
     * @return $this
     */
    public function setAllowNegativeBalance(?bool $allowNegativeBalance): static
    {
        if ($allowNegativeBalance === null) {
            // unset: left out of what is sent
            $this->container['allowNegativeBalance'] = null;
            return $this;
        }
        $this->container['allowNegativeBalance'] = $allowNegativeBalance;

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


