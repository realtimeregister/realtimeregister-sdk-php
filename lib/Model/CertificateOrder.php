<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listCertificates` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum CertificateOrder: string
{
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By domainName, ascending. */
    case DOMAIN_NAME = 'domainName';
    /** By domainName, descending. */
    case DOMAIN_NAME_DESC = '-domainName';
    /** By validationType, ascending. */
    case VALIDATION_TYPE = 'validationType';
    /** By validationType, descending. */
    case VALIDATION_TYPE_DESC = '-validationType';
    /** By certificateType, ascending. */
    case CERTIFICATE_TYPE = 'certificateType';
    /** By certificateType, descending. */
    case CERTIFICATE_TYPE_DESC = '-certificateType';
    /** By product, ascending. */
    case PRODUCT = 'product';
    /** By product, descending. */
    case PRODUCT_DESC = '-product';
    /** By organization, ascending. */
    case ORGANIZATION = 'organization';
    /** By organization, descending. */
    case ORGANIZATION_DESC = '-organization';
    /** By department, ascending. */
    case DEPARTMENT = 'department';
    /** By department, descending. */
    case DEPARTMENT_DESC = '-department';
    /** By providerId, ascending. */
    case PROVIDER_ID = 'providerId';
    /** By providerId, descending. */
    case PROVIDER_ID_DESC = '-providerId';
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
    /** By startDate, ascending. */
    case START_DATE = 'startDate';
    /** By startDate, descending. */
    case START_DATE_DESC = '-startDate';
    /** By expiryDate, ascending. */
    case EXPIRY_DATE = 'expiryDate';
    /** By expiryDate, descending. */
    case EXPIRY_DATE_DESC = '-expiryDate';
    /** By subscriptionEndDate, ascending. */
    case SUBSCRIPTION_END_DATE = 'subscriptionEndDate';
    /** By subscriptionEndDate, descending. */
    case SUBSCRIPTION_END_DATE_DESC = '-subscriptionEndDate';
    /** By contact, ascending. */
    case CONTACT = 'contact';
    /** By contact, descending. */
    case CONTACT_DESC = '-contact';
    /** By coc, ascending. */
    case COC = 'coc';
    /** By coc, descending. */
    case COC_DESC = '-coc';
    /** By status, ascending. */
    case STATUS = 'status';
    /** By status, descending. */
    case STATUS_DESC = '-status';
    /** By publicKeyAlgorithm, ascending. */
    case PUBLIC_KEY_ALGORITHM = 'publicKeyAlgorithm';
    /** By publicKeyAlgorithm, descending. */
    case PUBLIC_KEY_ALGORITHM_DESC = '-publicKeyAlgorithm';
    /** By publicKeySize, ascending. */
    case PUBLIC_KEY_SIZE = 'publicKeySize';
    /** By publicKeySize, descending. */
    case PUBLIC_KEY_SIZE_DESC = '-publicKeySize';
    /** By fingerprint, ascending. */
    case FINGERPRINT = 'fingerprint';
    /** By fingerprint, descending. */
    case FINGERPRINT_DESC = '-fingerprint';
    /** By process, ascending. */
    case PROCESS = 'process';
    /** By process, descending. */
    case PROCESS_DESC = '-process';
}

