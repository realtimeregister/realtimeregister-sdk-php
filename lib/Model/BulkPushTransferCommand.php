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
 * The command of a customer bulkPushTransfer process.
 */
class BulkPushTransferCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'BulkPushTransferCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'fromCustomer' => 'string',
        'prefix' => 'string',
        'brandHandling' => '\RealtimeRegister\Model\BulkPushBrandOption',
        'brandToUse' => 'string',
        'domainNames' => 'string[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'fromCustomer' => null,
        'prefix' => null,
        'brandHandling' => null,
        'brandToUse' => null,
        'domainNames' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'fromCustomer' => false,
        'prefix' => false,
        'brandHandling' => false,
        'brandToUse' => false,
        'domainNames' => false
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
        'customer',
        'fromCustomer',
        'brandHandling',
        'domainNames',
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
        'customer' => 'customer',
        'fromCustomer' => 'fromCustomer',
        'prefix' => 'prefix',
        'brandHandling' => 'brandHandling',
        'brandToUse' => 'brandToUse',
        'domainNames' => 'domainNames'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'fromCustomer' => 'setFromCustomer',
        'prefix' => 'setPrefix',
        'brandHandling' => 'setBrandHandling',
        'brandToUse' => 'setBrandToUse',
        'domainNames' => 'setDomainNames'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'fromCustomer' => 'getFromCustomer',
        'prefix' => 'getPrefix',
        'brandHandling' => 'getBrandHandling',
        'brandToUse' => 'getBrandToUse',
        'domainNames' => 'getDomainNames'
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
     * Pass what to set by name - `new BulkPushTransferCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer
     * @param string|null $fromCustomer
     * @param string|null $prefix
     * @param \RealtimeRegister\Model\BulkPushBrandOption|null $brandHandling
     * @param string|null $brandToUse
     * @param string[]|null $domainNames
     */
    public function __construct(
        ?string $customer = null,
        ?string $fromCustomer = null,
        ?string $prefix = null,
        ?\RealtimeRegister\Model\BulkPushBrandOption $brandHandling = null,
        ?string $brandToUse = null,
        ?array $domainNames = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['fromCustomer'] ??= null;
        $this->container['prefix'] ??= null;
        $this->container['brandHandling'] ??= null;
        $this->container['brandToUse'] ??= null;
        $this->container['domainNames'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($fromCustomer !== null) {
            $this->setFromCustomer($fromCustomer);
        }
        if ($prefix !== null) {
            $this->setPrefix($prefix);
        }
        if ($brandHandling !== null) {
            $this->setBrandHandling($brandHandling);
        }
        if ($brandToUse !== null) {
            $this->setBrandToUse($brandToUse);
        }
        if ($domainNames !== null) {
            $this->setDomainNames($domainNames);
        }
    }


    /**
     * @return string
     * @throws \LogicException when the model holds no customer, which only a model built
     *         without it can lack
     */
    public function getCustomer(): string
    {
        
        return $this->container['customer'] ?? throw new \LogicException(sprintf('this %s holds no customer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customer.
     *
     * @param string $customer
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of BulkPushTransferCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of BulkPushTransferCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no fromCustomer, which only a model built
     *         without it can lack
     */
    public function getFromCustomer(): string
    {
        
        return $this->container['fromCustomer'] ?? throw new \LogicException(sprintf('this %s holds no fromCustomer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets fromCustomer.
     *
     * @param string $fromCustomer
     *
     * @return $this
     */
    public function setFromCustomer(string $fromCustomer): static
    {
        if ($fromCustomer === null) {
            throw new InvalidArgumentException('fromCustomer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($fromCustomer) > 40)) {
            throw new InvalidArgumentException('invalid length for $fromCustomer of BulkPushTransferCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($fromCustomer) < 3)) {
            throw new InvalidArgumentException('invalid length for $fromCustomer of BulkPushTransferCommand, must be bigger than or equal to 3.');
        }

        $this->container['fromCustomer'] = $fromCustomer;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPrefix(): ?string
    {
        
        return $this->container['prefix'];
        
    }

    /**
     * Sets prefix; null unsets it, and it is not sent.
     *
     * @param string|null $prefix
     *
     * @return $this
     */
    public function setPrefix(?string $prefix): static
    {
        if ($prefix === null) {
            // unset: left out of what is sent
            $this->container['prefix'] = null;
            return $this;
        }
        $this->container['prefix'] = $prefix;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\BulkPushBrandOption
     * @throws \LogicException when the model holds no brandHandling, which only a model built
     *         without it can lack
     */
    public function getBrandHandling(): \RealtimeRegister\Model\BulkPushBrandOption
    {
        
        return $this->container['brandHandling'] ?? throw new \LogicException(sprintf('this %s holds no brandHandling, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets brandHandling.
     *
     * @param \RealtimeRegister\Model\BulkPushBrandOption $brandHandling
     *
     * @return $this
     */
    public function setBrandHandling(\RealtimeRegister\Model\BulkPushBrandOption $brandHandling): static
    {
        if ($brandHandling === null) {
            throw new InvalidArgumentException('brandHandling of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['brandHandling'] = $brandHandling;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBrandToUse(): ?string
    {
        
        return $this->container['brandToUse'];
        
    }

    /**
     * Sets brandToUse; null unsets it, and it is not sent.
     *
     * @param string|null $brandToUse
     *
     * @return $this
     */
    public function setBrandToUse(?string $brandToUse): static
    {
        if ($brandToUse === null) {
            // unset: left out of what is sent
            $this->container['brandToUse'] = null;
            return $this;
        }
        $this->container['brandToUse'] = $brandToUse;

        return $this;
    }

    /**
     * @return string[]
     * @throws \LogicException when the model holds no domainNames, which only a model built
     *         without it can lack
     */
    public function getDomainNames(): array
    {
        
        return $this->container['domainNames'] ?? throw new \LogicException(sprintf('this %s holds no domainNames, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets domainNames.
     *
     * @param string[] $domainNames
     *
     * @return $this
     */
    public function setDomainNames(array $domainNames): static
    {
        if ($domainNames === null) {
            throw new InvalidArgumentException('domainNames of ' . static::$openAPIModelName . ' cannot be null');
        }

        if ((count($domainNames) < 1)) {
            throw new InvalidArgumentException('invalid length for $domainNames of BulkPushTransferCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['domainNames'] = $domainNames;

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


