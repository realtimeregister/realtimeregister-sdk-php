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

class HostRestrictionsResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'HostRestrictionsResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'addressesTotal' => '\RealtimeRegister\Model\HostAddressLimits',
        'addressesIPv6' => '\RealtimeRegister\Model\HostAddressLimits',
        'addressesIPv4' => '\RealtimeRegister\Model\HostAddressLimits'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'addressesTotal' => null,
        'addressesIPv6' => null,
        'addressesIPv4' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'addressesTotal' => false,
        'addressesIPv6' => false,
        'addressesIPv4' => false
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
        'addressesTotal' => 'addressesTotal',
        'addressesIPv6' => 'addressesIPv6',
        'addressesIPv4' => 'addressesIPv4'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'addressesTotal' => 'setAddressesTotal',
        'addressesIPv6' => 'setAddressesIPv6',
        'addressesIPv4' => 'setAddressesIPv4'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'addressesTotal' => 'getAddressesTotal',
        'addressesIPv6' => 'getAddressesIPv6',
        'addressesIPv4' => 'getAddressesIPv4'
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
     * Pass what to set by name - `new HostRestrictionsResponse(addressesTotal: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesTotal
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesIPv6
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesIPv4
     */
    public function __construct(
        ?\RealtimeRegister\Model\HostAddressLimits $addressesTotal = null,
        ?\RealtimeRegister\Model\HostAddressLimits $addressesIPv6 = null,
        ?\RealtimeRegister\Model\HostAddressLimits $addressesIPv4 = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['addressesTotal'] ??= null;
        $this->container['addressesIPv6'] ??= null;
        $this->container['addressesIPv4'] ??= null;
        if ($addressesTotal !== null) {
            $this->setAddressesTotal($addressesTotal);
        }
        if ($addressesIPv6 !== null) {
            $this->setAddressesIPv6($addressesIPv6);
        }
        if ($addressesIPv4 !== null) {
            $this->setAddressesIPv4($addressesIPv4);
        }
    }


    /**
     * @return \RealtimeRegister\Model\HostAddressLimits|null
     */
    public function getAddressesTotal(): ?\RealtimeRegister\Model\HostAddressLimits
    {
        
        return $this->container['addressesTotal'];
        
    }

    /**
     * Sets addressesTotal; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesTotal
     *
     * @return $this
     */
    public function setAddressesTotal(?\RealtimeRegister\Model\HostAddressLimits $addressesTotal): static
    {
        if ($addressesTotal === null) {
            // unset: left out of what is sent
            $this->container['addressesTotal'] = null;
            return $this;
        }
        $this->container['addressesTotal'] = $addressesTotal;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\HostAddressLimits|null
     */
    public function getAddressesIPv6(): ?\RealtimeRegister\Model\HostAddressLimits
    {
        
        return $this->container['addressesIPv6'];
        
    }

    /**
     * Sets addressesIPv6; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesIPv6
     *
     * @return $this
     */
    public function setAddressesIPv6(?\RealtimeRegister\Model\HostAddressLimits $addressesIPv6): static
    {
        if ($addressesIPv6 === null) {
            // unset: left out of what is sent
            $this->container['addressesIPv6'] = null;
            return $this;
        }
        $this->container['addressesIPv6'] = $addressesIPv6;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\HostAddressLimits|null
     */
    public function getAddressesIPv4(): ?\RealtimeRegister\Model\HostAddressLimits
    {
        
        return $this->container['addressesIPv4'];
        
    }

    /**
     * Sets addressesIPv4; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostAddressLimits|null $addressesIPv4
     *
     * @return $this
     */
    public function setAddressesIPv4(?\RealtimeRegister\Model\HostAddressLimits $addressesIPv4): static
    {
        if ($addressesIPv4 === null) {
            // unset: left out of what is sent
            $this->container['addressesIPv4'] = null;
            return $this;
        }
        $this->container['addressesIPv4'] = $addressesIPv4;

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


