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
 * The payload of a NotificationReport
 */
class NotificationReportPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'NotificationReportPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'failed' => 'array<string,string>',
        'total' => 'int',
        'totalSucceeded' => 'int',
        'totalFailed' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'failed' => null,
        'total' => 'int32',
        'totalSucceeded' => 'int32',
        'totalFailed' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'failed' => false,
        'total' => false,
        'totalSucceeded' => false,
        'totalFailed' => false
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
        'failed' => 'failed',
        'total' => 'total',
        'totalSucceeded' => 'totalSucceeded',
        'totalFailed' => 'totalFailed'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'failed' => 'setFailed',
        'total' => 'setTotal',
        'totalSucceeded' => 'setTotalSucceeded',
        'totalFailed' => 'setTotalFailed'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'failed' => 'getFailed',
        'total' => 'getTotal',
        'totalSucceeded' => 'getTotalSucceeded',
        'totalFailed' => 'getTotalFailed'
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
     * Pass what to set by name - `new NotificationReportPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param array<string, mixed>|object|null $failed The mails that failed: the reason, by domain name
     * @param int|null $total The number of mails sent
     * @param int|null $totalSucceeded The number of mails that succeeded
     * @param int|null $totalFailed The number of mails that failed
     */
    public function __construct(
        array|object|null $data = null,
        array|object|null $failed = null,
        ?int $total = null,
        ?int $totalSucceeded = null,
        ?int $totalFailed = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['failed'] ??= null;
        $this->container['total'] ??= null;
        $this->container['totalSucceeded'] ??= null;
        $this->container['totalFailed'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($failed !== null) {
            $this->setFailed($failed);
        }
        if ($total !== null) {
            $this->setTotal($total);
        }
        if ($totalSucceeded !== null) {
            $this->setTotalSucceeded($totalSucceeded);
        }
        if ($totalFailed !== null) {
            $this->setTotalFailed($totalFailed);
        }
    }


    /**
     * The mails that failed: the reason, by domain name
     *
     * @return array<string, mixed>|object|null
     */
    public function getFailed(): array|object|null
    {
        
        return $this->container['failed'];
        
    }

    /**
     * Sets failed; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $failed The mails that failed: the reason, by domain name
     *
     * @return $this
     */
    public function setFailed(array|object|null $failed): static
    {
        if ($failed === null) {
            // unset: left out of what is sent
            $this->container['failed'] = null;
            return $this;
        }
        $this->container['failed'] = $failed;

        return $this;
    }

    /**
     * The number of mails sent
     *
     * @return int|null
     */
    public function getTotal(): ?int
    {
        
        return $this->container['total'];
        
    }

    /**
     * Sets total; null unsets it, and it is not sent.
     *
     * @param int|null $total The number of mails sent
     *
     * @return $this
     */
    public function setTotal(?int $total): static
    {
        if ($total === null) {
            // unset: left out of what is sent
            $this->container['total'] = null;
            return $this;
        }
        $this->container['total'] = $total;

        return $this;
    }

    /**
     * The number of mails that succeeded
     *
     * @return int|null
     */
    public function getTotalSucceeded(): ?int
    {
        
        return $this->container['totalSucceeded'];
        
    }

    /**
     * Sets totalSucceeded; null unsets it, and it is not sent.
     *
     * @param int|null $totalSucceeded The number of mails that succeeded
     *
     * @return $this
     */
    public function setTotalSucceeded(?int $totalSucceeded): static
    {
        if ($totalSucceeded === null) {
            // unset: left out of what is sent
            $this->container['totalSucceeded'] = null;
            return $this;
        }
        $this->container['totalSucceeded'] = $totalSucceeded;

        return $this;
    }

    /**
     * The number of mails that failed
     *
     * @return int|null
     */
    public function getTotalFailed(): ?int
    {
        
        return $this->container['totalFailed'];
        
    }

    /**
     * Sets totalFailed; null unsets it, and it is not sent.
     *
     * @param int|null $totalFailed The number of mails that failed
     *
     * @return $this
     */
    public function setTotalFailed(?int $totalFailed): static
    {
        if ($totalFailed === null) {
            // unset: left out of what is sent
            $this->container['totalFailed'] = null;
            return $this;
        }
        $this->container['totalFailed'] = $totalFailed;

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


