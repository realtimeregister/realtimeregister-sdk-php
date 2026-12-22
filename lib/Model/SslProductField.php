<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * A field that may be required or optional when ordering an SSL product.
 */
enum SslProductField: string
{
    case DCV = 'dcv';

    case ADDRESS = 'address';

    case POSTAL_CODE = 'postalCode';

    case SAN = 'san';

    case APPROVER = 'approver';

    case ORGANIZATION = 'organization';

    case DEPARTMENT = 'department';

    case CITY = 'city';

    case COC = 'coc';

    case SA_EMAIL = 'saEmail';

    case COUNTRY = 'country';

    case STATE = 'state';

    case DOMAIN_NAME = 'domainName';

    case AUTH_KEY = 'authKey';

    case UNIQUE_VALUE = 'uniqueValue';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


