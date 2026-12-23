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
 * A product billed in a transaction
 */
class TransactionBillable implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'TransactionBillable';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'amount' => 'int',
        'product' => 'string',
        'action' => 'string',
        'quantity' => 'int',
        'providerName' => 'string',
        'description' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'amount' => 'int64',
        'product' => null,
        'action' => null,
        'quantity' => 'int32',
        'providerName' => null,
        'description' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'amount' => false,
        'product' => false,
        'action' => false,
        'quantity' => false,
        'providerName' => false,
        'description' => false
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
        'amount',
        'product',
        'action',
        'quantity',
        'providerName',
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
        'amount' => 'amount',
        'product' => 'product',
        'action' => 'action',
        'quantity' => 'quantity',
        'providerName' => 'providerName',
        'description' => 'description'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'amount' => 'setAmount',
        'product' => 'setProduct',
        'action' => 'setAction',
        'quantity' => 'setQuantity',
        'providerName' => 'setProviderName',
        'description' => 'setDescription'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'amount' => 'getAmount',
        'product' => 'getProduct',
        'action' => 'getAction',
        'quantity' => 'getQuantity',
        'providerName' => 'getProviderName',
        'description' => 'getDescription'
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
     * Pass what to set by name - `new TransactionBillable(amount: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $amount The amount charged for this product, in cents
     * @param string|null $product The product
     * @param string|null $action The action
     * @param int|null $quantity The quantity charged
     * @param string|null $providerName The provider name
     * @param string|null $description A description of the billable
     */
    public function __construct(
        ?int $amount = null,
        ?string $product = null,
        ?string $action = null,
        ?int $quantity = null,
        ?string $providerName = null,
        ?string $description = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['amount'] ??= null;
        $this->container['product'] ??= null;
        $this->container['action'] ??= null;
        $this->container['quantity'] ??= null;
        $this->container['providerName'] ??= null;
        $this->container['description'] ??= null;
        if ($amount !== null) {
            $this->setAmount($amount);
        }
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($action !== null) {
            $this->setAction($action);
        }
        if ($quantity !== null) {
            $this->setQuantity($quantity);
        }
        if ($providerName !== null) {
            $this->setProviderName($providerName);
        }
        if ($description !== null) {
            $this->setDescription($description);
        }
    }


    /**
     * The amount charged for this product, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no amount, which only a model built
     *         without it can lack
     */
    public function getAmount(): int
    {
        
        return $this->container['amount'] ?? throw new \LogicException(sprintf('this %s holds no amount, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets amount.
     *
     * @param int $amount The amount charged for this product, in cents
     *
     * @return $this
     */
    public function setAmount(int $amount): static
    {
        if ($amount === null) {
            throw new InvalidArgumentException('amount of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['amount'] = $amount;

        return $this;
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
     * The quantity charged
     *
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
     * @param int $quantity The quantity charged
     *
     * @return $this
     */
    public function setQuantity(int $quantity): static
    {
        if ($quantity === null) {
            throw new InvalidArgumentException('quantity of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['quantity'] = $quantity;

        return $this;
    }

    /**
     * The provider name
     *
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
     * @param string $providerName The provider name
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
     * A description of the billable
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        
        return $this->container['description'];
        
    }

    /**
     * Sets description; null unsets it, and it is not sent.
     *
     * @param string|null $description A description of the billable
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        if ($description === null) {
            // unset: left out of what is sent
            $this->container['description'] = null;
            return $this;
        }
        $this->container['description'] = $description;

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


