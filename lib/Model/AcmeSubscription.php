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
 * An ACME subscription
 */
class AcmeSubscription implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'AcmeSubscription';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'provider' => '\RealtimeRegister\Model\SslProvider',
        'customer' => 'string',
        'product' => 'string',
        'organization' => 'string',
        'address' => 'string',
        'city' => 'string',
        'state' => 'string',
        'postalCode' => 'string',
        'country' => 'string',
        'approver' => '\RealtimeRegister\Model\CertificateApprover',
        'expiryDate' => '\DateTime',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'period' => 'int',
        'directoryUrl' => 'string',
        'autoRenew' => 'bool',
        'orgValidUntil' => '\DateTime',
        'status' => '\RealtimeRegister\Model\AcmeSubscriptionStatus',
        'domainNames' => 'string[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'provider' => null,
        'customer' => null,
        'product' => null,
        'organization' => null,
        'address' => null,
        'city' => null,
        'state' => null,
        'postalCode' => null,
        'country' => null,
        'approver' => null,
        'expiryDate' => 'date-time',
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'period' => 'int32',
        'directoryUrl' => null,
        'autoRenew' => null,
        'orgValidUntil' => 'date-time',
        'status' => null,
        'domainNames' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'provider' => false,
        'customer' => false,
        'product' => false,
        'organization' => false,
        'address' => false,
        'city' => false,
        'state' => false,
        'postalCode' => false,
        'country' => false,
        'approver' => false,
        'expiryDate' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'period' => false,
        'directoryUrl' => false,
        'autoRenew' => false,
        'orgValidUntil' => false,
        'status' => false,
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
        'id',
        'product',
        'expiryDate',
        'createdDate',
        'period',
        'directoryUrl',
        'autoRenew',
        'status',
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
        'id' => 'id',
        'provider' => 'provider',
        'customer' => 'customer',
        'product' => 'product',
        'organization' => 'organization',
        'address' => 'address',
        'city' => 'city',
        'state' => 'state',
        'postalCode' => 'postalCode',
        'country' => 'country',
        'approver' => 'approver',
        'expiryDate' => 'expiryDate',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'period' => 'period',
        'directoryUrl' => 'directoryUrl',
        'autoRenew' => 'autoRenew',
        'orgValidUntil' => 'orgValidUntil',
        'status' => 'status',
        'domainNames' => 'domainNames'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'provider' => 'setProvider',
        'customer' => 'setCustomer',
        'product' => 'setProduct',
        'organization' => 'setOrganization',
        'address' => 'setAddress',
        'city' => 'setCity',
        'state' => 'setState',
        'postalCode' => 'setPostalCode',
        'country' => 'setCountry',
        'approver' => 'setApprover',
        'expiryDate' => 'setExpiryDate',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'period' => 'setPeriod',
        'directoryUrl' => 'setDirectoryUrl',
        'autoRenew' => 'setAutoRenew',
        'orgValidUntil' => 'setOrgValidUntil',
        'status' => 'setStatus',
        'domainNames' => 'setDomainNames'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'provider' => 'getProvider',
        'customer' => 'getCustomer',
        'product' => 'getProduct',
        'organization' => 'getOrganization',
        'address' => 'getAddress',
        'city' => 'getCity',
        'state' => 'getState',
        'postalCode' => 'getPostalCode',
        'country' => 'getCountry',
        'approver' => 'getApprover',
        'expiryDate' => 'getExpiryDate',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'period' => 'getPeriod',
        'directoryUrl' => 'getDirectoryUrl',
        'autoRenew' => 'getAutoRenew',
        'orgValidUntil' => 'getOrgValidUntil',
        'status' => 'getStatus',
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
     * Pass what to set by name - `new AcmeSubscription(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The ID of the subscription
     * @param \RealtimeRegister\Model\SslProvider|null $provider The SSL provider of the subscription
     * @param string|null $customer The customer the subscription belongs to
     * @param string|null $product The product the subscription was created with
     * @param string|null $organization The organization or individual name
     * @param string|null $address The street address
     * @param string|null $city The city
     * @param string|null $state The state or province
     * @param string|null $postalCode The postal or ZIP code
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param \RealtimeRegister\Model\CertificateApprover|null $approver The approver of the ACME subscription, see requiredFields/optionalFields in the SSL product metadata for usage
     * @param \DateTimeInterface|null $expiryDate The date the subscription expires
     * @param \DateTimeInterface|null $createdDate The date the subscription was created
     * @param \DateTimeInterface|null $updatedDate The date the subscription was last updated
     * @param int|null $period The validity period of the subscription in months
     * @param string|null $directoryUrl The ACME directory endpoint
     * @param bool|null $autoRenew Whether the subscription is renewed automatically
     * @param \DateTimeInterface|null $orgValidUntil The date the organization validation expires, for OV and EV subscriptions
     * @param \RealtimeRegister\Model\AcmeSubscriptionStatus|null $status The status of the subscription
     * @param string[]|null $domainNames The domain names included in the subscription
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\SslProvider $provider = null,
        ?string $customer = null,
        ?string $product = null,
        ?string $organization = null,
        ?string $address = null,
        ?string $city = null,
        ?string $state = null,
        ?string $postalCode = null,
        ?string $country = null,
        ?\RealtimeRegister\Model\CertificateApprover $approver = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?int $period = null,
        ?string $directoryUrl = null,
        ?bool $autoRenew = null,
        ?\DateTimeInterface $orgValidUntil = null,
        ?\RealtimeRegister\Model\AcmeSubscriptionStatus $status = null,
        ?array $domainNames = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['provider'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['product'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['address'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['country'] ??= null;
        $this->container['approver'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['period'] ??= null;
        $this->container['directoryUrl'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['orgValidUntil'] ??= null;
        $this->container['status'] ??= null;
        $this->container['domainNames'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($address !== null) {
            $this->setAddress($address);
        }
        if ($city !== null) {
            $this->setCity($city);
        }
        if ($state !== null) {
            $this->setState($state);
        }
        if ($postalCode !== null) {
            $this->setPostalCode($postalCode);
        }
        if ($country !== null) {
            $this->setCountry($country);
        }
        if ($approver !== null) {
            $this->setApprover($approver);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($period !== null) {
            $this->setPeriod($period);
        }
        if ($directoryUrl !== null) {
            $this->setDirectoryUrl($directoryUrl);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($orgValidUntil !== null) {
            $this->setOrgValidUntil($orgValidUntil);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($domainNames !== null) {
            $this->setDomainNames($domainNames);
        }
    }


    /**
     * The ID of the subscription
     *
     * @return int
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): int
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param int $id The ID of the subscription
     *
     * @return $this
     */
    public function setId(int $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The SSL provider of the subscription
     *
     * @return \RealtimeRegister\Model\SslProvider|null
     */
    public function getProvider(): ?\RealtimeRegister\Model\SslProvider
    {
        
        return $this->container['provider'];
        
    }

    /**
     * Sets provider; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslProvider|null $provider The SSL provider of the subscription
     *
     * @return $this
     */
    public function setProvider(?\RealtimeRegister\Model\SslProvider $provider): static
    {
        if ($provider === null) {
            // unset: left out of what is sent
            $this->container['provider'] = null;
            return $this;
        }
        $this->container['provider'] = $provider;

        return $this;
    }

    /**
     * The customer the subscription belongs to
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
     * @param string|null $customer The customer the subscription belongs to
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
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of AcmeSubscription, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of AcmeSubscription, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The product the subscription was created with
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
     * @param string $product The product the subscription was created with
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
     * The organization or individual name
     *
     * @return string|null
     */
    public function getOrganization(): ?string
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization; null unsets it, and it is not sent.
     *
     * @param string|null $organization The organization or individual name
     *
     * @return $this
     */
    public function setOrganization(?string $organization): static
    {
        if ($organization === null) {
            // unset: left out of what is sent
            $this->container['organization'] = null;
            return $this;
        }
        $this->container['organization'] = $organization;

        return $this;
    }

    /**
     * The street address
     *
     * @return string|null
     */
    public function getAddress(): ?string
    {
        
        return $this->container['address'];
        
    }

    /**
     * Sets address; null unsets it, and it is not sent.
     *
     * @param string|null $address The street address
     *
     * @return $this
     */
    public function setAddress(?string $address): static
    {
        if ($address === null) {
            // unset: left out of what is sent
            $this->container['address'] = null;
            return $this;
        }
        $this->container['address'] = $address;

        return $this;
    }

    /**
     * The city
     *
     * @return string|null
     */
    public function getCity(): ?string
    {
        
        return $this->container['city'];
        
    }

    /**
     * Sets city; null unsets it, and it is not sent.
     *
     * @param string|null $city The city
     *
     * @return $this
     */
    public function setCity(?string $city): static
    {
        if ($city === null) {
            // unset: left out of what is sent
            $this->container['city'] = null;
            return $this;
        }
        $this->container['city'] = $city;

        return $this;
    }

    /**
     * The state or province
     *
     * @return string|null
     */
    public function getState(): ?string
    {
        
        return $this->container['state'];
        
    }

    /**
     * Sets state; null unsets it, and it is not sent.
     *
     * @param string|null $state The state or province
     *
     * @return $this
     */
    public function setState(?string $state): static
    {
        if ($state === null) {
            // unset: left out of what is sent
            $this->container['state'] = null;
            return $this;
        }
        $this->container['state'] = $state;

        return $this;
    }

    /**
     * The postal or ZIP code
     *
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        
        return $this->container['postalCode'];
        
    }

    /**
     * Sets postalCode; null unsets it, and it is not sent.
     *
     * @param string|null $postalCode The postal or ZIP code
     *
     * @return $this
     */
    public function setPostalCode(?string $postalCode): static
    {
        if ($postalCode === null) {
            // unset: left out of what is sent
            $this->container['postalCode'] = null;
            return $this;
        }
        $this->container['postalCode'] = $postalCode;

        return $this;
    }

    /**
     * The ISO 3166-1 alpha-2 country code
     *
     * @return string|null
     */
    public function getCountry(): ?string
    {
        
        return $this->container['country'];
        
    }

    /**
     * Sets country; null unsets it, and it is not sent.
     *
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     *
     * @return $this
     */
    public function setCountry(?string $country): static
    {
        if ($country === null) {
            // unset: left out of what is sent
            $this->container['country'] = null;
            return $this;
        }
        $this->container['country'] = $country;

        return $this;
    }

    /**
     * The approver of the ACME subscription, see requiredFields/optionalFields in the SSL product metadata for usage
     *
     * @return \RealtimeRegister\Model\CertificateApprover|null
     */
    public function getApprover(): ?\RealtimeRegister\Model\CertificateApprover
    {
        
        return $this->container['approver'];
        
    }

    /**
     * Sets approver; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CertificateApprover|null $approver The approver of the ACME subscription, see requiredFields/optionalFields in the SSL product metadata for usage
     *
     * @return $this
     */
    public function setApprover(?\RealtimeRegister\Model\CertificateApprover $approver): static
    {
        if ($approver === null) {
            // unset: left out of what is sent
            $this->container['approver'] = null;
            return $this;
        }
        $this->container['approver'] = $approver;

        return $this;
    }

    /**
     * The date the subscription expires
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no expiryDate, which only a model built
     *         without it can lack
     */
    public function getExpiryDate(): \DateTimeImmutable
    {
        
        return $this->container['expiryDate'] ?? throw new \LogicException(sprintf('this %s holds no expiryDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets expiryDate.
     *
     * @param \DateTimeInterface $expiryDate The date the subscription expires
     *
     * @return $this
     */
    public function setExpiryDate(\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            throw new InvalidArgumentException('expiryDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * The date the subscription was created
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
     * @param \DateTimeInterface $createdDate The date the subscription was created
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
     * The date the subscription was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the subscription was last updated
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
     * The validity period of the subscription in months
     *
     * @return int
     * @throws \LogicException when the model holds no period, which only a model built
     *         without it can lack
     */
    public function getPeriod(): int
    {
        
        return $this->container['period'] ?? throw new \LogicException(sprintf('this %s holds no period, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets period.
     *
     * @param int $period The validity period of the subscription in months
     *
     * @return $this
     */
    public function setPeriod(int $period): static
    {
        if ($period === null) {
            throw new InvalidArgumentException('period of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['period'] = $period;

        return $this;
    }

    /**
     * The ACME directory endpoint
     *
     * @return string
     * @throws \LogicException when the model holds no directoryUrl, which only a model built
     *         without it can lack
     */
    public function getDirectoryUrl(): string
    {
        
        return $this->container['directoryUrl'] ?? throw new \LogicException(sprintf('this %s holds no directoryUrl, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets directoryUrl.
     *
     * @param string $directoryUrl The ACME directory endpoint
     *
     * @return $this
     */
    public function setDirectoryUrl(string $directoryUrl): static
    {
        if ($directoryUrl === null) {
            throw new InvalidArgumentException('directoryUrl of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['directoryUrl'] = $directoryUrl;

        return $this;
    }

    /**
     * Whether the subscription is renewed automatically
     *
     * @return bool
     * @throws \LogicException when the model holds no autoRenew, which only a model built
     *         without it can lack
     */
    public function getAutoRenew(): bool
    {
        
        return $this->container['autoRenew'] ?? throw new \LogicException(sprintf('this %s holds no autoRenew, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets autoRenew.
     *
     * @param bool $autoRenew Whether the subscription is renewed automatically
     *
     * @return $this
     */
    public function setAutoRenew(bool $autoRenew): static
    {
        if ($autoRenew === null) {
            throw new InvalidArgumentException('autoRenew of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['autoRenew'] = $autoRenew;

        return $this;
    }

    /**
     * The date the organization validation expires, for OV and EV subscriptions
     *
     * @return \DateTimeImmutable|null
     */
    public function getOrgValidUntil(): ?\DateTimeImmutable
    {
        
        return $this->container['orgValidUntil'];
        
    }

    /**
     * Sets orgValidUntil; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $orgValidUntil The date the organization validation expires, for OV and EV subscriptions
     *
     * @return $this
     */
    public function setOrgValidUntil(?\DateTimeInterface $orgValidUntil): static
    {
        if ($orgValidUntil === null) {
            // unset: left out of what is sent
            $this->container['orgValidUntil'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $orgValidUntil = $orgValidUntil === null ? null : \DateTimeImmutable::createFromInterface($orgValidUntil);
        $this->container['orgValidUntil'] = $orgValidUntil;

        return $this;
    }

    /**
     * The status of the subscription
     *
     * @return \RealtimeRegister\Model\AcmeSubscriptionStatus
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): \RealtimeRegister\Model\AcmeSubscriptionStatus
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param \RealtimeRegister\Model\AcmeSubscriptionStatus $status The status of the subscription
     *
     * @return $this
     */
    public function setStatus(\RealtimeRegister\Model\AcmeSubscriptionStatus $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The domain names included in the subscription
     *
     * @return string[]|null
     */
    public function getDomainNames(): ?array
    {
        
        return $this->container['domainNames'];
        
    }

    /**
     * Sets domainNames; null unsets it, and it is not sent.
     *
     * @param string[]|null $domainNames The domain names included in the subscription
     *
     * @return $this
     */
    public function setDomainNames(?array $domainNames): static
    {
        if ($domainNames === null) {
            // unset: left out of what is sent
            $this->container['domainNames'] = null;
            return $this;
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


