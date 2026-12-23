<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of SslProduct can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum SslProductFields: string
{
    /** `product`. */
    case PRODUCT = 'product';
    /** `brand`. */
    case BRAND = 'brand';
    /** `name`. */
    case NAME = 'name';
    /** `validationType`. */
    case VALIDATION_TYPE = 'validationType';
    /** `certificateType`. */
    case CERTIFICATE_TYPE = 'certificateType';
    /** `warranty`. */
    case WARRANTY = 'warranty';
    /** `issueTime`. */
    case ISSUE_TIME = 'issueTime';
    /** `includedDomains`. */
    case INCLUDED_DOMAINS = 'includedDomains';
    /** `maxDomains`. */
    case MAX_DOMAINS = 'maxDomains';
    /** `renewalWindow`. */
    case RENEWAL_WINDOW = 'renewalWindow';
    /** `features`. */
    case FEATURES = 'features';
    /** `requiredFields`. */
    case REQUIRED_FIELDS = 'requiredFields';
    /** `optionalFields`. */
    case OPTIONAL_FIELDS = 'optionalFields';
    /** `periods`. */
    case PERIODS = 'periods';
    /** `renewFrom`. */
    case RENEW_FROM = 'renewFrom';
}

