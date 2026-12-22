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
 * A SiteLock site in a renewal report
 */
class SiteLockSitePayload implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SiteLockSitePayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'account' => 'string',
        'domainName' => 'string',
        'plan' => 'string',
        'renewalDate' => '\DateTime',
        'customer' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'account' => null,
        'domainName' => null,
        'plan' => null,
        'renewalDate' => 'date-time',
        'customer' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'account' => false,
        'domainName' => false,
        'plan' => false,
        'renewalDate' => false,
        'customer' => false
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
        'account' => 'account',
        'domainName' => 'domainName',
        'plan' => 'plan',
        'renewalDate' => 'renewalDate',
        'customer' => 'customer'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'account' => 'setAccount',
        'domainName' => 'setDomainName',
        'plan' => 'setPlan',
        'renewalDate' => 'setRenewalDate',
        'customer' => 'setCustomer'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'account' => 'getAccount',
        'domainName' => 'getDomainName',
        'plan' => 'getPlan',
        'renewalDate' => 'getRenewalDate',
        'customer' => 'getCustomer'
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
     * Pass what to set by name - `new SiteLockSitePayload(account: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $account The SiteLock account of the site
     * @param string|null $domainName The domain name of the site
     * @param string|null $plan The plan of the site
     * @param \DateTimeInterface|null $renewalDate The renewal date of the site
     * @param string|null $customer The customer the site belongs to
     */
    public function __construct(
        ?string $account = null,
        ?string $domainName = null,
        ?string $plan = null,
        ?\DateTimeInterface $renewalDate = null,
        ?string $customer = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['account'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['plan'] ??= null;
        $this->container['renewalDate'] ??= null;
        $this->container['customer'] ??= null;
        if ($account !== null) {
            $this->setAccount($account);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($plan !== null) {
            $this->setPlan($plan);
        }
        if ($renewalDate !== null) {
            $this->setRenewalDate($renewalDate);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
    }


    /**
     * The SiteLock account of the site
     *
     * @return string|null
     */
    public function getAccount(): ?string
    {
        
        return $this->container['account'];
        
    }

    /**
     * Sets account; null unsets it, and it is not sent.
     *
     * @param string|null $account The SiteLock account of the site
     *
     * @return $this
     */
    public function setAccount(?string $account): static
    {
        if ($account === null) {
            // unset: left out of what is sent
            $this->container['account'] = null;
            return $this;
        }
        $this->container['account'] = $account;

        return $this;
    }

    /**
     * The domain name of the site
     *
     * @return string|null
     */
    public function getDomainName(): ?string
    {
        
        return $this->container['domainName'];
        
    }

    /**
     * Sets domainName; null unsets it, and it is not sent.
     *
     * @param string|null $domainName The domain name of the site
     *
     * @return $this
     */
    public function setDomainName(?string $domainName): static
    {
        if ($domainName === null) {
            // unset: left out of what is sent
            $this->container['domainName'] = null;
            return $this;
        }
        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The plan of the site
     *
     * @return string|null
     */
    public function getPlan(): ?string
    {
        
        return $this->container['plan'];
        
    }

    /**
     * Sets plan; null unsets it, and it is not sent.
     *
     * @param string|null $plan The plan of the site
     *
     * @return $this
     */
    public function setPlan(?string $plan): static
    {
        if ($plan === null) {
            // unset: left out of what is sent
            $this->container['plan'] = null;
            return $this;
        }
        $this->container['plan'] = $plan;

        return $this;
    }

    /**
     * The renewal date of the site
     *
     * @return \DateTimeImmutable|null
     */
    public function getRenewalDate(): ?\DateTimeImmutable
    {
        
        return $this->container['renewalDate'];
        
    }

    /**
     * Sets renewalDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $renewalDate The renewal date of the site
     *
     * @return $this
     */
    public function setRenewalDate(?\DateTimeInterface $renewalDate): static
    {
        if ($renewalDate === null) {
            // unset: left out of what is sent
            $this->container['renewalDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $renewalDate = $renewalDate === null ? null : \DateTimeImmutable::createFromInterface($renewalDate);
        $this->container['renewalDate'] = $renewalDate;

        return $this;
    }

    /**
     * The customer the site belongs to
     *
     * @return string|null
     */
    public function getCustomer(): ?string
    {
        
        return $this->container['customer'];
        
    }

    /**
     * Sets customer; null unsets it, and it is not sent.
     *
     * @param string|null $customer The customer the site belongs to
     *
     * @return $this
     */
    public function setCustomer(?string $customer): static
    {
        if ($customer === null) {
            // unset: left out of what is sent
            $this->container['customer'] = null;
            return $this;
        }
        $this->container['customer'] = $customer;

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


