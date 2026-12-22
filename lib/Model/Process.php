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
 * A process
 */
class Process implements ModelInterface, JsonSerializable
{
    /** @internal the property whose value names the subtype, read by the deserializer */
    public const DISCRIMINATOR = 'commandType';

    /** @internal the model each value of DISCRIMINATOR maps to, read by the deserializer */
    public const DISCRIMINATOR_MAPPING = [
        'ActivateCustomerCommand' => 'ActivateCustomerProcess',
        'ActivateUserCommand' => 'ActivateUserProcess',
        'AddContactRegistryPropertiesCommand' => 'AddContactRegistryPropertiesProcess',
        'AddWebAuthnCommand' => 'AddWebAuthnProcess',
        'AllotMarketingCreditCommand' => 'AllotMarketingCreditProcess',
        'AutoDeleteDomainCommand' => 'AutoDeleteDomainProcess',
        'AutoRenewDomainCommand' => 'AutoRenewDomainProcess',
        'AutoUpdateDomainCommand' => 'AutoUpdateDomainProcess',
        'BulkPushTransferCommand' => 'BulkPushTransferProcess',
        'ChargeCustomerCommand' => 'ChargeCustomerProcess',
        'CreateACMESubscriptionCommand' => 'CreateACMESubscriptionProcess',
        'CreateApiKeyCommand' => 'CreateApiKeyProcess',
        'CreateBrandCommand' => 'CreateBrandProcess',
        'CreateContactCommand' => 'CreateContactProcess',
        'CreateCustomerCommand' => 'CreateCustomerProcess',
        'CreateDepositCommand' => 'CreateDepositProcess',
        'CreateDomainCommand' => 'CreateDomainProcess',
        'CreateHmacKeyCommand' => 'CreateHmacKeyProcess',
        'CreateHostCommand' => 'CreateHostProcess',
        'CreateNotificationRuleCommand' => 'CreateNotificationRuleProcess',
        'CreateNotificationScheduleCommand' => 'CreateNotificationScheduleProcess',
        'CreateRecoveryKeysCommand' => 'CreateRecoveryKeysProcess',
        'CreateSiteLockAccountCommand' => 'CreateSiteLockAccountProcess',
        'CreateSiteLockSiteCommand' => 'CreateSiteLockSiteProcess',
        'CreateTemplateCommand' => 'CreateTemplateProcess',
        'CreateUserCommand' => 'CreateUserProcess',
        'CreateUserRoleCommand' => 'CreateUserRoleProcess',
        'CreateZoneCommand' => 'CreateZoneProcess',
        'CreditPaymentCommand' => 'CreditPaymentProcess',
        'DeactivateCustomerCommand' => 'DeactivateCustomerProcess',
        'DeactivateMFACommand' => 'DeactivateMFAProcess',
        'DeactivateTOTPCommand' => 'DeactivateTOTPProcess',
        'DeactivateUserCommand' => 'DeactivateUserProcess',
        'DeleteACMESubscriptionCommand' => 'DeleteACMESubscriptionProcess',
        'DeleteApiKeyCommand' => 'DeleteApiKeyProcess',
        'DeleteBrandCommand' => 'DeleteBrandProcess',
        'DeleteContactCommand' => 'DeleteContactProcess',
        'DeleteContactRegistryAccountCommand' => 'DeleteContactRegistryAccountProcess',
        'DeleteDomainCommand' => 'DeleteDomainProcess',
        'DeleteHostCommand' => 'DeleteHostProcess',
        'DeleteNotificationRuleCommand' => 'DeleteNotificationRuleProcess',
        'DeleteNotificationScheduleCommand' => 'DeleteNotificationScheduleProcess',
        'DeleteSiteLockAccountCommand' => 'DeleteSiteLockAccountProcess',
        'DeleteSiteLockSiteCommand' => 'DeleteSiteLockSiteProcess',
        'DeleteTemplateCommand' => 'DeleteTemplateProcess',
        'DeleteUserRoleCommand' => 'DeleteUserRoleProcess',
        'DeleteWebAuthnCommand' => 'DeleteWebAuthnProcess',
        'DeleteZoneCommand' => 'DeleteZoneProcess',
        'ImportCertificateCommand' => 'ImportCertificateProcess',
        'IncomingTransferDomainCommand' => 'IncomingTransferDomainProcess',
        'InternalOutgoingTransferDomainCommand' => 'InternalOutgoingTransferDomainProcess',
        'InternalTransferDomainCommand' => 'InternalTransferDomainProcess',
        'KeyRolloverZoneCommand' => 'KeyRolloverZoneProcess',
        'NegativeBalanceReachedCommand' => 'NegativeBalanceReachedProcess',
        'OutgoingTransferDomainCommand' => 'OutgoingTransferDomainProcess',
        'PushTransferDomainCommand' => 'PushTransferDomainProcess',
        'ReissueCertificateCommand' => 'ReissueCertificateProcess',
        'RenewACMESubscriptionCommand' => 'RenewACMESubscriptionProcess',
        'RenewCertificateCommand' => 'RenewCertificateProcess',
        'RenewDomainCommand' => 'RenewDomainProcess',
        'RenewSiteLockSiteCommand' => 'RenewSiteLockSiteProcess',
        'RequestCertificateCommand' => 'RequestCertificateProcess',
        'ResetSiteLockAccountPasswordCommand' => 'ResetSiteLockAccountPasswordProcess',
        'ResetUserPasswordCommand' => 'ResetUserPasswordProcess',
        'RestoreDomainCommand' => 'RestoreDomainProcess',
        'RevokeCertificateCommand' => 'RevokeCertificateProcess',
        'RevokeCustomerCommand' => 'RevokeCustomerProcess',
        'SetCustomerMinimumDepositAmountCommand' => 'SetCustomerMinimumDepositAmountProcess',
        'SetCustomerWatermarksCommand' => 'SetCustomerWatermarksProcess',
        'SetNegativeBalanceCommand' => 'SetNegativeBalanceProcess',
        'SetupTOTPCommand' => 'SetupTOTPProcess',
        'SignCustomerContractCommand' => 'SignCustomerContractProcess',
        'SplitContactCommand' => 'SplitContactProcess',
        'SyncContactCommand' => 'SyncContactProcess',
        'SyncDomainCommand' => 'SyncDomainProcess',
        'SyncHostCommand' => 'SyncHostProcess',
        'UpdateACMESubscriptionCommand' => 'UpdateACMESubscriptionProcess',
        'UpdateBrandCommand' => 'UpdateBrandProcess',
        'UpdateBrandTemplateCommand' => 'UpdateBrandTemplateProcess',
        'UpdateContactCommand' => 'UpdateContactProcess',
        'UpdateContactRegistryPropertiesCommand' => 'UpdateContactRegistryPropertiesProcess',
        'UpdateCustomerCommand' => 'UpdateCustomerProcess',
        'UpdateDomainCommand' => 'UpdateDomainProcess',
        'UpdateHostCommand' => 'UpdateHostProcess',
        'UpdateNotificationRuleCommand' => 'UpdateNotificationRuleProcess',
        'UpdateNotificationScheduleCommand' => 'UpdateNotificationScheduleProcess',
        'UpdatePrivacyContactCommand' => 'UpdatePrivacyContactProcess',
        'UpdateSiteLockSiteCommand' => 'UpdateSiteLockSiteProcess',
        'UpdateTemplateCommand' => 'UpdateTemplateProcess',
        'UpdateUserCommand' => 'UpdateUserProcess',
        'UpdateUserRoleCommand' => 'UpdateUserRoleProcess',
        'UpdateZoneCommand' => 'UpdateZoneProcess',
        'ValidateACMESubscriptionCommand' => 'ValidateACMESubscriptionProcess',
        'ValidateContactCommand' => 'ValidateContactProcess',
    ];

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static string $openAPIModelName = 'Process';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'reservation' => 'array<string,int>',
        'transaction' => 'array<string,int>',
        'refund' => 'array<string,int>',
        'command' => 'object',
        'id' => 'int',
        'user' => 'string',
        'customer' => 'string',
        'status' => '\RealtimeRegister\Model\ProcessStatus',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'startedDate' => '\DateTime',
        'type' => 'string',
        'identifier' => 'string',
        'action' => 'string',
        'resumeTypes' => '\RealtimeRegister\Model\ResumeType[]',
        'billables' => '\RealtimeRegister\Model\ProcessBillable[]',
        'error' => '\RealtimeRegister\Model\SrsError',
        'statusDetail' => 'string',
        'commandType' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'reservation' => 'int64',
        'transaction' => 'int64',
        'refund' => 'int64',
        'command' => null,
        'id' => 'int64',
        'user' => null,
        'customer' => null,
        'status' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'startedDate' => 'date-time',
        'type' => null,
        'identifier' => null,
        'action' => null,
        'resumeTypes' => null,
        'billables' => null,
        'error' => null,
        'statusDetail' => null,
        'commandType' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'reservation' => false,
        'transaction' => false,
        'refund' => false,
        'command' => false,
        'id' => false,
        'user' => false,
        'customer' => false,
        'status' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'startedDate' => false,
        'type' => false,
        'identifier' => false,
        'action' => false,
        'resumeTypes' => false,
        'billables' => false,
        'error' => false,
        'statusDetail' => false,
        'commandType' => false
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
        'command',
        'id',
        'user',
        'customer',
        'status',
        'createdDate',
        'type',
        'action',
        'commandType',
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
        'reservation' => 'reservation',
        'transaction' => 'transaction',
        'refund' => 'refund',
        'command' => 'command',
        'id' => 'id',
        'user' => 'user',
        'customer' => 'customer',
        'status' => 'status',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'startedDate' => 'startedDate',
        'type' => 'type',
        'identifier' => 'identifier',
        'action' => 'action',
        'resumeTypes' => 'resumeTypes',
        'billables' => 'billables',
        'error' => 'error',
        'statusDetail' => 'statusDetail',
        'commandType' => 'commandType'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'reservation' => 'setReservation',
        'transaction' => 'setTransaction',
        'refund' => 'setRefund',
        'command' => 'setCommand',
        'id' => 'setId',
        'user' => 'setUser',
        'customer' => 'setCustomer',
        'status' => 'setStatus',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'startedDate' => 'setStartedDate',
        'type' => 'setType',
        'identifier' => 'setIdentifier',
        'action' => 'setAction',
        'resumeTypes' => 'setResumeTypes',
        'billables' => 'setBillables',
        'error' => 'setError',
        'statusDetail' => 'setStatusDetail',
        'commandType' => 'setCommandType'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'reservation' => 'getReservation',
        'transaction' => 'getTransaction',
        'refund' => 'getRefund',
        'command' => 'getCommand',
        'id' => 'getId',
        'user' => 'getUser',
        'customer' => 'getCustomer',
        'status' => 'getStatus',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'startedDate' => 'getStartedDate',
        'type' => 'getType',
        'identifier' => 'getIdentifier',
        'action' => 'getAction',
        'resumeTypes' => 'getResumeTypes',
        'billables' => 'getBillables',
        'error' => 'getError',
        'statusDetail' => 'getStatusDetail',
        'commandType' => 'getCommandType'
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

