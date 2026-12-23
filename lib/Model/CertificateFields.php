<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Certificate can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum CertificateFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `provider`. */
    case PROVIDER = 'provider';
    /** `contact`. */
    case CONTACT = 'contact';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `validationType`. */
    case VALIDATION_TYPE = 'validationType';
    /** `certificateType`. */
    case CERTIFICATE_TYPE = 'certificateType';
    /** `product`. */
    case PRODUCT = 'product';
    /** `csr`. */
    case CSR = 'csr';
    /** `domainName`. */
    case DOMAIN_NAME = 'domainName';
    /** `organization`. */
    case ORGANIZATION = 'organization';
    /** `department`. */
    case DEPARTMENT = 'department';
    /** `addressLine`. */
    case ADDRESS_LINE = 'addressLine';
    /** `city`. */
    case CITY = 'city';
    /** `state`. */
    case STATE = 'state';
    /** `postalCode`. */
    case POSTAL_CODE = 'postalCode';
    /** `country`. */
    case COUNTRY = 'country';
    /** `coc`. */
    case COC = 'coc';
    /** `properties`. */
    case PROPERTIES = 'properties';
    /** `providerId`. */
    case PROVIDER_ID = 'providerId';
    /** `process`. */
    case PROCESS = 'process';
    /** `expiryDate`. */
    case EXPIRY_DATE = 'expiryDate';
    /** `startDate`. */
    case START_DATE = 'startDate';
    /** `subscriptionEndDate`. */
    case SUBSCRIPTION_END_DATE = 'subscriptionEndDate';
    /** `san`. */
    case SAN = 'san';
    /** `status`. */
    case STATUS = 'status';
    /** `publicKeyAlgorithm`. */
    case PUBLIC_KEY_ALGORITHM = 'publicKeyAlgorithm';
    /** `publicKeySize`. */
    case PUBLIC_KEY_SIZE = 'publicKeySize';
    /** `certificate`. */
    case CERTIFICATE = 'certificate';
    /** `fingerprint`. */
    case FINGERPRINT = 'fingerprint';
}

