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
 * Command to create an ACME subscription.
 */
class CreateACMESubscriptionCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateACMESubscriptionCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'billables' => '\RealtimeRegister\Model\CommandBillable[]',
        'domainNames' => 'string[]',
        'organization' => 'string',
        'country' => 'string',
        'state' => 'string',
        'address' => 'string',
        'postalCode' => 'string',
        'city' => 'string',
        'approver' => '\RealtimeRegister\Model\CertificateApprover',
        'autoRenew' => 'bool',
        'product' => 'string',
        'period' => 'int',
        'customer' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'billables' => null,
        'domainNames' => null,
        'organization' => null,
        'country' => null,
        'state' => null,
        'address' => null,
        'postalCode' => null,
        'city' => null,
        'approver' => null,
        'autoRenew' => null,
        'product' => null,
        'period' => 'int32',
        'customer' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'billables' => false,
        'domainNames' => false,
        'organization' => false,
        'country' => false,
        'state' => false,
        'address' => false,
        'postalCode' => false,
        'city' => false,
        'approver' => false,
        'autoRenew' => false,
        'product' => false,
        'period' => false,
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
        'product',
        'period',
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
        'billables' => 'billables',
        'domainNames' => 'domainNames',
        'organization' => 'organization',
        'country' => 'country',
        'state' => 'state',
        'address' => 'address',
        'postalCode' => 'postalCode',
        'city' => 'city',
        'approver' => 'approver',
        'autoRenew' => 'autoRenew',
        'product' => 'product',
        'period' => 'period',
        'customer' => 'customer'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'billables' => 'setBillables',
        'domainNames' => 'setDomainNames',
        'organization' => 'setOrganization',
        'country' => 'setCountry',
        'state' => 'setState',
        'address' => 'setAddress',
        'postalCode' => 'setPostalCode',
        'city' => 'setCity',
        'approver' => 'setApprover',
        'autoRenew' => 'setAutoRenew',
        'product' => 'setProduct',
        'period' => 'setPeriod',
        'customer' => 'setCustomer'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'billables' => 'getBillables',
        'domainNames' => 'getDomainNames',
        'organization' => 'getOrganization',
        'country' => 'getCountry',
        'state' => 'getState',
        'address' => 'getAddress',
        'postalCode' => 'getPostalCode',
        'city' => 'getCity',
        'approver' => 'getApprover',
        'autoRenew' => 'getAutoRenew',
        'product' => 'getProduct',
        'period' => 'getPeriod',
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
     * Pass what to set by name - `new CreateACMESubscriptionCommand(billables: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     * @param string[]|null $domainNames The domain names to include in the subscription
     * @param string|null $organization The organization, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $country The ISO 3166-1 alpha-2 country code, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $state The state, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $address The address, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $postalCode The postal code, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $city The city, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param \RealtimeRegister\Model\CertificateApprover|null $approver The approver of the ACME subscription, see requiredFields/optionalFields in the SSL product metadata for usage
     * @param bool|null $autoRenew Automatically renew the subscription
     * @param string|null $product The product defines the type of certificate to create
     * @param int|null $period The validity period of the subscription in months
     * @param string|null $customer The customer handle
     */
    public function __construct(
        ?array $billables = null,
        ?array $domainNames = null,
        ?string $organization = null,
        ?string $country = null,
        ?string $state = null,
        ?string $address = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?\RealtimeRegister\Model\CertificateApprover $approver = null,
        ?bool $autoRenew = null,
        ?string $product = null,
        ?int $period = null,
        ?string $customer = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['billables'] ??= null;
        $this->container['domainNames'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['country'] ??= null;
        $this->container['state'] ??= null;
        $this->container['address'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['city'] ??= null;
        $this->container['approver'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['product'] ??= null;
        $this->container['period'] ??= null;
        $this->container['customer'] ??= null;
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($domainNames !== null) {
            $this->setDomainNames($domainNames);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($country !== null) {
            $this->setCountry($country);
        }
        if ($state !== null) {
            $this->setState($state);
        }
        if ($address !== null) {
            $this->setAddress($address);
        }
        if ($postalCode !== null) {
            $this->setPostalCode($postalCode);
        }
        if ($city !== null) {
            $this->setCity($city);
        }
        if ($approver !== null) {
            $this->setApprover($approver);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($period !== null) {
            $this->setPeriod($period);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
    }


    /**
     * Acknowledgment of billables for this request
     *
     * @return \RealtimeRegister\Model\CommandBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     *
     * @return $this
     */
    public function setBillables(?array $billables): static
    {
        if ($billables === null) {
            // unset: left out of what is sent
            $this->container['billables'] = null;
            return $this;
        }

        $this->container['billables'] = $billables;

        return $this;
    }

    /**
     * The domain names to include in the subscription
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
     * @param string[]|null $domainNames The domain names to include in the subscription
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

        if ((count($domainNames) < 1)) {
            throw new InvalidArgumentException('invalid length for $domainNames of CreateACMESubscriptionCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['domainNames'] = $domainNames;

        return $this;
    }

    /**
     * The organization, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $organization The organization, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * The ISO 3166-1 alpha-2 country code, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $country The ISO 3166-1 alpha-2 country code, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * The state, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $state The state, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * The address, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $address The address, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * The postal code, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $postalCode The postal code, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * The city, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $city The city, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * Automatically renew the subscription
     *
     * @return bool|null
     */
    public function getAutoRenew(): ?bool
    {
        
        return $this->container['autoRenew'];
        
    }

    /**
     * Sets autoRenew; null unsets it, and it is not sent.
     *
     * @param bool|null $autoRenew Automatically renew the subscription
     *
     * @return $this
     */
    public function setAutoRenew(?bool $autoRenew): static
    {
        if ($autoRenew === null) {
            // unset: left out of what is sent
            $this->container['autoRenew'] = null;
            return $this;
        }
        $this->container['autoRenew'] = $autoRenew;

        return $this;
    }

    /**
     * The product defines the type of certificate to create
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
     * @param string $product The product defines the type of certificate to create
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
     * The customer handle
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
     * @param string|null $customer The customer handle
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
            throw new InvalidArgumentException('invalid length for $customer of CreateACMESubscriptionCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of CreateACMESubscriptionCommand, must be bigger than or equal to 3.');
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


