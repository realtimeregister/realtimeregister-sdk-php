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
 * The decoded contents of a Certificate Signing Request.
 */
class CsrInfoResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CsrInfoResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'subject' => 'string',
        'country' => 'string',
        'state' => 'string',
        'locality' => 'string',
        'organization' => 'string',
        'organizationalUnit' => 'string',
        'commonName' => 'string',
        'publicKeySize' => 'int',
        'publicKeyAlgorithm' => '\RealtimeRegister\Model\PublicKeyAlgorithm',
        'street' => 'string[]',
        'postalCode' => 'string',
        'emailAddress' => 'string',
        'altNames' => 'string[]',
        'md5' => 'string',
        'sha256' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'subject' => null,
        'country' => null,
        'state' => null,
        'locality' => null,
        'organization' => null,
        'organizationalUnit' => null,
        'commonName' => null,
        'publicKeySize' => 'int32',
        'publicKeyAlgorithm' => null,
        'street' => null,
        'postalCode' => null,
        'emailAddress' => null,
        'altNames' => null,
        'md5' => null,
        'sha256' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'subject' => false,
        'country' => false,
        'state' => false,
        'locality' => false,
        'organization' => false,
        'organizationalUnit' => false,
        'commonName' => false,
        'publicKeySize' => false,
        'publicKeyAlgorithm' => false,
        'street' => false,
        'postalCode' => false,
        'emailAddress' => false,
        'altNames' => false,
        'md5' => false,
        'sha256' => false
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
        'subject' => 'subject',
        'country' => 'country',
        'state' => 'state',
        'locality' => 'locality',
        'organization' => 'organization',
        'organizationalUnit' => 'organizationalUnit',
        'commonName' => 'commonName',
        'publicKeySize' => 'publicKeySize',
        'publicKeyAlgorithm' => 'publicKeyAlgorithm',
        'street' => 'street',
        'postalCode' => 'postalCode',
        'emailAddress' => 'emailAddress',
        'altNames' => 'altNames',
        'md5' => 'md5',
        'sha256' => 'sha256'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'subject' => 'setSubject',
        'country' => 'setCountry',
        'state' => 'setState',
        'locality' => 'setLocality',
        'organization' => 'setOrganization',
        'organizationalUnit' => 'setOrganizationalUnit',
        'commonName' => 'setCommonName',
        'publicKeySize' => 'setPublicKeySize',
        'publicKeyAlgorithm' => 'setPublicKeyAlgorithm',
        'street' => 'setStreet',
        'postalCode' => 'setPostalCode',
        'emailAddress' => 'setEmailAddress',
        'altNames' => 'setAltNames',
        'md5' => 'setMd5',
        'sha256' => 'setSha256'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'subject' => 'getSubject',
        'country' => 'getCountry',
        'state' => 'getState',
        'locality' => 'getLocality',
        'organization' => 'getOrganization',
        'organizationalUnit' => 'getOrganizationalUnit',
        'commonName' => 'getCommonName',
        'publicKeySize' => 'getPublicKeySize',
        'publicKeyAlgorithm' => 'getPublicKeyAlgorithm',
        'street' => 'getStreet',
        'postalCode' => 'getPostalCode',
        'emailAddress' => 'getEmailAddress',
        'altNames' => 'getAltNames',
        'md5' => 'getMd5',
        'sha256' => 'getSha256'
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
     * Pass what to set by name - `new CsrInfoResponse(subject: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $subject
     * @param string|null $country
     * @param string|null $state
     * @param string|null $locality
     * @param string|null $organization
     * @param string|null $organizationalUnit
     * @param string|null $commonName
     * @param int|null $publicKeySize The public key size, in bits
     * @param \RealtimeRegister\Model\PublicKeyAlgorithm|null $publicKeyAlgorithm
     * @param string[]|null $street
     * @param string|null $postalCode
     * @param string|null $emailAddress
     * @param string[]|null $altNames
     * @param string|null $md5
     * @param string|null $sha256
     */
    public function __construct(
        ?string $subject = null,
        ?string $country = null,
        ?string $state = null,
        ?string $locality = null,
        ?string $organization = null,
        ?string $organizationalUnit = null,
        ?string $commonName = null,
        ?int $publicKeySize = null,
        ?\RealtimeRegister\Model\PublicKeyAlgorithm $publicKeyAlgorithm = null,
        ?array $street = null,
        ?string $postalCode = null,
        ?string $emailAddress = null,
        ?array $altNames = null,
        ?string $md5 = null,
        ?string $sha256 = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['subject'] ??= null;
        $this->container['country'] ??= null;
        $this->container['state'] ??= null;
        $this->container['locality'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['organizationalUnit'] ??= null;
        $this->container['commonName'] ??= null;
        $this->container['publicKeySize'] ??= null;
        $this->container['publicKeyAlgorithm'] ??= null;
        $this->container['street'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['emailAddress'] ??= null;
        $this->container['altNames'] ??= null;
        $this->container['md5'] ??= null;
        $this->container['sha256'] ??= null;
        if ($subject !== null) {
            $this->setSubject($subject);
        }
        if ($country !== null) {
            $this->setCountry($country);
        }
        if ($state !== null) {
            $this->setState($state);
        }
        if ($locality !== null) {
            $this->setLocality($locality);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($organizationalUnit !== null) {
            $this->setOrganizationalUnit($organizationalUnit);
        }
        if ($commonName !== null) {
            $this->setCommonName($commonName);
        }
        if ($publicKeySize !== null) {
            $this->setPublicKeySize($publicKeySize);
        }
        if ($publicKeyAlgorithm !== null) {
            $this->setPublicKeyAlgorithm($publicKeyAlgorithm);
        }
        if ($street !== null) {
            $this->setStreet($street);
        }
        if ($postalCode !== null) {
            $this->setPostalCode($postalCode);
        }
        if ($emailAddress !== null) {
            $this->setEmailAddress($emailAddress);
        }
        if ($altNames !== null) {
            $this->setAltNames($altNames);
        }
        if ($md5 !== null) {
            $this->setMd5($md5);
        }
        if ($sha256 !== null) {
            $this->setSha256($sha256);
        }
    }


    /**
     * @return string|null
     */
    public function getSubject(): ?string
    {
        
        return $this->container['subject'];
        
    }

    /**
     * Sets subject; null unsets it, and it is not sent.
     *
     * @param string|null $subject
     *
     * @return $this
     */
    public function setSubject(?string $subject): static
    {
        if ($subject === null) {
            // unset: left out of what is sent
            $this->container['subject'] = null;
            return $this;
        }
        $this->container['subject'] = $subject;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCountry(): ?string
    {
        
        return $this->container['country'];
        
    }

    /**
     * Sets country; null unsets it, and it is not sent.
     *
     * @param string|null $country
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
     * @return string|null
     */
    public function getState(): ?string
    {
        
        return $this->container['state'];
        
    }

    /**
     * Sets state; null unsets it, and it is not sent.
     *
     * @param string|null $state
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
     * @return string|null
     */
    public function getLocality(): ?string
    {
        
        return $this->container['locality'];
        
    }

    /**
     * Sets locality; null unsets it, and it is not sent.
     *
     * @param string|null $locality
     *
     * @return $this
     */
    public function setLocality(?string $locality): static
    {
        if ($locality === null) {
            // unset: left out of what is sent
            $this->container['locality'] = null;
            return $this;
        }
        $this->container['locality'] = $locality;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getOrganization(): ?string
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization; null unsets it, and it is not sent.
     *
     * @param string|null $organization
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
     * @return string|null
     */
    public function getOrganizationalUnit(): ?string
    {
        
        return $this->container['organizationalUnit'];
        
    }

    /**
     * Sets organizationalUnit; null unsets it, and it is not sent.
     *
     * @param string|null $organizationalUnit
     *
     * @return $this
     */
    public function setOrganizationalUnit(?string $organizationalUnit): static
    {
        if ($organizationalUnit === null) {
            // unset: left out of what is sent
            $this->container['organizationalUnit'] = null;
            return $this;
        }
        $this->container['organizationalUnit'] = $organizationalUnit;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCommonName(): ?string
    {
        
        return $this->container['commonName'];
        
    }

    /**
     * Sets commonName; null unsets it, and it is not sent.
     *
     * @param string|null $commonName
     *
     * @return $this
     */
    public function setCommonName(?string $commonName): static
    {
        if ($commonName === null) {
            // unset: left out of what is sent
            $this->container['commonName'] = null;
            return $this;
        }
        $this->container['commonName'] = $commonName;

        return $this;
    }

    /**
     * The public key size, in bits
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
     * @param int|null $publicKeySize The public key size, in bits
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
     * @return \RealtimeRegister\Model\PublicKeyAlgorithm|null
     */
    public function getPublicKeyAlgorithm(): ?\RealtimeRegister\Model\PublicKeyAlgorithm
    {
        
        return $this->container['publicKeyAlgorithm'];
        
    }

    /**
     * Sets publicKeyAlgorithm; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PublicKeyAlgorithm|null $publicKeyAlgorithm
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
     * @return string[]|null
     */
    public function getStreet(): ?array
    {
        
        return $this->container['street'];
        
    }

    /**
     * Sets street; null unsets it, and it is not sent.
     *
     * @param string[]|null $street
     *
     * @return $this
     */
    public function setStreet(?array $street): static
    {
        if ($street === null) {
            // unset: left out of what is sent
            $this->container['street'] = null;
            return $this;
        }
        $this->container['street'] = $street;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        
        return $this->container['postalCode'];
        
    }

    /**
     * Sets postalCode; null unsets it, and it is not sent.
     *
     * @param string|null $postalCode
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
     * @return string|null
     */
    public function getEmailAddress(): ?string
    {
        
        return $this->container['emailAddress'];
        
    }

    /**
     * Sets emailAddress; null unsets it, and it is not sent.
     *
     * @param string|null $emailAddress
     *
     * @return $this
     */
    public function setEmailAddress(?string $emailAddress): static
    {
        if ($emailAddress === null) {
            // unset: left out of what is sent
            $this->container['emailAddress'] = null;
            return $this;
        }
        $this->container['emailAddress'] = $emailAddress;

        return $this;
    }

    /**
     * @return string[]|null
     */
    public function getAltNames(): ?array
    {
        
        return $this->container['altNames'];
        
    }

    /**
     * Sets altNames; null unsets it, and it is not sent.
     *
     * @param string[]|null $altNames
     *
     * @return $this
     */
    public function setAltNames(?array $altNames): static
    {
        if ($altNames === null) {
            // unset: left out of what is sent
            $this->container['altNames'] = null;
            return $this;
        }
        $this->container['altNames'] = $altNames;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getMd5(): ?string
    {
        
        return $this->container['md5'];
        
    }

    /**
     * Sets md5; null unsets it, and it is not sent.
     *
     * @param string|null $md5
     *
     * @return $this
     */
    public function setMd5(?string $md5): static
    {
        if ($md5 === null) {
            // unset: left out of what is sent
            $this->container['md5'] = null;
            return $this;
        }
        $this->container['md5'] = $md5;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getSha256(): ?string
    {
        
        return $this->container['sha256'];
        
    }

    /**
     * Sets sha256; null unsets it, and it is not sent.
     *
     * @param string|null $sha256
     *
     * @return $this
     */
    public function setSha256(?string $sha256): static
    {
        if ($sha256 === null) {
            // unset: left out of what is sent
            $this->container['sha256'] = null;
            return $this;
        }
        $this->container['sha256'] = $sha256;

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


