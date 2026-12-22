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
 * An SSL product
 */
class SslProduct implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SslProduct';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'product' => 'string',
        'brand' => 'string',
        'name' => 'string',
        'validationType' => '\RealtimeRegister\Model\SslValidationType',
        'certificateType' => '\RealtimeRegister\Model\CertificateType',
        'warranty' => 'int',
        'issueTime' => 'string',
        'includedDomains' => 'int',
        'maxDomains' => 'int',
        'renewalWindow' => 'int',
        'features' => '\RealtimeRegister\Model\SslProductFeature[]',
        'requiredFields' => '\RealtimeRegister\Model\SslProductField[]',
        'optionalFields' => '\RealtimeRegister\Model\SslProductField[]',
        'periods' => 'int[]',
        'renewFrom' => 'string[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'product' => null,
        'brand' => null,
        'name' => null,
        'validationType' => null,
        'certificateType' => null,
        'warranty' => 'int64',
        'issueTime' => null,
        'includedDomains' => 'int64',
        'maxDomains' => 'int64',
        'renewalWindow' => 'int32',
        'features' => null,
        'requiredFields' => null,
        'optionalFields' => null,
        'periods' => 'int32',
        'renewFrom' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'product' => false,
        'brand' => false,
        'name' => false,
        'validationType' => false,
        'certificateType' => false,
        'warranty' => false,
        'issueTime' => false,
        'includedDomains' => false,
        'maxDomains' => false,
        'renewalWindow' => false,
        'features' => false,
        'requiredFields' => false,
        'optionalFields' => false,
        'periods' => false,
        'renewFrom' => false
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
        'brand',
        'name',
        'validationType',
        'certificateType',
        'warranty',
        'issueTime',
        'renewalWindow',
        'periods',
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
        'product' => 'product',
        'brand' => 'brand',
        'name' => 'name',
        'validationType' => 'validationType',
        'certificateType' => 'certificateType',
        'warranty' => 'warranty',
        'issueTime' => 'issueTime',
        'includedDomains' => 'includedDomains',
        'maxDomains' => 'maxDomains',
        'renewalWindow' => 'renewalWindow',
        'features' => 'features',
        'requiredFields' => 'requiredFields',
        'optionalFields' => 'optionalFields',
        'periods' => 'periods',
        'renewFrom' => 'renewFrom'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'product' => 'setProduct',
        'brand' => 'setBrand',
        'name' => 'setName',
        'validationType' => 'setValidationType',
        'certificateType' => 'setCertificateType',
        'warranty' => 'setWarranty',
        'issueTime' => 'setIssueTime',
        'includedDomains' => 'setIncludedDomains',
        'maxDomains' => 'setMaxDomains',
        'renewalWindow' => 'setRenewalWindow',
        'features' => 'setFeatures',
        'requiredFields' => 'setRequiredFields',
        'optionalFields' => 'setOptionalFields',
        'periods' => 'setPeriods',
        'renewFrom' => 'setRenewFrom'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'product' => 'getProduct',
        'brand' => 'getBrand',
        'name' => 'getName',
        'validationType' => 'getValidationType',
        'certificateType' => 'getCertificateType',
        'warranty' => 'getWarranty',
        'issueTime' => 'getIssueTime',
        'includedDomains' => 'getIncludedDomains',
        'maxDomains' => 'getMaxDomains',
        'renewalWindow' => 'getRenewalWindow',
        'features' => 'getFeatures',
        'requiredFields' => 'getRequiredFields',
        'optionalFields' => 'getOptionalFields',
        'periods' => 'getPeriods',
        'renewFrom' => 'getRenewFrom'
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
     * Pass what to set by name - `new SslProduct(product: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $product SSL product identifier
     * @param string|null $brand SSL supplier brand
     * @param string|null $name Product name
     * @param \RealtimeRegister\Model\SslValidationType|null $validationType The type of validation
     * @param \RealtimeRegister\Model\CertificateType|null $certificateType The type of certificate
     * @param int|null $warranty The maximum amount of insurance in US dollars that will be paid to end users when a certificate is issued in error
     * @param string|null $issueTime An indication of the time required for issuing a certificate during business hours
     * @param int|null $includedDomains Number of included domains (multi domain only)
     * @param int|null $maxDomains Maximum number of domains (multi domain only)
     * @param int|null $renewalWindow The amount of days before the certificate can be renewed
     * @param \RealtimeRegister\Model\SslProductFeature[]|null $features Features available
     * @param \RealtimeRegister\Model\SslProductField[]|null $requiredFields Certificate request fields that are required for this product
     * @param \RealtimeRegister\Model\SslProductField[]|null $optionalFields Certificate request fields that can optionally be specified for this product
     * @param int[]|null $periods Periods available, in months
     * @param string[]|null $renewFrom List of product identifiers that can renew to this product
     */
    public function __construct(
        ?string $product = null,
        ?string $brand = null,
        ?string $name = null,
        ?\RealtimeRegister\Model\SslValidationType $validationType = null,
        ?\RealtimeRegister\Model\CertificateType $certificateType = null,
        ?int $warranty = null,
        ?string $issueTime = null,
        ?int $includedDomains = null,
        ?int $maxDomains = null,
        ?int $renewalWindow = null,
        ?array $features = null,
        ?array $requiredFields = null,
        ?array $optionalFields = null,
        ?array $periods = null,
        ?array $renewFrom = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['product'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['name'] ??= null;
        $this->container['validationType'] ??= null;
        $this->container['certificateType'] ??= null;
        $this->container['warranty'] ??= null;
        $this->container['issueTime'] ??= null;
        $this->container['includedDomains'] ??= null;
        $this->container['maxDomains'] ??= null;
        $this->container['renewalWindow'] ??= null;
        $this->container['features'] ??= null;
        $this->container['requiredFields'] ??= null;
        $this->container['optionalFields'] ??= null;
        $this->container['periods'] ??= null;
        $this->container['renewFrom'] ??= null;
        if ($product !== null) {
            $this->setProduct($product);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($validationType !== null) {
            $this->setValidationType($validationType);
        }
        if ($certificateType !== null) {
            $this->setCertificateType($certificateType);
        }
        if ($warranty !== null) {
            $this->setWarranty($warranty);
        }
        if ($issueTime !== null) {
            $this->setIssueTime($issueTime);
        }
        if ($includedDomains !== null) {
            $this->setIncludedDomains($includedDomains);
        }
        if ($maxDomains !== null) {
            $this->setMaxDomains($maxDomains);
        }
        if ($renewalWindow !== null) {
            $this->setRenewalWindow($renewalWindow);
        }
        if ($features !== null) {
            $this->setFeatures($features);
        }
        if ($requiredFields !== null) {
            $this->setRequiredFields($requiredFields);
        }
        if ($optionalFields !== null) {
            $this->setOptionalFields($optionalFields);
        }
        if ($periods !== null) {
            $this->setPeriods($periods);
        }
        if ($renewFrom !== null) {
            $this->setRenewFrom($renewFrom);
        }
    }


    /**
     * SSL product identifier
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
     * @param string $product SSL product identifier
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
     * SSL supplier brand
     *
     * @return string
     * @throws \LogicException when the model holds no brand, which only a model built
     *         without it can lack
     */
    public function getBrand(): string
    {
        
        return $this->container['brand'] ?? throw new \LogicException(sprintf('this %s holds no brand, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets brand.
     *
     * @param string $brand SSL supplier brand
     *
     * @return $this
     */
    public function setBrand(string $brand): static
    {
        if ($brand === null) {
            throw new InvalidArgumentException('brand of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * Product name
     *
     * @return string
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): string
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param string $name Product name
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The type of validation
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
     * @param \RealtimeRegister\Model\SslValidationType $validationType The type of validation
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
     * The maximum amount of insurance in US dollars that will be paid to end users when a certificate is issued in error
     *
     * @return int
     * @throws \LogicException when the model holds no warranty, which only a model built
     *         without it can lack
     */
    public function getWarranty(): int
    {
        
        return $this->container['warranty'] ?? throw new \LogicException(sprintf('this %s holds no warranty, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets warranty.
     *
     * @param int $warranty The maximum amount of insurance in US dollars that will be paid to end users when a certificate is issued in error
     *
     * @return $this
     */
    public function setWarranty(int $warranty): static
    {
        if ($warranty === null) {
            throw new InvalidArgumentException('warranty of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['warranty'] = $warranty;

        return $this;
    }

    /**
     * An indication of the time required for issuing a certificate during business hours
     *
     * @return string
     * @throws \LogicException when the model holds no issueTime, which only a model built
     *         without it can lack
     */
    public function getIssueTime(): string
    {
        
        return $this->container['issueTime'] ?? throw new \LogicException(sprintf('this %s holds no issueTime, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets issueTime.
     *
     * @param string $issueTime An indication of the time required for issuing a certificate during business hours
     *
     * @return $this
     */
    public function setIssueTime(string $issueTime): static
    {
        if ($issueTime === null) {
            throw new InvalidArgumentException('issueTime of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['issueTime'] = $issueTime;

        return $this;
    }

    /**
     * Number of included domains (multi domain only)
     *
     * @return int|null
     */
    public function getIncludedDomains(): ?int
    {
        
        return $this->container['includedDomains'];
        
    }

    /**
     * Sets includedDomains; null unsets it, and it is not sent.
     *
     * @param int|null $includedDomains Number of included domains (multi domain only)
     *
     * @return $this
     */
    public function setIncludedDomains(?int $includedDomains): static
    {
        if ($includedDomains === null) {
            // unset: left out of what is sent
            $this->container['includedDomains'] = null;
            return $this;
        }
        $this->container['includedDomains'] = $includedDomains;

        return $this;
    }

    /**
     * Maximum number of domains (multi domain only)
     *
     * @return int|null
     */
    public function getMaxDomains(): ?int
    {
        
        return $this->container['maxDomains'];
        
    }

    /**
     * Sets maxDomains; null unsets it, and it is not sent.
     *
     * @param int|null $maxDomains Maximum number of domains (multi domain only)
     *
     * @return $this
     */
    public function setMaxDomains(?int $maxDomains): static
    {
        if ($maxDomains === null) {
            // unset: left out of what is sent
            $this->container['maxDomains'] = null;
            return $this;
        }
        $this->container['maxDomains'] = $maxDomains;

        return $this;
    }

    /**
     * The amount of days before the certificate can be renewed
     *
     * @return int
     * @throws \LogicException when the model holds no renewalWindow, which only a model built
     *         without it can lack
     */
    public function getRenewalWindow(): int
    {
        
        return $this->container['renewalWindow'] ?? throw new \LogicException(sprintf('this %s holds no renewalWindow, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets renewalWindow.
     *
     * @param int $renewalWindow The amount of days before the certificate can be renewed
     *
     * @return $this
     */
    public function setRenewalWindow(int $renewalWindow): static
    {
        if ($renewalWindow === null) {
            throw new InvalidArgumentException('renewalWindow of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['renewalWindow'] = $renewalWindow;

        return $this;
    }

    /**
     * Features available
     *
     * @return \RealtimeRegister\Model\SslProductFeature[]|null
     */
    public function getFeatures(): ?array
    {
        
        return $this->container['features'];
        
    }

    /**
     * Sets features; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslProductFeature[]|null $features Features available
     *
     * @return $this
     */
    public function setFeatures(?array $features): static
    {
        if ($features === null) {
            // unset: left out of what is sent
            $this->container['features'] = null;
            return $this;
        }

        $this->container['features'] = $features;

        return $this;
    }

    /**
     * Certificate request fields that are required for this product
     *
     * @return \RealtimeRegister\Model\SslProductField[]|null
     */
    public function getRequiredFields(): ?array
    {
        
        return $this->container['requiredFields'];
        
    }

    /**
     * Sets requiredFields; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslProductField[]|null $requiredFields Certificate request fields that are required for this product
     *
     * @return $this
     */
    public function setRequiredFields(?array $requiredFields): static
    {
        if ($requiredFields === null) {
            // unset: left out of what is sent
            $this->container['requiredFields'] = null;
            return $this;
        }

        $this->container['requiredFields'] = $requiredFields;

        return $this;
    }

    /**
     * Certificate request fields that can optionally be specified for this product
     *
     * @return \RealtimeRegister\Model\SslProductField[]|null
     */
    public function getOptionalFields(): ?array
    {
        
        return $this->container['optionalFields'];
        
    }

    /**
     * Sets optionalFields; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslProductField[]|null $optionalFields Certificate request fields that can optionally be specified for this product
     *
     * @return $this
     */
    public function setOptionalFields(?array $optionalFields): static
    {
        if ($optionalFields === null) {
            // unset: left out of what is sent
            $this->container['optionalFields'] = null;
            return $this;
        }

        $this->container['optionalFields'] = $optionalFields;

        return $this;
    }

    /**
     * Periods available, in months
     *
     * @return int[]
     * @throws \LogicException when the model holds no periods, which only a model built
     *         without it can lack
     */
    public function getPeriods(): array
    {
        
        return $this->container['periods'] ?? throw new \LogicException(sprintf('this %s holds no periods, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets periods.
     *
     * @param int[] $periods Periods available, in months
     *
     * @return $this
     */
    public function setPeriods(array $periods): static
    {
        if ($periods === null) {
            throw new InvalidArgumentException('periods of ' . static::$openAPIModelName . ' cannot be null');
        }

        $this->container['periods'] = $periods;

        return $this;
    }

    /**
     * List of product identifiers that can renew to this product
     *
     * @return string[]|null
     */
    public function getRenewFrom(): ?array
    {
        
        return $this->container['renewFrom'];
        
    }

    /**
     * Sets renewFrom; null unsets it, and it is not sent.
     *
     * @param string[]|null $renewFrom List of product identifiers that can renew to this product
     *
     * @return $this
     */
    public function setRenewFrom(?array $renewFrom): static
    {
        if ($renewFrom === null) {
            // unset: left out of what is sent
            $this->container['renewFrom'] = null;
            return $this;
        }

        $this->container['renewFrom'] = $renewFrom;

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


