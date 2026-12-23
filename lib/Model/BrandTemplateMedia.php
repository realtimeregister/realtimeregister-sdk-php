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
 * Media embedded in a brand template
 */
class BrandTemplateMedia implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'BrandTemplateMedia';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'name' => 'string',
        'mimetype' => 'string',
        'size' => 'int',
        'url' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'name' => null,
        'mimetype' => null,
        'size' => 'int32',
        'url' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'name' => false,
        'mimetype' => false,
        'size' => false,
        'url' => false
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
        'name',
        'mimetype',
        'size',
        'url',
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
        'name' => 'name',
        'mimetype' => 'mimetype',
        'size' => 'size',
        'url' => 'url'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'name' => 'setName',
        'mimetype' => 'setMimetype',
        'size' => 'setSize',
        'url' => 'setUrl'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'name' => 'getName',
        'mimetype' => 'getMimetype',
        'size' => 'getSize',
        'url' => 'getUrl'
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
     * Pass what to set by name - `new BrandTemplateMedia(name: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $name The name of the media, used to reference it from the template
     * @param string|null $mimetype The media type of the media
     * @param int|null $size The size of the media in bytes
     * @param string|null $url The URL the media is served from
     */
    public function __construct(
        ?string $name = null,
        ?string $mimetype = null,
        ?int $size = null,
        ?string $url = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['name'] ??= null;
        $this->container['mimetype'] ??= null;
        $this->container['size'] ??= null;
        $this->container['url'] ??= null;
        if ($name !== null) {
            $this->setName($name);
        }
        if ($mimetype !== null) {
            $this->setMimetype($mimetype);
        }
        if ($size !== null) {
            $this->setSize($size);
        }
        if ($url !== null) {
            $this->setUrl($url);
        }
    }


    /**
     * The name of the media, used to reference it from the template
     *
     * @return string
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): string
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param string $name The name of the media, used to reference it from the template
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($name) > 40)) {
            throw new InvalidArgumentException('invalid length for $name of BrandTemplateMedia, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($name) < 3)) {
            throw new InvalidArgumentException('invalid length for $name of BrandTemplateMedia, must be bigger than or equal to 3.');
        }

        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The media type of the media
     *
     * @return string
     * @throws \LogicException when the model holds no mimetype, which only a model built
     *         without it can lack
     */
    public function getMimetype(): string
    {
        
        return $this->container['mimetype'] ?? throw new \LogicException(sprintf('this %s holds no mimetype, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets mimetype.
     *
     * @param string $mimetype The media type of the media
     *
     * @return $this
     */
    public function setMimetype(string $mimetype): static
    {
        if ($mimetype === null) {
            throw new InvalidArgumentException('mimetype of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['mimetype'] = $mimetype;

        return $this;
    }

    /**
     * The size of the media in bytes
     *
     * @return int
     * @throws \LogicException when the model holds no size, which only a model built
     *         without it can lack
     */
    public function getSize(): int
    {
        
        return $this->container['size'] ?? throw new \LogicException(sprintf('this %s holds no size, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets size.
     *
     * @param int $size The size of the media in bytes
     *
     * @return $this
     */
    public function setSize(int $size): static
    {
        if ($size === null) {
            throw new InvalidArgumentException('size of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['size'] = $size;

        return $this;
    }

    /**
     * The URL the media is served from
     *
     * @return string
     * @throws \LogicException when the model holds no url, which only a model built
     *         without it can lack
     */
    public function getUrl(): string
    {
        
        return $this->container['url'] ?? throw new \LogicException(sprintf('this %s holds no url, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets url.
     *
     * @param string $url The URL the media is served from
     *
     * @return $this
     */
    public function setUrl(string $url): static
    {
        if ($url === null) {
            throw new InvalidArgumentException('url of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['url'] = $url;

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


