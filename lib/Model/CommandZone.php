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
 * DNS zone configuration supplied with a domain command.
 */
class CommandZone implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CommandZone';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'service' => '\RealtimeRegister\Model\DnsService',
        'template' => 'string',
        'link' => 'bool',
        'master' => 'string',
        'dnssec' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'service' => null,
        'template' => null,
        'link' => null,
        'master' => null,
        'dnssec' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'service' => false,
        'template' => false,
        'link' => false,
        'master' => false,
        'dnssec' => false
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
        'service' => 'service',
        'template' => 'template',
        'link' => 'link',
        'master' => 'master',
        'dnssec' => 'dnssec'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'service' => 'setService',
        'template' => 'setTemplate',
        'link' => 'setLink',
        'master' => 'setMaster',
        'dnssec' => 'setDnssec'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'service' => 'getService',
        'template' => 'getTemplate',
        'link' => 'getLink',
        'master' => 'getMaster',
        'dnssec' => 'getDnssec'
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
     * Pass what to set by name - `new CommandZone(service: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\DnsService|null $service DNS service to provision, defaults to BASIC
     * @param string|null $template In case of a new zone, the template to use
     * @param bool|null $link Unless false, the zone is linked to the template
     * @param string|null $master In case of a new zone, the IP address of the (hidden) master
     * @param bool|null $dnssec In case of a new zone, provision zone with DNSSEC
     */
    public function __construct(
        ?\RealtimeRegister\Model\DnsService $service = null,
        ?string $template = null,
        ?bool $link = null,
        ?string $master = null,
        ?bool $dnssec = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['service'] ??= null;
        $this->container['template'] ??= null;
        $this->container['link'] ??= null;
        $this->container['master'] ??= null;
        $this->container['dnssec'] ??= null;
        if ($service !== null) {
            $this->setService($service);
        }
        if ($template !== null) {
            $this->setTemplate($template);
        }
        if ($link !== null) {
            $this->setLink($link);
        }
        if ($master !== null) {
            $this->setMaster($master);
        }
        if ($dnssec !== null) {
            $this->setDnssec($dnssec);
        }
    }


    /**
     * DNS service to provision, defaults to BASIC
     *
     * @return \RealtimeRegister\Model\DnsService|null
     */
    public function getService(): ?\RealtimeRegister\Model\DnsService
    {
        
        return $this->container['service'];
        
    }

    /**
     * Sets service; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsService|null $service DNS service to provision, defaults to BASIC
     *
     * @return $this
     */
    public function setService(?\RealtimeRegister\Model\DnsService $service): static
    {
        if ($service === null) {
            // unset: left out of what is sent
            $this->container['service'] = null;
            return $this;
        }
        $this->container['service'] = $service;

        return $this;
    }

    /**
     * In case of a new zone, the template to use
     *
     * @return string|null
     */
    public function getTemplate(): ?string
    {
        
        return $this->container['template'];
        
    }

    /**
     * Sets template; null unsets it, and it is not sent.
     *
     * @param string|null $template In case of a new zone, the template to use
     *
     * @return $this
     */
    public function setTemplate(?string $template): static
    {
        if ($template === null) {
            // unset: left out of what is sent
            $this->container['template'] = null;
            return $this;
        }
        if ((mb_strlen($template) > 40)) {
            throw new InvalidArgumentException('invalid length for $template of CommandZone, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($template) < 3)) {
            throw new InvalidArgumentException('invalid length for $template of CommandZone, must be bigger than or equal to 3.');
        }

        $this->container['template'] = $template;

        return $this;
    }

    /**
     * Unless false, the zone is linked to the template
     *
     * @return bool|null
     */
    public function getLink(): ?bool
    {
        
        return $this->container['link'];
        
    }

    /**
     * Sets link; null unsets it, and it is not sent.
     *
     * @param bool|null $link Unless false, the zone is linked to the template
     *
     * @return $this
     */
    public function setLink(?bool $link): static
    {
        if ($link === null) {
            // unset: left out of what is sent
            $this->container['link'] = null;
            return $this;
        }
        $this->container['link'] = $link;

        return $this;
    }

    /**
     * In case of a new zone, the IP address of the (hidden) master
     *
     * @return string|null
     */
    public function getMaster(): ?string
    {
        
        return $this->container['master'];
        
    }

    /**
     * Sets master; null unsets it, and it is not sent.
     *
     * @param string|null $master In case of a new zone, the IP address of the (hidden) master
     *
     * @return $this
     */
    public function setMaster(?string $master): static
    {
        if ($master === null) {
            // unset: left out of what is sent
            $this->container['master'] = null;
            return $this;
        }
        $this->container['master'] = $master;

        return $this;
    }

    /**
     * In case of a new zone, provision zone with DNSSEC
     *
     * @return bool|null
     */
    public function getDnssec(): ?bool
    {
        
        return $this->container['dnssec'];
        
    }

    /**
     * Sets dnssec; null unsets it, and it is not sent.
     *
     * @param bool|null $dnssec In case of a new zone, provision zone with DNSSEC
     *
     * @return $this
     */
    public function setDnssec(?bool $dnssec): static
    {
        if ($dnssec === null) {
            // unset: left out of what is sent
            $this->container['dnssec'] = null;
            return $this;
        }
        $this->container['dnssec'] = $dnssec;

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


