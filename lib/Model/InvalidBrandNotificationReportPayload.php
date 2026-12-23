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
 * The payload of a generic Notification with eventType InvalidBrandEvent
 */
class InvalidBrandNotificationReportPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'InvalidBrandNotificationReportPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'invalidSpf' => 'array<string,\DateTime>',
        'invalidDkim' => 'array<string,\DateTime>',
        'missingMailRecord' => 'array<string,\DateTime>',
        'resetEmail' => 'string[]',
        'empty' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'invalidSpf' => 'date-time',
        'invalidDkim' => 'date-time',
        'missingMailRecord' => 'date-time',
        'resetEmail' => null,
        'empty' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'invalidSpf' => false,
        'invalidDkim' => false,
        'missingMailRecord' => false,
        'resetEmail' => false,
        'empty' => false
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
        'invalidSpf' => 'invalidSpf',
        'invalidDkim' => 'invalidDkim',
        'missingMailRecord' => 'missingMailRecord',
        'resetEmail' => 'resetEmail',
        'empty' => 'empty'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'invalidSpf' => 'setInvalidSpf',
        'invalidDkim' => 'setInvalidDkim',
        'missingMailRecord' => 'setMissingMailRecord',
        'resetEmail' => 'setResetEmail',
        'empty' => 'setEmpty'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'invalidSpf' => 'getInvalidSpf',
        'invalidDkim' => 'getInvalidDkim',
        'missingMailRecord' => 'getMissingMailRecord',
        'resetEmail' => 'getResetEmail',
        'empty' => 'getEmpty'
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
     * Pass what to set by name - `new InvalidBrandNotificationReportPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param array<string, mixed>|object|null $invalidSpf The brands with an invalid SPF record: the date the problem was first seen, by brand
     * @param array<string, mixed>|object|null $invalidDkim The brands with an invalid DKIM record: the date the problem was first seen, by brand
     * @param array<string, mixed>|object|null $missingMailRecord The brands whose email domain has no MX, A or AAAA record: the date the problem was first seen, by brand
     * @param string[]|null $resetEmail The brands whose email settings were reset
     * @param bool|null $empty Whether the report has no entries
     */
    public function __construct(
        array|object|null $data = null,
        array|object|null $invalidSpf = null,
        array|object|null $invalidDkim = null,
        array|object|null $missingMailRecord = null,
        ?array $resetEmail = null,
        ?bool $empty = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['invalidSpf'] ??= null;
        $this->container['invalidDkim'] ??= null;
        $this->container['missingMailRecord'] ??= null;
        $this->container['resetEmail'] ??= null;
        $this->container['empty'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($invalidSpf !== null) {
            $this->setInvalidSpf($invalidSpf);
        }
        if ($invalidDkim !== null) {
            $this->setInvalidDkim($invalidDkim);
        }
        if ($missingMailRecord !== null) {
            $this->setMissingMailRecord($missingMailRecord);
        }
        if ($resetEmail !== null) {
            $this->setResetEmail($resetEmail);
        }
        if ($empty !== null) {
            $this->setEmpty($empty);
        }
    }


    /**
     * The brands with an invalid SPF record: the date the problem was first seen, by brand
     *
     * @return array<string, mixed>|object|null
     */
    public function getInvalidSpf(): array|object|null
    {
        
        return $this->container['invalidSpf'];
        
    }

    /**
     * Sets invalidSpf; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $invalidSpf The brands with an invalid SPF record: the date the problem was first seen, by brand
     *
     * @return $this
     */
    public function setInvalidSpf(array|object|null $invalidSpf): static
    {
        if ($invalidSpf === null) {
            // unset: left out of what is sent
            $this->container['invalidSpf'] = null;
            return $this;
        }
        $this->container['invalidSpf'] = $invalidSpf;

        return $this;
    }

    /**
     * The brands with an invalid DKIM record: the date the problem was first seen, by brand
     *
     * @return array<string, mixed>|object|null
     */
    public function getInvalidDkim(): array|object|null
    {
        
        return $this->container['invalidDkim'];
        
    }

    /**
     * Sets invalidDkim; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $invalidDkim The brands with an invalid DKIM record: the date the problem was first seen, by brand
     *
     * @return $this
     */
    public function setInvalidDkim(array|object|null $invalidDkim): static
    {
        if ($invalidDkim === null) {
            // unset: left out of what is sent
            $this->container['invalidDkim'] = null;
            return $this;
        }
        $this->container['invalidDkim'] = $invalidDkim;

        return $this;
    }

    /**
     * The brands whose email domain has no MX, A or AAAA record: the date the problem was first seen, by brand
     *
     * @return array<string, mixed>|object|null
     */
    public function getMissingMailRecord(): array|object|null
    {
        
        return $this->container['missingMailRecord'];
        
    }

    /**
     * Sets missingMailRecord; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $missingMailRecord The brands whose email domain has no MX, A or AAAA record: the date the problem was first seen, by brand
     *
     * @return $this
     */
    public function setMissingMailRecord(array|object|null $missingMailRecord): static
    {
        if ($missingMailRecord === null) {
            // unset: left out of what is sent
            $this->container['missingMailRecord'] = null;
            return $this;
        }
        $this->container['missingMailRecord'] = $missingMailRecord;

        return $this;
    }

    /**
     * The brands whose email settings were reset
     *
     * @return string[]|null
     */
    public function getResetEmail(): ?array
    {
        
        return $this->container['resetEmail'];
        
    }

    /**
     * Sets resetEmail; null unsets it, and it is not sent.
     *
     * @param string[]|null $resetEmail The brands whose email settings were reset
     *
     * @return $this
     */
    public function setResetEmail(?array $resetEmail): static
    {
        if ($resetEmail === null) {
            // unset: left out of what is sent
            $this->container['resetEmail'] = null;
            return $this;
        }

        $this->container['resetEmail'] = $resetEmail;

        return $this;
    }

    /**
     * Whether the report has no entries
     *
     * @return bool|null
     */
    public function getEmpty(): ?bool
    {
        
        return $this->container['empty'];
        
    }

    /**
     * Sets empty; null unsets it, and it is not sent.
     *
     * @param bool|null $empty Whether the report has no entries
     *
     * @return $this
     */
    public function setEmpty(?bool $empty): static
    {
        if ($empty === null) {
            // unset: left out of what is sent
            $this->container['empty'] = null;
            return $this;
        }
        $this->container['empty'] = $empty;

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


