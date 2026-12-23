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
 * The command of a billing charge process.
 */
class ChargeCustomerCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ChargeCustomerCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'reason' => 'string',
        'processId' => 'int',
        'billables' => '\RealtimeRegister\Model\ChargeCustomerCommandBillable[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'reason' => null,
        'processId' => 'int64',
        'billables' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'reason' => false,
        'processId' => false,
        'billables' => false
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
        'reason',
        'billables',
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
        'reason' => 'reason',
        'processId' => 'processId',
        'billables' => 'billables'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'reason' => 'setReason',
        'processId' => 'setProcessId',
        'billables' => 'setBillables'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'reason' => 'getReason',
        'processId' => 'getProcessId',
        'billables' => 'getBillables'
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
     * Pass what to set by name - `new ChargeCustomerCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer
     * @param string|null $reason
     * @param int|null $processId
     * @param \RealtimeRegister\Model\ChargeCustomerCommandBillable[]|null $billables
     */
    public function __construct(
        ?string $customer = null,
        ?string $reason = null,
        ?int $processId = null,
        ?array $billables = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['reason'] ??= null;
        $this->container['processId'] ??= null;
        $this->container['billables'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($reason !== null) {
            $this->setReason($reason);
        }
        if ($processId !== null) {
            $this->setProcessId($processId);
        }
        if ($billables !== null) {
            $this->setBillables($billables);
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
            throw new InvalidArgumentException('invalid length for $customer of ChargeCustomerCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of ChargeCustomerCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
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
     * @return int|null
     */
    public function getProcessId(): ?int
    {
        
        return $this->container['processId'];
        
    }

    /**
     * Sets processId; null unsets it, and it is not sent.
     *
     * @param int|null $processId
     *
     * @return $this
     */
    public function setProcessId(?int $processId): static
    {
        if ($processId === null) {
            // unset: left out of what is sent
            $this->container['processId'] = null;
            return $this;
        }
        $this->container['processId'] = $processId;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ChargeCustomerCommandBillable[]
     * @throws \LogicException when the model holds no billables, which only a model built
     *         without it can lack
     */
    public function getBillables(): array
    {
        
        return $this->container['billables'] ?? throw new \LogicException(sprintf('this %s holds no billables, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets billables.
     *
     * @param \RealtimeRegister\Model\ChargeCustomerCommandBillable[] $billables
     *
     * @return $this
     */
    public function setBillables(array $billables): static
    {
        if ($billables === null) {
            throw new InvalidArgumentException('billables of ' . static::$openAPIModelName . ' cannot be null');
        }

        if ((count($billables) < 1)) {
            throw new InvalidArgumentException('invalid length for $billables of ChargeCustomerCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['billables'] = $billables;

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


