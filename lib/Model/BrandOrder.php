<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listBrands` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum BrandOrder: string
{
    /** By handle, ascending. */
    case HANDLE = 'handle';
    /** By handle, descending. */
    case HANDLE_DESC = '-handle';
    /** By locale, ascending. */
    case LOCALE = 'locale';
    /** By locale, descending. */
    case LOCALE_DESC = '-locale';
    /** By hideOptionalTerms, ascending. */
    case HIDE_OPTIONAL_TERMS = 'hideOptionalTerms';
    /** By hideOptionalTerms, descending. */
    case HIDE_OPTIONAL_TERMS_DESC = '-hideOptionalTerms';
    /** By organization, ascending. */
    case ORGANIZATION = 'organization';
    /** By organization, descending. */
    case ORGANIZATION_DESC = '-organization';
    /** By postalCode, ascending. */
    case POSTAL_CODE = 'postalCode';
    /** By postalCode, descending. */
    case POSTAL_CODE_DESC = '-postalCode';
    /** By city, ascending. */
    case CITY = 'city';
    /** By city, descending. */
    case CITY_DESC = '-city';
    /** By state, ascending. */
    case STATE = 'state';
    /** By state, descending. */
    case STATE_DESC = '-state';
    /** By country, ascending. */
    case COUNTRY = 'country';
    /** By country, descending. */
    case COUNTRY_DESC = '-country';
    /** By contactUrl, ascending. */
    case CONTACT_URL = 'contactUrl';
    /** By contactUrl, descending. */
    case CONTACT_URL_DESC = '-contactUrl';
    /** By url, ascending. */
    case URL = 'url';
    /** By url, descending. */
    case URL_DESC = '-url';
    /** By email, ascending. */
    case EMAIL = 'email';
    /** By email, descending. */
    case EMAIL_DESC = '-email';
    /** By contactEmail, ascending. */
    case CONTACT_EMAIL = 'contactEmail';
    /** By contactEmail, descending. */
    case CONTACT_EMAIL_DESC = '-contactEmail';
    /** By replyToEmail, ascending. */
    case REPLY_TO_EMAIL = 'replyToEmail';
    /** By replyToEmail, descending. */
    case REPLY_TO_EMAIL_DESC = '-replyToEmail';
    /** By voice, ascending. */
    case VOICE = 'voice';
    /** By voice, descending. */
    case VOICE_DESC = '-voice';
    /** By fax, ascending. */
    case FAX = 'fax';
    /** By fax, descending. */
    case FAX_DESC = '-fax';
    /** By privacyContact, ascending. */
    case PRIVACY_CONTACT = 'privacyContact';
    /** By privacyContact, descending. */
    case PRIVACY_CONTACT_DESC = '-privacyContact';
    /** By abuseContact, ascending. */
    case ABUSE_CONTACT = 'abuseContact';
    /** By abuseContact, descending. */
    case ABUSE_CONTACT_DESC = '-abuseContact';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
    /** By spfInvalidSince, ascending. */
    case SPF_INVALID_SINCE = 'spfInvalidSince';
    /** By spfInvalidSince, descending. */
    case SPF_INVALID_SINCE_DESC = '-spfInvalidSince';
    /** By dkimInvalidSince, ascending. */
    case DKIM_INVALID_SINCE = 'dkimInvalidSince';
    /** By dkimInvalidSince, descending. */
    case DKIM_INVALID_SINCE_DESC = '-dkimInvalidSince';
    /** By dkimSelector, ascending. */
    case DKIM_SELECTOR = 'dkimSelector';
    /** By dkimSelector, descending. */
    case DKIM_SELECTOR_DESC = '-dkimSelector';
}

