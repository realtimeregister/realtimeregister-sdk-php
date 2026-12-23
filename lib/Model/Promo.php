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
 * A price promotion
 */
class Promo implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Promo';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'product' => 'string',
        'action' => 'string',
        'currency' => 'string',
        'price' => 'int',
        'fromDate' => '\DateTime',
        'endDate' => '\DateTime',
        'active' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'product' => null,
        'action' => null,
        'currency' => null,
        'price' => 'int64',
        'fromDate' => 'date-time',
        'endDate' => 'date-time',
        'active' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'product' => false,
        'action' => false,
        'currency' => false,
        'price' => false,
        'fromDate' => false,
        'endDate' => false,
        'active' => false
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
        'currency',
        'price',
        'fromDate',
        'endDate',
        'active',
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
        'currency' => 'currency',
        'price' => 'price',
        'fromDate' => 'fromDate',
        'endDate' => 'endDate',
        'active' => 'active'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'product' => 'setProduct',
        'action' => 'setAction',
        'currency' => 'setCurrency',
        'price' => 'setPrice',
        'fromDate' => 'setFromDate',
        'endDate' => 'setEndDate',
        'active' => 'setActive'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'product' => 'getProduct',
        'action' => 'getAction',
        'currency' => 'getCurrency',
        'price' => 'getPrice',
        'fromDate' => 'getFromDate',
        'endDate' => 'getEndDate',
        'active' => 'getActive'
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
     * Pass what to set by name - `new Promo(product: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $product The product
     * @param string|null $action The action
     * @param string|null $currency The currency for the product
     * @param int|null $price The price for the action for the product, in cents
     * @param \DateTimeInterface|null $fromDate The effective date of the price change
     * @param \DateTimeInterface|null $endDate The end date of the promo
     * @param bool|null $active Whether or not the promo is active for your account. If not, see the portal for requirements to participate in the promo.
     */
    public function __construct(
        ?string $product = null,
        ?string $action = null,
        ?string $currency = null,
        ?int $price = null,
        ?\DateTimeInterface $fromDate = null,
        ?\DateTimeInterface $endDate = null,
        ?bool $active = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['product'] ??= null;
        $this->container['action'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['price'] ??= null;
        $this->container['fromDate'] ??= null;
        $this->container['endDate'] ??= null;
        $this->container['active'] ??= null;
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($action !== null) {
            $this->setAction($action);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($price !== null) {
            $this->setPrice($price);
        }
        if ($fromDate !== null) {
            $this->setFromDate($fromDate);
        }
        if ($endDate !== null) {
            $this->setEndDate($endDate);
        }
        if ($active !== null) {
            $this->setActive($active);
        }
    }


    /**
     * The product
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
     * @param string $product The product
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
     * The action
     *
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
     * @param string $action The action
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
     * The currency for the product
     *
     * @return string
     * @throws \LogicException when the model holds no currency, which only a model built
     *         without it can lack
     */
    public function getCurrency(): string
    {
        
        return $this->container['currency'] ?? throw new \LogicException(sprintf('this %s holds no currency, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets currency.
     *
     * @param string $currency The currency for the product
     *
     * @return $this
     */
    public function setCurrency(string $currency): static
    {
        if ($currency === null) {
            throw new InvalidArgumentException('currency of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * The price for the action for the product, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no price, which only a model built
     *         without it can lack
     */
    public function getPrice(): int
    {
        
        return $this->container['price'] ?? throw new \LogicException(sprintf('this %s holds no price, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets price.
     *
     * @param int $price The price for the action for the product, in cents
     *
     * @return $this
     */
    public function setPrice(int $price): static
    {
        if ($price === null) {
            throw new InvalidArgumentException('price of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['price'] = $price;

        return $this;
    }

    /**
     * The effective date of the price change
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no fromDate, which only a model built
     *         without it can lack
     */
    public function getFromDate(): \DateTimeImmutable
    {
        
        return $this->container['fromDate'] ?? throw new \LogicException(sprintf('this %s holds no fromDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets fromDate.
     *
     * @param \DateTimeInterface $fromDate The effective date of the price change
     *
     * @return $this
     */
    public function setFromDate(\DateTimeInterface $fromDate): static
    {
        if ($fromDate === null) {
            throw new InvalidArgumentException('fromDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $fromDate = $fromDate === null ? null : \DateTimeImmutable::createFromInterface($fromDate);
        $this->container['fromDate'] = $fromDate;

        return $this;
    }

    /**
     * The end date of the promo
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no endDate, which only a model built
     *         without it can lack
     */
    public function getEndDate(): \DateTimeImmutable
    {
        
        return $this->container['endDate'] ?? throw new \LogicException(sprintf('this %s holds no endDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets endDate.
     *
     * @param \DateTimeInterface $endDate The end date of the promo
     *
     * @return $this
     */
    public function setEndDate(\DateTimeInterface $endDate): static
    {
        if ($endDate === null) {
            throw new InvalidArgumentException('endDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $endDate = $endDate === null ? null : \DateTimeImmutable::createFromInterface($endDate);
        $this->container['endDate'] = $endDate;

        return $this;
    }

    /**
     * Whether or not the promo is active for your account. If not, see the portal for requirements to participate in the promo.
     *
     * @return bool
     * @throws \LogicException when the model holds no active, which only a model built
     *         without it can lack
     */
    public function getActive(): bool
    {
        
        return $this->container['active'] ?? throw new \LogicException(sprintf('this %s holds no active, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets active.
     *
     * @param bool $active Whether or not the promo is active for your account. If not, see the portal for requirements to participate in the promo.
     *
     * @return $this
     */
    public function setActive(bool $active): static
    {
        if ($active === null) {
            throw new InvalidArgumentException('active of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['active'] = $active;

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


