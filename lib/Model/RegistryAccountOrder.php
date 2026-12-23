<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listRegistryAccounts` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum RegistryAccountOrder: string
{
    /** By registry, ascending. */
    case REGISTRY = 'registry';
    /** By registry, descending. */
    case REGISTRY_DESC = '-registry';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
    /** By loginName, ascending. */
    case LOGIN_NAME = 'loginName';
    /** By loginName, descending. */
    case LOGIN_NAME_DESC = '-loginName';
    /** By sendWdrpNotifications, ascending. */
    case SEND_WDRP_NOTIFICATIONS = 'sendWdrpNotifications';
    /** By sendWdrpNotifications, descending. */
    case SEND_WDRP_NOTIFICATIONS_DESC = '-sendWdrpNotifications';
    /** By sendErrpNotifications, ascending. */
    case SEND_ERRP_NOTIFICATIONS = 'sendErrpNotifications';
    /** By sendErrpNotifications, descending. */
    case SEND_ERRP_NOTIFICATIONS_DESC = '-sendErrpNotifications';
    /** By showRdapReseller, ascending. */
    case SHOW_RDAP_RESELLER = 'showRdapReseller';
    /** By showRdapReseller, descending. */
    case SHOW_RDAP_RESELLER_DESC = '-showRdapReseller';
    /** By ianaId, ascending. */
    case IANA_ID = 'ianaId';
    /** By ianaId, descending. */
    case IANA_ID_DESC = '-ianaId';
    /** By registrarIdentifier, ascending. */
    case REGISTRAR_IDENTIFIER = 'registrarIdentifier';
    /** By registrarIdentifier, descending. */
    case REGISTRAR_IDENTIFIER_DESC = '-registrarIdentifier';
    /** By registrarSignature, ascending. */
    case REGISTRAR_SIGNATURE = 'registrarSignature';
    /** By registrarSignature, descending. */
    case REGISTRAR_SIGNATURE_DESC = '-registrarSignature';
    /** By renamedHostDomain, ascending. */
    case RENAMED_HOST_DOMAIN = 'renamedHostDomain';
    /** By renamedHostDomain, descending. */
    case RENAMED_HOST_DOMAIN_DESC = '-renamedHostDomain';
    /** By validationCategory, ascending. */
    case VALIDATION_CATEGORY = 'validationCategory';
    /** By validationCategory, descending. */
    case VALIDATION_CATEGORY_DESC = '-validationCategory';
    /** By registrantChangeApprovalRequired, ascending. */
    case REGISTRANT_CHANGE_APPROVAL_REQUIRED = 'registrantChangeApprovalRequired';
    /** By registrantChangeApprovalRequired, descending. */
    case REGISTRANT_CHANGE_APPROVAL_REQUIRED_DESC = '-registrantChangeApprovalRequired';
    /** By registrantChangeTransferLock, ascending. */
    case REGISTRANT_CHANGE_TRANSFER_LOCK = 'registrantChangeTransferLock';
    /** By registrantChangeTransferLock, descending. */
    case REGISTRANT_CHANGE_TRANSFER_LOCK_DESC = '-registrantChangeTransferLock';
    /** By allowDesignatedAgent, ascending. */
    case ALLOW_DESIGNATED_AGENT = 'allowDesignatedAgent';
    /** By allowDesignatedAgent, descending. */
    case ALLOW_DESIGNATED_AGENT_DESC = '-allowDesignatedAgent';
    /** By owner, ascending. */
    case OWNER = 'owner';
    /** By owner, descending. */
    case OWNER_DESC = '-owner';
}

