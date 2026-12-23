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

class ChargeCustomerCommandBillable implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ChargeCustomerCommandBillable';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'product' => 'string',
        'action' => 'string',
        'providerName' => 'string',
        'quantity' => 'int',
        'price' => 'int',
        'currency' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'product' => null,
        'action' => null,
        'providerName' => null,
        'quantity' => 'int32',
        'price' => 'int64',
        'currency' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'product' => false,
        'action' => false,
        'providerName' => false,
        'quantity' => false,
        'price' => false,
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
        'product',
        'action',
        'providerName',
        'quantity',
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
        'product' => 'product',
        'action' => 'action',
        'providerName' => 'providerName',
        'quantity' => 'quantity',
        'price' => 'price',
        'currency' => 'currency'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'product' => 'setProduct',
        'action' => 'setAction',
        'providerName' => 'setProviderName',
        'quantity' => 'setQuantity',
        'price' => 'setPrice',
        'currency' => 'setCurrency'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'product' => 'getProduct',
        'action' => 'getAction',
        'providerName' => 'getProviderName',
        'quantity' => 'getQuantity',
        'price' => 'getPrice',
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
     * Pass what to set by name - `new ChargeCustomerCommandBillable(product: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $product
     * @param string|null $action
     * @param string|null $providerName
     * @param int|null $quantity
     * @param int|null $price Forces the price of the billable, in cents
     * @param string|null $currency
     */
    public function __construct(
        ?string $product = null,
        ?string $action = null,
        ?string $providerName = null,
        ?int $quantity = null,
        ?int $price = null,
        ?string $currency = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['product'] ??= null;
        $this->container['action'] ??= null;
        $this->container['providerName'] ??= null;
        $this->container['quantity'] ??= null;
        $this->container['price'] ??= null;
        $this->container['currency'] ??= null;
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($action !== null) {
            $this->setAction($action);
        }
        if ($providerName !== null) {
            $this->setProviderName($providerName);
        }
        if ($quantity !== null) {
            $this->setQuantity($quantity);
        }
        if ($price !== null) {
            $this->setPrice($price);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
    }


    /**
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
     * @param string $product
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
     * @return string
     * @throws \LogicException when the model holds no action, which only a model built
     *         without it can lack
     */
    public function getAction(): string
    {
        
        return $this->container['action'] ?? throw new \LogicException(sprintf('this %s holds no action, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets action.
     *
     * @param string $action
     *
     * @return $this
     */
    public function setAction(string $action): static
    {
        if ($action === null) {
            throw new InvalidArgumentException('action of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['action'] = $action;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no providerName, which only a model built
     *         without it can lack
     */
    public function getProviderName(): string
    {
        
        return $this->container['providerName'] ?? throw new \LogicException(sprintf('this %s holds no providerName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets providerName.
     *
     * @param string $providerName
     *
     * @return $this
     */
    public function setProviderName(string $providerName): static
    {
        if ($providerName === null) {
            throw new InvalidArgumentException('providerName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['providerName'] = $providerName;

        return $this;
    }

    /**
     * @return int
     * @throws \LogicException when the model holds no quantity, which only a model built
     *         without it can lack
     */
    public function getQuantity(): int
    {
        
        return $this->container['quantity'] ?? throw new \LogicException(sprintf('this %s holds no quantity, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets quantity.
     *
     * @param int $quantity
     *
     * @return $this
     */
    public function setQuantity(int $quantity): static
    {
        if ($quantity === null) {
            throw new InvalidArgumentException('quantity of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($quantity < 1)) {
            throw new InvalidArgumentException('invalid value for $quantity of ChargeCustomerCommandBillable, must be bigger than or equal to 1.');
        }

        $this->container['quantity'] = $quantity;

        return $this;
    }

    /**
     * Forces the price of the billable, in cents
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
     * @param int|null $price Forces the price of the billable, in cents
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
        if (($price < 0)) {
            throw new InvalidArgumentException('invalid value for $price of ChargeCustomerCommandBillable, must be bigger than or equal to 0.');
        }

        $this->container['price'] = $price;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        
        return $this->container['currency'];
        
    }

    /**
     * Sets currency; null unsets it, and it is not sent.
     *
     * @param string|null $currency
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


