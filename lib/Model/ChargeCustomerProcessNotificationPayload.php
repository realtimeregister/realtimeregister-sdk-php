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
 * The payload of a generic Notification with eventType ChargeCustomerEvent
 */
class ChargeCustomerProcessNotificationPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'ChargeCustomerProcessNotificationPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'currency' => 'string',
        'billables' => '\RealtimeRegister\Model\QuoteBillable[]',
        'negativeCurrencies' => 'string[]',
        'total' => 'int',
        'accountNegativeAfterCharge' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'currency' => null,
        'billables' => null,
        'negativeCurrencies' => null,
        'total' => 'int64',
        'accountNegativeAfterCharge' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'currency' => false,
        'billables' => false,
        'negativeCurrencies' => false,
        'total' => false,
        'accountNegativeAfterCharge' => false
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
        'currency' => 'currency',
        'billables' => 'billables',
        'negativeCurrencies' => 'negativeCurrencies',
        'total' => 'total',
        'accountNegativeAfterCharge' => 'accountNegativeAfterCharge'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'currency' => 'setCurrency',
        'billables' => 'setBillables',
        'negativeCurrencies' => 'setNegativeCurrencies',
        'total' => 'setTotal',
        'accountNegativeAfterCharge' => 'setAccountNegativeAfterCharge'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'currency' => 'getCurrency',
        'billables' => 'getBillables',
        'negativeCurrencies' => 'getNegativeCurrencies',
        'total' => 'getTotal',
        'accountNegativeAfterCharge' => 'getAccountNegativeAfterCharge'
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
     * Pass what to set by name - `new ChargeCustomerProcessNotificationPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param string|null $currency The currency of the charge
     * @param \RealtimeRegister\Model\QuoteBillable[]|null $billables The billables charged
     * @param string[]|null $negativeCurrencies The currencies of the accounts that have a negative balance after the charge
     * @param int|null $total The total of the charge, in cents
     * @param bool|null $accountNegativeAfterCharge Whether an account has a negative balance after the charge
     */
    public function __construct(
        array|object|null $data = null,
        ?string $currency = null,
        ?array $billables = null,
        ?array $negativeCurrencies = null,
        ?int $total = null,
        ?bool $accountNegativeAfterCharge = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['currency'] ??= null;
        $this->container['billables'] ??= null;
        $this->container['negativeCurrencies'] ??= null;
        $this->container['total'] ??= null;
        $this->container['accountNegativeAfterCharge'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($negativeCurrencies !== null) {
            $this->setNegativeCurrencies($negativeCurrencies);
        }
        if ($total !== null) {
            $this->setTotal($total);
        }
        if ($accountNegativeAfterCharge !== null) {
            $this->setAccountNegativeAfterCharge($accountNegativeAfterCharge);
        }
    }


    /**
     * The currency of the charge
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
     * @param string|null $currency The currency of the charge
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
     * The billables charged
     *
     * @return \RealtimeRegister\Model\QuoteBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\QuoteBillable[]|null $billables The billables charged
     *
     * @return $this
     */
    public function setBillables(?array $billables): static
    {
        if ($billables === null) {
            // unset: left out of what is sent
            $this->container['billables'] = null;
            return $this;
        }
        $this->container['billables'] = $billables;

        return $this;
    }

    /**
     * The currencies of the accounts that have a negative balance after the charge
     *
     * @return string[]|null
     */
    public function getNegativeCurrencies(): ?array
    {
        
        return $this->container['negativeCurrencies'];
        
    }

    /**
     * Sets negativeCurrencies; null unsets it, and it is not sent.
     *
     * @param string[]|null $negativeCurrencies The currencies of the accounts that have a negative balance after the charge
     *
     * @return $this
     */
    public function setNegativeCurrencies(?array $negativeCurrencies): static
    {
        if ($negativeCurrencies === null) {
            // unset: left out of what is sent
            $this->container['negativeCurrencies'] = null;
            return $this;
        }

        $this->container['negativeCurrencies'] = $negativeCurrencies;

        return $this;
    }

    /**
     * The total of the charge, in cents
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
     * @param int|null $total The total of the charge, in cents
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
     * Whether an account has a negative balance after the charge
     *
     * @return bool|null
     */
    public function getAccountNegativeAfterCharge(): ?bool
    {
        
        return $this->container['accountNegativeAfterCharge'];
        
    }

    /**
     * Sets accountNegativeAfterCharge; null unsets it, and it is not sent.
     *
     * @param bool|null $accountNegativeAfterCharge Whether an account has a negative balance after the charge
     *
     * @return $this
     */
    public function setAccountNegativeAfterCharge(?bool $accountNegativeAfterCharge): static
    {
        if ($accountNegativeAfterCharge === null) {
            // unset: left out of what is sent
            $this->container['accountNegativeAfterCharge'] = null;
            return $this;
        }
        $this->container['accountNegativeAfterCharge'] = $accountNegativeAfterCharge;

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


