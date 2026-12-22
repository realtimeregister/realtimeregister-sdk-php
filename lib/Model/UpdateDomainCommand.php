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
 * Command to update a domain.
 */
class UpdateDomainCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'UpdateDomainCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'billables' => '\RealtimeRegister\Model\CommandBillable[]',
        'registrant' => 'string',
        'contacts' => '\RealtimeRegister\Model\DomainContact[]',
        'ns' => 'string[]',
        'keyData' => '\RealtimeRegister\Model\KeyData[]',
        'dsData' => '\RealtimeRegister\Model\DsData[]',
        'zone' => '\RealtimeRegister\Model\UpdateDomainCommandZone',
        'authcode' => 'string',
        'status' => '\RealtimeRegister\Model\DomainStatus[]',
        'autoRenew' => 'bool',
        'privacyProtect' => 'bool',
        'autoRenewPeriod' => 'int',
        'designatedAgent' => '\RealtimeRegister\Model\ApprovalType'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'billables' => null,
        'registrant' => null,
        'contacts' => null,
        'ns' => null,
        'keyData' => null,
        'dsData' => null,
        'zone' => null,
        'authcode' => null,
        'status' => null,
        'autoRenew' => null,
        'privacyProtect' => null,
        'autoRenewPeriod' => 'int32',
        'designatedAgent' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'billables' => false,
        'registrant' => false,
        'contacts' => false,
        'ns' => false,
        'keyData' => false,
        'dsData' => false,
        'zone' => false,
        'authcode' => false,
        'status' => false,
        'autoRenew' => false,
        'privacyProtect' => false,
        'autoRenewPeriod' => false,
        'designatedAgent' => false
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
        'billables' => 'billables',
        'registrant' => 'registrant',
        'contacts' => 'contacts',
        'ns' => 'ns',
        'keyData' => 'keyData',
        'dsData' => 'dsData',
        'zone' => 'zone',
        'authcode' => 'authcode',
        'status' => 'status',
        'autoRenew' => 'autoRenew',
        'privacyProtect' => 'privacyProtect',
        'autoRenewPeriod' => 'autoRenewPeriod',
        'designatedAgent' => 'designatedAgent'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'billables' => 'setBillables',
        'registrant' => 'setRegistrant',
        'contacts' => 'setContacts',
        'ns' => 'setNs',
        'keyData' => 'setKeyData',
        'dsData' => 'setDsData',
        'zone' => 'setZone',
        'authcode' => 'setAuthcode',
        'status' => 'setStatus',
        'autoRenew' => 'setAutoRenew',
        'privacyProtect' => 'setPrivacyProtect',
        'autoRenewPeriod' => 'setAutoRenewPeriod',
        'designatedAgent' => 'setDesignatedAgent'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'billables' => 'getBillables',
        'registrant' => 'getRegistrant',
        'contacts' => 'getContacts',
        'ns' => 'getNs',
        'keyData' => 'getKeyData',
        'dsData' => 'getDsData',
        'zone' => 'getZone',
        'authcode' => 'getAuthcode',
        'status' => 'getStatus',
        'autoRenew' => 'getAutoRenew',
        'privacyProtect' => 'getPrivacyProtect',
        'autoRenewPeriod' => 'getAutoRenewPeriod',
        'designatedAgent' => 'getDesignatedAgent'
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
     * Pass what to set by name - `new UpdateDomainCommand(billables: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     * @param string|null $registrant New registrant handle for the domain
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts Domain contacts and their role
     * @param string[]|null $ns List of name servers to use for the domain name, to remove all name servers specify as empty list ([]). If a managed zone exists and the name servers are changed the managed zone is deleted after 7 days. If you want to change the vanity name servers of a zone, make sure the "zone" field is specified.
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC Key data for domain, to remove all key data records specify as empty list ([])
     * @param \RealtimeRegister\Model\DsData[]|null $dsData DNSSEC DS data for domain, the system does not accept new DS data records, this field can only be used to remove DS data records. If a matching key data record is added the corresponding DS data record is automatically removed. To remove all DS data records specify as empty list ([])
     * @param \RealtimeRegister\Model\UpdateDomainCommandZone|null $zone DNS template to use for the domain name, to remove an existing zone without creating a new one omit this field and specify the "ns" field as an empty list ([])
     * @param string|null $authcode The new auth code for the domain name, if specified as empty string ("") a new random auth code will be generated
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status New domain statuses, you can only add and remove CLIENT_* statuses, IRTPC_TRANSFER_PROHIBITED can only be removed, other statuses must remain unchanged.
     *
     * _Gateway_ users with the `SET_REGISTRAR_STATUS` permission can add and remove REGISTRAR_* statuses on gateway accounts. Towards the registry these are mapped to CLIENT_* statuses.
     * @param bool|null $autoRenew The auto renew setting for the domain name
     * @param bool|null $privacyProtect Privacy protect setting
     * @param int|null $autoRenewPeriod Auto renewal period in months. Registry specific values are available in metadata.
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
     */
    public function __construct(
        ?array $billables = null,
        ?string $registrant = null,
        ?array $contacts = null,
        ?array $ns = null,
        ?array $keyData = null,
        ?array $dsData = null,
        ?\RealtimeRegister\Model\UpdateDomainCommandZone $zone = null,
        ?string $authcode = null,
        ?array $status = null,
        ?bool $autoRenew = null,
        ?bool $privacyProtect = null,
        ?int $autoRenewPeriod = null,
        ?\RealtimeRegister\Model\ApprovalType $designatedAgent = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['billables'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['contacts'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['keyData'] ??= null;
        $this->container['dsData'] ??= null;
        $this->container['zone'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['status'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['privacyProtect'] ??= null;
        $this->container['autoRenewPeriod'] ??= null;
        $this->container['designatedAgent'] ??= null;
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($contacts !== null) {
            $this->setContacts($contacts);
        }
        if ($ns !== null) {
            $this->setNs($ns);
        }
        if ($keyData !== null) {
            $this->setKeyData($keyData);
        }
        if ($dsData !== null) {
            $this->setDsData($dsData);
        }
        if ($zone !== null) {
            $this->setZone($zone);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($privacyProtect !== null) {
            $this->setPrivacyProtect($privacyProtect);
        }
        if ($autoRenewPeriod !== null) {
            $this->setAutoRenewPeriod($autoRenewPeriod);
        }
        if ($designatedAgent !== null) {
            $this->setDesignatedAgent($designatedAgent);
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
     * New registrant handle for the domain
     *
     * @return string|null
     */
    public function getRegistrant(): ?string
    {
        
        return $this->container['registrant'];
        
    }

    /**
     * Sets registrant; null unsets it, and it is not sent.
     *
     * @param string|null $registrant New registrant handle for the domain
     *
     * @return $this
     */
    public function setRegistrant(?string $registrant): static
    {
        if ($registrant === null) {
            // unset: left out of what is sent
            $this->container['registrant'] = null;
            return $this;
        }
        if ((mb_strlen($registrant) > 40)) {
            throw new InvalidArgumentException('invalid length for $registrant of UpdateDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($registrant) < 3)) {
            throw new InvalidArgumentException('invalid length for $registrant of UpdateDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * Domain contacts and their role
     *
     * @return \RealtimeRegister\Model\DomainContact[]|null
     */
    public function getContacts(): ?array
    {
        
        return $this->container['contacts'];
        
    }

    /**
     * Sets contacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts Domain contacts and their role
     *
     * @return $this
     */
    public function setContacts(?array $contacts): static
    {
        if ($contacts === null) {
            // unset: left out of what is sent
            $this->container['contacts'] = null;
            return $this;
        }

        $this->container['contacts'] = $contacts;

        return $this;
    }

    /**
     * List of name servers to use for the domain name, to remove all name servers specify as empty list ([]). If a managed zone exists and the name servers are changed the managed zone is deleted after 7 days. If you want to change the vanity name servers of a zone, make sure the "zone" field is specified.
     *
     * @return string[]|null
     */
    public function getNs(): ?array
    {
        
        return $this->container['ns'];
        
    }

    /**
     * Sets ns; null unsets it, and it is not sent.
     *
     * @param string[]|null $ns List of name servers to use for the domain name, to remove all name servers specify as empty list ([]). If a managed zone exists and the name servers are changed the managed zone is deleted after 7 days. If you want to change the vanity name servers of a zone, make sure the "zone" field is specified.
     *
     * @return $this
     */
    public function setNs(?array $ns): static
    {
        if ($ns === null) {
            // unset: left out of what is sent
            $this->container['ns'] = null;
            return $this;
        }
        if ((count($ns) > 13)) {
            throw new InvalidArgumentException('invalid value for $ns of UpdateDomainCommand, number of items must be less than or equal to 13.');
        }
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * DNSSEC Key data for domain, to remove all key data records specify as empty list ([])
     *
     * @return \RealtimeRegister\Model\KeyData[]|null
     */
    public function getKeyData(): ?array
    {
        
        return $this->container['keyData'];
        
    }

    /**
     * Sets keyData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC Key data for domain, to remove all key data records specify as empty list ([])
     *
     * @return $this
     */
    public function setKeyData(?array $keyData): static
    {
        if ($keyData === null) {
            // unset: left out of what is sent
            $this->container['keyData'] = null;
            return $this;
        }
        $this->container['keyData'] = $keyData;

        return $this;
    }

    /**
     * DNSSEC DS data for domain, the system does not accept new DS data records, this field can only be used to remove DS data records. If a matching key data record is added the corresponding DS data record is automatically removed. To remove all DS data records specify as empty list ([])
     *
     * @return \RealtimeRegister\Model\DsData[]|null
     */
    public function getDsData(): ?array
    {
        
        return $this->container['dsData'];
        
    }

    /**
     * Sets dsData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DsData[]|null $dsData DNSSEC DS data for domain, the system does not accept new DS data records, this field can only be used to remove DS data records. If a matching key data record is added the corresponding DS data record is automatically removed. To remove all DS data records specify as empty list ([])
     *
     * @return $this
     */
    public function setDsData(?array $dsData): static
    {
        if ($dsData === null) {
            // unset: left out of what is sent
            $this->container['dsData'] = null;
            return $this;
        }
        $this->container['dsData'] = $dsData;

        return $this;
    }

    /**
     * DNS template to use for the domain name, to remove an existing zone without creating a new one omit this field and specify the "ns" field as an empty list ([])
     *
     * @return \RealtimeRegister\Model\UpdateDomainCommandZone|null
     */
    public function getZone(): ?\RealtimeRegister\Model\UpdateDomainCommandZone
    {
        
        return $this->container['zone'];
        
    }

    /**
     * Sets zone; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\UpdateDomainCommandZone|null $zone DNS template to use for the domain name, to remove an existing zone without creating a new one omit this field and specify the "ns" field as an empty list ([])
     *
     * @return $this
     */
    public function setZone(?\RealtimeRegister\Model\UpdateDomainCommandZone $zone): static
    {
        if ($zone === null) {
            // unset: left out of what is sent
            $this->container['zone'] = null;
            return $this;
        }
        $this->container['zone'] = $zone;

        return $this;
    }

    /**
     * The new auth code for the domain name, if specified as empty string ("") a new random auth code will be generated
     *
     * @return string|null
     */
    public function getAuthcode(): ?string
    {
        
        return $this->container['authcode'];
        
    }

    /**
     * Sets authcode; null unsets it, and it is not sent.
     *
     * @param string|null $authcode The new auth code for the domain name, if specified as empty string ("") a new random auth code will be generated
     *
     * @return $this
     */
    public function setAuthcode(?string $authcode): static
    {
        if ($authcode === null) {
            // unset: left out of what is sent
            $this->container['authcode'] = null;
            return $this;
        }
        if ((mb_strlen($authcode) > 64)) {
            throw new InvalidArgumentException('invalid length for $authcode of UpdateDomainCommand, must be smaller than or equal to 64.');
        }

        $this->container['authcode'] = $authcode;

        return $this;
    }

    /**
     * New domain statuses, you can only add and remove CLIENT_* statuses, IRTPC_TRANSFER_PROHIBITED can only be removed, other statuses must remain unchanged.
     *
     * _Gateway_ users with the `SET_REGISTRAR_STATUS` permission can add and remove REGISTRAR_* statuses on gateway accounts. Towards the registry these are mapped to CLIENT_* statuses.
     *
     * @return \RealtimeRegister\Model\DomainStatus[]|null
     */
    public function getStatus(): ?array
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status New domain statuses, you can only add and remove CLIENT_* statuses, IRTPC_TRANSFER_PROHIBITED can only be removed, other statuses must remain unchanged.
     *
     * _Gateway_ users with the `SET_REGISTRAR_STATUS` permission can add and remove REGISTRAR_* statuses on gateway accounts. Towards the registry these are mapped to CLIENT_* statuses.
     *
     * @return $this
     */
    public function setStatus(?array $status): static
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
     * The auto renew setting for the domain name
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
     * @param bool|null $autoRenew The auto renew setting for the domain name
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
     * Privacy protect setting
     *
     * @return bool|null
     */
    public function getPrivacyProtect(): ?bool
    {
        
        return $this->container['privacyProtect'];
        
    }

    /**
     * Sets privacyProtect; null unsets it, and it is not sent.
     *
     * @param bool|null $privacyProtect Privacy protect setting
     *
     * @return $this
     */
    public function setPrivacyProtect(?bool $privacyProtect): static
    {
        if ($privacyProtect === null) {
            // unset: left out of what is sent
            $this->container['privacyProtect'] = null;
            return $this;
        }
        $this->container['privacyProtect'] = $privacyProtect;

        return $this;
    }

    /**
     * Auto renewal period in months. Registry specific values are available in metadata.
     *
     * @return int|null
     */
    public function getAutoRenewPeriod(): ?int
    {
        
        return $this->container['autoRenewPeriod'];
        
    }

    /**
     * Sets autoRenewPeriod; null unsets it, and it is not sent.
     *
     * @param int|null $autoRenewPeriod Auto renewal period in months. Registry specific values are available in metadata.
     *
     * @return $this
     */
    public function setAutoRenewPeriod(?int $autoRenewPeriod): static
    {
        if ($autoRenewPeriod === null) {
            // unset: left out of what is sent
            $this->container['autoRenewPeriod'] = null;
            return $this;
        }
        if (($autoRenewPeriod < 1)) {
            throw new InvalidArgumentException('invalid value for $autoRenewPeriod of UpdateDomainCommand, must be bigger than or equal to 1.');
        }

        $this->container['autoRenewPeriod'] = $autoRenewPeriod;

        return $this;
    }

    /**
     * Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
     *
     * @return \RealtimeRegister\Model\ApprovalType|null
     */
    public function getDesignatedAgent(): ?\RealtimeRegister\Model\ApprovalType
    {
        
        return $this->container['designatedAgent'];
        
    }

    /**
     * Sets designatedAgent; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
     *
     * @return $this
     */
    public function setDesignatedAgent(?\RealtimeRegister\Model\ApprovalType $designatedAgent): static
    {
        if ($designatedAgent === null) {
            // unset: left out of what is sent
            $this->container['designatedAgent'] = null;
            return $this;
        }
        $this->container['designatedAgent'] = $designatedAgent;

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


