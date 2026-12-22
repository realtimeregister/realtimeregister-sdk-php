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
 * Response returned when transferring a domain.
 */
class TransferDomainResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'TransferDomainResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'domainName' => 'string',
        'expiryDate' => '\DateTime',
        'requestedDate' => '\DateTime',
        'actionDate' => '\DateTime',
        'registrar' => 'string',
        'type' => 'string',
        'log' => '\RealtimeRegister\Model\ProcessLog[]',
        'processId' => 'int',
        'status' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'domainName' => null,
        'expiryDate' => 'date-time',
        'requestedDate' => 'date-time',
        'actionDate' => 'date-time',
        'registrar' => null,
        'type' => null,
        'log' => null,
        'processId' => 'int64',
        'status' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'domainName' => false,
        'expiryDate' => false,
        'requestedDate' => false,
        'actionDate' => false,
        'registrar' => false,
        'type' => false,
        'log' => false,
        'processId' => false,
        'status' => false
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
        'domainName',
        'requestedDate',
        'type',
        'processId',
        'status',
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
        'domainName' => 'domainName',
        'expiryDate' => 'expiryDate',
        'requestedDate' => 'requestedDate',
        'actionDate' => 'actionDate',
        'registrar' => 'registrar',
        'type' => 'type',
        'log' => 'log',
        'processId' => 'processId',
        'status' => 'status'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'domainName' => 'setDomainName',
        'expiryDate' => 'setExpiryDate',
        'requestedDate' => 'setRequestedDate',
        'actionDate' => 'setActionDate',
        'registrar' => 'setRegistrar',
        'type' => 'setType',
        'log' => 'setLog',
        'processId' => 'setProcessId',
        'status' => 'setStatus'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'domainName' => 'getDomainName',
        'expiryDate' => 'getExpiryDate',
        'requestedDate' => 'getRequestedDate',
        'actionDate' => 'getActionDate',
        'registrar' => 'getRegistrar',
        'type' => 'getType',
        'log' => 'getLog',
        'processId' => 'getProcessId',
        'status' => 'getStatus'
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
     * Pass what to set by name - `new TransferDomainResponse(domainName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $domainName The domain name
     * @param \DateTimeInterface|null $expiryDate The expiry date of the domain name
     * @param \DateTimeInterface|null $requestedDate The date the transfer was initiated
     * @param \DateTimeInterface|null $actionDate The date the current status will expire
     * @param string|null $registrar The name of the new registrar, only available if this is an outgoing transfer
     * @param string|null $type The type of transfer:
* `IN` - Transfer to your account
* `OUT` - Transfer away from your account
     *
     * @param \RealtimeRegister\Model\ProcessLog[]|null $log The log messages recorded during the transfer
     * @param int|null $processId The process ID of the transfer
     * @param string|null $status The status of the transfer:
* `pendingfoa` - Transfer is pending approval from authorized contact
* `pendingvalidation` - Transfer is pending registrant validation
* `pending` - Transfer is pending at the registry
* `approved` - Transfer has been approved by authorized contact
* `cancelled` - Transfer has been cancelled by customer
* `rejected` - Transfer has been rejected by registry or registrant
* `failed` - Transfer has failed
* `completed` - Transfer is completed
     *
     */
    public function __construct(
        ?string $domainName = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\DateTimeInterface $requestedDate = null,
        ?\DateTimeInterface $actionDate = null,
        ?string $registrar = null,
        ?string $type = null,
        ?array $log = null,
        ?int $processId = null,
        ?string $status = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['domainName'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['requestedDate'] ??= null;
        $this->container['actionDate'] ??= null;
        $this->container['registrar'] ??= null;
        $this->container['type'] ??= null;
        $this->container['log'] ??= null;
        $this->container['processId'] ??= null;
        $this->container['status'] ??= null;
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($requestedDate !== null) {
            $this->setRequestedDate($requestedDate);
        }
        if ($actionDate !== null) {
            $this->setActionDate($actionDate);
        }
        if ($registrar !== null) {
            $this->setRegistrar($registrar);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($log !== null) {
            $this->setLog($log);
        }
        if ($processId !== null) {
            $this->setProcessId($processId);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
    }


    /**
     * The domain name
     *
     * @return string
     * @throws \LogicException when the model holds no domainName, which only a model built
     *         without it can lack
     */
    public function getDomainName(): string
    {
        
        return $this->container['domainName'] ?? throw new \LogicException(sprintf('this %s holds no domainName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets domainName.
     *
     * @param string $domainName The domain name
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The expiry date of the domain name
     *
     * @return \DateTimeImmutable|null
     */
    public function getExpiryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['expiryDate'];
        
    }

    /**
     * Sets expiryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $expiryDate The expiry date of the domain name
     *
     * @return $this
     */
    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            // unset: left out of what is sent
            $this->container['expiryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * The date the transfer was initiated
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no requestedDate, which only a model built
     *         without it can lack
     */
    public function getRequestedDate(): \DateTimeImmutable
    {
        
        return $this->container['requestedDate'] ?? throw new \LogicException(sprintf('this %s holds no requestedDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets requestedDate.
     *
     * @param \DateTimeInterface $requestedDate The date the transfer was initiated
     *
     * @return $this
     */
    public function setRequestedDate(\DateTimeInterface $requestedDate): static
    {
        if ($requestedDate === null) {
            throw new InvalidArgumentException('requestedDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $requestedDate = $requestedDate === null ? null : \DateTimeImmutable::createFromInterface($requestedDate);
        $this->container['requestedDate'] = $requestedDate;

        return $this;
    }

    /**
     * The date the current status will expire
     *
     * @return \DateTimeImmutable|null
     */
    public function getActionDate(): ?\DateTimeImmutable
    {
        
        return $this->container['actionDate'];
        
    }

    /**
     * Sets actionDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $actionDate The date the current status will expire
     *
     * @return $this
     */
    public function setActionDate(?\DateTimeInterface $actionDate): static
    {
        if ($actionDate === null) {
            // unset: left out of what is sent
            $this->container['actionDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $actionDate = $actionDate === null ? null : \DateTimeImmutable::createFromInterface($actionDate);
        $this->container['actionDate'] = $actionDate;

        return $this;
    }

    /**
     * The name of the new registrar, only available if this is an outgoing transfer
     *
     * @return string|null
     */
    public function getRegistrar(): ?string
    {
        
        return $this->container['registrar'];
        
    }

    /**
     * Sets registrar; null unsets it, and it is not sent.
     *
     * @param string|null $registrar The name of the new registrar, only available if this is an outgoing transfer
     *
     * @return $this
     */
    public function setRegistrar(?string $registrar): static
    {
        if ($registrar === null) {
            // unset: left out of what is sent
            $this->container['registrar'] = null;
            return $this;
        }
        $this->container['registrar'] = $registrar;

        return $this;
    }

    /**
     * The type of transfer:
* `IN` - Transfer to your account
* `OUT` - Transfer away from your account
     *
     *
     * @return string
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): string
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param string $type The type of transfer:
* `IN` - Transfer to your account
* `OUT` - Transfer away from your account
     *
     *
     * @return $this
     */
    public function setType(string $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The log messages recorded during the transfer
     *
     * @return \RealtimeRegister\Model\ProcessLog[]|null
     */
    public function getLog(): ?array
    {
        
        return $this->container['log'];
        
    }

    /**
     * Sets log; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ProcessLog[]|null $log The log messages recorded during the transfer
     *
     * @return $this
     */
    public function setLog(?array $log): static
    {
        if ($log === null) {
            // unset: left out of what is sent
            $this->container['log'] = null;
            return $this;
        }
        $this->container['log'] = $log;

        return $this;
    }

    /**
     * The process ID of the transfer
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
     * @param int $processId The process ID of the transfer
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
     * The status of the transfer:
* `pendingfoa` - Transfer is pending approval from authorized contact
* `pendingvalidation` - Transfer is pending registrant validation
* `pending` - Transfer is pending at the registry
* `approved` - Transfer has been approved by authorized contact
* `cancelled` - Transfer has been cancelled by customer
* `rejected` - Transfer has been rejected by registry or registrant
* `failed` - Transfer has failed
* `completed` - Transfer is completed
     *
     *
     * @return string
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): string
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param string $status The status of the transfer:
* `pendingfoa` - Transfer is pending approval from authorized contact
* `pendingvalidation` - Transfer is pending registrant validation
* `pending` - Transfer is pending at the registry
* `approved` - Transfer has been approved by authorized contact
* `cancelled` - Transfer has been cancelled by customer
* `rejected` - Transfer has been rejected by registry or registrant
* `failed` - Transfer has failed
* `completed` - Transfer is completed
     *
     *
     * @return $this
     */
    public function setStatus(string $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['status'] = $status;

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


