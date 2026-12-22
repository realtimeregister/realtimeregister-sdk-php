<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Domain can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum DomainFields: string
{
    /** `domainName`. */
    case DOMAIN_NAME = 'domainName';
    /** `contacts`. */
    case CONTACTS = 'contacts';
    /** `keyData`. */
    case KEY_DATA = 'keyData';
    /** `dsData`. */
    case DS_DATA = 'dsData';
    /** `roid`. */
    case ROID = 'roid';
    /** `status`. */
    case STATUS = 'status';
    /** `authcode`. */
    case AUTHCODE = 'authcode';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `lastWdrpNotificationDate`. */
    case LAST_WDRP_NOTIFICATION_DATE = 'lastWdrpNotificationDate';
    /** `lastErrpNotificationDate`. */
    case LAST_ERRP_NOTIFICATION_DATE = 'lastErrpNotificationDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `expiryDate`. */
    case EXPIRY_DATE = 'expiryDate';
    /** `languageCode`. */
    case LANGUAGE_CODE = 'languageCode';
    /** `autoRenew`. */
    case AUTO_RENEW = 'autoRenew';
    /** `privacyContactId`. */
    case PRIVACY_CONTACT_ID = 'privacyContactId';
    /** `autoRenewPeriod`. */
    case AUTO_RENEW_PERIOD = 'autoRenewPeriod';
    /** `premiumCategory`. */
    case PREMIUM_CATEGORY = 'premiumCategory';
    /** `zone`. */
    case ZONE = 'zone';
    /** `registrant`. */
    case REGISTRANT = 'registrant';
    /** `ns`. */
    case NS = 'ns';
    /** `childHosts`. */
    case CHILD_HOSTS = 'childHosts';
    /** `registryAccount`. */
    case REGISTRY_ACCOUNT = 'registryAccount';
    /** `registry`. */
    case REGISTRY = 'registry';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `privacyProtect`. */
    case PRIVACY_PROTECT = 'privacyProtect';
    /** `premium`. */
    case PREMIUM = 'premium';
    /** `gateway`. */
    case GATEWAY = 'gateway';
}

