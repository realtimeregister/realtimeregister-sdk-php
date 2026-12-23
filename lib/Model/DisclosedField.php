<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * A contact field whose public disclosure can be controlled.
 */
enum DisclosedField: string
{
    case REGISTRY_CONTACT_ID = 'registryContactId';

    case EMAIL = 'email';

    case NAME = 'name';

    case ORGANIZATION = 'organization';

    case ADDRESS_LINE = 'addressLine';

    case CITY = 'city';

    case POSTAL_CODE = 'postalCode';

    case VOICE = 'voice';

    case FAX = 'fax';

    case COUNTRY = 'country';

    case STATE = 'state';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


