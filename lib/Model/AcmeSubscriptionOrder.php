<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listAcmeSubscriptions` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum AcmeSubscriptionOrder: string
{
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By product, ascending. */
    case PRODUCT = 'product';
    /** By product, descending. */
    case PRODUCT_DESC = '-product';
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
    /** By address, ascending. */
    case ADDRESS = 'address';
    /** By address, descending. */
    case ADDRESS_DESC = '-address';
    /** By status, ascending. */
    case STATUS = 'status';
    /** By status, descending. */
    case STATUS_DESC = '-status';
    /** By country, ascending. */
    case COUNTRY = 'country';
    /** By country, descending. */
    case COUNTRY_DESC = '-country';
    /** By expiryDate, ascending. */
    case EXPIRY_DATE = 'expiryDate';
    /** By expiryDate, descending. */
    case EXPIRY_DATE_DESC = '-expiryDate';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
    /** By period, ascending. */
    case PERIOD = 'period';
    /** By period, descending. */
    case PERIOD_DESC = '-period';
    /** By directoryUrl, ascending. */
    case DIRECTORY_URL = 'directoryUrl';
    /** By directoryUrl, descending. */
    case DIRECTORY_URL_DESC = '-directoryUrl';
    /** By autoRenew, ascending. */
    case AUTO_RENEW = 'autoRenew';
    /** By autoRenew, descending. */
    case AUTO_RENEW_DESC = '-autoRenew';
    /** By orgValidUntil, ascending. */
    case ORG_VALID_UNTIL = 'orgValidUntil';
    /** By orgValidUntil, descending. */
    case ORG_VALID_UNTIL_DESC = '-orgValidUntil';
}

