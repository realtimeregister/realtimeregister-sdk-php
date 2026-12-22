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
 * The metadata for the TLD
 */
class TldMetadata implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'TldMetadata';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'addGracePeriod' => 'int',
        'adjustableAuthCode' => 'bool',
        'adminContacts' => '\RealtimeRegister\Model\ContactRestrictions',
        'allowedDnssecAlgorithms' => 'int[]',
        'allowedDnssecRecords' => 'int',
        'autoRenewDomainPeriods' => 'int[]',
        'autoRenewGracePeriod' => 'int',
        'billingContacts' => '\RealtimeRegister\Model\ContactRestrictions',
        'contactProperties' => '\RealtimeRegister\Model\MetadataProperty[]',
        'createDomainPeriods' => 'int[]',
        'creationRequiresPreValidation' => 'bool',
        'verificationRequirements' => '\RealtimeRegister\Model\VerificationRequirement[]',
        'customAuthcodeSupport' => 'bool',
        'domainSyntax' => '\RealtimeRegister\Model\DomainSyntax',
        'expiryDateOffset' => 'int',
        'nameservers' => '\RealtimeRegister\Model\NameserverRestrictions',
        'hosts' => '\RealtimeRegister\Model\HostRestrictionsResponse',
        'pendingDeletePeriod' => 'int',
        'possibleClientDomainStatuses' => '\RealtimeRegister\Model\DomainStatus[]',
        'redemptionPeriod' => 'int',
        'registrant' => '\RealtimeRegister\Model\RegistrantRestrictions',
        'renewDomainPeriods' => 'int[]',
        'renewGracePeriod' => 'int',
        'techContacts' => '\RealtimeRegister\Model\ContactRestrictions',
        'transferDomainPeriods' => 'int[]',
        'transferFOA' => 'bool',
        'transferGracePeriod' => 'int',
        'transferRequiresAuthcode' => 'bool',
        'transferSupportsAuthcode' => 'bool',
        'validationCategory' => 'string',
        'zoneCheck' => 'string',
        'featuresAvailable' => '\RealtimeRegister\Model\TldFeature[]',
        'launchPhases' => '\RealtimeRegister\Model\LaunchPhase[]',
        'registrantChangeApprovalRequired' => 'bool',
        'registrantChangeTransferLock' => 'bool',
        'jurisdiction' => 'string',
        'termsOfService' => 'string',
        'privacyPolicy' => 'string',
        'whoisExposure' => '\RealtimeRegister\Model\WhoisExposure',
        'gdprCategory' => '\RealtimeRegister\Model\GdprCategory',
        'registrationNotice' => 'string',
        'premiumSupport' => '\RealtimeRegister\Model\PremiumSupport',
        'restoreIncludesRenew' => 'bool',
        'renewalOnTransfer' => '\RealtimeRegister\Model\RenewalOnTransfer',
        'allowDesignatedAgent' => '\RealtimeRegister\Model\ApprovalType',
        'sendWdrpNotifications' => 'bool',
        'sendErrpNotifications' => 'bool',
        'transferLockDays' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'addGracePeriod' => 'int32',
        'adjustableAuthCode' => null,
        'adminContacts' => null,
        'allowedDnssecAlgorithms' => 'int32',
        'allowedDnssecRecords' => 'int32',
        'autoRenewDomainPeriods' => 'int32',
        'autoRenewGracePeriod' => 'int32',
        'billingContacts' => null,
        'contactProperties' => null,
        'createDomainPeriods' => 'int32',
        'creationRequiresPreValidation' => null,
        'verificationRequirements' => null,
        'customAuthcodeSupport' => null,
        'domainSyntax' => null,
        'expiryDateOffset' => 'int32',
        'nameservers' => null,
        'hosts' => null,
        'pendingDeletePeriod' => 'int32',
        'possibleClientDomainStatuses' => null,
        'redemptionPeriod' => 'int32',
        'registrant' => null,
        'renewDomainPeriods' => 'int32',
        'renewGracePeriod' => 'int32',
        'techContacts' => null,
        'transferDomainPeriods' => 'int32',
        'transferFOA' => null,
        'transferGracePeriod' => 'int32',
        'transferRequiresAuthcode' => null,
        'transferSupportsAuthcode' => null,
        'validationCategory' => null,
        'zoneCheck' => null,
        'featuresAvailable' => null,
        'launchPhases' => null,
        'registrantChangeApprovalRequired' => null,
        'registrantChangeTransferLock' => null,
        'jurisdiction' => null,
        'termsOfService' => null,
        'privacyPolicy' => null,
        'whoisExposure' => null,
        'gdprCategory' => null,
        'registrationNotice' => null,
        'premiumSupport' => null,
        'restoreIncludesRenew' => null,
        'renewalOnTransfer' => null,
        'allowDesignatedAgent' => null,
        'sendWdrpNotifications' => null,
        'sendErrpNotifications' => null,
        'transferLockDays' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'addGracePeriod' => false,
        'adjustableAuthCode' => false,
        'adminContacts' => false,
        'allowedDnssecAlgorithms' => false,
        'allowedDnssecRecords' => false,
        'autoRenewDomainPeriods' => false,
        'autoRenewGracePeriod' => false,
        'billingContacts' => false,
        'contactProperties' => false,
        'createDomainPeriods' => false,
        'creationRequiresPreValidation' => false,
        'verificationRequirements' => false,
        'customAuthcodeSupport' => false,
        'domainSyntax' => false,
        'expiryDateOffset' => false,
        'nameservers' => false,
        'hosts' => false,
        'pendingDeletePeriod' => false,
        'possibleClientDomainStatuses' => false,
        'redemptionPeriod' => false,
        'registrant' => false,
        'renewDomainPeriods' => false,
        'renewGracePeriod' => false,
        'techContacts' => false,
        'transferDomainPeriods' => false,
        'transferFOA' => false,
        'transferGracePeriod' => false,
        'transferRequiresAuthcode' => false,
        'transferSupportsAuthcode' => false,
        'validationCategory' => false,
        'zoneCheck' => false,
        'featuresAvailable' => false,
        'launchPhases' => false,
        'registrantChangeApprovalRequired' => false,
        'registrantChangeTransferLock' => false,
        'jurisdiction' => false,
        'termsOfService' => false,
        'privacyPolicy' => false,
        'whoisExposure' => false,
        'gdprCategory' => false,
        'registrationNotice' => false,
        'premiumSupport' => false,
        'restoreIncludesRenew' => false,
        'renewalOnTransfer' => false,
        'allowDesignatedAgent' => false,
        'sendWdrpNotifications' => false,
        'sendErrpNotifications' => false,
        'transferLockDays' => false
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
        'adjustableAuthCode',
        'autoRenewDomainPeriods',
        'createDomainPeriods',
        'creationRequiresPreValidation',
        'customAuthcodeSupport',
        'renewDomainPeriods',
        'transferFOA',
        'transferRequiresAuthcode',
        'transferSupportsAuthcode',
        'featuresAvailable',
        'registrantChangeApprovalRequired',
        'registrantChangeTransferLock',
        'whoisExposure',
        'gdprCategory',
        'premiumSupport',
        'restoreIncludesRenew',
        'renewalOnTransfer',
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
        'addGracePeriod' => 'addGracePeriod',
        'adjustableAuthCode' => 'adjustableAuthCode',
        'adminContacts' => 'adminContacts',
        'allowedDnssecAlgorithms' => 'allowedDnssecAlgorithms',
        'allowedDnssecRecords' => 'allowedDnssecRecords',
        'autoRenewDomainPeriods' => 'autoRenewDomainPeriods',
        'autoRenewGracePeriod' => 'autoRenewGracePeriod',
        'billingContacts' => 'billingContacts',
        'contactProperties' => 'contactProperties',
        'createDomainPeriods' => 'createDomainPeriods',
        'creationRequiresPreValidation' => 'creationRequiresPreValidation',
        'verificationRequirements' => 'verificationRequirements',
        'customAuthcodeSupport' => 'customAuthcodeSupport',
        'domainSyntax' => 'domainSyntax',
        'expiryDateOffset' => 'expiryDateOffset',
        'nameservers' => 'nameservers',
        'hosts' => 'hosts',
        'pendingDeletePeriod' => 'pendingDeletePeriod',
        'possibleClientDomainStatuses' => 'possibleClientDomainStatuses',
        'redemptionPeriod' => 'redemptionPeriod',
        'registrant' => 'registrant',
        'renewDomainPeriods' => 'renewDomainPeriods',
        'renewGracePeriod' => 'renewGracePeriod',
        'techContacts' => 'techContacts',
        'transferDomainPeriods' => 'transferDomainPeriods',
        'transferFOA' => 'transferFOA',
        'transferGracePeriod' => 'transferGracePeriod',
        'transferRequiresAuthcode' => 'transferRequiresAuthcode',
        'transferSupportsAuthcode' => 'transferSupportsAuthcode',
        'validationCategory' => 'validationCategory',
        'zoneCheck' => 'zoneCheck',
        'featuresAvailable' => 'featuresAvailable',
        'launchPhases' => 'launchPhases',
        'registrantChangeApprovalRequired' => 'registrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'registrantChangeTransferLock',
        'jurisdiction' => 'jurisdiction',
        'termsOfService' => 'termsOfService',
        'privacyPolicy' => 'privacyPolicy',
        'whoisExposure' => 'whoisExposure',
        'gdprCategory' => 'gdprCategory',
        'registrationNotice' => 'registrationNotice',
        'premiumSupport' => 'premiumSupport',
        'restoreIncludesRenew' => 'restoreIncludesRenew',
        'renewalOnTransfer' => 'renewalOnTransfer',
        'allowDesignatedAgent' => 'allowDesignatedAgent',
        'sendWdrpNotifications' => 'sendWdrpNotifications',
        'sendErrpNotifications' => 'sendErrpNotifications',
        'transferLockDays' => 'transferLockDays'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'addGracePeriod' => 'setAddGracePeriod',
        'adjustableAuthCode' => 'setAdjustableAuthCode',
        'adminContacts' => 'setAdminContacts',
        'allowedDnssecAlgorithms' => 'setAllowedDnssecAlgorithms',
        'allowedDnssecRecords' => 'setAllowedDnssecRecords',
        'autoRenewDomainPeriods' => 'setAutoRenewDomainPeriods',
        'autoRenewGracePeriod' => 'setAutoRenewGracePeriod',
        'billingContacts' => 'setBillingContacts',
        'contactProperties' => 'setContactProperties',
        'createDomainPeriods' => 'setCreateDomainPeriods',
        'creationRequiresPreValidation' => 'setCreationRequiresPreValidation',
        'verificationRequirements' => 'setVerificationRequirements',
        'customAuthcodeSupport' => 'setCustomAuthcodeSupport',
        'domainSyntax' => 'setDomainSyntax',
        'expiryDateOffset' => 'setExpiryDateOffset',
        'nameservers' => 'setNameservers',
        'hosts' => 'setHosts',
        'pendingDeletePeriod' => 'setPendingDeletePeriod',
        'possibleClientDomainStatuses' => 'setPossibleClientDomainStatuses',
        'redemptionPeriod' => 'setRedemptionPeriod',
        'registrant' => 'setRegistrant',
        'renewDomainPeriods' => 'setRenewDomainPeriods',
        'renewGracePeriod' => 'setRenewGracePeriod',
        'techContacts' => 'setTechContacts',
        'transferDomainPeriods' => 'setTransferDomainPeriods',
        'transferFOA' => 'setTransferFOA',
        'transferGracePeriod' => 'setTransferGracePeriod',
        'transferRequiresAuthcode' => 'setTransferRequiresAuthcode',
        'transferSupportsAuthcode' => 'setTransferSupportsAuthcode',
        'validationCategory' => 'setValidationCategory',
        'zoneCheck' => 'setZoneCheck',
        'featuresAvailable' => 'setFeaturesAvailable',
        'launchPhases' => 'setLaunchPhases',
        'registrantChangeApprovalRequired' => 'setRegistrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'setRegistrantChangeTransferLock',
        'jurisdiction' => 'setJurisdiction',
        'termsOfService' => 'setTermsOfService',
        'privacyPolicy' => 'setPrivacyPolicy',
        'whoisExposure' => 'setWhoisExposure',
        'gdprCategory' => 'setGdprCategory',
        'registrationNotice' => 'setRegistrationNotice',
        'premiumSupport' => 'setPremiumSupport',
        'restoreIncludesRenew' => 'setRestoreIncludesRenew',
        'renewalOnTransfer' => 'setRenewalOnTransfer',
        'allowDesignatedAgent' => 'setAllowDesignatedAgent',
        'sendWdrpNotifications' => 'setSendWdrpNotifications',
        'sendErrpNotifications' => 'setSendErrpNotifications',
        'transferLockDays' => 'setTransferLockDays'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'addGracePeriod' => 'getAddGracePeriod',
        'adjustableAuthCode' => 'getAdjustableAuthCode',
        'adminContacts' => 'getAdminContacts',
        'allowedDnssecAlgorithms' => 'getAllowedDnssecAlgorithms',
        'allowedDnssecRecords' => 'getAllowedDnssecRecords',
        'autoRenewDomainPeriods' => 'getAutoRenewDomainPeriods',
        'autoRenewGracePeriod' => 'getAutoRenewGracePeriod',
        'billingContacts' => 'getBillingContacts',
        'contactProperties' => 'getContactProperties',
        'createDomainPeriods' => 'getCreateDomainPeriods',
        'creationRequiresPreValidation' => 'getCreationRequiresPreValidation',
        'verificationRequirements' => 'getVerificationRequirements',
        'customAuthcodeSupport' => 'getCustomAuthcodeSupport',
        'domainSyntax' => 'getDomainSyntax',
        'expiryDateOffset' => 'getExpiryDateOffset',
        'nameservers' => 'getNameservers',
        'hosts' => 'getHosts',
        'pendingDeletePeriod' => 'getPendingDeletePeriod',
        'possibleClientDomainStatuses' => 'getPossibleClientDomainStatuses',
        'redemptionPeriod' => 'getRedemptionPeriod',
        'registrant' => 'getRegistrant',
        'renewDomainPeriods' => 'getRenewDomainPeriods',
        'renewGracePeriod' => 'getRenewGracePeriod',
        'techContacts' => 'getTechContacts',
        'transferDomainPeriods' => 'getTransferDomainPeriods',
        'transferFOA' => 'getTransferFOA',
        'transferGracePeriod' => 'getTransferGracePeriod',
        'transferRequiresAuthcode' => 'getTransferRequiresAuthcode',
        'transferSupportsAuthcode' => 'getTransferSupportsAuthcode',
        'validationCategory' => 'getValidationCategory',
        'zoneCheck' => 'getZoneCheck',
        'featuresAvailable' => 'getFeaturesAvailable',
        'launchPhases' => 'getLaunchPhases',
        'registrantChangeApprovalRequired' => 'getRegistrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'getRegistrantChangeTransferLock',
        'jurisdiction' => 'getJurisdiction',
        'termsOfService' => 'getTermsOfService',
        'privacyPolicy' => 'getPrivacyPolicy',
        'whoisExposure' => 'getWhoisExposure',
        'gdprCategory' => 'getGdprCategory',
        'registrationNotice' => 'getRegistrationNotice',
        'premiumSupport' => 'getPremiumSupport',
        'restoreIncludesRenew' => 'getRestoreIncludesRenew',
        'renewalOnTransfer' => 'getRenewalOnTransfer',
        'allowDesignatedAgent' => 'getAllowDesignatedAgent',
        'sendWdrpNotifications' => 'getSendWdrpNotifications',
        'sendErrpNotifications' => 'getSendErrpNotifications',
        'transferLockDays' => 'getTransferLockDays'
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
     * Pass what to set by name - `new TldMetadata(addGracePeriod: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $addGracePeriod The period in days in which a domain may be deleted and a conditional refund can be claimed
     * @param bool|null $adjustableAuthCode Whether or not the auth code can be auto regenerated
     * @param \RealtimeRegister\Model\ContactRestrictions|null $adminContacts Restrictions on the admin contact
     * @param int[]|null $allowedDnssecAlgorithms The supported DNSSEC algorithms
     * @param int|null $allowedDnssecRecords Maximum number of allowed DNSSEC record types
     * @param int[]|null $autoRenewDomainPeriods List of supported periods for automatic domain renewal, in months
     * @param int|null $autoRenewGracePeriod The period in days in which an auto renewed domain may be deleted and a conditional refund can be claimed
     * @param \RealtimeRegister\Model\ContactRestrictions|null $billingContacts Restrictions on the billing contact
     * @param \RealtimeRegister\Model\MetadataProperty[]|null $contactProperties Registry specific contact properties
     * @param int[]|null $createDomainPeriods List of supported periods with domain creation, in months
     * @param bool|null $creationRequiresPreValidation Whether or not the domain creation is dependent on the registrant being validated
     * @param \RealtimeRegister\Model\VerificationRequirement[]|null $verificationRequirements The verification requirements for the registrant
     * @param bool|null $customAuthcodeSupport Whether or not the auth code can be customized
     * @param \RealtimeRegister\Model\DomainSyntax|null $domainSyntax Syntax restrictions on the domain name
     * @param int|null $expiryDateOffset The offset for the expiry date when the automatic domain renewal is started, in seconds
     * @param \RealtimeRegister\Model\NameserverRestrictions|null $nameservers Restrictions on the name servers of the domain
     * @param \RealtimeRegister\Model\HostRestrictionsResponse|null $hosts Restrictions on the addresses of a host
     * @param int|null $pendingDeletePeriod Domain deletion confirmation awaited by the registry, in days
     * @param \RealtimeRegister\Model\DomainStatus[]|null $possibleClientDomainStatuses Supported client domain statuses
     * @param int|null $redemptionPeriod The period in days in which a deleted domain can be restored
     * @param \RealtimeRegister\Model\RegistrantRestrictions|null $registrant Restrictions on the registrant contact
     * @param int[]|null $renewDomainPeriods List of supported periods with domain renewal, in months
     * @param int|null $renewGracePeriod The period in days in which a renewed domain may be deleted and a conditional refund can be claimed
     * @param \RealtimeRegister\Model\ContactRestrictions|null $techContacts Restrictions on the tech contact
     * @param int[]|null $transferDomainPeriods List of supported periods with domain transfer, in months
     * @param bool|null $transferFOA Whether or not the transfer process requires accepting of FOA
     * @param int|null $transferGracePeriod The period in days in which a transferred domain may be deleted and a conditional refund can be claimed
     * @param bool|null $transferRequiresAuthcode Whether or not the transfer process requires an auth code
     * @param bool|null $transferSupportsAuthcode Whether or not the transfer process supports an auth code
     * @param string|null $validationCategory If validation is required, the name of the required validation category
     * @param string|null $zoneCheck Set if a zone check is performed by the registry, contains the url to the check form at the registry
     * @param \RealtimeRegister\Model\TldFeature[]|null $featuresAvailable The features available for the TLD
     * @param \RealtimeRegister\Model\LaunchPhase[]|null $launchPhases The launch phases available for the TLD
     * @param bool|null $registrantChangeApprovalRequired Material changes to registrant data require IRTP-C approval
     * @param bool|null $registrantChangeTransferLock The domain will be locked for transfer after registrant change
     * @param string|null $jurisdiction Applicable jurisdiction for registrations
     * @param string|null $termsOfService Link to registry terms of service applicable to registrations
     * @param string|null $privacyPolicy Link to registry privacy policy applicable to registrations
     * @param \RealtimeRegister\Model\WhoisExposure|null $whoisExposure Indication of the data publicly exposed over whois, port 43 and web
     * @param \RealtimeRegister\Model\GdprCategory|null $gdprCategory Categorization specific to GDPR compliance
     * @param string|null $registrationNotice Notice that must be shown to the registrant during registration
     * @param \RealtimeRegister\Model\PremiumSupport|null $premiumSupport Type of premium support the TLD offers
     * @param bool|null $restoreIncludesRenew Indicates if the restore fee of a domain includes the renewal fee, or this is charged separately when necessary
     * @param \RealtimeRegister\Model\RenewalOnTransfer|null $renewalOnTransfer Indicates if a renewal is charged when a transfer is initiated
     * @param \RealtimeRegister\Model\ApprovalType|null $allowDesignatedAgent When registrant change requires approval, indicates the allowed designated agent type. When the type is "BOTH", you can also use only "OLD" or "NEW"
     * @param bool|null $sendWdrpNotifications Indicates whether RTR sends WDRP notification emails for this TLD
     * @param bool|null $sendErrpNotifications Indicates whether RTR sends ERRP notification emails for this TLD
     * @param int|null $transferLockDays How long a domain is locked after a transfer, in days
     */
    public function __construct(
        ?int $addGracePeriod = null,
        ?bool $adjustableAuthCode = null,
        ?\RealtimeRegister\Model\ContactRestrictions $adminContacts = null,
        ?array $allowedDnssecAlgorithms = null,
        ?int $allowedDnssecRecords = null,
        ?array $autoRenewDomainPeriods = null,
        ?int $autoRenewGracePeriod = null,
        ?\RealtimeRegister\Model\ContactRestrictions $billingContacts = null,
        ?array $contactProperties = null,
        ?array $createDomainPeriods = null,
        ?bool $creationRequiresPreValidation = null,
        ?array $verificationRequirements = null,
        ?bool $customAuthcodeSupport = null,
        ?\RealtimeRegister\Model\DomainSyntax $domainSyntax = null,
        ?int $expiryDateOffset = null,
        ?\RealtimeRegister\Model\NameserverRestrictions $nameservers = null,
        ?\RealtimeRegister\Model\HostRestrictionsResponse $hosts = null,
        ?int $pendingDeletePeriod = null,
        ?array $possibleClientDomainStatuses = null,
        ?int $redemptionPeriod = null,
        ?\RealtimeRegister\Model\RegistrantRestrictions $registrant = null,
        ?array $renewDomainPeriods = null,
        ?int $renewGracePeriod = null,
        ?\RealtimeRegister\Model\ContactRestrictions $techContacts = null,
        ?array $transferDomainPeriods = null,
        ?bool $transferFOA = null,
        ?int $transferGracePeriod = null,
        ?bool $transferRequiresAuthcode = null,
        ?bool $transferSupportsAuthcode = null,
        ?string $validationCategory = null,
        ?string $zoneCheck = null,
        ?array $featuresAvailable = null,
        ?array $launchPhases = null,
        ?bool $registrantChangeApprovalRequired = null,
        ?bool $registrantChangeTransferLock = null,
        ?string $jurisdiction = null,
        ?string $termsOfService = null,
        ?string $privacyPolicy = null,
        ?\RealtimeRegister\Model\WhoisExposure $whoisExposure = null,
        ?\RealtimeRegister\Model\GdprCategory $gdprCategory = null,
        ?string $registrationNotice = null,
        ?\RealtimeRegister\Model\PremiumSupport $premiumSupport = null,
        ?bool $restoreIncludesRenew = null,
        ?\RealtimeRegister\Model\RenewalOnTransfer $renewalOnTransfer = null,
        ?\RealtimeRegister\Model\ApprovalType $allowDesignatedAgent = null,
        ?bool $sendWdrpNotifications = null,
        ?bool $sendErrpNotifications = null,
        ?int $transferLockDays = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['addGracePeriod'] ??= null;
        $this->container['adjustableAuthCode'] ??= null;
        $this->container['adminContacts'] ??= null;
        $this->container['allowedDnssecAlgorithms'] ??= null;
        $this->container['allowedDnssecRecords'] ??= null;
        $this->container['autoRenewDomainPeriods'] ??= null;
        $this->container['autoRenewGracePeriod'] ??= null;
        $this->container['billingContacts'] ??= null;
        $this->container['contactProperties'] ??= null;
        $this->container['createDomainPeriods'] ??= null;
        $this->container['creationRequiresPreValidation'] ??= null;
        $this->container['verificationRequirements'] ??= null;
        $this->container['customAuthcodeSupport'] ??= null;
        $this->container['domainSyntax'] ??= null;
        $this->container['expiryDateOffset'] ??= null;
        $this->container['nameservers'] ??= null;
        $this->container['hosts'] ??= null;
        $this->container['pendingDeletePeriod'] ??= null;
        $this->container['possibleClientDomainStatuses'] ??= null;
        $this->container['redemptionPeriod'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['renewDomainPeriods'] ??= null;
        $this->container['renewGracePeriod'] ??= null;
        $this->container['techContacts'] ??= null;
        $this->container['transferDomainPeriods'] ??= null;
        $this->container['transferFOA'] ??= null;
        $this->container['transferGracePeriod'] ??= null;
        $this->container['transferRequiresAuthcode'] ??= null;
        $this->container['transferSupportsAuthcode'] ??= null;
        $this->container['validationCategory'] ??= null;
        $this->container['zoneCheck'] ??= null;
        $this->container['featuresAvailable'] ??= null;
        $this->container['launchPhases'] ??= null;
        $this->container['registrantChangeApprovalRequired'] ??= null;
        $this->container['registrantChangeTransferLock'] ??= null;
        $this->container['jurisdiction'] ??= null;
        $this->container['termsOfService'] ??= null;
        $this->container['privacyPolicy'] ??= null;
        $this->container['whoisExposure'] ??= null;
        $this->container['gdprCategory'] ??= null;
        $this->container['registrationNotice'] ??= null;
        $this->container['premiumSupport'] ??= null;
        $this->container['restoreIncludesRenew'] ??= null;
        $this->container['renewalOnTransfer'] ??= null;
        $this->container['allowDesignatedAgent'] ??= null;
        $this->container['sendWdrpNotifications'] ??= null;
        $this->container['sendErrpNotifications'] ??= null;
        $this->container['transferLockDays'] ??= null;
        if ($addGracePeriod !== null) {
            $this->setAddGracePeriod($addGracePeriod);
        }
        if ($adjustableAuthCode !== null) {
            $this->setAdjustableAuthCode($adjustableAuthCode);
        }
        if ($adminContacts !== null) {
            $this->setAdminContacts($adminContacts);
        }
        if ($allowedDnssecAlgorithms !== null) {
            $this->setAllowedDnssecAlgorithms($allowedDnssecAlgorithms);
        }
        if ($allowedDnssecRecords !== null) {
            $this->setAllowedDnssecRecords($allowedDnssecRecords);
        }
        if ($autoRenewDomainPeriods !== null) {
            $this->setAutoRenewDomainPeriods($autoRenewDomainPeriods);
        }
        if ($autoRenewGracePeriod !== null) {
            $this->setAutoRenewGracePeriod($autoRenewGracePeriod);
        }
        if ($billingContacts !== null) {
            $this->setBillingContacts($billingContacts);
        }
        if ($contactProperties !== null) {
            $this->setContactProperties($contactProperties);
        }
        if ($createDomainPeriods !== null) {
            $this->setCreateDomainPeriods($createDomainPeriods);
        }
        if ($creationRequiresPreValidation !== null) {
            $this->setCreationRequiresPreValidation($creationRequiresPreValidation);
        }
        if ($verificationRequirements !== null) {
            $this->setVerificationRequirements($verificationRequirements);
        }
        if ($customAuthcodeSupport !== null) {
            $this->setCustomAuthcodeSupport($customAuthcodeSupport);
        }
        if ($domainSyntax !== null) {
            $this->setDomainSyntax($domainSyntax);
        }
        if ($expiryDateOffset !== null) {
            $this->setExpiryDateOffset($expiryDateOffset);
        }
        if ($nameservers !== null) {
            $this->setNameservers($nameservers);
        }
        if ($hosts !== null) {
            $this->setHosts($hosts);
        }
        if ($pendingDeletePeriod !== null) {
            $this->setPendingDeletePeriod($pendingDeletePeriod);
        }
        if ($possibleClientDomainStatuses !== null) {
            $this->setPossibleClientDomainStatuses($possibleClientDomainStatuses);
        }
        if ($redemptionPeriod !== null) {
            $this->setRedemptionPeriod($redemptionPeriod);
        }
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($renewDomainPeriods !== null) {
            $this->setRenewDomainPeriods($renewDomainPeriods);
        }
        if ($renewGracePeriod !== null) {
            $this->setRenewGracePeriod($renewGracePeriod);
        }
        if ($techContacts !== null) {
            $this->setTechContacts($techContacts);
        }
        if ($transferDomainPeriods !== null) {
            $this->setTransferDomainPeriods($transferDomainPeriods);
        }
        if ($transferFOA !== null) {
            $this->setTransferFOA($transferFOA);
        }
        if ($transferGracePeriod !== null) {
            $this->setTransferGracePeriod($transferGracePeriod);
        }
        if ($transferRequiresAuthcode !== null) {
            $this->setTransferRequiresAuthcode($transferRequiresAuthcode);
        }
        if ($transferSupportsAuthcode !== null) {
            $this->setTransferSupportsAuthcode($transferSupportsAuthcode);
        }
        if ($validationCategory !== null) {
            $this->setValidationCategory($validationCategory);
        }
        if ($zoneCheck !== null) {
            $this->setZoneCheck($zoneCheck);
        }
        if ($featuresAvailable !== null) {
            $this->setFeaturesAvailable($featuresAvailable);
        }
        if ($launchPhases !== null) {
            $this->setLaunchPhases($launchPhases);
        }
        if ($registrantChangeApprovalRequired !== null) {
            $this->setRegistrantChangeApprovalRequired($registrantChangeApprovalRequired);
        }
        if ($registrantChangeTransferLock !== null) {
            $this->setRegistrantChangeTransferLock($registrantChangeTransferLock);
        }
        if ($jurisdiction !== null) {
            $this->setJurisdiction($jurisdiction);
        }
        if ($termsOfService !== null) {
            $this->setTermsOfService($termsOfService);
        }
        if ($privacyPolicy !== null) {
            $this->setPrivacyPolicy($privacyPolicy);
        }
        if ($whoisExposure !== null) {
            $this->setWhoisExposure($whoisExposure);
        }
        if ($gdprCategory !== null) {
            $this->setGdprCategory($gdprCategory);
        }
        if ($registrationNotice !== null) {
            $this->setRegistrationNotice($registrationNotice);
        }
        if ($premiumSupport !== null) {
            $this->setPremiumSupport($premiumSupport);
        }
        if ($restoreIncludesRenew !== null) {
            $this->setRestoreIncludesRenew($restoreIncludesRenew);
        }
        if ($renewalOnTransfer !== null) {
            $this->setRenewalOnTransfer($renewalOnTransfer);
        }
        if ($allowDesignatedAgent !== null) {
            $this->setAllowDesignatedAgent($allowDesignatedAgent);
        }
        if ($sendWdrpNotifications !== null) {
            $this->setSendWdrpNotifications($sendWdrpNotifications);
        }
        if ($sendErrpNotifications !== null) {
            $this->setSendErrpNotifications($sendErrpNotifications);
        }
        if ($transferLockDays !== null) {
            $this->setTransferLockDays($transferLockDays);
        }
    }


    /**
     * The period in days in which a domain may be deleted and a conditional refund can be claimed
     *
     * @return int|null
     */
    public function getAddGracePeriod(): ?int
    {
        
        return $this->container['addGracePeriod'];
        
    }

    /**
     * Sets addGracePeriod; null unsets it, and it is not sent.
     *
     * @param int|null $addGracePeriod The period in days in which a domain may be deleted and a conditional refund can be claimed
     *
     * @return $this
     */
    public function setAddGracePeriod(?int $addGracePeriod): static
    {
        if ($addGracePeriod === null) {
            // unset: left out of what is sent
            $this->container['addGracePeriod'] = null;
            return $this;
        }
        $this->container['addGracePeriod'] = $addGracePeriod;

        return $this;
    }

    /**
     * Whether or not the auth code can be auto regenerated
     *
     * @return bool
     * @throws \LogicException when the model holds no adjustableAuthCode, which only a model built
     *         without it can lack
     */
    public function getAdjustableAuthCode(): bool
    {
        
        return $this->container['adjustableAuthCode'] ?? throw new \LogicException(sprintf('this %s holds no adjustableAuthCode, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets adjustableAuthCode.
     *
     * @param bool $adjustableAuthCode Whether or not the auth code can be auto regenerated
     *
     * @return $this
     */
    public function setAdjustableAuthCode(bool $adjustableAuthCode): static
    {
        if ($adjustableAuthCode === null) {
            throw new InvalidArgumentException('adjustableAuthCode of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['adjustableAuthCode'] = $adjustableAuthCode;

        return $this;
    }

    /**
     * Restrictions on the admin contact
     *
     * @return \RealtimeRegister\Model\ContactRestrictions|null
     */
    public function getAdminContacts(): ?\RealtimeRegister\Model\ContactRestrictions
    {
        
        return $this->container['adminContacts'];
        
    }

    /**
     * Sets adminContacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactRestrictions|null $adminContacts Restrictions on the admin contact
     *
     * @return $this
     */
    public function setAdminContacts(?\RealtimeRegister\Model\ContactRestrictions $adminContacts): static
    {
        if ($adminContacts === null) {
            // unset: left out of what is sent
            $this->container['adminContacts'] = null;
            return $this;
        }
        $this->container['adminContacts'] = $adminContacts;

        return $this;
    }

    /**
     * The supported DNSSEC algorithms
     *
     * @return int[]|null
     */
    public function getAllowedDnssecAlgorithms(): ?array
    {
        
        return $this->container['allowedDnssecAlgorithms'];
        
    }

    /**
     * Sets allowedDnssecAlgorithms; null unsets it, and it is not sent.
     *
     * @param int[]|null $allowedDnssecAlgorithms The supported DNSSEC algorithms
     *
     * @return $this
     */
    public function setAllowedDnssecAlgorithms(?array $allowedDnssecAlgorithms): static
    {
        if ($allowedDnssecAlgorithms === null) {
            // unset: left out of what is sent
            $this->container['allowedDnssecAlgorithms'] = null;
            return $this;
        }
        $this->container['allowedDnssecAlgorithms'] = $allowedDnssecAlgorithms;

        return $this;
    }

    /**
     * Maximum number of allowed DNSSEC record types
     *
     * @return int|null
     */
    public function getAllowedDnssecRecords(): ?int
    {
        
        return $this->container['allowedDnssecRecords'];
        
    }

    /**
     * Sets allowedDnssecRecords; null unsets it, and it is not sent.
     *
     * @param int|null $allowedDnssecRecords Maximum number of allowed DNSSEC record types
     *
     * @return $this
     */
    public function setAllowedDnssecRecords(?int $allowedDnssecRecords): static
    {
        if ($allowedDnssecRecords === null) {
            // unset: left out of what is sent
            $this->container['allowedDnssecRecords'] = null;
            return $this;
        }
        $this->container['allowedDnssecRecords'] = $allowedDnssecRecords;

        return $this;
    }

    /**
     * List of supported periods for automatic domain renewal, in months
     *
     * @return int[]
     * @throws \LogicException when the model holds no autoRenewDomainPeriods, which only a model built
     *         without it can lack
     */
    public function getAutoRenewDomainPeriods(): array
    {
        
        return $this->container['autoRenewDomainPeriods'] ?? throw new \LogicException(sprintf('this %s holds no autoRenewDomainPeriods, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets autoRenewDomainPeriods.
     *
     * @param int[] $autoRenewDomainPeriods List of supported periods for automatic domain renewal, in months
     *
     * @return $this
     */
    public function setAutoRenewDomainPeriods(array $autoRenewDomainPeriods): static
    {
        if ($autoRenewDomainPeriods === null) {
            throw new InvalidArgumentException('autoRenewDomainPeriods of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['autoRenewDomainPeriods'] = $autoRenewDomainPeriods;

        return $this;
    }

    /**
     * The period in days in which an auto renewed domain may be deleted and a conditional refund can be claimed
     *
     * @return int|null
     */
    public function getAutoRenewGracePeriod(): ?int
    {
        
        return $this->container['autoRenewGracePeriod'];
        
    }

    /**
     * Sets autoRenewGracePeriod; null unsets it, and it is not sent.
     *
     * @param int|null $autoRenewGracePeriod The period in days in which an auto renewed domain may be deleted and a conditional refund can be claimed
     *
     * @return $this
     */
    public function setAutoRenewGracePeriod(?int $autoRenewGracePeriod): static
    {
        if ($autoRenewGracePeriod === null) {
            // unset: left out of what is sent
            $this->container['autoRenewGracePeriod'] = null;
            return $this;
        }
        $this->container['autoRenewGracePeriod'] = $autoRenewGracePeriod;

        return $this;
    }

    /**
     * Restrictions on the billing contact
     *
     * @return \RealtimeRegister\Model\ContactRestrictions|null
     */
    public function getBillingContacts(): ?\RealtimeRegister\Model\ContactRestrictions
    {
        
        return $this->container['billingContacts'];
        
    }

    /**
     * Sets billingContacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactRestrictions|null $billingContacts Restrictions on the billing contact
     *
     * @return $this
     */
    public function setBillingContacts(?\RealtimeRegister\Model\ContactRestrictions $billingContacts): static
    {
        if ($billingContacts === null) {
            // unset: left out of what is sent
            $this->container['billingContacts'] = null;
            return $this;
        }
        $this->container['billingContacts'] = $billingContacts;

        return $this;
    }

    /**
     * Registry specific contact properties
     *
     * @return \RealtimeRegister\Model\MetadataProperty[]|null
     */
    public function getContactProperties(): ?array
    {
        
        return $this->container['contactProperties'];
        
    }

    /**
     * Sets contactProperties; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\MetadataProperty[]|null $contactProperties Registry specific contact properties
     *
     * @return $this
     */
    public function setContactProperties(?array $contactProperties): static
    {
        if ($contactProperties === null) {
            // unset: left out of what is sent
            $this->container['contactProperties'] = null;
            return $this;
        }
        $this->container['contactProperties'] = $contactProperties;

        return $this;
    }

    /**
     * List of supported periods with domain creation, in months
     *
     * @return int[]
     * @throws \LogicException when the model holds no createDomainPeriods, which only a model built
     *         without it can lack
     */
    public function getCreateDomainPeriods(): array
    {
        
        return $this->container['createDomainPeriods'] ?? throw new \LogicException(sprintf('this %s holds no createDomainPeriods, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets createDomainPeriods.
     *
     * @param int[] $createDomainPeriods List of supported periods with domain creation, in months
     *
     * @return $this
     */
    public function setCreateDomainPeriods(array $createDomainPeriods): static
    {
        if ($createDomainPeriods === null) {
            throw new InvalidArgumentException('createDomainPeriods of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['createDomainPeriods'] = $createDomainPeriods;

        return $this;
    }

    /**
     * Whether or not the domain creation is dependent on the registrant being validated
     *
     * @return bool
     * @throws \LogicException when the model holds no creationRequiresPreValidation, which only a model built
     *         without it can lack
     */
    public function getCreationRequiresPreValidation(): bool
    {
        
        return $this->container['creationRequiresPreValidation'] ?? throw new \LogicException(sprintf('this %s holds no creationRequiresPreValidation, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets creationRequiresPreValidation.
     *
     * @param bool $creationRequiresPreValidation Whether or not the domain creation is dependent on the registrant being validated
     *
     * @return $this
     */
    public function setCreationRequiresPreValidation(bool $creationRequiresPreValidation): static
    {
        if ($creationRequiresPreValidation === null) {
            throw new InvalidArgumentException('creationRequiresPreValidation of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['creationRequiresPreValidation'] = $creationRequiresPreValidation;

        return $this;
    }

    /**
     * The verification requirements for the registrant
     *
     * @return \RealtimeRegister\Model\VerificationRequirement[]|null
     */
    public function getVerificationRequirements(): ?array
    {
        
        return $this->container['verificationRequirements'];
        
    }

    /**
     * Sets verificationRequirements; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\VerificationRequirement[]|null $verificationRequirements The verification requirements for the registrant
     *
     * @return $this
     */
    public function setVerificationRequirements(?array $verificationRequirements): static
    {
        if ($verificationRequirements === null) {
            // unset: left out of what is sent
            $this->container['verificationRequirements'] = null;
            return $this;
        }
        $this->container['verificationRequirements'] = $verificationRequirements;

        return $this;
    }

    /**
     * Whether or not the auth code can be customized
     *
     * @return bool
     * @throws \LogicException when the model holds no customAuthcodeSupport, which only a model built
     *         without it can lack
     */
    public function getCustomAuthcodeSupport(): bool
    {
        
        return $this->container['customAuthcodeSupport'] ?? throw new \LogicException(sprintf('this %s holds no customAuthcodeSupport, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customAuthcodeSupport.
     *
     * @param bool $customAuthcodeSupport Whether or not the auth code can be customized
     *
     * @return $this
     */
    public function setCustomAuthcodeSupport(bool $customAuthcodeSupport): static
    {
        if ($customAuthcodeSupport === null) {
            throw new InvalidArgumentException('customAuthcodeSupport of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['customAuthcodeSupport'] = $customAuthcodeSupport;

        return $this;
    }

    /**
     * Syntax restrictions on the domain name
     *
     * @return \RealtimeRegister\Model\DomainSyntax|null
     */
    public function getDomainSyntax(): ?\RealtimeRegister\Model\DomainSyntax
    {
        
        return $this->container['domainSyntax'];
        
    }

    /**
     * Sets domainSyntax; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainSyntax|null $domainSyntax Syntax restrictions on the domain name
     *
     * @return $this
     */
    public function setDomainSyntax(?\RealtimeRegister\Model\DomainSyntax $domainSyntax): static
    {
        if ($domainSyntax === null) {
            // unset: left out of what is sent
            $this->container['domainSyntax'] = null;
            return $this;
        }
        $this->container['domainSyntax'] = $domainSyntax;

        return $this;
    }

    /**
     * The offset for the expiry date when the automatic domain renewal is started, in seconds
     *
     * @return int|null
     */
    public function getExpiryDateOffset(): ?int
    {
        
        return $this->container['expiryDateOffset'];
        
    }

    /**
     * Sets expiryDateOffset; null unsets it, and it is not sent.
     *
     * @param int|null $expiryDateOffset The offset for the expiry date when the automatic domain renewal is started, in seconds
     *
     * @return $this
     */
    public function setExpiryDateOffset(?int $expiryDateOffset): static
    {
        if ($expiryDateOffset === null) {
            // unset: left out of what is sent
            $this->container['expiryDateOffset'] = null;
            return $this;
        }
        $this->container['expiryDateOffset'] = $expiryDateOffset;

        return $this;
    }

    /**
     * Restrictions on the name servers of the domain
     *
     * @return \RealtimeRegister\Model\NameserverRestrictions|null
     */
    public function getNameservers(): ?\RealtimeRegister\Model\NameserverRestrictions
    {
        
        return $this->container['nameservers'];
        
    }

    /**
     * Sets nameservers; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\NameserverRestrictions|null $nameservers Restrictions on the name servers of the domain
     *
     * @return $this
     */
    public function setNameservers(?\RealtimeRegister\Model\NameserverRestrictions $nameservers): static
    {
        if ($nameservers === null) {
            // unset: left out of what is sent
            $this->container['nameservers'] = null;
            return $this;
        }
        $this->container['nameservers'] = $nameservers;

        return $this;
    }

    /**
     * Restrictions on the addresses of a host
     *
     * @return \RealtimeRegister\Model\HostRestrictionsResponse|null
     */
    public function getHosts(): ?\RealtimeRegister\Model\HostRestrictionsResponse
    {
        
        return $this->container['hosts'];
        
    }

    /**
     * Sets hosts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostRestrictionsResponse|null $hosts Restrictions on the addresses of a host
     *
     * @return $this
     */
    public function setHosts(?\RealtimeRegister\Model\HostRestrictionsResponse $hosts): static
    {
        if ($hosts === null) {
            // unset: left out of what is sent
            $this->container['hosts'] = null;
            return $this;
        }
        $this->container['hosts'] = $hosts;

        return $this;
    }

    /**
     * Domain deletion confirmation awaited by the registry, in days
     *
     * @return int|null
     */
    public function getPendingDeletePeriod(): ?int
    {
        
        return $this->container['pendingDeletePeriod'];
        
    }

    /**
     * Sets pendingDeletePeriod; null unsets it, and it is not sent.
     *
     * @param int|null $pendingDeletePeriod Domain deletion confirmation awaited by the registry, in days
     *
     * @return $this
     */
    public function setPendingDeletePeriod(?int $pendingDeletePeriod): static
    {
        if ($pendingDeletePeriod === null) {
            // unset: left out of what is sent
            $this->container['pendingDeletePeriod'] = null;
            return $this;
        }
        $this->container['pendingDeletePeriod'] = $pendingDeletePeriod;

        return $this;
    }

    /**
     * Supported client domain statuses
     *
     * @return \RealtimeRegister\Model\DomainStatus[]|null
     */
    public function getPossibleClientDomainStatuses(): ?array
    {
        
        return $this->container['possibleClientDomainStatuses'];
        
    }

    /**
     * Sets possibleClientDomainStatuses; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainStatus[]|null $possibleClientDomainStatuses Supported client domain statuses
     *
     * @return $this
     */
    public function setPossibleClientDomainStatuses(?array $possibleClientDomainStatuses): static
    {
        if ($possibleClientDomainStatuses === null) {
            // unset: left out of what is sent
            $this->container['possibleClientDomainStatuses'] = null;
            return $this;
        }

        $this->container['possibleClientDomainStatuses'] = $possibleClientDomainStatuses;

        return $this;
    }

    /**
     * The period in days in which a deleted domain can be restored
     *
     * @return int|null
     */
    public function getRedemptionPeriod(): ?int
    {
        
        return $this->container['redemptionPeriod'];
        
    }

    /**
     * Sets redemptionPeriod; null unsets it, and it is not sent.
     *
     * @param int|null $redemptionPeriod The period in days in which a deleted domain can be restored
     *
     * @return $this
     */
    public function setRedemptionPeriod(?int $redemptionPeriod): static
    {
        if ($redemptionPeriod === null) {
            // unset: left out of what is sent
            $this->container['redemptionPeriod'] = null;
            return $this;
        }
        $this->container['redemptionPeriod'] = $redemptionPeriod;

        return $this;
    }

    /**
     * Restrictions on the registrant contact
     *
     * @return \RealtimeRegister\Model\RegistrantRestrictions|null
     */
    public function getRegistrant(): ?\RealtimeRegister\Model\RegistrantRestrictions
    {
        
        return $this->container['registrant'];
        
    }

    /**
     * Sets registrant; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\RegistrantRestrictions|null $registrant Restrictions on the registrant contact
     *
     * @return $this
     */
    public function setRegistrant(?\RealtimeRegister\Model\RegistrantRestrictions $registrant): static
    {
        if ($registrant === null) {
            // unset: left out of what is sent
            $this->container['registrant'] = null;
            return $this;
        }
        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * List of supported periods with domain renewal, in months
     *
     * @return int[]
     * @throws \LogicException when the model holds no renewDomainPeriods, which only a model built
     *         without it can lack
     */
    public function getRenewDomainPeriods(): array
    {
        
        return $this->container['renewDomainPeriods'] ?? throw new \LogicException(sprintf('this %s holds no renewDomainPeriods, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets renewDomainPeriods.
     *
     * @param int[] $renewDomainPeriods List of supported periods with domain renewal, in months
     *
     * @return $this
     */
    public function setRenewDomainPeriods(array $renewDomainPeriods): static
    {
        if ($renewDomainPeriods === null) {
            throw new InvalidArgumentException('renewDomainPeriods of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['renewDomainPeriods'] = $renewDomainPeriods;

        return $this;
    }

    /**
     * The period in days in which a renewed domain may be deleted and a conditional refund can be claimed
     *
     * @return int|null
     */
    public function getRenewGracePeriod(): ?int
    {
        
        return $this->container['renewGracePeriod'];
        
    }

    /**
     * Sets renewGracePeriod; null unsets it, and it is not sent.
     *
     * @param int|null $renewGracePeriod The period in days in which a renewed domain may be deleted and a conditional refund can be claimed
     *
     * @return $this
     */
    public function setRenewGracePeriod(?int $renewGracePeriod): static
    {
        if ($renewGracePeriod === null) {
            // unset: left out of what is sent
            $this->container['renewGracePeriod'] = null;
            return $this;
        }
        $this->container['renewGracePeriod'] = $renewGracePeriod;

        return $this;
    }

    /**
     * Restrictions on the tech contact
     *
     * @return \RealtimeRegister\Model\ContactRestrictions|null
     */
    public function getTechContacts(): ?\RealtimeRegister\Model\ContactRestrictions
    {
        
        return $this->container['techContacts'];
        
    }

    /**
     * Sets techContacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactRestrictions|null $techContacts Restrictions on the tech contact
     *
     * @return $this
     */
    public function setTechContacts(?\RealtimeRegister\Model\ContactRestrictions $techContacts): static
    {
        if ($techContacts === null) {
            // unset: left out of what is sent
            $this->container['techContacts'] = null;
            return $this;
        }
        $this->container['techContacts'] = $techContacts;

        return $this;
    }

    /**
     * List of supported periods with domain transfer, in months
     *
     * @return int[]|null
     */
    public function getTransferDomainPeriods(): ?array
    {
        
        return $this->container['transferDomainPeriods'];
        
    }

    /**
     * Sets transferDomainPeriods; null unsets it, and it is not sent.
     *
     * @param int[]|null $transferDomainPeriods List of supported periods with domain transfer, in months
     *
     * @return $this
     */
    public function setTransferDomainPeriods(?array $transferDomainPeriods): static
    {
        if ($transferDomainPeriods === null) {
            // unset: left out of what is sent
            $this->container['transferDomainPeriods'] = null;
            return $this;
        }
        $this->container['transferDomainPeriods'] = $transferDomainPeriods;

        return $this;
    }

    /**
     * Whether or not the transfer process requires accepting of FOA
     *
     * @return bool
     * @throws \LogicException when the model holds no transferFOA, which only a model built
     *         without it can lack
     */
    public function getTransferFOA(): bool
    {
        
        return $this->container['transferFOA'] ?? throw new \LogicException(sprintf('this %s holds no transferFOA, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets transferFOA.
     *
     * @param bool $transferFOA Whether or not the transfer process requires accepting of FOA
     *
     * @return $this
     */
    public function setTransferFOA(bool $transferFOA): static
    {
        if ($transferFOA === null) {
            throw new InvalidArgumentException('transferFOA of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['transferFOA'] = $transferFOA;

        return $this;
    }

    /**
     * The period in days in which a transferred domain may be deleted and a conditional refund can be claimed
     *
     * @return int|null
     */
    public function getTransferGracePeriod(): ?int
    {
        
        return $this->container['transferGracePeriod'];
        
    }

    /**
     * Sets transferGracePeriod; null unsets it, and it is not sent.
     *
     * @param int|null $transferGracePeriod The period in days in which a transferred domain may be deleted and a conditional refund can be claimed
     *
     * @return $this
     */
    public function setTransferGracePeriod(?int $transferGracePeriod): static
    {
        if ($transferGracePeriod === null) {
            // unset: left out of what is sent
            $this->container['transferGracePeriod'] = null;
            return $this;
        }
        $this->container['transferGracePeriod'] = $transferGracePeriod;

        return $this;
    }

    /**
     * Whether or not the transfer process requires an auth code
     *
     * @return bool
     * @throws \LogicException when the model holds no transferRequiresAuthcode, which only a model built
     *         without it can lack
     */
    public function getTransferRequiresAuthcode(): bool
    {
        
        return $this->container['transferRequiresAuthcode'] ?? throw new \LogicException(sprintf('this %s holds no transferRequiresAuthcode, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets transferRequiresAuthcode.
     *
     * @param bool $transferRequiresAuthcode Whether or not the transfer process requires an auth code
     *
     * @return $this
     */
    public function setTransferRequiresAuthcode(bool $transferRequiresAuthcode): static
    {
        if ($transferRequiresAuthcode === null) {
            throw new InvalidArgumentException('transferRequiresAuthcode of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['transferRequiresAuthcode'] = $transferRequiresAuthcode;

        return $this;
    }

    /**
     * Whether or not the transfer process supports an auth code
     *
     * @return bool
     * @throws \LogicException when the model holds no transferSupportsAuthcode, which only a model built
     *         without it can lack
     */
    public function getTransferSupportsAuthcode(): bool
    {
        
        return $this->container['transferSupportsAuthcode'] ?? throw new \LogicException(sprintf('this %s holds no transferSupportsAuthcode, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets transferSupportsAuthcode.
     *
     * @param bool $transferSupportsAuthcode Whether or not the transfer process supports an auth code
     *
     * @return $this
     */
    public function setTransferSupportsAuthcode(bool $transferSupportsAuthcode): static
    {
        if ($transferSupportsAuthcode === null) {
            throw new InvalidArgumentException('transferSupportsAuthcode of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['transferSupportsAuthcode'] = $transferSupportsAuthcode;

        return $this;
    }

    /**
     * If validation is required, the name of the required validation category
     *
     * @return string|null
     */
    public function getValidationCategory(): ?string
    {
        
        return $this->container['validationCategory'];
        
    }

    /**
     * Sets validationCategory; null unsets it, and it is not sent.
     *
     * @param string|null $validationCategory If validation is required, the name of the required validation category
     *
     * @return $this
     */
    public function setValidationCategory(?string $validationCategory): static
    {
        if ($validationCategory === null) {
            // unset: left out of what is sent
            $this->container['validationCategory'] = null;
            return $this;
        }
        $this->container['validationCategory'] = $validationCategory;

        return $this;
    }

    /**
     * Set if a zone check is performed by the registry, contains the url to the check form at the registry
     *
     * @return string|null
     */
    public function getZoneCheck(): ?string
    {
        
        return $this->container['zoneCheck'];
        
    }

    /**
     * Sets zoneCheck; null unsets it, and it is not sent.
     *
     * @param string|null $zoneCheck Set if a zone check is performed by the registry, contains the url to the check form at the registry
     *
     * @return $this
     */
    public function setZoneCheck(?string $zoneCheck): static
    {
        if ($zoneCheck === null) {
            // unset: left out of what is sent
            $this->container['zoneCheck'] = null;
            return $this;
        }
        $this->container['zoneCheck'] = $zoneCheck;

        return $this;
    }

    /**
     * The features available for the TLD
     *
     * @return \RealtimeRegister\Model\TldFeature[]
     * @throws \LogicException when the model holds no featuresAvailable, which only a model built
     *         without it can lack
     */
    public function getFeaturesAvailable(): array
    {
        
        return $this->container['featuresAvailable'] ?? throw new \LogicException(sprintf('this %s holds no featuresAvailable, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets featuresAvailable.
     *
     * @param \RealtimeRegister\Model\TldFeature[] $featuresAvailable The features available for the TLD
     *
     * @return $this
     */
    public function setFeaturesAvailable(array $featuresAvailable): static
    {
        if ($featuresAvailable === null) {
            throw new InvalidArgumentException('featuresAvailable of ' . static::$openAPIModelName . ' cannot be null');
        }

        $this->container['featuresAvailable'] = $featuresAvailable;

        return $this;
    }

    /**
     * The launch phases available for the TLD
     *
     * @return \RealtimeRegister\Model\LaunchPhase[]|null
     */
    public function getLaunchPhases(): ?array
    {
        
        return $this->container['launchPhases'];
        
    }

    /**
     * Sets launchPhases; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\LaunchPhase[]|null $launchPhases The launch phases available for the TLD
     *
     * @return $this
     */
    public function setLaunchPhases(?array $launchPhases): static
    {
        if ($launchPhases === null) {
            // unset: left out of what is sent
            $this->container['launchPhases'] = null;
            return $this;
        }
        $this->container['launchPhases'] = $launchPhases;

        return $this;
    }

    /**
     * Material changes to registrant data require IRTP-C approval
     *
     * @return bool
     * @throws \LogicException when the model holds no registrantChangeApprovalRequired, which only a model built
     *         without it can lack
     */
    public function getRegistrantChangeApprovalRequired(): bool
    {
        
        return $this->container['registrantChangeApprovalRequired'] ?? throw new \LogicException(sprintf('this %s holds no registrantChangeApprovalRequired, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrantChangeApprovalRequired.
     *
     * @param bool $registrantChangeApprovalRequired Material changes to registrant data require IRTP-C approval
     *
     * @return $this
     */
    public function setRegistrantChangeApprovalRequired(bool $registrantChangeApprovalRequired): static
    {
        if ($registrantChangeApprovalRequired === null) {
            throw new InvalidArgumentException('registrantChangeApprovalRequired of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registrantChangeApprovalRequired'] = $registrantChangeApprovalRequired;

        return $this;
    }

    /**
     * The domain will be locked for transfer after registrant change
     *
     * @return bool
     * @throws \LogicException when the model holds no registrantChangeTransferLock, which only a model built
     *         without it can lack
     */
    public function getRegistrantChangeTransferLock(): bool
    {
        
        return $this->container['registrantChangeTransferLock'] ?? throw new \LogicException(sprintf('this %s holds no registrantChangeTransferLock, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrantChangeTransferLock.
     *
     * @param bool $registrantChangeTransferLock The domain will be locked for transfer after registrant change
     *
     * @return $this
     */
    public function setRegistrantChangeTransferLock(bool $registrantChangeTransferLock): static
    {
        if ($registrantChangeTransferLock === null) {
            throw new InvalidArgumentException('registrantChangeTransferLock of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registrantChangeTransferLock'] = $registrantChangeTransferLock;

        return $this;
    }

    /**
     * Applicable jurisdiction for registrations
     *
     * @return string|null
     */
    public function getJurisdiction(): ?string
    {
        
        return $this->container['jurisdiction'];
        
    }

    /**
     * Sets jurisdiction; null unsets it, and it is not sent.
     *
     * @param string|null $jurisdiction Applicable jurisdiction for registrations
     *
     * @return $this
     */
    public function setJurisdiction(?string $jurisdiction): static
    {
        if ($jurisdiction === null) {
            // unset: left out of what is sent
            $this->container['jurisdiction'] = null;
            return $this;
        }
        $this->container['jurisdiction'] = $jurisdiction;

        return $this;
    }

    /**
     * Link to registry terms of service applicable to registrations
     *
     * @return string|null
     */
    public function getTermsOfService(): ?string
    {
        
        return $this->container['termsOfService'];
        
    }

    /**
     * Sets termsOfService; null unsets it, and it is not sent.
     *
     * @param string|null $termsOfService Link to registry terms of service applicable to registrations
     *
     * @return $this
     */
    public function setTermsOfService(?string $termsOfService): static
    {
        if ($termsOfService === null) {
            // unset: left out of what is sent
            $this->container['termsOfService'] = null;
            return $this;
        }
        $this->container['termsOfService'] = $termsOfService;

        return $this;
    }

    /**
     * Link to registry privacy policy applicable to registrations
     *
     * @return string|null
     */
    public function getPrivacyPolicy(): ?string
    {
        
        return $this->container['privacyPolicy'];
        
    }

    /**
     * Sets privacyPolicy; null unsets it, and it is not sent.
     *
     * @param string|null $privacyPolicy Link to registry privacy policy applicable to registrations
     *
     * @return $this
     */
    public function setPrivacyPolicy(?string $privacyPolicy): static
    {
        if ($privacyPolicy === null) {
            // unset: left out of what is sent
            $this->container['privacyPolicy'] = null;
            return $this;
        }
        $this->container['privacyPolicy'] = $privacyPolicy;

        return $this;
    }

    /**
     * Indication of the data publicly exposed over whois, port 43 and web
     *
     * @return \RealtimeRegister\Model\WhoisExposure
     * @throws \LogicException when the model holds no whoisExposure, which only a model built
     *         without it can lack
     */
    public function getWhoisExposure(): \RealtimeRegister\Model\WhoisExposure
    {
        
        return $this->container['whoisExposure'] ?? throw new \LogicException(sprintf('this %s holds no whoisExposure, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets whoisExposure.
     *
     * @param \RealtimeRegister\Model\WhoisExposure $whoisExposure Indication of the data publicly exposed over whois, port 43 and web
     *
     * @return $this
     */
    public function setWhoisExposure(\RealtimeRegister\Model\WhoisExposure $whoisExposure): static
    {
        if ($whoisExposure === null) {
            throw new InvalidArgumentException('whoisExposure of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['whoisExposure'] = $whoisExposure;

        return $this;
    }

    /**
     * Categorization specific to GDPR compliance
     *
     * @return \RealtimeRegister\Model\GdprCategory
     * @throws \LogicException when the model holds no gdprCategory, which only a model built
     *         without it can lack
     */
    public function getGdprCategory(): \RealtimeRegister\Model\GdprCategory
    {
        
        return $this->container['gdprCategory'] ?? throw new \LogicException(sprintf('this %s holds no gdprCategory, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets gdprCategory.
     *
     * @param \RealtimeRegister\Model\GdprCategory $gdprCategory Categorization specific to GDPR compliance
     *
     * @return $this
     */
    public function setGdprCategory(\RealtimeRegister\Model\GdprCategory $gdprCategory): static
    {
        if ($gdprCategory === null) {
            throw new InvalidArgumentException('gdprCategory of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['gdprCategory'] = $gdprCategory;

        return $this;
    }

    /**
     * Notice that must be shown to the registrant during registration
     *
     * @return string|null
     */
    public function getRegistrationNotice(): ?string
    {
        
        return $this->container['registrationNotice'];
        
    }

    /**
     * Sets registrationNotice; null unsets it, and it is not sent.
     *
     * @param string|null $registrationNotice Notice that must be shown to the registrant during registration
     *
     * @return $this
     */
    public function setRegistrationNotice(?string $registrationNotice): static
    {
        if ($registrationNotice === null) {
            // unset: left out of what is sent
            $this->container['registrationNotice'] = null;
            return $this;
        }
        $this->container['registrationNotice'] = $registrationNotice;

        return $this;
    }

    /**
     * Type of premium support the TLD offers
     *
     * @return \RealtimeRegister\Model\PremiumSupport
     * @throws \LogicException when the model holds no premiumSupport, which only a model built
     *         without it can lack
     */
    public function getPremiumSupport(): \RealtimeRegister\Model\PremiumSupport
    {
        
        return $this->container['premiumSupport'] ?? throw new \LogicException(sprintf('this %s holds no premiumSupport, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets premiumSupport.
     *
     * @param \RealtimeRegister\Model\PremiumSupport $premiumSupport Type of premium support the TLD offers
     *
     * @return $this
     */
    public function setPremiumSupport(\RealtimeRegister\Model\PremiumSupport $premiumSupport): static
    {
        if ($premiumSupport === null) {
            throw new InvalidArgumentException('premiumSupport of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['premiumSupport'] = $premiumSupport;

        return $this;
    }

    /**
     * Indicates if the restore fee of a domain includes the renewal fee, or this is charged separately when necessary
     *
     * @return bool
     * @throws \LogicException when the model holds no restoreIncludesRenew, which only a model built
     *         without it can lack
     */
    public function getRestoreIncludesRenew(): bool
    {
        
        return $this->container['restoreIncludesRenew'] ?? throw new \LogicException(sprintf('this %s holds no restoreIncludesRenew, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets restoreIncludesRenew.
     *
     * @param bool $restoreIncludesRenew Indicates if the restore fee of a domain includes the renewal fee, or this is charged separately when necessary
     *
     * @return $this
     */
    public function setRestoreIncludesRenew(bool $restoreIncludesRenew): static
    {
        if ($restoreIncludesRenew === null) {
            throw new InvalidArgumentException('restoreIncludesRenew of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['restoreIncludesRenew'] = $restoreIncludesRenew;

        return $this;
    }

    /**
     * Indicates if a renewal is charged when a transfer is initiated
     *
     * @return \RealtimeRegister\Model\RenewalOnTransfer
     * @throws \LogicException when the model holds no renewalOnTransfer, which only a model built
     *         without it can lack
     */
    public function getRenewalOnTransfer(): \RealtimeRegister\Model\RenewalOnTransfer
    {
        
        return $this->container['renewalOnTransfer'] ?? throw new \LogicException(sprintf('this %s holds no renewalOnTransfer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets renewalOnTransfer.
     *
     * @param \RealtimeRegister\Model\RenewalOnTransfer $renewalOnTransfer Indicates if a renewal is charged when a transfer is initiated
     *
     * @return $this
     */
    public function setRenewalOnTransfer(\RealtimeRegister\Model\RenewalOnTransfer $renewalOnTransfer): static
    {
        if ($renewalOnTransfer === null) {
            throw new InvalidArgumentException('renewalOnTransfer of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['renewalOnTransfer'] = $renewalOnTransfer;

        return $this;
    }

    /**
     * When registrant change requires approval, indicates the allowed designated agent type. When the type is "BOTH", you can also use only "OLD" or "NEW"
     *
     * @return \RealtimeRegister\Model\ApprovalType|null
     */
    public function getAllowDesignatedAgent(): ?\RealtimeRegister\Model\ApprovalType
    {
        
        return $this->container['allowDesignatedAgent'];
        
    }

    /**
     * Sets allowDesignatedAgent; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ApprovalType|null $allowDesignatedAgent When registrant change requires approval, indicates the allowed designated agent type. When the type is "BOTH", you can also use only "OLD" or "NEW"
     *
     * @return $this
     */
    public function setAllowDesignatedAgent(?\RealtimeRegister\Model\ApprovalType $allowDesignatedAgent): static
    {
        if ($allowDesignatedAgent === null) {
            // unset: left out of what is sent
            $this->container['allowDesignatedAgent'] = null;
            return $this;
        }
        $this->container['allowDesignatedAgent'] = $allowDesignatedAgent;

        return $this;
    }

    /**
     * Indicates whether RTR sends WDRP notification emails for this TLD
     *
     * @return bool|null
     */
    public function getSendWdrpNotifications(): ?bool
    {
        
        return $this->container['sendWdrpNotifications'];
        
    }

    /**
     * Sets sendWdrpNotifications; null unsets it, and it is not sent.
     *
     * @param bool|null $sendWdrpNotifications Indicates whether RTR sends WDRP notification emails for this TLD
     *
     * @return $this
     */
    public function setSendWdrpNotifications(?bool $sendWdrpNotifications): static
    {
        if ($sendWdrpNotifications === null) {
            // unset: left out of what is sent
            $this->container['sendWdrpNotifications'] = null;
            return $this;
        }
        $this->container['sendWdrpNotifications'] = $sendWdrpNotifications;

        return $this;
    }

    /**
     * Indicates whether RTR sends ERRP notification emails for this TLD
     *
     * @return bool|null
     */
    public function getSendErrpNotifications(): ?bool
    {
        
        return $this->container['sendErrpNotifications'];
        
    }

    /**
     * Sets sendErrpNotifications; null unsets it, and it is not sent.
     *
     * @param bool|null $sendErrpNotifications Indicates whether RTR sends ERRP notification emails for this TLD
     *
     * @return $this
     */
    public function setSendErrpNotifications(?bool $sendErrpNotifications): static
    {
        if ($sendErrpNotifications === null) {
            // unset: left out of what is sent
            $this->container['sendErrpNotifications'] = null;
            return $this;
        }
        $this->container['sendErrpNotifications'] = $sendErrpNotifications;

        return $this;
    }

    /**
     * How long a domain is locked after a transfer, in days
     *
     * @return int|null
     */
    public function getTransferLockDays(): ?int
    {
        
        return $this->container['transferLockDays'];
        
    }

    /**
     * Sets transferLockDays; null unsets it, and it is not sent.
     *
     * @param int|null $transferLockDays How long a domain is locked after a transfer, in days
     *
     * @return $this
     */
    public function setTransferLockDays(?int $transferLockDays): static
    {
        if ($transferLockDays === null) {
            // unset: left out of what is sent
            $this->container['transferLockDays'] = null;
            return $this;
        }
        $this->container['transferLockDays'] = $transferLockDays;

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


