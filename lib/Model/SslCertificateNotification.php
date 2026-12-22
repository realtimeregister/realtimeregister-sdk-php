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
 * A notification about an SSL certificate
 */
class SslCertificateNotification extends Notification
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
    protected static string $openAPIModelName = 'SslCertificateNotification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'provider' => 'string',
        'validationType' => '\RealtimeRegister\Model\SslValidationType',
        'product' => 'string',
        'providerId' => 'string',
        'expiryDate' => '\DateTime',
        'certificateId' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'provider' => null,
        'validationType' => null,
        'product' => null,
        'providerId' => null,
        'expiryDate' => 'date-time',
        'certificateId' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'provider' => false,
        'validationType' => false,
        'product' => false,
        'providerId' => false,
        'expiryDate' => false,
        'certificateId' => false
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
        'validationType',
        'product',
        'providerId',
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
        'provider' => 'provider',
        'validationType' => 'validationType',
        'product' => 'product',
        'providerId' => 'providerId',
        'expiryDate' => 'expiryDate',
        'certificateId' => 'certificateId'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'provider' => 'setProvider',
        'validationType' => 'setValidationType',
        'product' => 'setProduct',
        'providerId' => 'setProviderId',
        'expiryDate' => 'setExpiryDate',
        'certificateId' => 'setCertificateId'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'provider' => 'getProvider',
        'validationType' => 'getValidationType',
        'product' => 'getProduct',
        'providerId' => 'getProviderId',
        'expiryDate' => 'getExpiryDate',
        'certificateId' => 'getCertificateId'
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
     * Pass what to set by name - `new SslCertificateNotification(id: ...)` - and leave out what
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
     * @param string|null $provider The provider of the certificate
     * @param \RealtimeRegister\Model\SslValidationType|null $validationType The validation type of the certificate
     * @param string|null $product The product of the certificate
     * @param string|null $providerId The ID of the certificate at the provider
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the certificate
     * @param int|null $certificateId The ID of the certificate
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
        ?string $provider = null,
        ?\RealtimeRegister\Model\SslValidationType $validationType = null,
        ?string $product = null,
        ?string $providerId = null,
        ?\DateTimeInterface $expiryDate = null,
        ?int $certificateId = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['provider'] ??= null;
        $this->container['validationType'] ??= null;
        $this->container['product'] ??= null;
        $this->container['providerId'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['certificateId'] ??= null;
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
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($validationType !== null) {
            $this->setValidationType($validationType);
        }
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($providerId !== null) {
            $this->setProviderId($providerId);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($certificateId !== null) {
            $this->setCertificateId($certificateId);
        }
    }


    /**
     * The provider of the certificate
     *
     * @return string|null
     */
    public function getProvider(): ?string
    {
        
        return $this->container['provider'];
        
    }

    /**
     * Sets provider; null unsets it, and it is not sent.
     *
     * @param string|null $provider The provider of the certificate
     *
     * @return $this
     */
    public function setProvider(?string $provider): static
    {
        if ($provider === null) {
            // unset: left out of what is sent
            $this->container['provider'] = null;
            return $this;
        }
        $this->container['provider'] = $provider;

        return $this;
    }

    /**
     * The validation type of the certificate
     *
     * @return \RealtimeRegister\Model\SslValidationType
     * @throws \LogicException when the model holds no validationType, which only a model built
     *         without it can lack
     */
    public function getValidationType(): \RealtimeRegister\Model\SslValidationType
    {
        
        return $this->container['validationType'] ?? throw new \LogicException(sprintf('this %s holds no validationType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets validationType.
     *
     * @param \RealtimeRegister\Model\SslValidationType $validationType The validation type of the certificate
     *
     * @return $this
     */
    public function setValidationType(\RealtimeRegister\Model\SslValidationType $validationType): static
    {
        if ($validationType === null) {
            throw new InvalidArgumentException('validationType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['validationType'] = $validationType;

        return $this;
    }

    /**
     * The product of the certificate
     *
     * @return string
     * @throws \LogicException when the model holds no product, which only a model built
     *         without it can lack
     */
    public function getProduct(): string
    {
        
        return $this->container['product'] ?? throw new \LogicException(sprintf('this %s holds no product, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets product.
     *
     * @param string $product The product of the certificate
     *
     * @return $this
     */
    public function setProduct(string $product): static
    {
        if ($product === null) {
            throw new InvalidArgumentException('product of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['product'] = $product;

        return $this;
    }

    /**
     * The ID of the certificate at the provider
     *
     * @return string
     * @throws \LogicException when the model holds no providerId, which only a model built
     *         without it can lack
     */
    public function getProviderId(): string
    {
        
        return $this->container['providerId'] ?? throw new \LogicException(sprintf('this %s holds no providerId, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets providerId.
     *
     * @param string $providerId The ID of the certificate at the provider
     *
     * @return $this
     */
    public function setProviderId(string $providerId): static
    {
        if ($providerId === null) {
            throw new InvalidArgumentException('providerId of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['providerId'] = $providerId;

        return $this;
    }

    /**
     * The end of the validity period of the certificate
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
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the certificate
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
     * The ID of the certificate
     *
     * @return int|null
     */
    public function getCertificateId(): ?int
    {
        
        return $this->container['certificateId'];
        
    }

    /**
     * Sets certificateId; null unsets it, and it is not sent.
     *
     * @param int|null $certificateId The ID of the certificate
     *
     * @return $this
     */
    public function setCertificateId(?int $certificateId): static
    {
        if ($certificateId === null) {
            // unset: left out of what is sent
            $this->container['certificateId'] = null;
            return $this;
        }
        $this->container['certificateId'] = $certificateId;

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


