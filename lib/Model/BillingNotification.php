<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * A notification about the balance of the account of the customer
 */
class BillingNotification extends Notification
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
    protected static string $openAPIModelName = 'BillingNotification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'payload' => '\RealtimeRegister\Model\StringBasedNotificationPayload',
        'watermark' => 'int',
        'currency' => 'string',
        'balance' => 'int',
        'negativeSinceDate' => '\DateTime',
        'negativeCurrency' => 'string',
        'negativeLimit' => 'int',
        'negativeSoftLimit' => 'int',
        'daysUntilLocked' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'payload' => null,
        'watermark' => 'int64',
        'currency' => null,
        'balance' => 'int64',
        'negativeSinceDate' => 'date-time',
        'negativeCurrency' => null,
        'negativeLimit' => 'int64',
        'negativeSoftLimit' => 'int64',
        'daysUntilLocked' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'payload' => false,
        'watermark' => false,
        'currency' => false,
        'balance' => false,
        'negativeSinceDate' => false,
        'negativeCurrency' => false,
        'negativeLimit' => false,
        'negativeSoftLimit' => false,
        'daysUntilLocked' => false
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
        return self::$openAPITypes + parent::openAPITypes();
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats + parent::openAPIFormats();
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables + parent::openAPINullables();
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
        return array_values(array_unique(array_merge(parent::openAPIRequired(), self::$openAPIRequired)));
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
        'payload' => 'payload',
        'watermark' => 'watermark',
        'currency' => 'currency',
        'balance' => 'balance',
        'negativeSinceDate' => 'negativeSinceDate',
        'negativeCurrency' => 'negativeCurrency',
        'negativeLimit' => 'negativeLimit',
        'negativeSoftLimit' => 'negativeSoftLimit',
        'daysUntilLocked' => 'daysUntilLocked'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'payload' => 'setPayload',
        'watermark' => 'setWatermark',
        'currency' => 'setCurrency',
        'balance' => 'setBalance',
        'negativeSinceDate' => 'setNegativeSinceDate',
        'negativeCurrency' => 'setNegativeCurrency',
        'negativeLimit' => 'setNegativeLimit',
        'negativeSoftLimit' => 'setNegativeSoftLimit',
        'daysUntilLocked' => 'setDaysUntilLocked'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'payload' => 'getPayload',
        'watermark' => 'getWatermark',
        'currency' => 'getCurrency',
        'balance' => 'getBalance',
        'negativeSinceDate' => 'getNegativeSinceDate',
        'negativeCurrency' => 'getNegativeCurrency',
        'negativeLimit' => 'getNegativeLimit',
        'negativeSoftLimit' => 'getNegativeSoftLimit',
        'daysUntilLocked' => 'getDaysUntilLocked'
    ];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function attributeMap(): array
    {
        return parent::attributeMap() + self::$attributeMap;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function setters(): array
    {
        return parent::setters() + self::$setters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function getters(): array
    {
        return parent::getters() + self::$getters;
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
     * Pass what to set by name - `new BillingNotification(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The ID of the notification
     * @param \DateTimeInterface|null $fireDate The date the notification was fired
     * @param \DateTimeInterface|null $readDate The date the notification was read
     * @param \DateTimeInterface|null $acknowledgeDate The date the notification was acknowledged
     * @param \DateTimeInterface|null $deliveryDate The date the notification was delivered (via webhook)
     * @param string|null $message The message of the notification
     * @param string|null $reason The reason of the notification
     * @param string|null $customer The customer the notification belongs to
     * @param int|null $process The ID of the process the notification was triggered from
     * @param \RealtimeRegister\Model\StringBasedNotificationPayload|null $payload Only on the notifications for the sales department; carries no fields of its own.
     * @param string|null $eventType The event type of the notification, which determines its notification type and payload
     * @param string|null $statusDetail Status detail of the subject at the time of the event
     * @param string|null $notificationType The notification type
     * @param bool|null $isAsync Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     * @param string|null $processIdentifier The process identifier (i.e. domain name, host name, contact handle)
     * @param string|null $processType The process type (i.e. domain, host, contact)
     * @param int|null $watermark The balance watermark that was reached, in cents (WatermarkReachedEvent)
     * @param string|null $currency The currency of the account
     * @param int|null $balance The balance of the account, in cents (NegativeBalanceEvent)
     * @param \DateTimeInterface|null $negativeSinceDate The date the balance of the account became negative (NegativeBalanceEvent)
     * @param string|null $negativeCurrency The currency of the negative balance settings
     * @param int|null $negativeLimit The negative balance limit of the account, in cents
     * @param int|null $negativeSoftLimit The soft negative balance limit of the account, in cents
     * @param int|null $daysUntilLocked The number of days until the account is locked
     */
    public function __construct(
        ?int $id = null,
        ?\DateTimeInterface $fireDate = null,
        ?\DateTimeInterface $readDate = null,
        ?\DateTimeInterface $acknowledgeDate = null,
        ?\DateTimeInterface $deliveryDate = null,
        ?string $message = null,
        ?string $reason = null,
        ?string $customer = null,
        ?int $process = null,
        mixed $payload = null,
        ?string $eventType = null,
        ?string $statusDetail = null,
        ?string $notificationType = null,
        ?bool $isAsync = null,
        ?string $processIdentifier = null,
        ?string $processType = null,
        ?int $watermark = null,
        ?string $currency = null,
        ?int $balance = null,
        ?\DateTimeInterface $negativeSinceDate = null,
        ?string $negativeCurrency = null,
        ?int $negativeLimit = null,
        ?int $negativeSoftLimit = null,
        ?int $daysUntilLocked = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['payload'] ??= null;
        $this->container['watermark'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['balance'] ??= null;
        $this->container['negativeSinceDate'] ??= null;
        $this->container['negativeCurrency'] ??= null;
        $this->container['negativeLimit'] ??= null;
        $this->container['negativeSoftLimit'] ??= null;
        $this->container['daysUntilLocked'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($fireDate !== null) {
            $this->setFireDate($fireDate);
        }
        if ($readDate !== null) {
            $this->setReadDate($readDate);
        }
        if ($acknowledgeDate !== null) {
            $this->setAcknowledgeDate($acknowledgeDate);
        }
        if ($deliveryDate !== null) {
            $this->setDeliveryDate($deliveryDate);
        }
        if ($message !== null) {
            $this->setMessage($message);
        }
        if ($reason !== null) {
            $this->setReason($reason);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($process !== null) {
            $this->setProcess($process);
        }
        if ($payload !== null) {
            $this->setPayload($payload);
        }
        if ($eventType !== null) {
            $this->setEventType($eventType);
        }
        if ($statusDetail !== null) {
            $this->setStatusDetail($statusDetail);
        }
        if ($notificationType !== null) {
            $this->setNotificationType($notificationType);
        }
        if ($isAsync !== null) {
            $this->setIsAsync($isAsync);
        }
        if ($processIdentifier !== null) {
            $this->setProcessIdentifier($processIdentifier);
        }
        if ($processType !== null) {
            $this->setProcessType($processType);
        }
        if ($watermark !== null) {
            $this->setWatermark($watermark);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($balance !== null) {
            $this->setBalance($balance);
        }
        if ($negativeSinceDate !== null) {
            $this->setNegativeSinceDate($negativeSinceDate);
        }
        if ($negativeCurrency !== null) {
            $this->setNegativeCurrency($negativeCurrency);
        }
        if ($negativeLimit !== null) {
            $this->setNegativeLimit($negativeLimit);
        }
        if ($negativeSoftLimit !== null) {
            $this->setNegativeSoftLimit($negativeSoftLimit);
        }
        if ($daysUntilLocked !== null) {
            $this->setDaysUntilLocked($daysUntilLocked);
        }
    }


    /**
     * Only on the notifications for the sales department; carries no fields of its own.
     *
     * @return \RealtimeRegister\Model\StringBasedNotificationPayload|null
     */
    public function getPayload(): ?\RealtimeRegister\Model\StringBasedNotificationPayload
    {
        
        return $this->container['payload'];
        
    }

    /**
     * Sets payload; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\StringBasedNotificationPayload|null $payload Only on the notifications for the sales department; carries no fields of its own.
     *
     * @return $this
     */
    public function setPayload(mixed $payload): static
    {
        // it narrows the type the parent declares, and php does not let an override narrow
        // a parameter type: the parameter keeps the parent's breadth and this checks the type
        if ($payload !== null && !($payload instanceof \RealtimeRegister\Model\StringBasedNotificationPayload)) {
            throw new InvalidArgumentException(sprintf('payload of %s is a \RealtimeRegister\Model\StringBasedNotificationPayload, not %s', static::$openAPIModelName, get_debug_type($payload)));
        }
        if ($payload === null) {
            // unset: left out of what is sent
            $this->container['payload'] = null;
            return $this;
        }
        $this->container['payload'] = $payload;

        return $this;
    }

    /**
     * The balance watermark that was reached, in cents (WatermarkReachedEvent)
     *
     * @return int|null
     */
    public function getWatermark(): ?int
    {
        
        return $this->container['watermark'];
        
    }

    /**
     * Sets watermark; null unsets it, and it is not sent.
     *
     * @param int|null $watermark The balance watermark that was reached, in cents (WatermarkReachedEvent)
     *
     * @return $this
     */
    public function setWatermark(?int $watermark): static
    {
        if ($watermark === null) {
            // unset: left out of what is sent
            $this->container['watermark'] = null;
            return $this;
        }
        $this->container['watermark'] = $watermark;

        return $this;
    }

    /**
     * The currency of the account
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
     * @param string|null $currency The currency of the account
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
     * The balance of the account, in cents (NegativeBalanceEvent)
     *
     * @return int|null
     */
    public function getBalance(): ?int
    {
        
        return $this->container['balance'];
        
    }

    /**
     * Sets balance; null unsets it, and it is not sent.
     *
     * @param int|null $balance The balance of the account, in cents (NegativeBalanceEvent)
     *
     * @return $this
     */
    public function setBalance(?int $balance): static
    {
        if ($balance === null) {
            // unset: left out of what is sent
            $this->container['balance'] = null;
            return $this;
        }
        $this->container['balance'] = $balance;

        return $this;
    }

    /**
     * The date the balance of the account became negative (NegativeBalanceEvent)
     *
     * @return \DateTimeImmutable|null
     */
    public function getNegativeSinceDate(): ?\DateTimeImmutable
    {
        
        return $this->container['negativeSinceDate'];
        
    }

    /**
     * Sets negativeSinceDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $negativeSinceDate The date the balance of the account became negative (NegativeBalanceEvent)
     *
     * @return $this
     */
    public function setNegativeSinceDate(?\DateTimeInterface $negativeSinceDate): static
    {
        if ($negativeSinceDate === null) {
            // unset: left out of what is sent
            $this->container['negativeSinceDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $negativeSinceDate = $negativeSinceDate === null ? null : \DateTimeImmutable::createFromInterface($negativeSinceDate);
        $this->container['negativeSinceDate'] = $negativeSinceDate;

        return $this;
    }

    /**
     * The currency of the negative balance settings
     *
     * @return string|null
     */
    public function getNegativeCurrency(): ?string
    {
        
        return $this->container['negativeCurrency'];
        
    }

    /**
     * Sets negativeCurrency; null unsets it, and it is not sent.
     *
     * @param string|null $negativeCurrency The currency of the negative balance settings
     *
     * @return $this
     */
    public function setNegativeCurrency(?string $negativeCurrency): static
    {
        if ($negativeCurrency === null) {
            // unset: left out of what is sent
            $this->container['negativeCurrency'] = null;
            return $this;
        }
        $this->container['negativeCurrency'] = $negativeCurrency;

        return $this;
    }

    /**
     * The negative balance limit of the account, in cents
     *
     * @return int|null
     */
    public function getNegativeLimit(): ?int
    {
        
        return $this->container['negativeLimit'];
        
    }

    /**
     * Sets negativeLimit; null unsets it, and it is not sent.
     *
     * @param int|null $negativeLimit The negative balance limit of the account, in cents
     *
     * @return $this
     */
    public function setNegativeLimit(?int $negativeLimit): static
    {
        if ($negativeLimit === null) {
            // unset: left out of what is sent
            $this->container['negativeLimit'] = null;
            return $this;
        }
        $this->container['negativeLimit'] = $negativeLimit;

        return $this;
    }

    /**
     * The soft negative balance limit of the account, in cents
     *
     * @return int|null
     */
    public function getNegativeSoftLimit(): ?int
    {
        
        return $this->container['negativeSoftLimit'];
        
    }

    /**
     * Sets negativeSoftLimit; null unsets it, and it is not sent.
     *
     * @param int|null $negativeSoftLimit The soft negative balance limit of the account, in cents
     *
     * @return $this
     */
    public function setNegativeSoftLimit(?int $negativeSoftLimit): static
    {
        if ($negativeSoftLimit === null) {
            // unset: left out of what is sent
            $this->container['negativeSoftLimit'] = null;
            return $this;
        }
        $this->container['negativeSoftLimit'] = $negativeSoftLimit;

        return $this;
    }

    /**
     * The number of days until the account is locked
     *
     * @return int|null
     */
    public function getDaysUntilLocked(): ?int
    {
        
        return $this->container['daysUntilLocked'];
        
    }

    /**
     * Sets daysUntilLocked; null unsets it, and it is not sent.
     *
     * @param int|null $daysUntilLocked The number of days until the account is locked
     *
     * @return $this
     */
    public function setDaysUntilLocked(?int $daysUntilLocked): static
    {
        if ($daysUntilLocked === null) {
            // unset: left out of what is sent
            $this->container['daysUntilLocked'] = null;
            return $this;
        }
        $this->container['daysUntilLocked'] = $daysUntilLocked;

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


