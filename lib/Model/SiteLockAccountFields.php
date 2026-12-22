<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of SiteLockAccount can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum SiteLockAccountFields: string
{
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `brand`. */
    case BRAND = 'brand';
    /** `username`. */
    case USERNAME = 'username';
    /** `sites`. */
    case SITES = 'sites';
}

