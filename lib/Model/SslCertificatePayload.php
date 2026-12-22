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
 * An SSL certificate in an expiry report
 */
class SslCertificatePayload implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SslCertificatePayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'validationType' => '\RealtimeRegister\Model\SslValidationType',
        'certificateType' => '\RealtimeRegister\Model\CertificateType',
        'product' => 'string',
        'domainName' => 'string',
        'organization' => 'string',
        'addressLine' => 'string[]',
        'city' => 'string',
        'state' => 'string',
        'postalCode' => 'string',
        'country' => 'string',
        'properties' => 'array<string,string>',
        'providerId' => 'string',
        'expiryDate' => '\DateTime',
        'startDate' => '\DateTime',
        'subscriptionEndDate' => '\DateTime'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'validationType' => null,
        'certificateType' => null,
        'product' => null,
        'domainName' => null,
        'organization' => null,
        'addressLine' => null,
        'city' => null,
        'state' => null,
        'postalCode' => null,
        'country' => null,
        'properties' => null,
        'providerId' => null,
        'expiryDate' => 'date-time',
        'startDate' => 'date-time',
        'subscriptionEndDate' => 'date-time'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'validationType' => false,
        'certificateType' => false,
        'product' => false,
        'domainName' => false,
        'organization' => true,
        'addressLine' => true,
        'city' => true,
        'state' => true,
        'postalCode' => true,
        'country' => false,
        'properties' => false,
        'providerId' => false,
        'expiryDate' => false,
        'startDate' => false,
        'subscriptionEndDate' => true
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
        'id' => 'id',
        'validationType' => 'validationType',
        'certificateType' => 'certificateType',
        'product' => 'product',
        'domainName' => 'domainName',
        'organization' => 'organization',
        'addressLine' => 'addressLine',
        'city' => 'city',
        'state' => 'state',
        'postalCode' => 'postalCode',
        'country' => 'country',
        'properties' => 'properties',
        'providerId' => 'providerId',
        'expiryDate' => 'expiryDate',
        'startDate' => 'startDate',
        'subscriptionEndDate' => 'subscriptionEndDate'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'validationType' => 'setValidationType',
        'certificateType' => 'setCertificateType',
        'product' => 'setProduct',
        'domainName' => 'setDomainName',
        'organization' => 'setOrganization',
        'addressLine' => 'setAddressLine',
        'city' => 'setCity',
        'state' => 'setState',
        'postalCode' => 'setPostalCode',
        'country' => 'setCountry',
        'properties' => 'setProperties',
        'providerId' => 'setProviderId',
        'expiryDate' => 'setExpiryDate',
        'startDate' => 'setStartDate',
        'subscriptionEndDate' => 'setSubscriptionEndDate'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'validationType' => 'getValidationType',
        'certificateType' => 'getCertificateType',
        'product' => 'getProduct',
        'domainName' => 'getDomainName',
        'organization' => 'getOrganization',
        'addressLine' => 'getAddressLine',
        'city' => 'getCity',
        'state' => 'getState',
        'postalCode' => 'getPostalCode',
        'country' => 'getCountry',
        'properties' => 'getProperties',
        'providerId' => 'getProviderId',
        'expiryDate' => 'getExpiryDate',
        'startDate' => 'getStartDate',
        'subscriptionEndDate' => 'getSubscriptionEndDate'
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
     * Pass what to set by name - `new SslCertificatePayload(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The ID of the certificate
     * @param \RealtimeRegister\Model\SslValidationType|null $validationType The validation type of the certificate
     * @param \RealtimeRegister\Model\CertificateType|null $certificateType The type of the certificate
     * @param string|null $product The product of the certificate
     * @param string|null $domainName The domain name of the certificate
     * @param string|null $organization The organization of the certificate
     * @param string[]|null $addressLine The address lines of the organization
     * @param string|null $city The city of the organization
     * @param string|null $state The state of the organization
     * @param string|null $postalCode The postal code of the organization
     * @param string|null $country The ISO 3166-1 alpha-2 country code of the organization
     * @param array<string, mixed>|object|null $properties The additional properties of the certificate
     * @param string|null $providerId The ID of the certificate at the provider
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the certificate
     * @param \DateTimeInterface|null $startDate The start of the validity period of the certificate
     * @param \DateTimeInterface|null $subscriptionEndDate The end of the subscription of the certificate
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\SslValidationType $validationType = null,
        ?\RealtimeRegister\Model\CertificateType $certificateType = null,
        ?string $product = null,
        ?string $domainName = null,
        ?string $organization = null,
        ?array $addressLine = null,
        ?string $city = null,
        ?string $state = null,
        ?string $postalCode = null,
        ?string $country = null,
        array|object|null $properties = null,
        ?string $providerId = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\DateTimeInterface $startDate = null,
        ?\DateTimeInterface $subscriptionEndDate = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['validationType'] ??= null;
        $this->container['certificateType'] ??= null;
        $this->container['product'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['country'] ??= null;
        $this->container['properties'] ??= null;
        $this->container['providerId'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['startDate'] ??= null;
        $this->container['subscriptionEndDate'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($validationType !== null) {
            $this->setValidationType($validationType);
        }
        if ($certificateType !== null) {
            $this->setCertificateType($certificateType);
        }
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($addressLine !== null) {
            $this->setAddressLine($addressLine);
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
        if ($properties !== null) {
            $this->setProperties($properties);
        }
        if ($providerId !== null) {
            $this->setProviderId($providerId);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($startDate !== null) {
            $this->setStartDate($startDate);
        }
        if ($subscriptionEndDate !== null) {
            $this->setSubscriptionEndDate($subscriptionEndDate);
        }
    }


    /**
     * The ID of the certificate
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        
        return $this->container['id'];
        
    }

    /**
     * Sets id; null unsets it, and it is not sent.
     *
     * @param int|null $id The ID of the certificate
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        if ($id === null) {
            // unset: left out of what is sent
            $this->container['id'] = null;
            return $this;
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The validation type of the certificate
     *
     * @return \RealtimeRegister\Model\SslValidationType|null
     */
    public function getValidationType(): ?\RealtimeRegister\Model\SslValidationType
    {
        
        return $this->container['validationType'];
        
    }

    /**
     * Sets validationType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslValidationType|null $validationType The validation type of the certificate
     *
     * @return $this
     */
    public function setValidationType(?\RealtimeRegister\Model\SslValidationType $validationType): static
    {
        if ($validationType === null) {
            // unset: left out of what is sent
            $this->container['validationType'] = null;
            return $this;
        }
        $this->container['validationType'] = $validationType;

        return $this;
    }

    /**
     * The type of the certificate
     *
     * @return \RealtimeRegister\Model\CertificateType|null
     */
    public function getCertificateType(): ?\RealtimeRegister\Model\CertificateType
    {
        
        return $this->container['certificateType'];
        
    }

    /**
     * Sets certificateType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CertificateType|null $certificateType The type of the certificate
     *
     * @return $this
     */
    public function setCertificateType(?\RealtimeRegister\Model\CertificateType $certificateType): static
    {
        if ($certificateType === null) {
            // unset: left out of what is sent
            $this->container['certificateType'] = null;
            return $this;
        }
        $this->container['certificateType'] = $certificateType;

        return $this;
    }

    /**
     * The product of the certificate
     *
     * @return string|null
     */
    public function getProduct(): ?string
    {
        
        return $this->container['product'];
        
    }

    /**
     * Sets product; null unsets it, and it is not sent.
     *
     * @param string|null $product The product of the certificate
     *
     * @return $this
     */
    public function setProduct(?string $product): static
    {
        if ($product === null) {
            // unset: left out of what is sent
            $this->container['product'] = null;
            return $this;
        }
        $this->container['product'] = $product;

        return $this;
    }

    /**
     * The domain name of the certificate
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
     * @param string|null $domainName The domain name of the certificate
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
     * The organization of the certificate
     *
     * @return string|null
     */
    public function getOrganization(): ?string
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization.
     *
     * @param string|null $organization The organization of the certificate
     *
     * @return $this
     */
    public function setOrganization(?string $organization): static
    {
        if (is_null($organization)) {
            array_push($this->openAPINullablesSetToNull, 'organization');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('organization', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['organization'] = $organization;

        return $this;
    }

    /**
     * The address lines of the organization
     *
     * @return string[]|null
     */
    public function getAddressLine(): ?array
    {
        
        return $this->container['addressLine'];
        
    }

    /**
     * Sets addressLine.
     *
     * @param string[]|null $addressLine The address lines of the organization
     *
     * @return $this
     */
    public function setAddressLine(?array $addressLine): static
    {
        if (is_null($addressLine)) {
            array_push($this->openAPINullablesSetToNull, 'addressLine');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('addressLine', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
     * The city of the organization
     *
     * @return string|null
     */
    public function getCity(): ?string
    {
        
        return $this->container['city'];
        
    }

    /**
     * Sets city.
     *
     * @param string|null $city The city of the organization
     *
     * @return $this
     */
    public function setCity(?string $city): static
    {
        if (is_null($city)) {
            array_push($this->openAPINullablesSetToNull, 'city');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('city', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['city'] = $city;

        return $this;
    }

    /**
     * The state of the organization
     *
     * @return string|null
     */
    public function getState(): ?string
    {
        
        return $this->container['state'];
        
    }

    /**
     * Sets state.
     *
     * @param string|null $state The state of the organization
     *
     * @return $this
     */
    public function setState(?string $state): static
    {
        if (is_null($state)) {
            array_push($this->openAPINullablesSetToNull, 'state');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('state', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['state'] = $state;

        return $this;
    }

    /**
     * The postal code of the organization
     *
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        
        return $this->container['postalCode'];
        
    }

    /**
     * Sets postalCode.
     *
     * @param string|null $postalCode The postal code of the organization
     *
     * @return $this
     */
    public function setPostalCode(?string $postalCode): static
    {
        if (is_null($postalCode)) {
            array_push($this->openAPINullablesSetToNull, 'postalCode');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('postalCode', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['postalCode'] = $postalCode;

        return $this;
    }

    /**
     * The ISO 3166-1 alpha-2 country code of the organization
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
     * @param string|null $country The ISO 3166-1 alpha-2 country code of the organization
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
     * The additional properties of the certificate
     *
     * @return array<string, mixed>|object|null
     */
    public function getProperties(): array|object|null
    {
        
        return $this->container['properties'];
        
    }

    /**
     * Sets properties; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $properties The additional properties of the certificate
     *
     * @return $this
     */
    public function setProperties(array|object|null $properties): static
    {
        if ($properties === null) {
            // unset: left out of what is sent
            $this->container['properties'] = null;
            return $this;
        }
        $this->container['properties'] = $properties;

        return $this;
    }

    /**
     * The ID of the certificate at the provider
     *
     * @return string|null
     */
    public function getProviderId(): ?string
    {
        
        return $this->container['providerId'];
        
    }

    /**
     * Sets providerId; null unsets it, and it is not sent.
     *
     * @param string|null $providerId The ID of the certificate at the provider
     *
     * @return $this
     */
    public function setProviderId(?string $providerId): static
    {
        if ($providerId === null) {
            // unset: left out of what is sent
            $this->container['providerId'] = null;
            return $this;
        }
        $this->container['providerId'] = $providerId;

        return $this;
    }

    /**
     * The end of the validity period of the certificate
     *
     * @return \DateTimeImmutable|null
     */
    public function getExpiryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['expiryDate'];
        
    }

    /**
     * Sets expiryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $expiryDate The end of the validity period of the certificate
     *
     * @return $this
     */
    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            // unset: left out of what is sent
            $this->container['expiryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * The start of the validity period of the certificate
     *
     * @return \DateTimeImmutable|null
     */
    public function getStartDate(): ?\DateTimeImmutable
    {
        
        return $this->container['startDate'];
        
    }

    /**
     * Sets startDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $startDate The start of the validity period of the certificate
     *
     * @return $this
     */
    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        if ($startDate === null) {
            // unset: left out of what is sent
            $this->container['startDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startDate = $startDate === null ? null : \DateTimeImmutable::createFromInterface($startDate);
        $this->container['startDate'] = $startDate;

        return $this;
    }

    /**
     * The end of the subscription of the certificate
     *
     * @return \DateTimeImmutable|null
     */
    public function getSubscriptionEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['subscriptionEndDate'];
        
    }

    /**
     * Sets subscriptionEndDate.
     *
     * @param \DateTimeInterface|null|null $subscriptionEndDate The end of the subscription of the certificate
     *
     * @return $this
     */
    public function setSubscriptionEndDate(?\DateTimeInterface $subscriptionEndDate): static
    {
        if (is_null($subscriptionEndDate)) {
            array_push($this->openAPINullablesSetToNull, 'subscriptionEndDate');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('subscriptionEndDate', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $subscriptionEndDate = $subscriptionEndDate === null ? null : \DateTimeImmutable::createFromInterface($subscriptionEndDate);
        $this->container['subscriptionEndDate'] = $subscriptionEndDate;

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