    public const COMMANDTYPE_ACTIVATE_CUSTOMER_COMMAND = 'ActivateCustomerCommand';
    public const COMMANDTYPE_ACTIVATE_USER_COMMAND = 'ActivateUserCommand';
    public const COMMANDTYPE_ADD_CONTACT_REGISTRY_PROPERTIES_COMMAND = 'AddContactRegistryPropertiesCommand';
    public const COMMANDTYPE_ADD_WEB_AUTHN_COMMAND = 'AddWebAuthnCommand';
    public const COMMANDTYPE_ALLOT_MARKETING_CREDIT_COMMAND = 'AllotMarketingCreditCommand';
    public const COMMANDTYPE_AUTO_DELETE_DOMAIN_COMMAND = 'AutoDeleteDomainCommand';
    public const COMMANDTYPE_AUTO_RENEW_DOMAIN_COMMAND = 'AutoRenewDomainCommand';
    public const COMMANDTYPE_AUTO_UPDATE_DOMAIN_COMMAND = 'AutoUpdateDomainCommand';
    public const COMMANDTYPE_BULK_PUSH_TRANSFER_COMMAND = 'BulkPushTransferCommand';
    public const COMMANDTYPE_CHARGE_CUSTOMER_COMMAND = 'ChargeCustomerCommand';
    public const COMMANDTYPE_CREATE_ACME_SUBSCRIPTION_COMMAND = 'CreateACMESubscriptionCommand';
    public const COMMANDTYPE_CREATE_API_KEY_COMMAND = 'CreateApiKeyCommand';
    public const COMMANDTYPE_CREATE_BRAND_COMMAND = 'CreateBrandCommand';
    public const COMMANDTYPE_CREATE_CONTACT_COMMAND = 'CreateContactCommand';
    public const COMMANDTYPE_CREATE_CUSTOMER_COMMAND = 'CreateCustomerCommand';
    public const COMMANDTYPE_CREATE_DEPOSIT_COMMAND = 'CreateDepositCommand';
    public const COMMANDTYPE_CREATE_DOMAIN_COMMAND = 'CreateDomainCommand';
    public const COMMANDTYPE_CREATE_HMAC_KEY_COMMAND = 'CreateHmacKeyCommand';
    public const COMMANDTYPE_CREATE_HOST_COMMAND = 'CreateHostCommand';
    public const COMMANDTYPE_CREATE_NOTIFICATION_RULE_COMMAND = 'CreateNotificationRuleCommand';
    public const COMMANDTYPE_CREATE_NOTIFICATION_SCHEDULE_COMMAND = 'CreateNotificationScheduleCommand';
    public const COMMANDTYPE_CREATE_RECOVERY_KEYS_COMMAND = 'CreateRecoveryKeysCommand';
    public const COMMANDTYPE_CREATE_SITE_LOCK_ACCOUNT_COMMAND = 'CreateSiteLockAccountCommand';
    public const COMMANDTYPE_CREATE_SITE_LOCK_SITE_COMMAND = 'CreateSiteLockSiteCommand';
    public const COMMANDTYPE_CREATE_TEMPLATE_COMMAND = 'CreateTemplateCommand';
    public const COMMANDTYPE_CREATE_USER_COMMAND = 'CreateUserCommand';
    public const COMMANDTYPE_CREATE_USER_ROLE_COMMAND = 'CreateUserRoleCommand';
    public const COMMANDTYPE_CREATE_ZONE_COMMAND = 'CreateZoneCommand';
    public const COMMANDTYPE_CREDIT_PAYMENT_COMMAND = 'CreditPaymentCommand';
    public const COMMANDTYPE_DEACTIVATE_CUSTOMER_COMMAND = 'DeactivateCustomerCommand';
    public const COMMANDTYPE_DEACTIVATE_MFA_COMMAND = 'DeactivateMFACommand';
    public const COMMANDTYPE_DEACTIVATE_TOTP_COMMAND = 'DeactivateTOTPCommand';
    public const COMMANDTYPE_DEACTIVATE_USER_COMMAND = 'DeactivateUserCommand';
    public const COMMANDTYPE_DELETE_ACME_SUBSCRIPTION_COMMAND = 'DeleteACMESubscriptionCommand';
    public const COMMANDTYPE_DELETE_API_KEY_COMMAND = 'DeleteApiKeyCommand';
    public const COMMANDTYPE_DELETE_BRAND_COMMAND = 'DeleteBrandCommand';
    public const COMMANDTYPE_DELETE_CONTACT_COMMAND = 'DeleteContactCommand';
    public const COMMANDTYPE_DELETE_CONTACT_REGISTRY_ACCOUNT_COMMAND = 'DeleteContactRegistryAccountCommand';
    public const COMMANDTYPE_DELETE_DOMAIN_COMMAND = 'DeleteDomainCommand';
    public const COMMANDTYPE_DELETE_HOST_COMMAND = 'DeleteHostCommand';
    public const COMMANDTYPE_DELETE_NOTIFICATION_RULE_COMMAND = 'DeleteNotificationRuleCommand';
    public const COMMANDTYPE_DELETE_NOTIFICATION_SCHEDULE_COMMAND = 'DeleteNotificationScheduleCommand';
    public const COMMANDTYPE_DELETE_SITE_LOCK_ACCOUNT_COMMAND = 'DeleteSiteLockAccountCommand';
    public const COMMANDTYPE_DELETE_SITE_LOCK_SITE_COMMAND = 'DeleteSiteLockSiteCommand';
    public const COMMANDTYPE_DELETE_TEMPLATE_COMMAND = 'DeleteTemplateCommand';
    public const COMMANDTYPE_DELETE_USER_ROLE_COMMAND = 'DeleteUserRoleCommand';
    public const COMMANDTYPE_DELETE_WEB_AUTHN_COMMAND = 'DeleteWebAuthnCommand';
    public const COMMANDTYPE_DELETE_ZONE_COMMAND = 'DeleteZoneCommand';
    public const COMMANDTYPE_IMPORT_CERTIFICATE_COMMAND = 'ImportCertificateCommand';
    public const COMMANDTYPE_INCOMING_TRANSFER_DOMAIN_COMMAND = 'IncomingTransferDomainCommand';
    public const COMMANDTYPE_INTERNAL_OUTGOING_TRANSFER_DOMAIN_COMMAND = 'InternalOutgoingTransferDomainCommand';
    public const COMMANDTYPE_INTERNAL_TRANSFER_DOMAIN_COMMAND = 'InternalTransferDomainCommand';
    public const COMMANDTYPE_KEY_ROLLOVER_ZONE_COMMAND = 'KeyRolloverZoneCommand';
    public const COMMANDTYPE_NEGATIVE_BALANCE_REACHED_COMMAND = 'NegativeBalanceReachedCommand';
    public const COMMANDTYPE_OUTGOING_TRANSFER_DOMAIN_COMMAND = 'OutgoingTransferDomainCommand';
    public const COMMANDTYPE_PUSH_TRANSFER_DOMAIN_COMMAND = 'PushTransferDomainCommand';
    public const COMMANDTYPE_REISSUE_CERTIFICATE_COMMAND = 'ReissueCertificateCommand';
    public const COMMANDTYPE_RENEW_ACME_SUBSCRIPTION_COMMAND = 'RenewACMESubscriptionCommand';
    public const COMMANDTYPE_RENEW_CERTIFICATE_COMMAND = 'RenewCertificateCommand';
    public const COMMANDTYPE_RENEW_DOMAIN_COMMAND = 'RenewDomainCommand';
    public const COMMANDTYPE_RENEW_SITE_LOCK_SITE_COMMAND = 'RenewSiteLockSiteCommand';
    public const COMMANDTYPE_REQUEST_CERTIFICATE_COMMAND = 'RequestCertificateCommand';
    public const COMMANDTYPE_RESET_SITE_LOCK_ACCOUNT_PASSWORD_COMMAND = 'ResetSiteLockAccountPasswordCommand';
    public const COMMANDTYPE_RESET_USER_PASSWORD_COMMAND = 'ResetUserPasswordCommand';
    public const COMMANDTYPE_RESTORE_DOMAIN_COMMAND = 'RestoreDomainCommand';
    public const COMMANDTYPE_REVOKE_CERTIFICATE_COMMAND = 'RevokeCertificateCommand';
    public const COMMANDTYPE_REVOKE_CUSTOMER_COMMAND = 'RevokeCustomerCommand';
    public const COMMANDTYPE_SET_CUSTOMER_MINIMUM_DEPOSIT_AMOUNT_COMMAND = 'SetCustomerMinimumDepositAmountCommand';
    public const COMMANDTYPE_SET_CUSTOMER_WATERMARKS_COMMAND = 'SetCustomerWatermarksCommand';
    public const COMMANDTYPE_SET_NEGATIVE_BALANCE_COMMAND = 'SetNegativeBalanceCommand';
    public const COMMANDTYPE_SETUP_TOTP_COMMAND = 'SetupTOTPCommand';
    public const COMMANDTYPE_SIGN_CUSTOMER_CONTRACT_COMMAND = 'SignCustomerContractCommand';
    public const COMMANDTYPE_SPLIT_CONTACT_COMMAND = 'SplitContactCommand';
    public const COMMANDTYPE_SYNC_CONTACT_COMMAND = 'SyncContactCommand';
    public const COMMANDTYPE_SYNC_DOMAIN_COMMAND = 'SyncDomainCommand';
    public const COMMANDTYPE_SYNC_HOST_COMMAND = 'SyncHostCommand';
    public const COMMANDTYPE_UPDATE_ACME_SUBSCRIPTION_COMMAND = 'UpdateACMESubscriptionCommand';
    public const COMMANDTYPE_UPDATE_BRAND_COMMAND = 'UpdateBrandCommand';
    public const COMMANDTYPE_UPDATE_BRAND_TEMPLATE_COMMAND = 'UpdateBrandTemplateCommand';
    public const COMMANDTYPE_UPDATE_CONTACT_COMMAND = 'UpdateContactCommand';
    public const COMMANDTYPE_UPDATE_CONTACT_REGISTRY_PROPERTIES_COMMAND = 'UpdateContactRegistryPropertiesCommand';
    public const COMMANDTYPE_UPDATE_CUSTOMER_COMMAND = 'UpdateCustomerCommand';
    public const COMMANDTYPE_UPDATE_DOMAIN_COMMAND = 'UpdateDomainCommand';
    public const COMMANDTYPE_UPDATE_HOST_COMMAND = 'UpdateHostCommand';
    public const COMMANDTYPE_UPDATE_NOTIFICATION_RULE_COMMAND = 'UpdateNotificationRuleCommand';
    public const COMMANDTYPE_UPDATE_NOTIFICATION_SCHEDULE_COMMAND = 'UpdateNotificationScheduleCommand';
    public const COMMANDTYPE_UPDATE_PRIVACY_CONTACT_COMMAND = 'UpdatePrivacyContactCommand';
    public const COMMANDTYPE_UPDATE_SITE_LOCK_SITE_COMMAND = 'UpdateSiteLockSiteCommand';
    public const COMMANDTYPE_UPDATE_TEMPLATE_COMMAND = 'UpdateTemplateCommand';
    public const COMMANDTYPE_UPDATE_USER_COMMAND = 'UpdateUserCommand';
    public const COMMANDTYPE_UPDATE_USER_ROLE_COMMAND = 'UpdateUserRoleCommand';
    public const COMMANDTYPE_UPDATE_ZONE_COMMAND = 'UpdateZoneCommand';
    public const COMMANDTYPE_VALIDATE_ACME_SUBSCRIPTION_COMMAND = 'ValidateACMESubscriptionCommand';
    public const COMMANDTYPE_VALIDATE_CONTACT_COMMAND = 'ValidateContactCommand';

