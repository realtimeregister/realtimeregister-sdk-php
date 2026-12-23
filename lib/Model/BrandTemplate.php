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
 * A brand template
 */
class BrandTemplate implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'BrandTemplate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'contexts' => 'string[]',
        'brand' => 'string',
        'name' => '\RealtimeRegister\Model\BrandTemplateName',
        'subject' => 'string',
        'text' => 'string',
        'html' => 'string',
        'media' => 'array<string,\RealtimeRegister\Model\BrandTemplateMedia>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'contexts' => null,
        'brand' => null,
        'name' => null,
        'subject' => null,
        'text' => null,
        'html' => null,
        'media' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'contexts' => false,
        'brand' => false,
        'name' => false,
        'subject' => false,
        'text' => false,
        'html' => false,
        'media' => false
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
        'contexts',
        'name',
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
        'contexts' => 'contexts',
        'brand' => 'brand',
        'name' => 'name',
        'subject' => 'subject',
        'text' => 'text',
        'html' => 'html',
        'media' => 'media'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'contexts' => 'setContexts',
        'brand' => 'setBrand',
        'name' => 'setName',
        'subject' => 'setSubject',
        'text' => 'setText',
        'html' => 'setHtml',
        'media' => 'setMedia'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'contexts' => 'getContexts',
        'brand' => 'getBrand',
        'name' => 'getName',
        'subject' => 'getSubject',
        'text' => 'getText',
        'html' => 'getHtml',
        'media' => 'getMedia'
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
     * Pass what to set by name - `new BrandTemplate(contexts: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string[]|null $contexts List of contexts in which this template can be used, "base" is the default, other contexts specify specific registries with a different base template
     * @param string|null $brand The handle of the brand the template belongs to
     * @param \RealtimeRegister\Model\BrandTemplateName|null $name The name of the template
     * @param string|null $subject The subject, in case of a mail template
     * @param string|null $text The plain text template, in case of a mail template
     * @param string|null $html The HTML template
     * @param array<string, mixed>|object|null $media Media embedded in the template, keyed by name
     */
    public function __construct(
        ?array $contexts = null,
        ?string $brand = null,
        ?\RealtimeRegister\Model\BrandTemplateName $name = null,
        ?string $subject = null,
        ?string $text = null,
        ?string $html = null,
        array|object|null $media = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['contexts'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['name'] ??= null;
        $this->container['subject'] ??= null;
        $this->container['text'] ??= null;
        $this->container['html'] ??= null;
        $this->container['media'] ??= null;
        if ($contexts !== null) {
            $this->setContexts($contexts);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($subject !== null) {
            $this->setSubject($subject);
        }
        if ($text !== null) {
            $this->setText($text);
        }
        if ($html !== null) {
            $this->setHtml($html);
        }
        if ($media !== null) {
            $this->setMedia($media);
        }
    }


    /**
     * List of contexts in which this template can be used, "base" is the default, other contexts specify specific registries with a different base template
     *
     * @return string[]
     * @throws \LogicException when the model holds no contexts, which only a model built
     *         without it can lack
     */
    public function getContexts(): array
    {
        
        return $this->container['contexts'] ?? throw new \LogicException(sprintf('this %s holds no contexts, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets contexts.
     *
     * @param string[] $contexts List of contexts in which this template can be used, "base" is the default, other contexts specify specific registries with a different base template
     *
     * @return $this
     */
    public function setContexts(array $contexts): static
    {
        if ($contexts === null) {
            throw new InvalidArgumentException('contexts of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['contexts'] = $contexts;

        return $this;
    }

    /**
     * The handle of the brand the template belongs to
     *
     * @return string|null
     */
    public function getBrand(): ?string
    {
        
        return $this->container['brand'];
        
    }

    /**
     * Sets brand; null unsets it, and it is not sent.
     *
     * @param string|null $brand The handle of the brand the template belongs to
     *
     * @return $this
     */
    public function setBrand(?string $brand): static
    {
        if ($brand === null) {
            // unset: left out of what is sent
            $this->container['brand'] = null;
            return $this;
        }
        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * The name of the template
     *
     * @return \RealtimeRegister\Model\BrandTemplateName
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): \RealtimeRegister\Model\BrandTemplateName
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     *
     * @return $this
     */
    public function setName(\RealtimeRegister\Model\BrandTemplateName $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The subject, in case of a mail template
     *
     * @return string|null
     */
    public function getSubject(): ?string
    {
        
        return $this->container['subject'];
        
    }

    /**
     * Sets subject; null unsets it, and it is not sent.
     *
     * @param string|null $subject The subject, in case of a mail template
     *
     * @return $this
     */
    public function setSubject(?string $subject): static
    {
        if ($subject === null) {
            // unset: left out of what is sent
            $this->container['subject'] = null;
            return $this;
        }
        if ((mb_strlen($subject) > 255)) {
            throw new InvalidArgumentException('invalid length for $subject of BrandTemplate, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($subject) < 1)) {
            throw new InvalidArgumentException('invalid length for $subject of BrandTemplate, must be bigger than or equal to 1.');
        }

        $this->container['subject'] = $subject;

        return $this;
    }

    /**
     * The plain text template, in case of a mail template
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        
        return $this->container['text'];
        
    }

    /**
     * Sets text; null unsets it, and it is not sent.
     *
     * @param string|null $text The plain text template, in case of a mail template
     *
     * @return $this
     */
    public function setText(?string $text): static
    {
        if ($text === null) {
            // unset: left out of what is sent
            $this->container['text'] = null;
            return $this;
        }
        $this->container['text'] = $text;

        return $this;
    }

    /**
     * The HTML template
     *
     * @return string|null
     */
    public function getHtml(): ?string
    {
        
        return $this->container['html'];
        
    }

    /**
     * Sets html; null unsets it, and it is not sent.
     *
     * @param string|null $html The HTML template
     *
     * @return $this
     */
    public function setHtml(?string $html): static
    {
        if ($html === null) {
            // unset: left out of what is sent
            $this->container['html'] = null;
            return $this;
        }
        $this->container['html'] = $html;

        return $this;
    }

    /**
     * Media embedded in the template, keyed by name
     *
     * @return array<string, mixed>|object|null
     */
    public function getMedia(): array|object|null
    {
        
        return $this->container['media'];
        
    }

    /**
     * Sets media; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $media Media embedded in the template, keyed by name
     *
     * @return $this
     */
    public function setMedia(array|object|null $media): static
    {
        if ($media === null) {
            // unset: left out of what is sent
            $this->container['media'] = null;
            return $this;
        }
        $this->container['media'] = $media;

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


