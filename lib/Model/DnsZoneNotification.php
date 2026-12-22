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
 * A notification about a DNS zone
 */
class DnsZoneNotification extends Notification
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
    protected static string $openAPIModelName = 'DnsZoneNotification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'payload' => '\RealtimeRegister\Model\DnsZoneNotificationPayload',
        'zoneId' => 'int',
        'service' => '\RealtimeRegister\Model\DnsService',
        'name' => 'string',
        'subjectStatus' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'payload' => null,
        'zoneId' => 'int64',
        'service' => null,
        'name' => null,
        'subjectStatus' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'payload' => false,
        'zoneId' => false,
        'service' => false,
        'name' => false,
        'subjectStatus' => false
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
        'zoneId',
        'service',
        'name',
        'subjectStatus',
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
        'zoneId' => 'zoneId',
        'service' => 'service',
        'name' => 'name',
        'subjectStatus' => 'subjectStatus'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'payload' => 'setPayload',
        'zoneId' => 'setZoneId',
        'service' => 'setService',
        'name' => 'setName',
        'subjectStatus' => 'setSubjectStatus'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'payload' => 'getPayload',
        'zoneId' => 'getZoneId',
        'service' => 'getService',
        'name' => 'getName',
        'subjectStatus' => 'getSubjectStatus'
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
     * Pass what to set by name - `new DnsZoneNotification(id: ...)` - and leave out what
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
     * @param \RealtimeRegister\Model\DnsZoneNotificationPayload|null $payload The DNSSEC key data, on a key rollover that is pending or failed.
     * @param string|null $eventType The event type of the notification, which determines its notification type and payload
     * @param string|null $statusDetail Status detail of the subject at the time of the event
     * @param string|null $notificationType The notification type
     * @param bool|null $isAsync Flag indicating if the notification relates to an asynchronous event. An asynchronous event is any event which was not immediately completed or an event triggered by the system.
     * @param string|null $processIdentifier The process identifier (i.e. domain name, host name, contact handle)
     * @param string|null $processType The process type (i.e. domain, host, contact)
     * @param int|null $zoneId The ID of the zone
     * @param \RealtimeRegister\Model\DnsService|null $service The service of the zone
     * @param string|null $name The name of the zone
     * @param string|null $subjectStatus The status of the zone at the time of the event, one of: `NEW`, `OK`, `PENDING`, `COMPLETED`, `FAILED`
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
        ?int $zoneId = null,
        ?\RealtimeRegister\Model\DnsService $service = null,
        ?string $name = null,
        ?string $subjectStatus = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['payload'] ??= null;
        $this->container['zoneId'] ??= null;
        $this->container['service'] ??= null;
        $this->container['name'] ??= null;
        $this->container['subjectStatus'] ??= null;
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
        if ($zoneId !== null) {
            $this->setZoneId($zoneId);
        }
        if ($service !== null) {
            $this->setService($service);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($subjectStatus !== null) {
            $this->setSubjectStatus($subjectStatus);
        }
    }


    /**
     * The DNSSEC key data, on a key rollover that is pending or failed.
     *
     * @return \RealtimeRegister\Model\DnsZoneNotificationPayload|null
     */
    public function getPayload(): ?\RealtimeRegister\Model\DnsZoneNotificationPayload
    {
        
        return $this->container['payload'];
        
    }

    /**
     * Sets payload; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsZoneNotificationPayload|null $payload The DNSSEC key data, on a key rollover that is pending or failed.
     *
     * @return $this
     */
    public function setPayload(mixed $payload): static
    {
        // it narrows the type the parent declares, and php does not let an override narrow
        // a parameter type: the parameter keeps the parent's breadth and this checks the type
        if ($payload !== null && !($payload instanceof \RealtimeRegister\Model\DnsZoneNotificationPayload)) {
            throw new InvalidArgumentException(sprintf('payload of %s is a \RealtimeRegister\Model\DnsZoneNotificationPayload, not %s', static::$openAPIModelName, get_debug_type($payload)));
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
     * The ID of the zone
     *
     * @return int
     * @throws \LogicException when the model holds no zoneId, which only a model built
     *         without it can lack
     */
    public function getZoneId(): int
    {
        
        return $this->container['zoneId'] ?? throw new \LogicException(sprintf('this %s holds no zoneId, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets zoneId.
     *
     * @param int $zoneId The ID of the zone
     *
     * @return $this
     */
    public function setZoneId(int $zoneId): static
    {
        if ($zoneId === null) {
            throw new InvalidArgumentException('zoneId of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['zoneId'] = $zoneId;

        return $this;
    }

    /**
     * The service of the zone
     *
     * @return \RealtimeRegister\Model\DnsService
     * @throws \LogicException when the model holds no service, which only a model built
     *         without it can lack
     */
    public function getService(): \RealtimeRegister\Model\DnsService
    {
        
        return $this->container['service'] ?? throw new \LogicException(sprintf('this %s holds no service, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets service.
     *
     * @param \RealtimeRegister\Model\DnsService $service The service of the zone
     *
     * @return $this
     */
    public function setService(\RealtimeRegister\Model\DnsService $service): static
    {
        if ($service === null) {
            throw new InvalidArgumentException('service of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['service'] = $service;

        return $this;
    }

    /**
     * The name of the zone
     *
     * @return string
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): string
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param string $name The name of the zone
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($name) > 255)) {
            throw new InvalidArgumentException('invalid length for $name of DnsZoneNotification, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($name) < 3)) {
            throw new InvalidArgumentException('invalid length for $name of DnsZoneNotification, must be bigger than or equal to 3.');
        }

        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The status of the zone at the time of the event, one of: `NEW`, `OK`, `PENDING`, `COMPLETED`, `FAILED`
     *
     * @return string
     * @throws \LogicException when the model holds no subjectStatus, which only a model built
     *         without it can lack
     */
    public function getSubjectStatus(): string
    {
        
        return $this->container['subjectStatus'] ?? throw new \LogicException(sprintf('this %s holds no subjectStatus, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets subjectStatus.
     *
     * @param string $subjectStatus The status of the zone at the time of the event, one of: `NEW`, `OK`, `PENDING`, `COMPLETED`, `FAILED`
     *
     * @return $this
     */
    public function setSubjectStatus(string $subjectStatus): static
    {
        if ($subjectStatus === null) {
            throw new InvalidArgumentException('subjectStatus of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['subjectStatus'] = $subjectStatus;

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


