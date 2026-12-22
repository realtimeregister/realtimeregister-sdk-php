<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of SiteLockSite can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum SiteLockSiteFields: string
{
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `account`. */
    case ACCOUNT = 'account';
    /** `domainName`. */
    case DOMAIN_NAME = 'domainName';
    /** `plan`. */
    case PLAN = 'plan';
    /** `renewalDate`. */
    case RENEWAL_DATE = 'renewalDate';
    /** `addOns`. */
    case ADD_ONS = 'addOns';
    /** `customer`. */
    case CUSTOMER = 'customer';
}