    /**
     * Associative array for storing property values
     *
     * @var array
     */
    protected array $container = [];

    /**
     * Pass what to set by name - `new Process(reservation: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $reservation Account reservation made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $transaction Account transaction made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $refund Account refund made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $command The content of the command used to start the process, its shape depends on the commandType
     * @param int|null $id The process ID
     * @param string|null $user The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     * @param string|null $customer The customer the process belongs to
     * @param \RealtimeRegister\Model\ProcessStatus|null $status Status of the process
     * @param \DateTimeInterface|null $createdDate The date the process was created
     * @param \DateTimeInterface|null $updatedDate The date the process was last updated
     * @param \DateTimeInterface|null $startedDate The date the process was started
     * @param string|null $type The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     * @param string|null $identifier The identifier of entity this process relates to (e.g. the domain name or contact handle)
     * @param string|null $action The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     * @param \RealtimeRegister\Model\ResumeType[]|null $resumeTypes The possible resume types for the process
     * @param \RealtimeRegister\Model\ProcessBillable[]|null $billables The products billed in this process
     * @param \RealtimeRegister\Model\SrsError|null $error The content of the error returned by the process
     * @param string|null $statusDetail Status detail of the process, a more detailed explanation why a process is in current status
     * @param string|null $commandType The type of the command used to start the process, which determines the shape of the command
     */
    public function __construct(
        array|object|null $reservation = null,
        array|object|null $transaction = null,
        array|object|null $refund = null,
        array|object|null $command = null,
        ?int $id = null,
        ?string $user = null,
        ?string $customer = null,
        ?\RealtimeRegister\Model\ProcessStatus $status = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $startedDate = null,
        ?string $type = null,
        ?string $identifier = null,
        ?string $action = null,
        ?array $resumeTypes = null,
        ?array $billables = null,
        ?\RealtimeRegister\Model\SrsError $error = null,
        ?string $statusDetail = null,
        ?string $commandType = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['reservation'] ??= null;
        $this->container['transaction'] ??= null;
        $this->container['refund'] ??= null;
        $this->container['command'] ??= null;
        $this->container['id'] ??= null;
        $this->container['user'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['status'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['startedDate'] ??= null;
        $this->container['type'] ??= null;
        $this->container['identifier'] ??= null;
        $this->container['action'] ??= null;
        $this->container['resumeTypes'] ??= null;
        $this->container['billables'] ??= null;
        $this->container['error'] ??= null;
        $this->container['statusDetail'] ??= null;
        $this->container['commandType'] ??= null;
        if ($reservation !== null) {
            $this->setReservation($reservation);
        }
        if ($transaction !== null) {
            $this->setTransaction($transaction);
        }
        if ($refund !== null) {
            $this->setRefund($refund);
        }
        if ($command !== null) {
            $this->setCommand($command);
        }
        if ($id !== null) {
            $this->setId($id);
        }
        if ($user !== null) {
            $this->setUser($user);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($startedDate !== null) {
            $this->setStartedDate($startedDate);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($identifier !== null) {
            $this->setIdentifier($identifier);
        }
        if ($action !== null) {
            $this->setAction($action);
        }
        if ($resumeTypes !== null) {
            $this->setResumeTypes($resumeTypes);
        }
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($error !== null) {
            $this->setError($error);
        }
        if ($statusDetail !== null) {
            $this->setStatusDetail($statusDetail);
        }
        if ($commandType !== null) {
            $this->setCommandType($commandType);
        }
    }


    /**
     * Account reservation made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getReservation(): array|object|null
    {
        
        return $this->container['reservation'];
        
    }

    /**
     * Sets reservation; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $reservation Account reservation made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setReservation(array|object|null $reservation): static
    {
        if ($reservation === null) {
            // unset: left out of what is sent
            $this->container['reservation'] = null;
            return $this;
        }
        $this->container['reservation'] = $reservation;

        return $this;
    }

    /**
     * Account transaction made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getTransaction(): array|object|null
    {
        
        return $this->container['transaction'];
        
    }

    /**
     * Sets transaction; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $transaction Account transaction made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setTransaction(array|object|null $transaction): static
    {
        if ($transaction === null) {
            // unset: left out of what is sent
            $this->container['transaction'] = null;
            return $this;
        }
        $this->container['transaction'] = $transaction;

        return $this;
    }

    /**
     * Account refund made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getRefund(): array|object|null
    {
        
        return $this->container['refund'];
        
    }

    /**
     * Sets refund; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $refund Account refund made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setRefund(array|object|null $refund): static
    {
        if ($refund === null) {
            // unset: left out of what is sent
            $this->container['refund'] = null;
            return $this;
        }
        $this->container['refund'] = $refund;

        return $this;
    }

    /**
     * The content of the command used to start the process, its shape depends on the commandType
     *
     * @return array<string, mixed>|object
     * @throws \LogicException when the model holds no command, which only a model built
     *         without it can lack
     */
    public function getCommand(): array|object
    {
        
        return $this->container['command'] ?? throw new \LogicException(sprintf('this %s holds no command, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets command.
     *
     * @param array<string, mixed>|object $command The content of the command used to start the process, its shape depends on the commandType
     *
     * @return $this
     */
    public function setCommand(array|object|null $command): static
    {
        if ($command === null) {
            throw new InvalidArgumentException('command of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['command'] = $command;

        return $this;
    }

    /**
     * The process ID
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
     * @param int $id The process ID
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
     * The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     *
     * @return string
     * @throws \LogicException when the model holds no user, which only a model built
     *         without it can lack
     */
    public function getUser(): string
    {
        
        return $this->container['user'] ?? throw new \LogicException(sprintf('this %s holds no user, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets user.
     *
     * @param string $user The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     *
     * @return $this
     */
    public function setUser(string $user): static
    {
        if ($user === null) {
            throw new InvalidArgumentException('user of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['user'] = $user;

        return $this;
    }

    /**
     * The customer the process belongs to
     *
     * @return string
     * @throws \LogicException when the model holds no customer, which only a model built
     *         without it can lack
     */
    public function getCustomer(): string
    {
        
        return $this->container['customer'] ?? throw new \LogicException(sprintf('this %s holds no customer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customer.
     *
     * @param string $customer The customer the process belongs to
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of Process, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of Process, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * Status of the process
     *
     * @return \RealtimeRegister\Model\ProcessStatus
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): \RealtimeRegister\Model\ProcessStatus
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param \RealtimeRegister\Model\ProcessStatus $status Status of the process
     *
     * @return $this
     */
    public function setStatus(\RealtimeRegister\Model\ProcessStatus $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The date the process was created
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no createdDate, which only a model built
     *         without it can lack
     */
    public function getCreatedDate(): \DateTimeImmutable
    {
        
        return $this->container['createdDate'] ?? throw new \LogicException(sprintf('this %s holds no createdDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets createdDate.
     *
     * @param \DateTimeInterface $createdDate The date the process was created
     *
     * @return $this
     */
    public function setCreatedDate(\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            throw new InvalidArgumentException('createdDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $createdDate = $createdDate === null ? null : \DateTimeImmutable::createFromInterface($createdDate);
        $this->container['createdDate'] = $createdDate;

        return $this;
    }

    /**
     * The date the process was last updated
     *
     * @return \DateTimeImmutable|null
     */
    public function getUpdatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['updatedDate'];
        
    }

    /**
     * Sets updatedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $updatedDate The date the process was last updated
     *
     * @return $this
     */
    public function setUpdatedDate(?\DateTimeInterface $updatedDate): static
    {
        if ($updatedDate === null) {
            // unset: left out of what is sent
            $this->container['updatedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $updatedDate = $updatedDate === null ? null : \DateTimeImmutable::createFromInterface($updatedDate);
        $this->container['updatedDate'] = $updatedDate;

        return $this;
    }

    /**
     * The date the process was started
     *
     * @return \DateTimeImmutable|null
     */
    public function getStartedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['startedDate'];
        
    }

    /**
     * Sets startedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $startedDate The date the process was started
     *
     * @return $this
     */
    public function setStartedDate(?\DateTimeInterface $startedDate): static
    {
        if ($startedDate === null) {
            // unset: left out of what is sent
            $this->container['startedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startedDate = $startedDate === null ? null : \DateTimeImmutable::createFromInterface($startedDate);
        $this->container['startedDate'] = $startedDate;

        return $this;
    }

    /**
     * The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     *
     * @return string
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): string
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param string $type The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     *
     * @return $this
     */
    public function setType(string $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The identifier of entity this process relates to (e.g. the domain name or contact handle)
     *
     * @return string|null
     */
    public function getIdentifier(): ?string
    {
        
        return $this->container['identifier'];
        
    }

    /**
     * Sets identifier; null unsets it, and it is not sent.
     *
     * @param string|null $identifier The identifier of entity this process relates to (e.g. the domain name or contact handle)
     *
     * @return $this
     */
    public function setIdentifier(?string $identifier): static
    {
        if ($identifier === null) {
            // unset: left out of what is sent
            $this->container['identifier'] = null;
            return $this;
        }
        $this->container['identifier'] = $identifier;

        return $this;
    }

    /**
     * The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     *
     * @return string
     * @throws \LogicException when the model holds no action, which only a model built
     *         without it can lack
     */
    public function getAction(): string
    {
        
        return $this->container['action'] ?? throw new \LogicException(sprintf('this %s holds no action, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets action.
     *
     * @param string $action The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     *
     * @return $this
     */
    public function setAction(string $action): static
    {
        if ($action === null) {
            throw new InvalidArgumentException('action of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['action'] = $action;

        return $this;
    }

    /**
     * The possible resume types for the process
     *
     * @return \RealtimeRegister\Model\ResumeType[]|null
     */
    public function getResumeTypes(): ?array
    {
        
        return $this->container['resumeTypes'];
        
    }

    /**
     * Sets resumeTypes; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ResumeType[]|null $resumeTypes The possible resume types for the process
     *
     * @return $this
     */
    public function setResumeTypes(?array $resumeTypes): static
    {
        if ($resumeTypes === null) {
            // unset: left out of what is sent
            $this->container['resumeTypes'] = null;
            return $this;
        }

        $this->container['resumeTypes'] = $resumeTypes;

        return $this;
    }

    /**
     * The products billed in this process
     *
     * @return \RealtimeRegister\Model\ProcessBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ProcessBillable[]|null $billables The products billed in this process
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
     * The content of the error returned by the process
     *
     * @return \RealtimeRegister\Model\SrsError|null
     */
    public function getError(): ?\RealtimeRegister\Model\SrsError
    {
        
        return $this->container['error'];
        
    }

    /**
     * Sets error; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SrsError|null $error The content of the error returned by the process
     *
     * @return $this
     */
    public function setError(?\RealtimeRegister\Model\SrsError $error): static
    {
        if ($error === null) {
            // unset: left out of what is sent
            $this->container['error'] = null;
            return $this;
        }
        $this->container['error'] = $error;

        return $this;
    }

    /**
     * Status detail of the process, a more detailed explanation why a process is in current status
     *
     * @return string|null
     */
    public function getStatusDetail(): ?string
    {
        
        return $this->container['statusDetail'];
        
    }

    /**
     * Sets statusDetail; null unsets it, and it is not sent.
     *
     * @param string|null $statusDetail Status detail of the process, a more detailed explanation why a process is in current status
     *
     * @return $this
     */
    public function setStatusDetail(?string $statusDetail): static
    {
        if ($statusDetail === null) {
            // unset: left out of what is sent
            $this->container['statusDetail'] = null;
            return $this;
        }
        $this->container['statusDetail'] = $statusDetail;

        return $this;
    }

    /**
     * The type of the command used to start the process, which determines the shape of the command
     *
     * @return string
     * @throws \LogicException when the model holds no commandType, which only a model built
     *         without it can lack
     */
    public function getCommandType(): string
    {
        
        return $this->container['commandType'] ?? throw new \LogicException(sprintf('this %s holds no commandType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets commandType.
     *
     * @param string $commandType The type of the command used to start the process, which determines the shape of the command
     *
     * @return $this
     */
    public function setCommandType(string $commandType): static
    {
        if ($commandType === null) {
            throw new InvalidArgumentException('commandType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['commandType'] = $commandType;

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


