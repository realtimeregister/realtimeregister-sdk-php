<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of RegistryAccount can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum RegistryAccountFields: string
{
    /** `name`. */
    case NAME = 'name';
    /** `loginName`. */
    case LOGIN_NAME = 'loginName';
    /** `sendWdrpNotifications`. */
    case SEND_WDRP_NOTIFICATIONS = 'sendWdrpNotifications';
    /** `sendErrpNotifications`. */
    case SEND_ERRP_NOTIFICATIONS = 'sendErrpNotifications';
    /** `showRdapReseller`. */
    case SHOW_RDAP_RESELLER = 'showRdapReseller';
    /** `tlds`. */
    case TLDS = 'tlds';
    /** `ianaId`. */
    case IANA_ID = 'ianaId';
    /** `registrarIdentifier`. */
    case REGISTRAR_IDENTIFIER = 'registrarIdentifier';
    /** `registrarSignature`. */
    case REGISTRAR_SIGNATURE = 'registrarSignature';
    /** `renamedHostDomain`. */
    case RENAMED_HOST_DOMAIN = 'renamedHostDomain';
    /** `validationCategory`. */
    case VALIDATION_CATEGORY = 'validationCategory';
    /** `registrantChangeApprovalRequired`. */
    case REGISTRANT_CHANGE_APPROVAL_REQUIRED = 'registrantChangeApprovalRequired';
    /** `registrantChangeTransferLock`. */
    case REGISTRANT_CHANGE_TRANSFER_LOCK = 'registrantChangeTransferLock';
    /** `allowDesignatedAgent`. */
    case ALLOW_DESIGNATED_AGENT = 'allowDesignatedAgent';
    /** `owner`. */
    case OWNER = 'owner';
    /** `registry`. */
    case REGISTRY = 'registry';
}

