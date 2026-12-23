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
 * A notification.
 *
 * Listed below are the generic notification fields. The eventType tells which type of notification it is, and so which fields it adds and which payload it carries.
 *
 *
 * The shape a `fields` selection answers with: Notification with every property optional. Only the guarantee differs - the properties, their types and their documentation are the same. Ask without `fields` to get a full Notification and its guarantees back.
 */
class SparseNotification implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SparseNotification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'fireDate' => '\DateTime',
        'readDate' => '\DateTime',
        'acknowledgeDate' => '\DateTime',
        'deliveryDate' => '\DateTime',
        'message' => 'string',
        'reason' => 'string',
        'customer' => 'string',
        'process' => 'int',
        'payload' => '\RealtimeRegister\Model\NotificationPayload',
        'eventType' => 'string',
        'statusDetail' => 'string',
        'notificationType' => 'string',
        'isAsync' => 'bool',
        'processIdentifier' => 'string',
        'processType' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'fireDate' => 'date-time',
        'readDate' => 'date-time',
        'acknowledgeDate' => 'date-time',
        'deliveryDate' => 'date-time',
        'message' => null,
        'reason' => null,
        'customer' => null,
        'process' => 'int64',
        'payload' => null,
        'eventType' => null,
        'statusDetail' => null,
        'notificationType' => null,
        'isAsync' => null,
        'processIdentifier' => null,
        'processType' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'fireDate' => false,
        'readDate' => false,
        'acknowledgeDate' => false,
        'deliveryDate' => false,
        'message' => false,
        'reason' => false,
        'customer' => false,
        'process' => false,
        'payload' => false,
        'eventType' => false,
        'statusDetail' => false,
        'notificationType' => false,
        'isAsync' => false,
        'processIdentifier' => false,
        'processType' => false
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
        'id' => 'id',
        'fireDate' => 'fireDate',
        'readDate' => 'readDate',
        'acknowledgeDate' => 'acknowledgeDate',
        'deliveryDate' => 'deliveryDate',
        'message' => 'message',
        'reason' => 'reason',
        'customer' => 'customer',
        'process' => 'process',
        'payload' => 'payload',
        'eventType' => 'eventType',
        'statusDetail' => 'statusDetail',
        'notificationType' => 'notificationType',
        'isAsync' => 'isAsync',
        'processIdentifier' => 'processIdentifier',
        'processType' => 'processType'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'fireDate' => 'setFireDate',
        'readDate' => 'setReadDate',
        'acknowledgeDate' => 'setAcknowledgeDate',
        'deliveryDate' => 'setDeliveryDate',
        'message' => 'setMessage',
        'reason' => 'setReason',
        'customer' => 'setCustomer',
        'process' => 'setProcess',
        'payload' => 'setPayload',
        'eventType' => 'setEventType',
        'statusDetail' => 'setStatusDetail',
        'notificationType' => 'setNotificationType',
        'isAsync' => 'setIsAsync',
        'processIdentifier' => 'setProcessIdentifier',
        'processType' => 'setProcessType'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'fireDate' => 'getFireDate',
        'readDate' => 'getReadDate',
        'acknowledgeDate' => 'getAcknowledgeDate',
        'deliveryDate' => 'getDeliveryDate',
        'message' => 'getMessage',
        'reason' => 'getReason',
        'customer' => 'getCustomer',
        'process' => 'getProcess',
        'payload' => 'getPayload',
        'eventType' => 'getEventType',
        'statusDetail' => 'getStatusDetail',
        'notificationType' => 'getNotificationType',
        'isAsync' => 'getIsAsync',
        'processIdentifier' => 'getProcessIdentifier',
        'processType' => 'getProcessType'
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
     * Pass what to set by name - `new SparseNotification(id: ...)` - and leave out what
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
     * @param \RealtimeRegister\Model\NotificationPayload|null $payload The payload of the notification. Its type depends on the eventType; the schema of an event type narrows it down to that type.
     * @param string|null $eventType The event type of the notification, which determines its notification type and payload
     * @param string|null $statusDetail Status detail of the subject at the time of the event
     * @param string|null $notificationType The notification type
     * @param bool|null $isAsync Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     * @param string|null $processIdentifier The process identifier (i.e. domain name, host name, contact handle)
     * @param string|null $processType The process type (i.e. domain, host, contact)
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
        ?\RealtimeRegister\Model\NotificationPayload $payload = null,
        ?string $eventType = null,
        ?string $statusDetail = null,
        ?string $notificationType = null,
        ?bool $isAsync = null,
        ?string $processIdentifier = null,
        ?string $processType = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['fireDate'] ??= null;
        $this->container['readDate'] ??= null;
        $this->container['acknowledgeDate'] ??= null;
        $this->container['deliveryDate'] ??= null;
        $this->container['message'] ??= null;
        $this->container['reason'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['process'] ??= null;
        $this->container['payload'] ??= null;
        $this->container['eventType'] ??= null;
        $this->container['statusDetail'] ??= null;
        $this->container['notificationType'] ??= null;
        $this->container['isAsync'] ??= null;
        $this->container['processIdentifier'] ??= null;
        $this->container['processType'] ??= null;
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
    }


    /**
     * The ID of the notification
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        
        return $this->container['id'];
        
    }

    /**
     * Sets id; null unsets it, and it is not sent.
     *
     * @param int|null $id The ID of the notification
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        if ($id === null) {
            // unset: left out of what is sent
            $this->container['id'] = null;
            return $this;
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The date the notification was fired
     *
     * @return \DateTimeImmutable|null
     */
    public function getFireDate(): ?\DateTimeImmutable
    {
        
        return $this->container['fireDate'];
        
    }

    /**
     * Sets fireDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $fireDate The date the notification was fired
     *
     * @return $this
     */
    public function setFireDate(?\DateTimeInterface $fireDate): static
    {
        if ($fireDate === null) {
            // unset: left out of what is sent
            $this->container['fireDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $fireDate = $fireDate === null ? null : \DateTimeImmutable::createFromInterface($fireDate);
        $this->container['fireDate'] = $fireDate;

        return $this;
    }

    /**
     * The date the notification was read
     *
     * @return \DateTimeImmutable|null
     */
    public function getReadDate(): ?\DateTimeImmutable
    {
        
        return $this->container['readDate'];
        
    }

    /**
     * Sets readDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $readDate The date the notification was read
     *
     * @return $this
     */
    public function setReadDate(?\DateTimeInterface $readDate): static
    {
        if ($readDate === null) {
            // unset: left out of what is sent
            $this->container['readDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $readDate = $readDate === null ? null : \DateTimeImmutable::createFromInterface($readDate);
        $this->container['readDate'] = $readDate;

        return $this;
    }

    /**
     * The date the notification was acknowledged
     *
     * @return \DateTimeImmutable|null
     */
    public function getAcknowledgeDate(): ?\DateTimeImmutable
    {
        
        return $this->container['acknowledgeDate'];
        
    }

    /**
     * Sets acknowledgeDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $acknowledgeDate The date the notification was acknowledged
     *
     * @return $this
     */
    public function setAcknowledgeDate(?\DateTimeInterface $acknowledgeDate): static
    {
        if ($acknowledgeDate === null) {
            // unset: left out of what is sent
            $this->container['acknowledgeDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $acknowledgeDate = $acknowledgeDate === null ? null : \DateTimeImmutable::createFromInterface($acknowledgeDate);
        $this->container['acknowledgeDate'] = $acknowledgeDate;

        return $this;
    }

    /**
     * The date the notification was delivered (via webhook)
     *
     * @return \DateTimeImmutable|null
     */
    public function getDeliveryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['deliveryDate'];
        
    }

    /**
     * Sets deliveryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $deliveryDate The date the notification was delivered (via webhook)
     *
     * @return $this
     */
    public function setDeliveryDate(?\DateTimeInterface $deliveryDate): static
    {
        if ($deliveryDate === null) {
            // unset: left out of what is sent
            $this->container['deliveryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $deliveryDate = $deliveryDate === null ? null : \DateTimeImmutable::createFromInterface($deliveryDate);
        $this->container['deliveryDate'] = $deliveryDate;

        return $this;
    }

    /**
     * The message of the notification
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        
        return $this->container['message'];
        
    }

    /**
     * Sets message; null unsets it, and it is not sent.
     *
     * @param string|null $message The message of the notification
     *
     * @return $this
     */
    public function setMessage(?string $message): static
    {
        if ($message === null) {
            // unset: left out of what is sent
            $this->container['message'] = null;
            return $this;
        }
        $this->container['message'] = $message;

        return $this;
    }

    /**
     * The reason of the notification
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        
        return $this->container['reason'];
        
    }

    /**
     * Sets reason; null unsets it, and it is not sent.
     *
     * @param string|null $reason The reason of the notification
     *
     * @return $this
     */
    public function setReason(?string $reason): static
    {
        if ($reason === null) {
            // unset: left out of what is sent
            $this->container['reason'] = null;
            return $this;
        }
        $this->container['reason'] = $reason;

        return $this;
    }

    /**
     * The customer the notification belongs to
     *
     * @return string|null
     */
    public function getCustomer(): ?string
    {
        
        return $this->container['customer'];
        
    }

    /**
     * Sets customer; null unsets it, and it is not sent.
     *
     * @param string|null $customer The customer the notification belongs to
     *
     * @return $this
     */
    public function setCustomer(?string $customer): static
    {
        if ($customer === null) {
            // unset: left out of what is sent
            $this->container['customer'] = null;
            return $this;
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of SparseNotification, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of SparseNotification, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The ID of the process the notification was triggered from
     *
     * @return int|null
     */
    public function getProcess(): ?int
    {
        
        return $this->container['process'];
        
    }

    /**
     * Sets process; null unsets it, and it is not sent.
     *
     * @param int|null $process The ID of the process the notification was triggered from
     *
     * @return $this
     */
    public function setProcess(?int $process): static
    {
        if ($process === null) {
            // unset: left out of what is sent
            $this->container['process'] = null;
            return $this;
        }
        $this->container['process'] = $process;

        return $this;
    }

    /**
     * The payload of the notification. Its type depends on the eventType; the schema of an event type narrows it down to that type.
     *
     * @return \RealtimeRegister\Model\NotificationPayload|null
     */
    public function getPayload(): ?\RealtimeRegister\Model\NotificationPayload
    {
        
        return $this->container['payload'];
        
    }

    /**
     * Sets payload; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\NotificationPayload|null $payload The payload of the notification. Its type depends on the eventType; the schema of an event type narrows it down to that type.
     *
     * @return $this
     */
    public function setPayload(?\RealtimeRegister\Model\NotificationPayload $payload): static
    {
        if ($payload === null) {
            // unset: left out of what is sent
            $this->container['payload'] = null;
            return $this;
        }
        $this->container['payload'] = $payload;

        return $this;
    }

    /**
     * The event type of the notification, which determines its notification type and payload
     *
     * @return string|null
     */
    public function getEventType(): ?string
    {
        
        return $this->container['eventType'];
        
    }

    /**
     * Sets eventType; null unsets it, and it is not sent.
     *
     * @param string|null $eventType The event type of the notification, which determines its notification type and payload
     *
     * @return $this
     */
    public function setEventType(?string $eventType): static
    {
        if ($eventType === null) {
            // unset: left out of what is sent
            $this->container['eventType'] = null;
            return $this;
        }
        $this->container['eventType'] = $eventType;

        return $this;
    }

    /**
     * Status detail of the subject at the time of the event
     *
     * @return string|null
     */
    public function getStatusDetail(): ?string
    {
        
        return $this->container['statusDetail'];
        
    }

    /**
     * Sets statusDetail; null unsets it, and it is not sent.
     *
     * @param string|null $statusDetail Status detail of the subject at the time of the event
     *
     * @return $this
     */
    public function setStatusDetail(?string $statusDetail): static
    {
        if ($statusDetail === null) {
            // unset: left out of what is sent
            $this->container['statusDetail'] = null;
            return $this;
        }
        $this->container['statusDetail'] = $statusDetail;

        return $this;
    }

    /**
     * The notification type
     *
     * @return string|null
     */
    public function getNotificationType(): ?string
    {
        
        return $this->container['notificationType'];
        
    }

    /**
     * Sets notificationType; null unsets it, and it is not sent.
     *
     * @param string|null $notificationType The notification type
     *
     * @return $this
     */
    public function setNotificationType(?string $notificationType): static
    {
        if ($notificationType === null) {
            // unset: left out of what is sent
            $this->container['notificationType'] = null;
            return $this;
        }
        $this->container['notificationType'] = $notificationType;

        return $this;
    }

    /**
     * Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     *
     * @return bool|null
     */
    public function getIsAsync(): ?bool
    {
        
        return $this->container['isAsync'];
        
    }

    /**
     * Sets isAsync; null unsets it, and it is not sent.
     *
     * @param bool|null $isAsync Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     *
     * @return $this
     */
    public function setIsAsync(?bool $isAsync): static
    {
        if ($isAsync === null) {
            // unset: left out of what is sent
            $this->container['isAsync'] = null;
            return $this;
        }
        $this->container['isAsync'] = $isAsync;

        return $this;
    }

    /**
     * The process identifier (i.e. domain name, host name, contact handle)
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
     * @param string|null $processIdentifier The process identifier (i.e. domain name, host name, contact handle)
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
     * The process type (i.e. domain, host, contact)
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
     * @param string|null $processType The process type (i.e. domain, host, contact)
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


