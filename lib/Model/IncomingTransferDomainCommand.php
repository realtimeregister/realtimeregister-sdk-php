<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * Command to start an incoming domain transfer.
 */
class IncomingTransferDomainCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'IncomingTransferDomainCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'billables' => '\RealtimeRegister\Model\CommandBillable[]',
        'customer' => 'string',
        'registrant' => 'string',
        'contacts' => '\RealtimeRegister\Model\DomainContact[]',
        'ns' => 'string[]',
        'keyData' => '\RealtimeRegister\Model\KeyData[]',
        'zone' => '\RealtimeRegister\Model\CommandZone',
        'authcode' => 'string',
        'period' => 'int',
        'autoRenew' => 'bool',
        'privacyProtect' => 'bool',
        'designatedAgent' => '\RealtimeRegister\Model\ApprovalType'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'billables' => null,
        'customer' => null,
        'registrant' => null,
        'contacts' => null,
        'ns' => null,
        'keyData' => null,
        'zone' => null,
        'authcode' => null,
        'period' => 'int32',
        'autoRenew' => null,
        'privacyProtect' => null,
        'designatedAgent' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'billables' => false,
        'customer' => false,
        'registrant' => false,
        'contacts' => false,
        'ns' => false,
        'keyData' => false,
        'zone' => false,
        'authcode' => false,
        'period' => false,
        'autoRenew' => false,
        'privacyProtect' => false,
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
        'registrant',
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
        'customer' => 'customer',
        'registrant' => 'registrant',
        'contacts' => 'contacts',
        'ns' => 'ns',
        'keyData' => 'keyData',
        'zone' => 'zone',
        'authcode' => 'authcode',
        'period' => 'period',
        'autoRenew' => 'autoRenew',
        'privacyProtect' => 'privacyProtect',
        'designatedAgent' => 'designatedAgent'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'billables' => 'setBillables',
        'customer' => 'setCustomer',
        'registrant' => 'setRegistrant',
        'contacts' => 'setContacts',
        'ns' => 'setNs',
        'keyData' => 'setKeyData',
        'zone' => 'setZone',
        'authcode' => 'setAuthcode',
        'period' => 'setPeriod',
        'autoRenew' => 'setAutoRenew',
        'privacyProtect' => 'setPrivacyProtect',
        'designatedAgent' => 'setDesignatedAgent'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'billables' => 'getBillables',
        'customer' => 'getCustomer',
        'registrant' => 'getRegistrant',
        'contacts' => 'getContacts',
        'ns' => 'getNs',
        'keyData' => 'getKeyData',
        'zone' => 'getZone',
        'authcode' => 'getAuthcode',
        'period' => 'getPeriod',
        'autoRenew' => 'getAutoRenew',
        'privacyProtect' => 'getPrivacyProtect',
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
     * Pass what to set by name - `new IncomingTransferDomainCommand(billables: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     * @param string|null $customer The customer handle
     * @param string|null $registrant The handle of the contact to use as registrant
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts Domain contacts and their role
     * @param string[]|null $ns List of name servers
* When specified with values, the name servers will be changed during the transfer to the specified list
* When specified as empty list, the name servers will be removed during the transfer
* When not specified, the name servers will not be changed during the transfer
     *
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC key data
* When specified with values, the DNSSEC records will be changed during the transfer to the specified list
* When specified as empty list, the DNSSEC records will be removed during the transfer
* When not specified, the DNSSEC records will not be changed during the transfer
     *
     * @param \RealtimeRegister\Model\CommandZone|null $zone DNS template to use for the domain name, transform an existing zone of the specified service into a managed zone or creates a new managed zone if not found. Vanity name servers can be specified on the "ns" field.
     * @param string|null $authcode The current auth code for the domain name
     * @param int|null $period The period to add to the domain during the transfer in months, defaults to the minimum period allowed by the registry
     * @param bool|null $autoRenew If set to False, the domain will not be auto renewed upon expiration, defaults to True
     * @param bool|null $privacyProtect If set to True, privacy protect will be enabled, defaults to the 'Privacy Protect' setting in your account
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. You cannot act as designated agent for the old registrant until the domain is in your account. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
     */
    public function __construct(
        ?array $billables = null,
        ?string $customer = null,
        ?string $registrant = null,
        ?array $contacts = null,
        ?array $ns = null,
        ?array $keyData = null,
        ?\RealtimeRegister\Model\CommandZone $zone = null,
        ?string $authcode = null,
        ?int $period = null,
        ?bool $autoRenew = null,
        ?bool $privacyProtect = null,
        ?\RealtimeRegister\Model\ApprovalType $designatedAgent = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['billables'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['contacts'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['keyData'] ??= null;
        $this->container['zone'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['period'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['privacyProtect'] ??= null;
        $this->container['designatedAgent'] ??= null;
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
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
        if ($zone !== null) {
            $this->setZone($zone);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($period !== null) {
            $this->setPeriod($period);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($privacyProtect !== null) {
            $this->setPrivacyProtect($privacyProtect);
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
            throw new InvalidArgumentException('invalid length for $customer of IncomingTransferDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of IncomingTransferDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The handle of the contact to use as registrant
     *
     * @return string
     * @throws \LogicException when the model holds no registrant, which only a model built
     *         without it can lack
     */
    public function getRegistrant(): string
    {
        
        return $this->container['registrant'] ?? throw new \LogicException(sprintf('this %s holds no registrant, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrant.
     *
     * @param string $registrant The handle of the contact to use as registrant
     *
     * @return $this
     */
    public function setRegistrant(string $registrant): static
    {
        if ($registrant === null) {
            throw new InvalidArgumentException('registrant of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($registrant) > 40)) {
            throw new InvalidArgumentException('invalid length for $registrant of IncomingTransferDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($registrant) < 3)) {
            throw new InvalidArgumentException('invalid length for $registrant of IncomingTransferDomainCommand, must be bigger than or equal to 3.');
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
     * List of name servers
* When specified with values, the name servers will be changed during the transfer to the specified list
* When specified as empty list, the name servers will be removed during the transfer
* When not specified, the name servers will not be changed during the transfer
     *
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
     * @param string[]|null $ns List of name servers
* When specified with values, the name servers will be changed during the transfer to the specified list
* When specified as empty list, the name servers will be removed during the transfer
* When not specified, the name servers will not be changed during the transfer
     *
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
            throw new InvalidArgumentException('invalid value for $ns of IncomingTransferDomainCommand, number of items must be less than or equal to 13.');
        }
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * DNSSEC key data
* When specified with values, the DNSSEC records will be changed during the transfer to the specified list
* When specified as empty list, the DNSSEC records will be removed during the transfer
* When not specified, the DNSSEC records will not be changed during the transfer
     *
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
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC key data
* When specified with values, the DNSSEC records will be changed during the transfer to the specified list
* When specified as empty list, the DNSSEC records will be removed during the transfer
* When not specified, the DNSSEC records will not be changed during the transfer
     *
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
     * DNS template to use for the domain name, transform an existing zone of the specified service into a managed zone or creates a new managed zone if not found. Vanity name servers can be specified on the "ns" field.
     *
     * @return \RealtimeRegister\Model\CommandZone|null
     */
    public function getZone(): ?\RealtimeRegister\Model\CommandZone
    {
        
        return $this->container['zone'];
        
    }

    /**
     * Sets zone; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CommandZone|null $zone DNS template to use for the domain name, transform an existing zone of the specified service into a managed zone or creates a new managed zone if not found. Vanity name servers can be specified on the "ns" field.
     *
     * @return $this
     */
    public function setZone(?\RealtimeRegister\Model\CommandZone $zone): static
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
     * The current auth code for the domain name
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
     * @param string|null $authcode The current auth code for the domain name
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
            throw new InvalidArgumentException('invalid length for $authcode of IncomingTransferDomainCommand, must be smaller than or equal to 64.');
        }

        $this->container['authcode'] = $authcode;

        return $this;
    }

    /**
     * The period to add to the domain during the transfer in months, defaults to the minimum period allowed by the registry
     *
     * @return int|null
     */
    public function getPeriod(): ?int
    {
        
        return $this->container['period'];
        
    }

    /**
     * Sets period; null unsets it, and it is not sent.
     *
     * @param int|null $period The period to add to the domain during the transfer in months, defaults to the minimum period allowed by the registry
     *
     * @return $this
     */
    public function setPeriod(?int $period): static
    {
        if ($period === null) {
            // unset: left out of what is sent
            $this->container['period'] = null;
            return $this;
        }
        if (($period < 0)) {
            throw new InvalidArgumentException('invalid value for $period of IncomingTransferDomainCommand, must be bigger than or equal to 0.');
        }

        $this->container['period'] = $period;

        return $this;
    }

    /**
     * If set to False, the domain will not be auto renewed upon expiration, defaults to True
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
     * @param bool|null $autoRenew If set to False, the domain will not be auto renewed upon expiration, defaults to True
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
     * If set to True, privacy protect will be enabled, defaults to the 'Privacy Protect' setting in your account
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
     * @param bool|null $privacyProtect If set to True, privacy protect will be enabled, defaults to the 'Privacy Protect' setting in your account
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
     * Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. You cannot act as designated agent for the old registrant until the domain is in your account. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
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
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent. If a registry does not allow you to be designated agent or interaction with the registrant is still required this parameter is silently ignored. You cannot act as designated agent for the old registrant until the domain is in your account. To use this field with any other value then "NONE" the requesting user must have the `DESIGNATED_AGENT` permission.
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


