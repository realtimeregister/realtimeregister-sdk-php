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
 * An SSL certificate
 */
class Certificate implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Certificate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'provider' => '\RealtimeRegister\Model\SslProvider',
        'contact' => 'string',
        'customer' => 'string',
        'validationType' => '\RealtimeRegister\Model\SslValidationType',
        'certificateType' => '\RealtimeRegister\Model\CertificateType',
        'product' => 'string',
        'csr' => 'string',
        'domainName' => 'string',
        'organization' => 'string',
        'department' => 'string',
        'addressLine' => 'string[]',
        'city' => 'string',
        'state' => 'string',
        'postalCode' => 'string',
        'country' => 'string',
        'coc' => 'string',
        'properties' => 'array<string,string>',
        'providerId' => 'string',
        'process' => 'int',
        'expiryDate' => '\DateTime',
        'startDate' => '\DateTime',
        'subscriptionEndDate' => '\DateTime',
        'san' => 'string[]',
        'status' => '\RealtimeRegister\Model\CertificateStatus',
        'publicKeyAlgorithm' => '\RealtimeRegister\Model\PublicKeyAlgorithm',
        'publicKeySize' => 'int',
        'certificate' => 'string',
        'fingerprint' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'provider' => null,
        'contact' => null,
        'customer' => null,
        'validationType' => null,
        'certificateType' => null,
        'product' => null,
        'csr' => null,
        'domainName' => null,
        'organization' => null,
        'department' => null,
        'addressLine' => null,
        'city' => null,
        'state' => null,
        'postalCode' => null,
        'country' => null,
        'coc' => null,
        'properties' => null,
        'providerId' => null,
        'process' => 'int64',
        'expiryDate' => 'date-time',
        'startDate' => 'date-time',
        'subscriptionEndDate' => 'date-time',
        'san' => null,
        'status' => null,
        'publicKeyAlgorithm' => null,
        'publicKeySize' => 'int32',
        'certificate' => null,
        'fingerprint' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'provider' => false,
        'contact' => false,
        'customer' => false,
        'validationType' => false,
        'certificateType' => false,
        'product' => false,
        'csr' => false,
        'domainName' => false,
        'organization' => false,
        'department' => false,
        'addressLine' => false,
        'city' => false,
        'state' => false,
        'postalCode' => false,
        'country' => false,
        'coc' => false,
        'properties' => false,
        'providerId' => false,
        'process' => false,
        'expiryDate' => false,
        'startDate' => false,
        'subscriptionEndDate' => false,
        'san' => false,
        'status' => false,
        'publicKeyAlgorithm' => false,
        'publicKeySize' => false,
        'certificate' => false,
        'fingerprint' => false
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
        'validationType',
        'certificateType',
        'product',
        'domainName',
        'expiryDate',
        'startDate',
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
        'contact' => 'contact',
        'customer' => 'customer',
        'validationType' => 'validationType',
        'certificateType' => 'certificateType',
        'product' => 'product',
        'csr' => 'csr',
        'domainName' => 'domainName',
        'organization' => 'organization',
        'department' => 'department',
        'addressLine' => 'addressLine',
        'city' => 'city',
        'state' => 'state',
        'postalCode' => 'postalCode',
        'country' => 'country',
        'coc' => 'coc',
        'properties' => 'properties',
        'providerId' => 'providerId',
        'process' => 'process',
        'expiryDate' => 'expiryDate',
        'startDate' => 'startDate',
        'subscriptionEndDate' => 'subscriptionEndDate',
        'san' => 'san',
        'status' => 'status',
        'publicKeyAlgorithm' => 'publicKeyAlgorithm',
        'publicKeySize' => 'publicKeySize',
        'certificate' => 'certificate',
        'fingerprint' => 'fingerprint'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'provider' => 'setProvider',
        'contact' => 'setContact',
        'customer' => 'setCustomer',
        'validationType' => 'setValidationType',
        'certificateType' => 'setCertificateType',
        'product' => 'setProduct',
        'csr' => 'setCsr',
        'domainName' => 'setDomainName',
        'organization' => 'setOrganization',
        'department' => 'setDepartment',
        'addressLine' => 'setAddressLine',
        'city' => 'setCity',
        'state' => 'setState',
        'postalCode' => 'setPostalCode',
        'country' => 'setCountry',
        'coc' => 'setCoc',
        'properties' => 'setProperties',
        'providerId' => 'setProviderId',
        'process' => 'setProcess',
        'expiryDate' => 'setExpiryDate',
        'startDate' => 'setStartDate',
        'subscriptionEndDate' => 'setSubscriptionEndDate',
        'san' => 'setSan',
        'status' => 'setStatus',
        'publicKeyAlgorithm' => 'setPublicKeyAlgorithm',
        'publicKeySize' => 'setPublicKeySize',
        'certificate' => 'setCertificate',
        'fingerprint' => 'setFingerprint'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'provider' => 'getProvider',
        'contact' => 'getContact',
        'customer' => 'getCustomer',
        'validationType' => 'getValidationType',
        'certificateType' => 'getCertificateType',
        'product' => 'getProduct',
        'csr' => 'getCsr',
        'domainName' => 'getDomainName',
        'organization' => 'getOrganization',
        'department' => 'getDepartment',
        'addressLine' => 'getAddressLine',
        'city' => 'getCity',
        'state' => 'getState',
        'postalCode' => 'getPostalCode',
        'country' => 'getCountry',
        'coc' => 'getCoc',
        'properties' => 'getProperties',
        'providerId' => 'getProviderId',
        'process' => 'getProcess',
        'expiryDate' => 'getExpiryDate',
        'startDate' => 'getStartDate',
        'subscriptionEndDate' => 'getSubscriptionEndDate',
        'san' => 'getSan',
        'status' => 'getStatus',
        'publicKeyAlgorithm' => 'getPublicKeyAlgorithm',
        'publicKeySize' => 'getPublicKeySize',
        'certificate' => 'getCertificate',
        'fingerprint' => 'getFingerprint'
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
     * Pass what to set by name - `new Certificate(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The certificate ID
     * @param \RealtimeRegister\Model\SslProvider|null $provider The SSL provider that issued the certificate
     * @param string|null $contact The handle of the contact for the certificate
     * @param string|null $customer The customer the certificate belongs to
     * @param \RealtimeRegister\Model\SslValidationType|null $validationType The validation type of the certificate
     * @param \RealtimeRegister\Model\CertificateType|null $certificateType The type of certificate
     * @param string|null $product The product the certificate was requested with
     * @param string|null $csr The Certificate Signing Request the certificate was issued for
     * @param string|null $domainName The common name of the certificate
     * @param string|null $organization The organization
     * @param string|null $department The department
     * @param string[]|null $addressLine The address lines
     * @param string|null $city The city
     * @param string|null $state The state or province
     * @param string|null $postalCode The postal code
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param string|null $coc Chamber Of Commerce identifier
     * @param array<string, mixed>|object|null $properties Provider specific certificate properties
     * @param string|null $providerId The ID of the certificate at the provider
     * @param int|null $process The ID of the process the certificate was requested with, absent for certificates from before 2020
     * @param \DateTimeInterface|null $expiryDate The date the certificate expires
     * @param \DateTimeInterface|null $startDate The date the certificate becomes valid
     * @param \DateTimeInterface|null $subscriptionEndDate The date the subscription for the certificate ends
     * @param string[]|null $san The subject alternative names of the certificate
     * @param \RealtimeRegister\Model\CertificateStatus|null $status The status of the certificate
     * @param \RealtimeRegister\Model\PublicKeyAlgorithm|null $publicKeyAlgorithm The public key algorithm of the certificate
     * @param int|null $publicKeySize The public key size of the certificate, in bits
     * @param string|null $certificate The issued certificate, PEM encoded
     * @param string|null $fingerprint The fingerprint of the certificate
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\SslProvider $provider = null,
        ?string $contact = null,
        ?string $customer = null,
        ?\RealtimeRegister\Model\SslValidationType $validationType = null,
        ?\RealtimeRegister\Model\CertificateType $certificateType = null,
        ?string $product = null,
        ?string $csr = null,
        ?string $domainName = null,
        ?string $organization = null,
        ?string $department = null,
        ?array $addressLine = null,
        ?string $city = null,
        ?string $state = null,
        ?string $postalCode = null,
        ?string $country = null,
        ?string $coc = null,
        array|object|null $properties = null,
        ?string $providerId = null,
        ?int $process = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\DateTimeInterface $startDate = null,
        ?\DateTimeInterface $subscriptionEndDate = null,
        ?array $san = null,
        ?\RealtimeRegister\Model\CertificateStatus $status = null,
        ?\RealtimeRegister\Model\PublicKeyAlgorithm $publicKeyAlgorithm = null,
        ?int $publicKeySize = null,
        ?string $certificate = null,
        ?string $fingerprint = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['provider'] ??= null;
        $this->container['contact'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['validationType'] ??= null;
        $this->container['certificateType'] ??= null;
        $this->container['product'] ??= null;
        $this->container['csr'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['department'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['country'] ??= null;
        $this->container['coc'] ??= null;
        $this->container['properties'] ??= null;
        $this->container['providerId'] ??= null;
        $this->container['process'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['startDate'] ??= null;
        $this->container['subscriptionEndDate'] ??= null;
        $this->container['san'] ??= null;
        $this->container['status'] ??= null;
        $this->container['publicKeyAlgorithm'] ??= null;
        $this->container['publicKeySize'] ??= null;
        $this->container['certificate'] ??= null;
        $this->container['fingerprint'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($contact !== null) {
            $this->setContact($contact);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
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
        if ($csr !== null) {
            $this->setCsr($csr);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($department !== null) {
            $this->setDepartment($department);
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
        if ($coc !== null) {
            $this->setCoc($coc);
        }
        if ($properties !== null) {
            $this->setProperties($properties);
        }
        if ($providerId !== null) {
            $this->setProviderId($providerId);
        }
        if ($process !== null) {
            $this->setProcess($process);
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
        if ($san !== null) {
            $this->setSan($san);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($publicKeyAlgorithm !== null) {
            $this->setPublicKeyAlgorithm($publicKeyAlgorithm);
        }
        if ($publicKeySize !== null) {
            $this->setPublicKeySize($publicKeySize);
        }
        if ($certificate !== null) {
            $this->setCertificate($certificate);
        }
        if ($fingerprint !== null) {
            $this->setFingerprint($fingerprint);
        }
    }


    /**
     * The certificate ID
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
     * @param int $id The certificate ID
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
     * The SSL provider that issued the certificate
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
     * @param \RealtimeRegister\Model\SslProvider|null $provider The SSL provider that issued the certificate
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
     * The handle of the contact for the certificate
     *
     * @return string|null
     */
    public function getContact(): ?string
    {
        
        return $this->container['contact'];
        
    }

    /**
     * Sets contact; null unsets it, and it is not sent.
     *
     * @param string|null $contact The handle of the contact for the certificate
     *
     * @return $this
     */
    public function setContact(?string $contact): static
    {
        if ($contact === null) {
            // unset: left out of what is sent
            $this->container['contact'] = null;
            return $this;
        }
        $this->container['contact'] = $contact;

        return $this;
    }

    /**
     * The customer the certificate belongs to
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
     * @param string|null $customer The customer the certificate belongs to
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
            throw new InvalidArgumentException('invalid length for $customer of Certificate, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of Certificate, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The validation type of the certificate
     *
     * @return \RealtimeRegister\Model\SslValidationType
     * @throws \LogicException when the model holds no validationType, which only a model built
     *         without it can lack
     */
    public function getValidationType(): \RealtimeRegister\Model\SslValidationType
    {
        
        return $this->container['validationType'] ?? throw new \LogicException(sprintf('this %s holds no validationType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets validationType.
     *
     * @param \RealtimeRegister\Model\SslValidationType $validationType The validation type of the certificate
     *
     * @return $this
     */
    public function setValidationType(\RealtimeRegister\Model\SslValidationType $validationType): static
    {
        if ($validationType === null) {
            throw new InvalidArgumentException('validationType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['validationType'] = $validationType;

        return $this;
    }

    /**
     * The type of certificate
     *
     * @return \RealtimeRegister\Model\CertificateType
     * @throws \LogicException when the model holds no certificateType, which only a model built
     *         without it can lack
     */
    public function getCertificateType(): \RealtimeRegister\Model\CertificateType
    {
        
        return $this->container['certificateType'] ?? throw new \LogicException(sprintf('this %s holds no certificateType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets certificateType.
     *
     * @param \RealtimeRegister\Model\CertificateType $certificateType The type of certificate
     *
     * @return $this
     */
    public function setCertificateType(\RealtimeRegister\Model\CertificateType $certificateType): static
    {
        if ($certificateType === null) {
            throw new InvalidArgumentException('certificateType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['certificateType'] = $certificateType;

        return $this;
    }

    /**
     * The product the certificate was requested with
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
     * @param string $product The product the certificate was requested with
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
     * The Certificate Signing Request the certificate was issued for
     *
     * @return string|null
     */
    public function getCsr(): ?string
    {
        
        return $this->container['csr'];
        
    }

    /**
     * Sets csr; null unsets it, and it is not sent.
     *
     * @param string|null $csr The Certificate Signing Request the certificate was issued for
     *
     * @return $this
     */
    public function setCsr(?string $csr): static
    {
        if ($csr === null) {
            // unset: left out of what is sent
            $this->container['csr'] = null;
            return $this;
        }
        $this->container['csr'] = $csr;

        return $this;
    }

    /**
     * The common name of the certificate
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
     * @param string $domainName The common name of the certificate
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The organization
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
     * @param string|null $organization The organization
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
     * The department
     *
     * @return string|null
     */
    public function getDepartment(): ?string
    {
        
        return $this->container['department'];
        
    }

    /**
     * Sets department; null unsets it, and it is not sent.
     *
     * @param string|null $department The department
     *
     * @return $this
     */
    public function setDepartment(?string $department): static
    {
        if ($department === null) {
            // unset: left out of what is sent
            $this->container['department'] = null;
            return $this;
        }
        $this->container['department'] = $department;

        return $this;
    }

    /**
     * The address lines
     *
     * @return string[]|null
     */
    public function getAddressLine(): ?array
    {
        
        return $this->container['addressLine'];
        
    }

    /**
     * Sets addressLine; null unsets it, and it is not sent.
     *
     * @param string[]|null $addressLine The address lines
     *
     * @return $this
     */
    public function setAddressLine(?array $addressLine): static
    {
        if ($addressLine === null) {
            // unset: left out of what is sent
            $this->container['addressLine'] = null;
            return $this;
        }
        $this->container['addressLine'] = $addressLine;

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
     * The postal code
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
     * @param string|null $postalCode The postal code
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
     * Chamber Of Commerce identifier
     *
     * @return string|null
     */
    public function getCoc(): ?string
    {
        
        return $this->container['coc'];
        
    }

    /**
     * Sets coc; null unsets it, and it is not sent.
     *
     * @param string|null $coc Chamber Of Commerce identifier
     *
     * @return $this
     */
    public function setCoc(?string $coc): static
    {
        if ($coc === null) {
            // unset: left out of what is sent
            $this->container['coc'] = null;
            return $this;
        }
        $this->container['coc'] = $coc;

        return $this;
    }

    /**
     * Provider specific certificate properties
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
     * @param array<string, mixed>|object|null $properties Provider specific certificate properties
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
     * The ID of the process the certificate was requested with, absent for certificates from before 2020
     *
     * @return int|null
     */
    public function getProcess(): ?int
    {
        
        return $this->container['process'];
        
    }

    /**
     * Sets process; null unsets it, and it is not sent.
     *
     * @param int|null $process The ID of the process the certificate was requested with, absent for certificates from before 2020
     *
     * @return $this
     */
    public function setProcess(?int $process): static
    {
        if ($process === null) {
            // unset: left out of what is sent
            $this->container['process'] = null;
            return $this;
        }
        $this->container['process'] = $process;

        return $this;
    }

    /**
     * The date the certificate expires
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
     * @param \DateTimeInterface $expiryDate The date the certificate expires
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
     * The date the certificate becomes valid
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no startDate, which only a model built
     *         without it can lack
     */
    public function getStartDate(): \DateTimeImmutable
    {
        
        return $this->container['startDate'] ?? throw new \LogicException(sprintf('this %s holds no startDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets startDate.
     *
     * @param \DateTimeInterface $startDate The date the certificate becomes valid
     *
     * @return $this
     */
    public function setStartDate(\DateTimeInterface $startDate): static
    {
        if ($startDate === null) {
            throw new InvalidArgumentException('startDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startDate = $startDate === null ? null : \DateTimeImmutable::createFromInterface($startDate);
        $this->container['startDate'] = $startDate;

        return $this;
    }

    /**
     * The date the subscription for the certificate ends
     *
     * @return \DateTimeImmutable|null
     */
    public function getSubscriptionEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['subscriptionEndDate'];
        
    }

    /**
     * Sets subscriptionEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $subscriptionEndDate The date the subscription for the certificate ends
     *
     * @return $this
     */
    public function setSubscriptionEndDate(?\DateTimeInterface $subscriptionEndDate): static
    {
        if ($subscriptionEndDate === null) {
            // unset: left out of what is sent
            $this->container['subscriptionEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $subscriptionEndDate = $subscriptionEndDate === null ? null : \DateTimeImmutable::createFromInterface($subscriptionEndDate);
        $this->container['subscriptionEndDate'] = $subscriptionEndDate;

        return $this;
    }

    /**
     * The subject alternative names of the certificate
     *
     * @return string[]|null
     */
    public function getSan(): ?array
    {
        
        return $this->container['san'];
        
    }

    /**
     * Sets san; null unsets it, and it is not sent.
     *
     * @param string[]|null $san The subject alternative names of the certificate
     *
     * @return $this
     */
    public function setSan(?array $san): static
    {
        if ($san === null) {
            // unset: left out of what is sent
            $this->container['san'] = null;
            return $this;
        }
        $this->container['san'] = $san;

        return $this;
    }

    /**
     * The status of the certificate
     *
     * @return \RealtimeRegister\Model\CertificateStatus
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): \RealtimeRegister\Model\CertificateStatus
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param \RealtimeRegister\Model\CertificateStatus $status The status of the certificate
     *
     * @return $this
     */
    public function setStatus(\RealtimeRegister\Model\CertificateStatus $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The public key algorithm of the certificate
     *
     * @return \RealtimeRegister\Model\PublicKeyAlgorithm|null
     */
    public function getPublicKeyAlgorithm(): ?\RealtimeRegister\Model\PublicKeyAlgorithm
    {
        
        return $this->container['publicKeyAlgorithm'];
        
    }

    /**
     * Sets publicKeyAlgorithm; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PublicKeyAlgorithm|null $publicKeyAlgorithm The public key algorithm of the certificate
     *
     * @return $this
     */
    public function setPublicKeyAlgorithm(?\RealtimeRegister\Model\PublicKeyAlgorithm $publicKeyAlgorithm): static
    {
        if ($publicKeyAlgorithm === null) {
            // unset: left out of what is sent
            $this->container['publicKeyAlgorithm'] = null;
            return $this;
        }
        $this->container['publicKeyAlgorithm'] = $publicKeyAlgorithm;

        return $this;
    }

    /**
     * The public key size of the certificate, in bits
     *
     * @return int|null
     */
    public function getPublicKeySize(): ?int
    {
        
        return $this->container['publicKeySize'];
        
    }

    /**
     * Sets publicKeySize; null unsets it, and it is not sent.
     *
     * @param int|null $publicKeySize The public key size of the certificate, in bits
     *
     * @return $this
     */
    public function setPublicKeySize(?int $publicKeySize): static
    {
        if ($publicKeySize === null) {
            // unset: left out of what is sent
            $this->container['publicKeySize'] = null;
            return $this;
        }
        $this->container['publicKeySize'] = $publicKeySize;

        return $this;
    }

    /**
     * The issued certificate, PEM encoded
     *
     * @return string|null
     */
    public function getCertificate(): ?string
    {
        
        return $this->container['certificate'];
        
    }

    /**
     * Sets certificate; null unsets it, and it is not sent.
     *
     * @param string|null $certificate The issued certificate, PEM encoded
     *
     * @return $this
     */
    public function setCertificate(?string $certificate): static
    {
        if ($certificate === null) {
            // unset: left out of what is sent
            $this->container['certificate'] = null;
            return $this;
        }
        $this->container['certificate'] = $certificate;

        return $this;
    }

    /**
     * The fingerprint of the certificate
     *
     * @return string|null
     */
    public function getFingerprint(): ?string
    {
        
        return $this->container['fingerprint'];
        
    }

    /**
     * Sets fingerprint; null unsets it, and it is not sent.
     *
     * @param string|null $fingerprint The fingerprint of the certificate
     *
     * @return $this
     */
    public function setFingerprint(?string $fingerprint): static
    {
        if ($fingerprint === null) {
            // unset: left out of what is sent
            $this->container['fingerprint'] = null;
            return $this;
        }
        $this->container['fingerprint'] = $fingerprint;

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


