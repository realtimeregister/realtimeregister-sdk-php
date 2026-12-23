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
 * The command of a notificationSchedule update process.
 */
class UpdateNotificationScheduleCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'UpdateNotificationScheduleCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'schedule' => '\RealtimeRegister\Model\NotificationSchedule',
        'periodStartOffset' => 'int',
        'periodEndOffset' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'schedule' => null,
        'periodStartOffset' => 'int32',
        'periodEndOffset' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'schedule' => false,
        'periodStartOffset' => false,
        'periodEndOffset' => false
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
        'schedule' => 'schedule',
        'periodStartOffset' => 'periodStartOffset',
        'periodEndOffset' => 'periodEndOffset'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'schedule' => 'setSchedule',
        'periodStartOffset' => 'setPeriodStartOffset',
        'periodEndOffset' => 'setPeriodEndOffset'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'schedule' => 'getSchedule',
        'periodStartOffset' => 'getPeriodStartOffset',
        'periodEndOffset' => 'getPeriodEndOffset'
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
     * Pass what to set by name - `new UpdateNotificationScheduleCommand(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id
     * @param \RealtimeRegister\Model\NotificationSchedule|null $schedule
     * @param int|null $periodStartOffset The offset of the period start date, in days
     * @param int|null $periodEndOffset The offset of the period end date, in days
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\NotificationSchedule $schedule = null,
        ?int $periodStartOffset = null,
        ?int $periodEndOffset = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['schedule'] ??= null;
        $this->container['periodStartOffset'] ??= null;
        $this->container['periodEndOffset'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($schedule !== null) {
            $this->setSchedule($schedule);
        }
        if ($periodStartOffset !== null) {
            $this->setPeriodStartOffset($periodStartOffset);
        }
        if ($periodEndOffset !== null) {
            $this->setPeriodEndOffset($periodEndOffset);
        }
    }


    /**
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
     * @param int $id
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
     * @return \RealtimeRegister\Model\NotificationSchedule|null
     */
    public function getSchedule(): ?\RealtimeRegister\Model\NotificationSchedule
    {
        
        return $this->container['schedule'];
        
    }

    /**
     * Sets schedule; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\NotificationSchedule|null $schedule
     *
     * @return $this
     */
    public function setSchedule(?\RealtimeRegister\Model\NotificationSchedule $schedule): static
    {
        if ($schedule === null) {
            // unset: left out of what is sent
            $this->container['schedule'] = null;
            return $this;
        }
        $this->container['schedule'] = $schedule;

        return $this;
    }

    /**
     * The offset of the period start date, in days
     *
     * @return int|null
     */
    public function getPeriodStartOffset(): ?int
    {
        
        return $this->container['periodStartOffset'];
        
    }

    /**
     * Sets periodStartOffset; null unsets it, and it is not sent.
     *
     * @param int|null $periodStartOffset The offset of the period start date, in days
     *
     * @return $this
     */
    public function setPeriodStartOffset(?int $periodStartOffset): static
    {
        if ($periodStartOffset === null) {
            // unset: left out of what is sent
            $this->container['periodStartOffset'] = null;
            return $this;
        }
        if (($periodStartOffset > 90)) {
            throw new InvalidArgumentException('invalid value for $periodStartOffset of UpdateNotificationScheduleCommand, must be smaller than or equal to 90.');
        }
        if (($periodStartOffset < 0)) {
            throw new InvalidArgumentException('invalid value for $periodStartOffset of UpdateNotificationScheduleCommand, must be bigger than or equal to 0.');
        }

        $this->container['periodStartOffset'] = $periodStartOffset;

        return $this;
    }

    /**
     * The offset of the period end date, in days
     *
     * @return int|null
     */
    public function getPeriodEndOffset(): ?int
    {
        
        return $this->container['periodEndOffset'];
        
    }

    /**
     * Sets periodEndOffset; null unsets it, and it is not sent.
     *
     * @param int|null $periodEndOffset The offset of the period end date, in days
     *
     * @return $this
     */
    public function setPeriodEndOffset(?int $periodEndOffset): static
    {
        if ($periodEndOffset === null) {
            // unset: left out of what is sent
            $this->container['periodEndOffset'] = null;
            return $this;
        }
        if (($periodEndOffset > 90)) {
            throw new InvalidArgumentException('invalid value for $periodEndOffset of UpdateNotificationScheduleCommand, must be smaller than or equal to 90.');
        }
        if (($periodEndOffset < 1)) {
            throw new InvalidArgumentException('invalid value for $periodEndOffset of UpdateNotificationScheduleCommand, must be bigger than or equal to 1.');
        }

        $this->container['periodEndOffset'] = $periodEndOffset;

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


