<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Contact can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum ContactFields: string
{
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `brand`. */
    case BRAND = 'brand';
    /** `handle`. */
    case HANDLE = 'handle';
    /** `organization`. */
    case ORGANIZATION = 'organization';
    /** `name`. */
    case NAME = 'name';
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
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `validations`. */
    case VALIDATIONS = 'validations';
    /** `verifications`. */
    case VERIFICATIONS = 'verifications';
    /** `disclosedFields`. */
    case DISCLOSED_FIELDS = 'disclosedFields';
    /** `registries`. */
    case REGISTRIES = 'registries';
    /** `registryAccounts`. */
    case REGISTRY_ACCOUNTS = 'registryAccounts';
    /** `properties`. */
    case PROPERTIES = 'properties';
}

