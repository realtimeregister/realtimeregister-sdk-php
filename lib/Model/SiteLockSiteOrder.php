<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listSiteLockSites` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum SiteLockSiteOrder: string
{
    /** By domainName, ascending. */
    case DOMAIN_NAME = 'domainName';
    /** By domainName, descending. */
    case DOMAIN_NAME_DESC = '-domainName';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
    /** By renewalDate, ascending. */
    case RENEWAL_DATE = 'renewalDate';
    /** By renewalDate, descending. */
    case RENEWAL_DATE_DESC = '-renewalDate';
    /** By account, ascending. */
    case ACCOUNT = 'account';
    /** By account, descending. */
    case ACCOUNT_DESC = '-account';
    /** By plan, ascending. */
    case PLAN = 'plan';
    /** By plan, descending. */
    case PLAN_DESC = '-plan';
}

