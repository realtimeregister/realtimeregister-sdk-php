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

class SslDcvValidationResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SslDcvValidationResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'commonName' => 'string',
        'type' => '\RealtimeRegister\Model\DcvType',
        'email' => 'string',
        'status' => '\RealtimeRegister\Model\ValidationStatus',
        'dnsRecord' => 'string',
        'dnsType' => '\RealtimeRegister\Model\DnsRecordType',
        'dnsContents' => 'string',
        'fileLocation' => 'string',
        'fileContents' => 'string',
        'caaRecordStatus' => '\RealtimeRegister\Model\CaaRecordStatus',
        'riskStatus' => '\RealtimeRegister\Model\RiskStatus'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'commonName' => null,
        'type' => null,
        'email' => null,
        'status' => null,
        'dnsRecord' => null,
        'dnsType' => null,
        'dnsContents' => null,
        'fileLocation' => null,
        'fileContents' => null,
        'caaRecordStatus' => null,
        'riskStatus' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'commonName' => false,
        'type' => false,
        'email' => false,
        'status' => false,
        'dnsRecord' => false,
        'dnsType' => false,
        'dnsContents' => false,
        'fileLocation' => false,
        'fileContents' => false,
        'caaRecordStatus' => false,
        'riskStatus' => false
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
        'commonName' => 'commonName',
        'type' => 'type',
        'email' => 'email',
        'status' => 'status',
        'dnsRecord' => 'dnsRecord',
        'dnsType' => 'dnsType',
        'dnsContents' => 'dnsContents',
        'fileLocation' => 'fileLocation',
        'fileContents' => 'fileContents',
        'caaRecordStatus' => 'caaRecordStatus',
        'riskStatus' => 'riskStatus'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'commonName' => 'setCommonName',
        'type' => 'setType',
        'email' => 'setEmail',
        'status' => 'setStatus',
        'dnsRecord' => 'setDnsRecord',
        'dnsType' => 'setDnsType',
        'dnsContents' => 'setDnsContents',
        'fileLocation' => 'setFileLocation',
        'fileContents' => 'setFileContents',
        'caaRecordStatus' => 'setCaaRecordStatus',
        'riskStatus' => 'setRiskStatus'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'commonName' => 'getCommonName',
        'type' => 'getType',
        'email' => 'getEmail',
        'status' => 'getStatus',
        'dnsRecord' => 'getDnsRecord',
        'dnsType' => 'getDnsType',
        'dnsContents' => 'getDnsContents',
        'fileLocation' => 'getFileLocation',
        'fileContents' => 'getFileContents',
        'caaRecordStatus' => 'getCaaRecordStatus',
        'riskStatus' => 'getRiskStatus'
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
     * Pass what to set by name - `new SslDcvValidationResponse(commonName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $commonName
     * @param \RealtimeRegister\Model\DcvType|null $type
     * @param string|null $email
     * @param \RealtimeRegister\Model\ValidationStatus|null $status
     * @param string|null $dnsRecord
     * @param \RealtimeRegister\Model\DnsRecordType|null $dnsType
     * @param string|null $dnsContents
     * @param string|null $fileLocation
     * @param string|null $fileContents
     * @param \RealtimeRegister\Model\CaaRecordStatus|null $caaRecordStatus
     * @param \RealtimeRegister\Model\RiskStatus|null $riskStatus
     */
    public function __construct(
        ?string $commonName = null,
        ?\RealtimeRegister\Model\DcvType $type = null,
        ?string $email = null,
        ?\RealtimeRegister\Model\ValidationStatus $status = null,
        ?string $dnsRecord = null,
        ?\RealtimeRegister\Model\DnsRecordType $dnsType = null,
        ?string $dnsContents = null,
        ?string $fileLocation = null,
        ?string $fileContents = null,
        ?\RealtimeRegister\Model\CaaRecordStatus $caaRecordStatus = null,
        ?\RealtimeRegister\Model\RiskStatus $riskStatus = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['commonName'] ??= null;
        $this->container['type'] ??= null;
        $this->container['email'] ??= null;
        $this->container['status'] ??= null;
        $this->container['dnsRecord'] ??= null;
        $this->container['dnsType'] ??= null;
        $this->container['dnsContents'] ??= null;
        $this->container['fileLocation'] ??= null;
        $this->container['fileContents'] ??= null;
        $this->container['caaRecordStatus'] ??= null;
        $this->container['riskStatus'] ??= null;
        if ($commonName !== null) {
            $this->setCommonName($commonName);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($dnsRecord !== null) {
            $this->setDnsRecord($dnsRecord);
        }
        if ($dnsType !== null) {
            $this->setDnsType($dnsType);
        }
        if ($dnsContents !== null) {
            $this->setDnsContents($dnsContents);
        }
        if ($fileLocation !== null) {
            $this->setFileLocation($fileLocation);
        }
        if ($fileContents !== null) {
            $this->setFileContents($fileContents);
        }
        if ($caaRecordStatus !== null) {
            $this->setCaaRecordStatus($caaRecordStatus);
        }
        if ($riskStatus !== null) {
            $this->setRiskStatus($riskStatus);
        }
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
     * @return \RealtimeRegister\Model\DcvType|null
     */
    public function getType(): ?\RealtimeRegister\Model\DcvType
    {
        
        return $this->container['type'];
        
    }

    /**
     * Sets type; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DcvType|null $type
     *
     * @return $this
     */
    public function setType(?\RealtimeRegister\Model\DcvType $type): static
    {
        if ($type === null) {
            // unset: left out of what is sent
            $this->container['type'] = null;
            return $this;
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        
        return $this->container['email'];
        
    }

    /**
     * Sets email; null unsets it, and it is not sent.
     *
     * @param string|null $email
     *
     * @return $this
     */
    public function setEmail(?string $email): static
    {
        if ($email === null) {
            // unset: left out of what is sent
            $this->container['email'] = null;
            return $this;
        }
        $this->container['email'] = $email;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getStatus(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $status
     *
     * @return $this
     */
    public function setStatus(?\RealtimeRegister\Model\ValidationStatus $status): static
    {
        if ($status === null) {
            // unset: left out of what is sent
            $this->container['status'] = null;
            return $this;
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDnsRecord(): ?string
    {
        
        return $this->container['dnsRecord'];
        
    }

    /**
     * Sets dnsRecord; null unsets it, and it is not sent.
     *
     * @param string|null $dnsRecord
     *
     * @return $this
     */
    public function setDnsRecord(?string $dnsRecord): static
    {
        if ($dnsRecord === null) {
            // unset: left out of what is sent
            $this->container['dnsRecord'] = null;
            return $this;
        }
        $this->container['dnsRecord'] = $dnsRecord;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DnsRecordType|null
     */
    public function getDnsType(): ?\RealtimeRegister\Model\DnsRecordType
    {
        
        return $this->container['dnsType'];
        
    }

    /**
     * Sets dnsType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DnsRecordType|null $dnsType
     *
     * @return $this
     */
    public function setDnsType(?\RealtimeRegister\Model\DnsRecordType $dnsType): static
    {
        if ($dnsType === null) {
            // unset: left out of what is sent
            $this->container['dnsType'] = null;
            return $this;
        }
        $this->container['dnsType'] = $dnsType;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDnsContents(): ?string
    {
        
        return $this->container['dnsContents'];
        
    }

    /**
     * Sets dnsContents; null unsets it, and it is not sent.
     *
     * @param string|null $dnsContents
     *
     * @return $this
     */
    public function setDnsContents(?string $dnsContents): static
    {
        if ($dnsContents === null) {
            // unset: left out of what is sent
            $this->container['dnsContents'] = null;
            return $this;
        }
        $this->container['dnsContents'] = $dnsContents;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFileLocation(): ?string
    {
        
        return $this->container['fileLocation'];
        
    }

    /**
     * Sets fileLocation; null unsets it, and it is not sent.
     *
     * @param string|null $fileLocation
     *
     * @return $this
     */
    public function setFileLocation(?string $fileLocation): static
    {
        if ($fileLocation === null) {
            // unset: left out of what is sent
            $this->container['fileLocation'] = null;
            return $this;
        }
        $this->container['fileLocation'] = $fileLocation;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFileContents(): ?string
    {
        
        return $this->container['fileContents'];
        
    }

    /**
     * Sets fileContents; null unsets it, and it is not sent.
     *
     * @param string|null $fileContents
     *
     * @return $this
     */
    public function setFileContents(?string $fileContents): static
    {
        if ($fileContents === null) {
            // unset: left out of what is sent
            $this->container['fileContents'] = null;
            return $this;
        }
        $this->container['fileContents'] = $fileContents;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\CaaRecordStatus|null
     */
    public function getCaaRecordStatus(): ?\RealtimeRegister\Model\CaaRecordStatus
    {
        
        return $this->container['caaRecordStatus'];
        
    }

    /**
     * Sets caaRecordStatus; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CaaRecordStatus|null $caaRecordStatus
     *
     * @return $this
     */
    public function setCaaRecordStatus(?\RealtimeRegister\Model\CaaRecordStatus $caaRecordStatus): static
    {
        if ($caaRecordStatus === null) {
            // unset: left out of what is sent
            $this->container['caaRecordStatus'] = null;
            return $this;
        }
        $this->container['caaRecordStatus'] = $caaRecordStatus;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\RiskStatus|null
     */
    public function getRiskStatus(): ?\RealtimeRegister\Model\RiskStatus
    {
        
        return $this->container['riskStatus'];
        
    }

    /**
     * Sets riskStatus; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\RiskStatus|null $riskStatus
     *
     * @return $this
     */
    public function setRiskStatus(?\RealtimeRegister\Model\RiskStatus $riskStatus): static
    {
        if ($riskStatus === null) {
            // unset: left out of what is sent
            $this->container['riskStatus'] = null;
            return $this;
        }
        $this->container['riskStatus'] = $riskStatus;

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


