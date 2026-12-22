<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * An abuse indicator found for a domain
 */
class AbuseDomainNotificationIndicator implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'AbuseDomainNotificationIndicator';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'category' => 'string',
        'details' => 'string',
        'feed' => 'string',
        'indicator' => 'string',
        'risk' => 'string',
        'type' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'category' => null,
        'details' => null,
        'feed' => null,
        'indicator' => null,
        'risk' => null,
        'type' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'category' => false,
        'details' => false,
        'feed' => false,
        'indicator' => false,
        'risk' => false,
        'type' => false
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
        'category',
        'feed',
        'indicator',
        'risk',
        'type',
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
        'category' => 'category',
        'details' => 'details',
        'feed' => 'feed',
        'indicator' => 'indicator',
        'risk' => 'risk',
        'type' => 'type'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'category' => 'setCategory',
        'details' => 'setDetails',
        'feed' => 'setFeed',
        'indicator' => 'setIndicator',
        'risk' => 'setRisk',
        'type' => 'setType'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'category' => 'getCategory',
        'details' => 'getDetails',
        'feed' => 'getFeed',
        'indicator' => 'getIndicator',
        'risk' => 'getRisk',
        'type' => 'getType'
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
     * Pass what to set by name - `new AbuseDomainNotificationIndicator(category: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $category The category of the abuse
     * @param string|null $details A URL with the details of the abuse
     * @param string|null $feed The name of the feed that reported the abuse
     * @param string|null $indicator The indicator, for example the URL that was flagged
     * @param string|null $risk The risk level
     * @param string|null $type The type of the indicator
     */
    public function __construct(
        ?string $category = null,
        ?string $details = null,
        ?string $feed = null,
        ?string $indicator = null,
        ?string $risk = null,
        ?string $type = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['category'] ??= null;
        $this->container['details'] ??= null;
        $this->container['feed'] ??= null;
        $this->container['indicator'] ??= null;
        $this->container['risk'] ??= null;
        $this->container['type'] ??= null;
        if ($category !== null) {
            $this->setCategory($category);
        }
        if ($details !== null) {
            $this->setDetails($details);
        }
        if ($feed !== null) {
            $this->setFeed($feed);
        }
        if ($indicator !== null) {
            $this->setIndicator($indicator);
        }
        if ($risk !== null) {
            $this->setRisk($risk);
        }
        if ($type !== null) {
            $this->setType($type);
        }
    }


    /**
     * The category of the abuse
     *
     * @return string
     * @throws \LogicException when the model holds no category, which only a model built
     *         without it can lack
     */
    public function getCategory(): string
    {
        
        return $this->container['category'] ?? throw new \LogicException(sprintf('this %s holds no category, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets category.
     *
     * @param string $category The category of the abuse
     *
     * @return $this
     */
    public function setCategory(string $category): static
    {
        if ($category === null) {
            throw new InvalidArgumentException('category of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['category'] = $category;

        return $this;
    }

    /**
     * A URL with the details of the abuse
     *
     * @return string|null
     */
    public function getDetails(): ?string
    {
        
        return $this->container['details'];
        
    }

    /**
     * Sets details; null unsets it, and it is not sent.
     *
     * @param string|null $details A URL with the details of the abuse
     *
     * @return $this
     */
    public function setDetails(?string $details): static
    {
        if ($details === null) {
            // unset: left out of what is sent
            $this->container['details'] = null;
            return $this;
        }
        $this->container['details'] = $details;

        return $this;
    }

    /**
     * The name of the feed that reported the abuse
     *
     * @return string
     * @throws \LogicException when the model holds no feed, which only a model built
     *         without it can lack
     */
    public function getFeed(): string
    {
        
        return $this->container['feed'] ?? throw new \LogicException(sprintf('this %s holds no feed, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets feed.
     *
     * @param string $feed The name of the feed that reported the abuse
     *
     * @return $this
     */
    public function setFeed(string $feed): static
    {
        if ($feed === null) {
            throw new InvalidArgumentException('feed of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['feed'] = $feed;

        return $this;
    }

    /**
     * The indicator, for example the URL that was flagged
     *
     * @return string
     * @throws \LogicException when the model holds no indicator, which only a model built
     *         without it can lack
     */
    public function getIndicator(): string
    {
        
        return $this->container['indicator'] ?? throw new \LogicException(sprintf('this %s holds no indicator, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets indicator.
     *
     * @param string $indicator The indicator, for example the URL that was flagged
     *
     * @return $this
     */
    public function setIndicator(string $indicator): static
    {
        if ($indicator === null) {
            throw new InvalidArgumentException('indicator of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['indicator'] = $indicator;

        return $this;
    }

    /**
     * The risk level
     *
     * @return string
     * @throws \LogicException when the model holds no risk, which only a model built
     *         without it can lack
     */
    public function getRisk(): string
    {
        
        return $this->container['risk'] ?? throw new \LogicException(sprintf('this %s holds no risk, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets risk.
     *
     * @param string $risk The risk level
     *
     * @return $this
     */
    public function setRisk(string $risk): static
    {
        if ($risk === null) {
            throw new InvalidArgumentException('risk of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['risk'] = $risk;

        return $this;
    }

    /**
     * The type of the indicator
     *
     * @return string
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): string
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param string $type The type of the indicator
     *
     * @return $this
     */
    public function setType(string $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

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


