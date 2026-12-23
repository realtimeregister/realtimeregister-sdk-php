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
 * Response of a domain availability check.
 */
class CheckDomainResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CheckDomainResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'available' => 'bool',
        'reason' => 'string',
        'premium' => 'bool',
        'price' => 'int',
        'renewPrice' => 'int',
        'currency' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'available' => null,
        'reason' => null,
        'premium' => null,
        'price' => 'int64',
        'renewPrice' => 'int64',
        'currency' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'available' => false,
        'reason' => false,
        'premium' => false,
        'price' => false,
        'renewPrice' => false,
        'currency' => false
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
        'available',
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
        'available' => 'available',
        'reason' => 'reason',
        'premium' => 'premium',
        'price' => 'price',
        'renewPrice' => 'renewPrice',
        'currency' => 'currency'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'available' => 'setAvailable',
        'reason' => 'setReason',
        'premium' => 'setPremium',
        'price' => 'setPrice',
        'renewPrice' => 'setRenewPrice',
        'currency' => 'setCurrency'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'available' => 'getAvailable',
        'reason' => 'getReason',
        'premium' => 'getPremium',
        'price' => 'getPrice',
        'renewPrice' => 'getRenewPrice',
        'currency' => 'getCurrency'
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
     * Pass what to set by name - `new CheckDomainResponse(available: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param bool|null $available Indicates whether the domain name is available
     * @param string|null $reason If not available, the reason why the domain name is not available
     * @param bool|null $premium Indicates whether the domain name is premium
     * @param int|null $price The price for the action (if available create otherwise transfer) for the premium domain, in cents
     * @param int|null $renewPrice The price for the action renew for the premium domain, in cents
     * @param string|null $currency The currency for the action for the premium domain
     */
    public function __construct(
        ?bool $available = null,
        ?string $reason = null,
        ?bool $premium = null,
        ?int $price = null,
        ?int $renewPrice = null,
        ?string $currency = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['available'] ??= null;
        $this->container['reason'] ??= null;
        $this->container['premium'] ??= null;
        $this->container['price'] ??= null;
        $this->container['renewPrice'] ??= null;
        $this->container['currency'] ??= null;
        if ($available !== null) {
            $this->setAvailable($available);
        }
        if ($reason !== null) {
            $this->setReason($reason);
        }
        if ($premium !== null) {
            $this->setPremium($premium);
        }
        if ($price !== null) {
            $this->setPrice($price);
        }
        if ($renewPrice !== null) {
            $this->setRenewPrice($renewPrice);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
    }


    /**
     * Indicates whether the domain name is available
     *
     * @return bool
     * @throws \LogicException when the model holds no available, which only a model built
     *         without it can lack
     */
    public function getAvailable(): bool
    {
        
        return $this->container['available'] ?? throw new \LogicException(sprintf('this %s holds no available, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets available.
     *
     * @param bool $available Indicates whether the domain name is available
     *
     * @return $this
     */
    public function setAvailable(bool $available): static
    {
        if ($available === null) {
            throw new InvalidArgumentException('available of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['available'] = $available;

        return $this;
    }

    /**
     * If not available, the reason why the domain name is not available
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
     * @param string|null $reason If not available, the reason why the domain name is not available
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
     * Indicates whether the domain name is premium
     *
     * @return bool|null
     */
    public function getPremium(): ?bool
    {
        
        return $this->container['premium'];
        
    }

    /**
     * Sets premium; null unsets it, and it is not sent.
     *
     * @param bool|null $premium Indicates whether the domain name is premium
     *
     * @return $this
     */
    public function setPremium(?bool $premium): static
    {
        if ($premium === null) {
            // unset: left out of what is sent
            $this->container['premium'] = null;
            return $this;
        }
        $this->container['premium'] = $premium;

        return $this;
    }

    /**
     * The price for the action (if available create otherwise transfer) for the premium domain, in cents
     *
     * @return int|null
     */
    public function getPrice(): ?int
    {
        
        return $this->container['price'];
        
    }

    /**
     * Sets price; null unsets it, and it is not sent.
     *
     * @param int|null $price The price for the action (if available create otherwise transfer) for the premium domain, in cents
     *
     * @return $this
     */
    public function setPrice(?int $price): static
    {
        if ($price === null) {
            // unset: left out of what is sent
            $this->container['price'] = null;
            return $this;
        }
        $this->container['price'] = $price;

        return $this;
    }

    /**
     * The price for the action renew for the premium domain, in cents
     *
     * @return int|null
     */
    public function getRenewPrice(): ?int
    {
        
        return $this->container['renewPrice'];
        
    }

    /**
     * Sets renewPrice; null unsets it, and it is not sent.
     *
     * @param int|null $renewPrice The price for the action renew for the premium domain, in cents
     *
     * @return $this
     */
    public function setRenewPrice(?int $renewPrice): static
    {
        if ($renewPrice === null) {
            // unset: left out of what is sent
            $this->container['renewPrice'] = null;
            return $this;
        }
        $this->container['renewPrice'] = $renewPrice;

        return $this;
    }

    /**
     * The currency for the action for the premium domain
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
     * @param string|null $currency The currency for the action for the premium domain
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


