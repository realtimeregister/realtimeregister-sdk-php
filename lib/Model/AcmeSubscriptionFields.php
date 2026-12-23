<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of AcmeSubscription can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum AcmeSubscriptionFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `provider`. */
    case PROVIDER = 'provider';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `product`. */
    case PRODUCT = 'product';
    /** `organization`. */
    case ORGANIZATION = 'organization';
    /** `address`. */
    case ADDRESS = 'address';
    /** `city`. */
    case CITY = 'city';
    /** `state`. */
    case STATE = 'state';
    /** `postalCode`. */
    case POSTAL_CODE = 'postalCode';
    /** `country`. */
    case COUNTRY = 'country';
    /** `approver`. */
    case APPROVER = 'approver';
    /** `expiryDate`. */
    case EXPIRY_DATE = 'expiryDate';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `period`. */
    case PERIOD = 'period';
    /** `directoryUrl`. */
    case DIRECTORY_URL = 'directoryUrl';
    /** `autoRenew`. */
    case AUTO_RENEW = 'autoRenew';
    /** `orgValidUntil`. */
    case ORG_VALID_UNTIL = 'orgValidUntil';
    /** `status`. */
    case STATUS = 'status';
    /** `domainNames`. */
    case DOMAIN_NAMES = 'domainNames';
}

