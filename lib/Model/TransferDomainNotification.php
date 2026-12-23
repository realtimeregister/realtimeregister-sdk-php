<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * A notification about the transfer of a domain
 */
class TransferDomainNotification extends DomainNotification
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
    protected static string $openAPIModelName = 'TransferDomainNotification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'payload' => '\RealtimeRegister\Model\ChangeNotificationPayload',
        'requestedDate' => '\DateTime',
        'actionDate' => '\DateTime',
        'expiryDate' => '\DateTime',
        'transferType' => '\RealtimeRegister\Model\TransferType'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'payload' => null,
        'requestedDate' => 'date-time',
        'actionDate' => 'date-time',
        'expiryDate' => 'date-time',
        'transferType' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'payload' => false,
        'requestedDate' => false,
        'actionDate' => false,
        'expiryDate' => false,
        'transferType' => false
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
        'requestedDate' => 'requestedDate',
        'actionDate' => 'actionDate',
        'expiryDate' => 'expiryDate',
        'transferType' => 'transferType'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'payload' => 'setPayload',
        'requestedDate' => 'setRequestedDate',
        'actionDate' => 'setActionDate',
        'expiryDate' => 'setExpiryDate',
        'transferType' => 'setTransferType'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'payload' => 'getPayload',
        'requestedDate' => 'getRequestedDate',
        'actionDate' => 'getActionDate',
        'expiryDate' => 'getExpiryDate',
        'transferType' => 'getTransferType'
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
     * Pass what to set by name - `new TransferDomainNotification(id: ...)` - and leave out what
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
     * @param \RealtimeRegister\Model\ChangeNotificationPayload|null $payload The properties that changed, on a transfer that changed properties of the domain.
     * @param string|null $eventType The event type of the notification, which determines its notification type and payload
     * @param string|null $statusDetail Status detail of the subject at the time of the event
     * @param string|null $notificationType The notification type
     * @param bool|null $isAsync Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     * @param string|null $processIdentifier The process identifier (i.e. domain name, host name, contact handle)
     * @param string|null $processType The process type (i.e. domain, host, contact)
     * @param string|null $domainName The domain name; use processIdentifier instead
     * @param string|null $subjectStatus The status of the domain at the time of the event, one of: `OK`, `PENDING`, `COMPLETED`, `FAILED`, `CANCELLED`, `FOA_REQUIRED`, `PREMIUM-CHANGE`
     * @param \DateTimeInterface|null $requestedDate The date the transfer was requested
     * @param \DateTimeInterface|null $actionDate The date by which a pending transfer is acted on automatically, or the date the transfer was completed
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the domain, if the transfer changes it
     * @param \RealtimeRegister\Model\TransferType|null $transferType The type of transfer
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
        ?string $domainName = null,
        ?string $subjectStatus = null,
        ?\DateTimeInterface $requestedDate = null,
        ?\DateTimeInterface $actionDate = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\RealtimeRegister\Model\TransferType $transferType = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['payload'] ??= null;
        $this->container['requestedDate'] ??= null;
        $this->container['actionDate'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['transferType'] ??= null;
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
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($subjectStatus !== null) {
            $this->setSubjectStatus($subjectStatus);
        }
        if ($requestedDate !== null) {
            $this->setRequestedDate($requestedDate);
        }
        if ($actionDate !== null) {
            $this->setActionDate($actionDate);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($transferType !== null) {
            $this->setTransferType($transferType);
        }
    }


    /**
     * The properties that changed, on a transfer that changed properties of the domain.
     *
     * @return \RealtimeRegister\Model\ChangeNotificationPayload|null
     */
    public function getPayload(): ?\RealtimeRegister\Model\ChangeNotificationPayload
    {
        
        return $this->container['payload'];
        
    }

    /**
     * Sets payload; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ChangeNotificationPayload|null $payload The properties that changed, on a transfer that changed properties of the domain.
     *
     * @return $this
     */
    public function setPayload(mixed $payload): static
    {
        // it narrows the type the parent declares, and php does not let an override narrow
        // a parameter type: the parameter keeps the parent's breadth and this checks the type
        if ($payload !== null && !($payload instanceof \RealtimeRegister\Model\ChangeNotificationPayload)) {
            throw new InvalidArgumentException(sprintf('payload of %s is a \RealtimeRegister\Model\ChangeNotificationPayload, not %s', static::$openAPIModelName, get_debug_type($payload)));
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
     * The date the transfer was requested
     *
     * @return \DateTimeImmutable|null
     */
    public function getRequestedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['requestedDate'];
        
    }

    /**
     * Sets requestedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $requestedDate The date the transfer was requested
     *
     * @return $this
     */
    public function setRequestedDate(?\DateTimeInterface $requestedDate): static
    {
        if ($requestedDate === null) {
            // unset: left out of what is sent
            $this->container['requestedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $requestedDate = $requestedDate === null ? null : \DateTimeImmutable::createFromInterface($requestedDate);
        $this->container['requestedDate'] = $requestedDate;

        return $this;
    }

    /**
     * The date by which a pending transfer is acted on automatically, or the date the transfer was completed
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
     * @param \DateTimeInterface|null $actionDate The date by which a pending transfer is acted on automatically, or the date the transfer was completed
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
     * The end of the validity period of the domain, if the transfer changes it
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
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the domain, if the transfer changes it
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
     * The type of transfer
     *
     * @return \RealtimeRegister\Model\TransferType|null
     */
    public function getTransferType(): ?\RealtimeRegister\Model\TransferType
    {
        
        return $this->container['transferType'];
        
    }

    /**
     * Sets transferType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\TransferType|null $transferType The type of transfer
     *
     * @return $this
     */
    public function setTransferType(?\RealtimeRegister\Model\TransferType $transferType): static
    {
        if ($transferType === null) {
            // unset: left out of what is sent
            $this->container['transferType'] = null;
            return $this;
        }
        $this->container['transferType'] = $transferType;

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


