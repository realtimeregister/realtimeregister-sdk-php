<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listContacts` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum ContactOrder: string
{
    /** By handle, ascending. */
    case HANDLE = 'handle';
    /** By handle, descending. */
    case HANDLE_DESC = '-handle';
    /** By organization, ascending. */
    case ORGANIZATION = 'organization';
    /** By organization, descending. */
    case ORGANIZATION_DESC = '-organization';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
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
    /** By email, ascending. */
    case EMAIL = 'email';
    /** By email, descending. */
    case EMAIL_DESC = '-email';
    /** By voice, ascending. */
    case VOICE = 'voice';
    /** By voice, descending. */
    case VOICE_DESC = '-voice';
    /** By fax, ascending. */
    case FAX = 'fax';
    /** By fax, descending. */
    case FAX_DESC = '-fax';
    /** By brand, ascending. */
    case BRAND = 'brand';
    /** By brand, descending. */
    case BRAND_DESC = '-brand';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
}

