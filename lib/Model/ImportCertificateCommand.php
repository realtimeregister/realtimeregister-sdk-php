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
 * Command to import an existing certificate.
 */
class ImportCertificateCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ImportCertificateCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'certificate' => 'string',
        'csr' => 'string',
        'coc' => 'string',
        'domainName' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'certificate' => null,
        'csr' => null,
        'coc' => null,
        'domainName' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'certificate' => false,
        'csr' => false,
        'coc' => false,
        'domainName' => false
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
        'certificate',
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
        'certificate' => 'certificate',
        'csr' => 'csr',
        'coc' => 'coc',
        'domainName' => 'domainName'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'certificate' => 'setCertificate',
        'csr' => 'setCsr',
        'coc' => 'setCoc',
        'domainName' => 'setDomainName'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'certificate' => 'getCertificate',
        'csr' => 'getCsr',
        'coc' => 'getCoc',
        'domainName' => 'getDomainName'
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
     * Pass what to set by name - `new ImportCertificateCommand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer The customer handle
     * @param string|null $certificate The certificate to import, PEM encoded
     * @param string|null $csr The Certificate Signing Request the certificate was issued for
     * @param string|null $coc Chamber Of Commerce identifier
     * @param string|null $domainName The common name of the certificate. When omitted, the common name is taken from the certificate, or else from the subject alternative name with the fewest labels
     */
    public function __construct(
        ?string $customer = null,
        ?string $certificate = null,
        ?string $csr = null,
        ?string $coc = null,
        ?string $domainName = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['certificate'] ??= null;
        $this->container['csr'] ??= null;
        $this->container['coc'] ??= null;
        $this->container['domainName'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($certificate !== null) {
            $this->setCertificate($certificate);
        }
        if ($csr !== null) {
            $this->setCsr($csr);
        }
        if ($coc !== null) {
            $this->setCoc($coc);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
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
            throw new InvalidArgumentException('invalid length for $customer of ImportCertificateCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of ImportCertificateCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The certificate to import, PEM encoded
     *
     * @return string
     * @throws \LogicException when the model holds no certificate, which only a model built
     *         without it can lack
     */
    public function getCertificate(): string
    {
        
        return $this->container['certificate'] ?? throw new \LogicException(sprintf('this %s holds no certificate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets certificate.
     *
     * @param string $certificate The certificate to import, PEM encoded
     *
     * @return $this
     */
    public function setCertificate(string $certificate): static
    {
        if ($certificate === null) {
            throw new InvalidArgumentException('certificate of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['certificate'] = $certificate;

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
     * The common name of the certificate. When omitted, the common name is taken from the certificate, or else from the subject alternative name with the fewest labels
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
     * @param string|null $domainName The common name of the certificate. When omitted, the common name is taken from the certificate, or else from the subject alternative name with the fewest labels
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
            throw new InvalidArgumentException('invalid length for $domainName of ImportCertificateCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($domainName) < 4)) {
            throw new InvalidArgumentException('invalid length for $domainName of ImportCertificateCommand, must be bigger than or equal to 4.');
        }

        $this->container['domainName'] = $domainName;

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


