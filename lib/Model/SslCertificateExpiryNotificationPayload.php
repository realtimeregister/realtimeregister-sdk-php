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
 * The payload of an SslCertificateExpiryReportNotification
 */
class SslCertificateExpiryNotificationPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'SslCertificateExpiryNotificationPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'expireCertificates' => '\RealtimeRegister\Model\SslCertificatePayload[]',
        'remainingDays' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'expireCertificates' => null,
        'remainingDays' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'expireCertificates' => false,
        'remainingDays' => false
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
        'expireCertificates' => 'expireCertificates',
        'remainingDays' => 'remainingDays'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'expireCertificates' => 'setExpireCertificates',
        'remainingDays' => 'setRemainingDays'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'expireCertificates' => 'getExpireCertificates',
        'remainingDays' => 'getRemainingDays'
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
     * Pass what to set by name - `new SslCertificateExpiryNotificationPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param \RealtimeRegister\Model\SslCertificatePayload[]|null $expireCertificates The certificates that will expire
     * @param int|null $remainingDays The maximum validity period of a certificate issued today, in days
     */
    public function __construct(
        array|object|null $data = null,
        ?array $expireCertificates = null,
        ?int $remainingDays = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['expireCertificates'] ??= null;
        $this->container['remainingDays'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($expireCertificates !== null) {
            $this->setExpireCertificates($expireCertificates);
        }
        if ($remainingDays !== null) {
            $this->setRemainingDays($remainingDays);
        }
    }


    /**
     * The certificates that will expire
     *
     * @return \RealtimeRegister\Model\SslCertificatePayload[]|null
     */
    public function getExpireCertificates(): ?array
    {
        
        return $this->container['expireCertificates'];
        
    }

    /**
     * Sets expireCertificates; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslCertificatePayload[]|null $expireCertificates The certificates that will expire
     *
     * @return $this
     */
    public function setExpireCertificates(?array $expireCertificates): static
    {
        if ($expireCertificates === null) {
            // unset: left out of what is sent
            $this->container['expireCertificates'] = null;
            return $this;
        }
        $this->container['expireCertificates'] = $expireCertificates;

        return $this;
    }

    /**
     * The maximum validity period of a certificate issued today, in days
     *
     * @return int|null
     */
    public function getRemainingDays(): ?int
    {
        
        return $this->container['remainingDays'];
        
    }

    /**
     * Sets remainingDays; null unsets it, and it is not sent.
     *
     * @param int|null $remainingDays The maximum validity period of a certificate issued today, in days
     *
     * @return $this
     */
    public function setRemainingDays(?int $remainingDays): static
    {
        if ($remainingDays === null) {
            // unset: left out of what is sent
            $this->container['remainingDays'] = null;
            return $this;
        }
        $this->container['remainingDays'] = $remainingDays;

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


