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
 * A SiteLock site
 */
class SiteLockSite implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SiteLockSite';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'account' => 'string',
        'domainName' => 'string',
        'plan' => 'string',
        'renewalDate' => '\DateTime',
        'addOns' => '\RealtimeRegister\Model\SiteLockAddOn[]',
        'customer' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'account' => null,
        'domainName' => null,
        'plan' => null,
        'renewalDate' => 'date-time',
        'addOns' => null,
        'customer' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'createdDate' => false,
        'updatedDate' => false,
        'account' => false,
        'domainName' => false,
        'plan' => false,
        'renewalDate' => false,
        'addOns' => false,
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
        'createdDate',
        'account',
        'domainName',
        'plan',
        'renewalDate',
        'customer',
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
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'account' => 'account',
        'domainName' => 'domainName',
        'plan' => 'plan',
        'renewalDate' => 'renewalDate',
        'addOns' => 'addOns',
        'customer' => 'customer'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'account' => 'setAccount',
        'domainName' => 'setDomainName',
        'plan' => 'setPlan',
        'renewalDate' => 'setRenewalDate',
        'addOns' => 'setAddOns',
        'customer' => 'setCustomer'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'account' => 'getAccount',
        'domainName' => 'getDomainName',
        'plan' => 'getPlan',
        'renewalDate' => 'getRenewalDate',
        'addOns' => 'getAddOns',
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
     * Pass what to set by name - `new SiteLockSite(createdDate: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $createdDate The date the site was created
     * @param \DateTimeInterface|null $updatedDate The date the site was last updated
     * @param string|null $account The username of the account the site belongs to
     * @param string|null $domainName The domain name of the site
     * @param string|null $plan The SiteLock plan of the site
     * @param \DateTimeInterface|null $renewalDate The date the site is renewed
     * @param \RealtimeRegister\Model\SiteLockAddOn[]|null $addOns The add-ons of the site
     * @param string|null $customer The customer handle the account belongs to
     */
    public function __construct(
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?string $account = null,
        ?string $domainName = null,
        ?string $plan = null,
        ?\DateTimeInterface $renewalDate = null,
        ?array $addOns = null,
        ?string $customer = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['account'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['plan'] ??= null;
        $this->container['renewalDate'] ??= null;
        $this->container['addOns'] ??= null;
        $this->container['customer'] ??= null;
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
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
        if ($addOns !== null) {
            $this->setAddOns($addOns);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
    }


    /**
     * The date the site was created
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no createdDate, which only a model built
     *         without it can lack
     */
    public function getCreatedDate(): \DateTimeImmutable
    {
        
        return $this->container['createdDate'] ?? throw new \LogicException(sprintf('this %s holds no createdDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets createdDate.
     *
     * @param \DateTimeInterface $createdDate The date the site was created
     *
     * @return $this
     */
    public function setCreatedDate(\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            throw new InvalidArgumentException('createdDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $createdDate = $createdDate === null ? null : \DateTimeImmutable::createFromInterface($createdDate);
        $this->container['createdDate'] = $createdDate;

        return $this;
    }

    /**
     * The date the site was last updated
     *
     * @return \DateTimeImmutable|null
     */
    public function getUpdatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['updatedDate'];
        
    }

    /**
     * Sets updatedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $updatedDate The date the site was last updated
     *
     * @return $this
     */
    public function setUpdatedDate(?\DateTimeInterface $updatedDate): static
    {
        if ($updatedDate === null) {
            // unset: left out of what is sent
            $this->container['updatedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $updatedDate = $updatedDate === null ? null : \DateTimeImmutable::createFromInterface($updatedDate);
        $this->container['updatedDate'] = $updatedDate;

        return $this;
    }

    /**
     * The username of the account the site belongs to
     *
     * @return string
     * @throws \LogicException when the model holds no account, which only a model built
     *         without it can lack
     */
    public function getAccount(): string
    {
        
        return $this->container['account'] ?? throw new \LogicException(sprintf('this %s holds no account, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets account.
     *
     * @param string $account The username of the account the site belongs to
     *
     * @return $this
     */
    public function setAccount(string $account): static
    {
        if ($account === null) {
            throw new InvalidArgumentException('account of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['account'] = $account;

        return $this;
    }

    /**
     * The domain name of the site
     *
     * @return string
     * @throws \LogicException when the model holds no domainName, which only a model built
     *         without it can lack
     */
    public function getDomainName(): string
    {
        
        return $this->container['domainName'] ?? throw new \LogicException(sprintf('this %s holds no domainName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets domainName.
     *
     * @param string $domainName The domain name of the site
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($domainName) > 255)) {
            throw new InvalidArgumentException('invalid length for $domainName of SiteLockSite, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($domainName) < 3)) {
            throw new InvalidArgumentException('invalid length for $domainName of SiteLockSite, must be bigger than or equal to 3.');
        }

        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The SiteLock plan of the site
     *
     * @return string
     * @throws \LogicException when the model holds no plan, which only a model built
     *         without it can lack
     */
    public function getPlan(): string
    {
        
        return $this->container['plan'] ?? throw new \LogicException(sprintf('this %s holds no plan, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets plan.
     *
     * @param string $plan The SiteLock plan of the site
     *
     * @return $this
     */
    public function setPlan(string $plan): static
    {
        if ($plan === null) {
            throw new InvalidArgumentException('plan of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['plan'] = $plan;

        return $this;
    }

    /**
     * The date the site is renewed
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no renewalDate, which only a model built
     *         without it can lack
     */
    public function getRenewalDate(): \DateTimeImmutable
    {
        
        return $this->container['renewalDate'] ?? throw new \LogicException(sprintf('this %s holds no renewalDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets renewalDate.
     *
     * @param \DateTimeInterface $renewalDate The date the site is renewed
     *
     * @return $this
     */
    public function setRenewalDate(\DateTimeInterface $renewalDate): static
    {
        if ($renewalDate === null) {
            throw new InvalidArgumentException('renewalDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $renewalDate = $renewalDate === null ? null : \DateTimeImmutable::createFromInterface($renewalDate);
        $this->container['renewalDate'] = $renewalDate;

        return $this;
    }

    /**
     * The add-ons of the site
     *
     * @return \RealtimeRegister\Model\SiteLockAddOn[]|null
     */
    public function getAddOns(): ?array
    {
        
        return $this->container['addOns'];
        
    }

    /**
     * Sets addOns; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SiteLockAddOn[]|null $addOns The add-ons of the site
     *
     * @return $this
     */
    public function setAddOns(?array $addOns): static
    {
        if ($addOns === null) {
            // unset: left out of what is sent
            $this->container['addOns'] = null;
            return $this;
        }

        $this->container['addOns'] = $addOns;

        return $this;
    }

    /**
     * The customer handle the account belongs to
     *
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
     * @param string $customer The customer handle the account belongs to
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of SiteLockSite, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of SiteLockSite, must be bigger than or equal to 3.');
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


