<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Customer can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum CustomerFields: string
{
    /** `handle`. */
    case HANDLE = 'handle';
    /** `organization`. */
    case ORGANIZATION = 'organization';
    /** `name`. */
    case NAME = 'name';
    /** `gender`. */
    case GENDER = 'gender';
    /** `addressLine`. */
    case ADDRESS_LINE = 'addressLine';
    /** `postalCode`. */
    case POSTAL_CODE = 'postalCode';
    /** `city`. */
    case CITY = 'city';
    /** `state`. */
    case STATE = 'state';
    /** `country`. */
    case COUNTRY = 'country';
    /** `email`. */
    case EMAIL = 'email';
    /** `voice`. */
    case VOICE = 'voice';
    /** `fax`. */
    case FAX = 'fax';
    /** `vatNumber`. */
    case VAT_NUMBER = 'vatNumber';
    /** `coc`. */
    case COC = 'coc';
    /** `active`. */
    case ACTIVE = 'active';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `roles`. */
    case ROLES = 'roles';
    /** `features`. */
    case FEATURES = 'features';
    /** `defaultPrivacyProtectSetting`. */
    case DEFAULT_PRIVACY_PROTECT_SETTING = 'defaultPrivacyProtectSetting';
    /** `abuseContact`. */
    case ABUSE_CONTACT = 'abuseContact';
    /** `dataProtectionOfficer`. */
    case DATA_PROTECTION_OFFICER = 'dataProtectionOfficer';
    /** `gdprRepresentative`. */
    case GDPR_REPRESENTATIVE = 'gdprRepresentative';
    /** `allowInternalTransfer`. */
    case ALLOW_INTERNAL_TRANSFER = 'allowInternalTransfer';
    /** `autoAddClientTransferProhibited`. */
    case AUTO_ADD_CLIENT_TRANSFER_PROHIBITED = 'autoAddClientTransferProhibited';
    /** `pleskAccount`. */
    case PLESK_ACCOUNT = 'pleskAccount';
    /** `webhookSettings`. */
    case WEBHOOK_SETTINGS = 'webhookSettings';
    /** `permissions`. */
    case PERMISSIONS = 'permissions';
}

