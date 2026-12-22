<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Brand can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum BrandFields: string
{
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `handle`. */
    case HANDLE = 'handle';
    /** `organization`. */
    case ORGANIZATION = 'organization';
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
    /** `contactEmail`. */
    case CONTACT_EMAIL = 'contactEmail';
    /** `replyToEmail`. */
    case REPLY_TO_EMAIL = 'replyToEmail';
    /** `contactUrl`. */
    case CONTACT_URL = 'contactUrl';
    /** `url`. */
    case URL = 'url';
    /** `voice`. */
    case VOICE = 'voice';
    /** `fax`. */
    case FAX = 'fax';
    /** `privacyContact`. */
    case PRIVACY_CONTACT = 'privacyContact';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `locale`. */
    case LOCALE = 'locale';
    /** `abuseContact`. */
    case ABUSE_CONTACT = 'abuseContact';
    /** `hideOptionalTerms`. */
    case HIDE_OPTIONAL_TERMS = 'hideOptionalTerms';
    /** `spfInvalidSince`. */
    case SPF_INVALID_SINCE = 'spfInvalidSince';
    /** `dkimInvalidSince`. */
    case DKIM_INVALID_SINCE = 'dkimInvalidSince';
    /** `missingMailRecordSince`. */
    case MISSING_MAIL_RECORD_SINCE = 'missingMailRecordSince';
    /** `dkimSelector`. */
    case DKIM_SELECTOR = 'dkimSelector';
}

