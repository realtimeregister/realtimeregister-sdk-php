<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listSiteLockAccounts` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum SiteLockAccountOrder: string
{
    /** By brand, ascending. */
    case BRAND = 'brand';
    /** By brand, descending. */
    case BRAND_DESC = '-brand';
    /** By username, ascending. */
    case USERNAME = 'username';
    /** By username, descending. */
    case USERNAME_DESC = '-username';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
}

