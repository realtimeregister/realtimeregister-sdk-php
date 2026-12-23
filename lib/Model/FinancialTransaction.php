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
 * A financial transaction
 */
class FinancialTransaction implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'FinancialTransaction';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'date' => '\DateTime',
        'amount' => 'int',
        'processId' => 'int',
        'currency' => 'string',
        'customer' => 'string',
        'processAction' => 'string',
        'processType' => 'string',
        'processIdentifier' => 'string',
        'billables' => '\RealtimeRegister\Model\TransactionBillable[]',
        'chargesPerAccount' => 'array<string,int>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'date' => 'date-time',
        'amount' => 'int64',
        'processId' => 'int64',
        'currency' => null,
        'customer' => null,
        'processAction' => null,
        'processType' => null,
        'processIdentifier' => null,
        'billables' => null,
        'chargesPerAccount' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'date' => false,
        'amount' => false,
        'processId' => false,
        'currency' => false,
        'customer' => false,
        'processAction' => false,
        'processType' => false,
        'processIdentifier' => false,
        'billables' => false,
        'chargesPerAccount' => false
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
        'id',
        'date',
        'amount',
        'processId',
        'currency',
        'customer',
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
        'date' => 'date',
        'amount' => 'amount',
        'processId' => 'processId',
        'currency' => 'currency',
        'customer' => 'customer',
        'processAction' => 'processAction',
        'processType' => 'processType',
        'processIdentifier' => 'processIdentifier',
        'billables' => 'billables',
        'chargesPerAccount' => 'chargesPerAccount'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'date' => 'setDate',
        'amount' => 'setAmount',
        'processId' => 'setProcessId',
        'currency' => 'setCurrency',
        'customer' => 'setCustomer',
        'processAction' => 'setProcessAction',
        'processType' => 'setProcessType',
        'processIdentifier' => 'setProcessIdentifier',
        'billables' => 'setBillables',
        'chargesPerAccount' => 'setChargesPerAccount'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'date' => 'getDate',
        'amount' => 'getAmount',
        'processId' => 'getProcessId',
        'currency' => 'getCurrency',
        'customer' => 'getCustomer',
        'processAction' => 'getProcessAction',
        'processType' => 'getProcessType',
        'processIdentifier' => 'getProcessIdentifier',
        'billables' => 'getBillables',
        'chargesPerAccount' => 'getChargesPerAccount'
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
     * Pass what to set by name - `new FinancialTransaction(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The transaction ID
     * @param \DateTimeInterface|null $date The date the transaction was executed
     * @param int|null $amount The value of the transaction, in cents
     * @param int|null $processId The process ID
     * @param string|null $currency The currency of the transaction
     * @param string|null $customer The customer the transaction belongs to
     * @param string|null $processAction The action performed on the entity this process relates to (e.g. "create", "update", ...), left out when the process is not known, as for top-ups
     * @param string|null $processType The type of entity this process relates to (e.g. "domain", "contact", ...), left out when the process is not known, as for top-ups
     * @param string|null $processIdentifier The identifier of entity this process relates to (e.g. the domain name or contact handle), left out when the process is not known, as for top-ups
     * @param \RealtimeRegister\Model\TransactionBillable[]|null $billables The products billed in this transaction
     * @param array<string, mixed>|object|null $chargesPerAccount Account charges made for this transaction, map of currency and amount in cents
     */
    public function __construct(
        ?int $id = null,
        ?\DateTimeInterface $date = null,
        ?int $amount = null,
        ?int $processId = null,
        ?string $currency = null,
        ?string $customer = null,
        ?string $processAction = null,
        ?string $processType = null,
        ?string $processIdentifier = null,
        ?array $billables = null,
        array|object|null $chargesPerAccount = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['date'] ??= null;
        $this->container['amount'] ??= null;
        $this->container['processId'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['processAction'] ??= null;
        $this->container['processType'] ??= null;
        $this->container['processIdentifier'] ??= null;
        $this->container['billables'] ??= null;
        $this->container['chargesPerAccount'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($date !== null) {
            $this->setDate($date);
        }
        if ($amount !== null) {
            $this->setAmount($amount);
        }
        if ($processId !== null) {
            $this->setProcessId($processId);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($processAction !== null) {
            $this->setProcessAction($processAction);
        }
        if ($processType !== null) {
            $this->setProcessType($processType);
        }
        if ($processIdentifier !== null) {
            $this->setProcessIdentifier($processIdentifier);
        }
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($chargesPerAccount !== null) {
            $this->setChargesPerAccount($chargesPerAccount);
        }
    }


    /**
     * The transaction ID
     *
     * @return int
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): int
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param int $id The transaction ID
     *
     * @return $this
     */
    public function setId(int $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The date the transaction was executed
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no date, which only a model built
     *         without it can lack
     */
    public function getDate(): \DateTimeImmutable
    {
        
        return $this->container['date'] ?? throw new \LogicException(sprintf('this %s holds no date, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets date.
     *
     * @param \DateTimeInterface $date The date the transaction was executed
     *
     * @return $this
     */
    public function setDate(\DateTimeInterface $date): static
    {
        if ($date === null) {
            throw new InvalidArgumentException('date of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $date = $date === null ? null : \DateTimeImmutable::createFromInterface($date);
        $this->container['date'] = $date;

        return $this;
    }

    /**
     * The value of the transaction, in cents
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
     * @param int $amount The value of the transaction, in cents
     *
     * @return $this
     */
    public function setAmount(int $amount): static
    {
        if ($amount === null) {
            throw new InvalidArgumentException('amount of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['amount'] = $amount;

        return $this;
    }

    /**
     * The process ID
     *
     * @return int
     * @throws \LogicException when the model holds no processId, which only a model built
     *         without it can lack
     */
    public function getProcessId(): int
    {
        
        return $this->container['processId'] ?? throw new \LogicException(sprintf('this %s holds no processId, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets processId.
     *
     * @param int $processId The process ID
     *
     * @return $this
     */
    public function setProcessId(int $processId): static
    {
        if ($processId === null) {
            throw new InvalidArgumentException('processId of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['processId'] = $processId;

        return $this;
    }

    /**
     * The currency of the transaction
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
     * @param string $currency The currency of the transaction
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
     * The customer the transaction belongs to
     *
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
     * @param string $customer The customer the transaction belongs to
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The action performed on the entity this process relates to (e.g. "create", "update", ...), left out when the process is not known, as for top-ups
     *
     * @return string|null
     */
    public function getProcessAction(): ?string
    {
        
        return $this->container['processAction'];
        
    }

    /**
     * Sets processAction; null unsets it, and it is not sent.
     *
     * @param string|null $processAction The action performed on the entity this process relates to (e.g. "create", "update", ...), left out when the process is not known, as for top-ups
     *
     * @return $this
     */
    public function setProcessAction(?string $processAction): static
    {
        if ($processAction === null) {
            // unset: left out of what is sent
            $this->container['processAction'] = null;
            return $this;
        }
        $this->container['processAction'] = $processAction;

        return $this;
    }

    /**
     * The type of entity this process relates to (e.g. "domain", "contact", ...), left out when the process is not known, as for top-ups
     *
     * @return string|null
     */
    public function getProcessType(): ?string
    {
        
        return $this->container['processType'];
        
    }

    /**
     * Sets processType; null unsets it, and it is not sent.
     *
     * @param string|null $processType The type of entity this process relates to (e.g. "domain", "contact", ...), left out when the process is not known, as for top-ups
     *
     * @return $this
     */
    public function setProcessType(?string $processType): static
    {
        if ($processType === null) {
            // unset: left out of what is sent
            $this->container['processType'] = null;
            return $this;
        }
        $this->container['processType'] = $processType;

        return $this;
    }

    /**
     * The identifier of entity this process relates to (e.g. the domain name or contact handle), left out when the process is not known, as for top-ups
     *
     * @return string|null
     */
    public function getProcessIdentifier(): ?string
    {
        
        return $this->container['processIdentifier'];
        
    }

    /**
     * Sets processIdentifier; null unsets it, and it is not sent.
     *
     * @param string|null $processIdentifier The identifier of entity this process relates to (e.g. the domain name or contact handle), left out when the process is not known, as for top-ups
     *
     * @return $this
     */
    public function setProcessIdentifier(?string $processIdentifier): static
    {
        if ($processIdentifier === null) {
            // unset: left out of what is sent
            $this->container['processIdentifier'] = null;
            return $this;
        }
        $this->container['processIdentifier'] = $processIdentifier;

        return $this;
    }

    /**
     * The products billed in this transaction
     *
     * @return \RealtimeRegister\Model\TransactionBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\TransactionBillable[]|null $billables The products billed in this transaction
     *
     * @return $this
     */
    public function setBillables(?array $billables): static
    {
        if ($billables === null) {
            // unset: left out of what is sent
            $this->container['billables'] = null;
            return $this;
        }
        $this->container['billables'] = $billables;

        return $this;
    }

    /**
     * Account charges made for this transaction, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getChargesPerAccount(): array|object|null
    {
        
        return $this->container['chargesPerAccount'];
        
    }

    /**
     * Sets chargesPerAccount; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $chargesPerAccount Account charges made for this transaction, map of currency and amount in cents
     *
     * @return $this
     */
    public function setChargesPerAccount(array|object|null $chargesPerAccount): static
    {
        if ($chargesPerAccount === null) {
            // unset: left out of what is sent
            $this->container['chargesPerAccount'] = null;
            return $this;
        }
        $this->container['chargesPerAccount'] = $chargesPerAccount;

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


