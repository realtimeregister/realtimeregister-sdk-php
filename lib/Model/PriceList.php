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
 * A topical list of prices for all products applicable for the customer
 */
class PriceList implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'PriceList';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'prices' => '\RealtimeRegister\Model\Price[]',
        'priceChanges' => '\RealtimeRegister\Model\PriceChange[]',
        'promos' => '\RealtimeRegister\Model\Promo[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'prices' => null,
        'priceChanges' => null,
        'promos' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'prices' => false,
        'priceChanges' => false,
        'promos' => false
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
        'prices',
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
        'prices' => 'prices',
        'priceChanges' => 'priceChanges',
        'promos' => 'promos'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'prices' => 'setPrices',
        'priceChanges' => 'setPriceChanges',
        'promos' => 'setPromos'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'prices' => 'getPrices',
        'priceChanges' => 'getPriceChanges',
        'promos' => 'getPromos'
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
     * Pass what to set by name - `new PriceList(prices: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\Price[]|null $prices A list of prices
     * @param \RealtimeRegister\Model\PriceChange[]|null $priceChanges A list of price changes
     * @param \RealtimeRegister\Model\Promo[]|null $promos A list of promos
     */
    public function __construct(
        ?array $prices = null,
        ?array $priceChanges = null,
        ?array $promos = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['prices'] ??= null;
        $this->container['priceChanges'] ??= null;
        $this->container['promos'] ??= null;
        if ($prices !== null) {
            $this->setPrices($prices);
        }
        if ($priceChanges !== null) {
            $this->setPriceChanges($priceChanges);
        }
        if ($promos !== null) {
            $this->setPromos($promos);
        }
    }


    /**
     * A list of prices
     *
     * @return \RealtimeRegister\Model\Price[]
     * @throws \LogicException when the model holds no prices, which only a model built
     *         without it can lack
     */
    public function getPrices(): array
    {
        
        return $this->container['prices'] ?? throw new \LogicException(sprintf('this %s holds no prices, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets prices.
     *
     * @param \RealtimeRegister\Model\Price[] $prices A list of prices
     *
     * @return $this
     */
    public function setPrices(array $prices): static
    {
        if ($prices === null) {
            throw new InvalidArgumentException('prices of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['prices'] = $prices;

        return $this;
    }

    /**
     * A list of price changes
     *
     * @return \RealtimeRegister\Model\PriceChange[]|null
     */
    public function getPriceChanges(): ?array
    {
        
        return $this->container['priceChanges'];
        
    }

    /**
     * Sets priceChanges; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PriceChange[]|null $priceChanges A list of price changes
     *
     * @return $this
     */
    public function setPriceChanges(?array $priceChanges): static
    {
        if ($priceChanges === null) {
            // unset: left out of what is sent
            $this->container['priceChanges'] = null;
            return $this;
        }
        $this->container['priceChanges'] = $priceChanges;

        return $this;
    }

    /**
     * A list of promos
     *
     * @return \RealtimeRegister\Model\Promo[]|null
     */
    public function getPromos(): ?array
    {
        
        return $this->container['promos'];
        
    }

    /**
     * Sets promos; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\Promo[]|null $promos A list of promos
     *
     * @return $this
     */
    public function setPromos(?array $promos): static
    {
        if ($promos === null) {
            // unset: left out of what is sent
            $this->container['promos'] = null;
            return $this;
        }
        $this->container['promos'] = $promos;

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


