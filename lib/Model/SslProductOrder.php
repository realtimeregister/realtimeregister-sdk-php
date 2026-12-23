<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listSslProducts` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum SslProductOrder: string
{
    /** By product, ascending. */
    case PRODUCT = 'product';
    /** By product, descending. */
    case PRODUCT_DESC = '-product';
    /** By brand, ascending. */
    case BRAND = 'brand';
    /** By brand, descending. */
    case BRAND_DESC = '-brand';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
    /** By validationType, ascending. */
    case VALIDATION_TYPE = 'validationType';
    /** By validationType, descending. */
    case VALIDATION_TYPE_DESC = '-validationType';
    /** By certificateType, ascending. */
    case CERTIFICATE_TYPE = 'certificateType';
    /** By certificateType, descending. */
    case CERTIFICATE_TYPE_DESC = '-certificateType';
    /** By warranty, ascending. */
    case WARRANTY = 'warranty';
    /** By warranty, descending. */
    case WARRANTY_DESC = '-warranty';
    /** By issueTime, ascending. */
    case ISSUE_TIME = 'issueTime';
    /** By issueTime, descending. */
    case ISSUE_TIME_DESC = '-issueTime';
    /** By includedDomains, ascending. */
    case INCLUDED_DOMAINS = 'includedDomains';
    /** By includedDomains, descending. */
    case INCLUDED_DOMAINS_DESC = '-includedDomains';
    /** By maxDomains, ascending. */
    case MAX_DOMAINS = 'maxDomains';
    /** By maxDomains, descending. */
    case MAX_DOMAINS_DESC = '-maxDomains';
}

