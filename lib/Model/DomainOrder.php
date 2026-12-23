<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listDomains` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum DomainOrder: string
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
    /** By expiryDate, ascending. */
    case EXPIRY_DATE = 'expiryDate';
    /** By expiryDate, descending. */
    case EXPIRY_DATE_DESC = '-expiryDate';
    /** By registrant, ascending. */
    case REGISTRANT = 'registrant';
    /** By registrant, descending. */
    case REGISTRANT_DESC = '-registrant';
    /** By brand, ascending. */
    case BRAND = 'brand';
    /** By brand, descending. */
    case BRAND_DESC = '-brand';
    /** By autoRenew, ascending. */
    case AUTO_RENEW = 'autoRenew';
    /** By autoRenew, descending. */
    case AUTO_RENEW_DESC = '-autoRenew';
    /** By languageCode, ascending. */
    case LANGUAGE_CODE = 'languageCode';
    /** By languageCode, descending. */
    case LANGUAGE_CODE_DESC = '-languageCode';
    /** By tld, ascending. */
    case TLD = 'tld';
    /** By tld, descending. */
    case TLD_DESC = '-tld';
    /** By sld, ascending. */
    case SLD = 'sld';
    /** By sld, descending. */
    case SLD_DESC = '-sld';
    /** By registryAccount, ascending. */
    case REGISTRY_ACCOUNT = 'registryAccount';
    /** By registryAccount, descending. */
    case REGISTRY_ACCOUNT_DESC = '-registryAccount';
    /** By registry, ascending. */
    case REGISTRY = 'registry';
    /** By registry, descending. */
    case REGISTRY_DESC = '-registry';
    /** By zone, ascending. */
    case ZONE = 'zone';
    /** By zone, descending. */
    case ZONE_DESC = '-zone';
    /** By template, ascending. */
    case TEMPLATE = 'template';
    /** By template, descending. */
    case TEMPLATE_DESC = '-template';
}

