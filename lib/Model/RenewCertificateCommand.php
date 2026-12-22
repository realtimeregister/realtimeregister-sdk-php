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
 * Command to renew a certificate.
 */
class RenewCertificateCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'RenewCertificateCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'billables' => '\RealtimeRegister\Model\CommandBillable[]',
        'csr' => 'string',
        'domainName' => 'string',
        'dcv' => '\RealtimeRegister\Model\CertificateDcv[]',
        'san' => 'string[]',
        'organization' => 'string',
        'state' => 'string',
        'address' => 'string',
        'postalCode' => 'string',
        'city' => 'string',
        'coc' => 'string',
        'approver' => '\RealtimeRegister\Model\CertificateApprover',
        'language' => '\RealtimeRegister\Model\CertificateRequestLanguage',
        'uniqueValue' => 'string',
        'authKey' => 'bool',
        'period' => 'int',
        'product' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'billables' => null,
        'csr' => null,
        'domainName' => null,
        'dcv' => null,
        'san' => null,
        'organization' => null,
        'state' => null,
        'address' => null,
        'postalCode' => null,
        'city' => null,
        'coc' => null,
        'approver' => null,
        'language' => null,
        'uniqueValue' => null,
        'authKey' => null,
        'period' => 'int32',
        'product' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'billables' => false,
        'csr' => false,
        'domainName' => false,
        'dcv' => false,
        'san' => false,
        'organization' => false,
        'state' => false,
        'address' => false,
        'postalCode' => false,
        'city' => false,
        'coc' => false,
        'approver' => false,
        'language' => false,
        'uniqueValue' => false,
        'authKey' => false,
        'period' => false,
        'product' => false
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
        'csr',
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
        'csr' => 'csr',
        'domainName' => 'domainName',
        'dcv' => 'dcv',
        'san' => 'san',
        'organization' => 'organization',
        'state' => 'state',
        'address' => 'address',
        'postalCode' => 'postalCode',
        'city' => 'city',
        'coc' => 'coc',
        'approver' => 'approver',
        'language' => 'language',
        'uniqueValue' => 'uniqueValue',
        'authKey' => 'authKey',
        'period' => 'period',
        'product' => 'product'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'billables' => 'setBillables',
        'csr' => 'setCsr',
        'domainName' => 'setDomainName',
        'dcv' => 'setDcv',
        'san' => 'setSan',
        'organization' => 'setOrganization',
        'state' => 'setState',
        'address' => 'setAddress',
        'postalCode' => 'setPostalCode',
        'city' => 'setCity',
        'coc' => 'setCoc',
        'approver' => 'setApprover',
        'language' => 'setLanguage',
        'uniqueValue' => 'setUniqueValue',
        'authKey' => 'setAuthKey',
        'period' => 'setPeriod',
        'product' => 'setProduct'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'billables' => 'getBillables',
        'csr' => 'getCsr',
        'domainName' => 'getDomainName',
        'dcv' => 'getDcv',
        'san' => 'getSan',
        'organization' => 'getOrganization',
        'state' => 'getState',
        'address' => 'getAddress',
        'postalCode' => 'getPostalCode',
        'city' => 'getCity',
        'coc' => 'getCoc',
        'approver' => 'getApprover',
        'language' => 'getLanguage',
        'uniqueValue' => 'getUniqueValue',
        'authKey' => 'getAuthKey',
        'period' => 'getPeriod',
        'product' => 'getProduct'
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
     * Pass what to set by name - `new RenewCertificateCommand(billables: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     * @param string|null $csr A valid Certificate Signing Request
     * @param string|null $domainName Overrides the common name in the CSR, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param \RealtimeRegister\Model\CertificateDcv[]|null $dcv List of DCVs for this certificate
     * @param string[]|null $san List of SAN domains, overrides the alternative names in the CSR, only applicable for multi domain certificates
     * @param string|null $organization The organization, overrides the Organization field in the CSR
     * @param string|null $state The state, taken from the CSR when not explicitly passed
     * @param string|null $address The address, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $postalCode The postal code, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param string|null $city The city, overrides the City field in the CSR
     * @param string|null $coc Chamber Of Commerce identifier, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param \RealtimeRegister\Model\CertificateApprover|null $approver Approver of the certificate, see requiredFields/optionalFields in the SSL product metadata for usage.
     * @param \RealtimeRegister\Model\CertificateRequestLanguage|null $language Preferred language for validations, if not supplied a default is selected based on the country. Supported languages may differ per provider.
     * @param string|null $uniqueValue An alphanumeric value of max 20 characters used for DCV validation, a random string is generated when not given
     * @param bool|null $authKey Use auth key validation for direct issuance, see requiredFields/optionalFields in the SSL product metadata for supported usage
     * @param int|null $period The validity period of the certificate in months. Multi year certificates are delivered as a subscription service.
     * @param string|null $product The product to renew to, defaults to the current product when omitted.
     */
    public function __construct(
        ?array $billables = null,
        ?string $csr = null,
        ?string $domainName = null,
        ?array $dcv = null,
        ?array $san = null,
        ?string $organization = null,
        ?string $state = null,
        ?string $address = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?string $coc = null,
        ?\RealtimeRegister\Model\CertificateApprover $approver = null,
        ?\RealtimeRegister\Model\CertificateRequestLanguage $language = null,
        ?string $uniqueValue = null,
        ?bool $authKey = null,
        ?int $period = null,
        ?string $product = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['billables'] ??= null;
        $this->container['csr'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['dcv'] ??= null;
        $this->container['san'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['state'] ??= null;
        $this->container['address'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['city'] ??= null;
        $this->container['coc'] ??= null;
        $this->container['approver'] ??= null;
        $this->container['language'] ??= null;
        $this->container['uniqueValue'] ??= null;
        $this->container['authKey'] ??= null;
        $this->container['period'] ??= null;
        $this->container['product'] ??= null;
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($csr !== null) {
            $this->setCsr($csr);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($dcv !== null) {
            $this->setDcv($dcv);
        }
        if ($san !== null) {
            $this->setSan($san);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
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
        if ($coc !== null) {
            $this->setCoc($coc);
        }
        if ($approver !== null) {
            $this->setApprover($approver);
        }
        if ($language !== null) {
            $this->setLanguage($language);
        }
        if ($uniqueValue !== null) {
            $this->setUniqueValue($uniqueValue);
        }
        if ($authKey !== null) {
            $this->setAuthKey($authKey);
        }
        if ($period !== null) {
            $this->setPeriod($period);
        }
        if ($product !== null) {
            $this->setProduct($product);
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
     * A valid Certificate Signing Request
     *
     * @return string
     * @throws \LogicException when the model holds no csr, which only a model built
     *         without it can lack
     */
    public function getCsr(): string
    {
        
        return $this->container['csr'] ?? throw new \LogicException(sprintf('this %s holds no csr, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets csr.
     *
     * @param string $csr A valid Certificate Signing Request
     *
     * @return $this
     */
    public function setCsr(string $csr): static
    {
        if ($csr === null) {
            throw new InvalidArgumentException('csr of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['csr'] = $csr;

        return $this;
    }

    /**
     * Overrides the common name in the CSR, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $domainName Overrides the common name in the CSR, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
        if ((mb_strlen($domainName) > 255)) {
            throw new InvalidArgumentException('invalid length for $domainName of RenewCertificateCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($domainName) < 4)) {
            throw new InvalidArgumentException('invalid length for $domainName of RenewCertificateCommand, must be bigger than or equal to 4.');
        }

        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * List of DCVs for this certificate
     *
     * @return \RealtimeRegister\Model\CertificateDcv[]|null
     */
    public function getDcv(): ?array
    {
        
        return $this->container['dcv'];
        
    }

    /**
     * Sets dcv; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CertificateDcv[]|null $dcv List of DCVs for this certificate
     *
     * @return $this
     */
    public function setDcv(?array $dcv): static
    {
        if ($dcv === null) {
            // unset: left out of what is sent
            $this->container['dcv'] = null;
            return $this;
        }

        $this->container['dcv'] = $dcv;

        return $this;
    }

    /**
     * List of SAN domains, overrides the alternative names in the CSR, only applicable for multi domain certificates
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
     * @param string[]|null $san List of SAN domains, overrides the alternative names in the CSR, only applicable for multi domain certificates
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
     * The organization, overrides the Organization field in the CSR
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
     * @param string|null $organization The organization, overrides the Organization field in the CSR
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
     * The state, taken from the CSR when not explicitly passed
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
     * @param string|null $state The state, taken from the CSR when not explicitly passed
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
     * The city, overrides the City field in the CSR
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
     * @param string|null $city The city, overrides the City field in the CSR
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
     * Chamber Of Commerce identifier, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * @param string|null $coc Chamber Of Commerce identifier, see requiredFields/optionalFields in the SSL product metadata for supported usage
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
     * Approver of the certificate, see requiredFields/optionalFields in the SSL product metadata for usage.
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
     * @param \RealtimeRegister\Model\CertificateApprover|null $approver Approver of the certificate, see requiredFields/optionalFields in the SSL product metadata for usage.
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
     * Preferred language for validations, if not supplied a default is selected based on the country. Supported languages may differ per provider.
     *
     * @return \RealtimeRegister\Model\CertificateRequestLanguage|null
     */
    public function getLanguage(): ?\RealtimeRegister\Model\CertificateRequestLanguage
    {
        
        return $this->container['language'];
        
    }

    /**
     * Sets language; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CertificateRequestLanguage|null $language Preferred language for validations, if not supplied a default is selected based on the country. Supported languages may differ per provider.
     *
     * @return $this
     */
    public function setLanguage(?\RealtimeRegister\Model\CertificateRequestLanguage $language): static
    {
        if ($language === null) {
            // unset: left out of what is sent
            $this->container['language'] = null;
            return $this;
        }
        $this->container['language'] = $language;

        return $this;
    }

    /**
     * An alphanumeric value of max 20 characters used for DCV validation, a random string is generated when not given
     *
     * @return string|null
     */
    public function getUniqueValue(): ?string
    {
        
        return $this->container['uniqueValue'];
        
    }

    /**
     * Sets uniqueValue; null unsets it, and it is not sent.
     *
     * @param string|null $uniqueValue An alphanumeric value of max 20 characters used for DCV validation, a random string is generated when not given
     *
     * @return $this
     */
    public function setUniqueValue(?string $uniqueValue): static
    {
        if ($uniqueValue === null) {
            // unset: left out of what is sent
            $this->container['uniqueValue'] = null;
            return $this;
        }
        $this->container['uniqueValue'] = $uniqueValue;

        return $this;
    }

    /**
     * Use auth key validation for direct issuance, see requiredFields/optionalFields in the SSL product metadata for supported usage
     *
     * @return bool|null
     */
    public function getAuthKey(): ?bool
    {
        
        return $this->container['authKey'];
        
    }

    /**
     * Sets authKey; null unsets it, and it is not sent.
     *
     * @param bool|null $authKey Use auth key validation for direct issuance, see requiredFields/optionalFields in the SSL product metadata for supported usage
     *
     * @return $this
     */
    public function setAuthKey(?bool $authKey): static
    {
        if ($authKey === null) {
            // unset: left out of what is sent
            $this->container['authKey'] = null;
            return $this;
        }
        $this->container['authKey'] = $authKey;

        return $this;
    }

    /**
     * The validity period of the certificate in months. Multi year certificates are delivered as a subscription service.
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
     * @param int $period The validity period of the certificate in months. Multi year certificates are delivered as a subscription service.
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
     * The product to renew to, defaults to the current product when omitted.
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
     * @param string|null $product The product to renew to, defaults to the current product when omitted.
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


