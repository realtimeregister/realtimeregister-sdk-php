<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Type of document provided as proof during contact validation.
 */
enum ContactVerificationProof: string
{
    case LOG_RECORD = 'LOG_RECORD';

    case ID_CARD = 'ID_CARD';

    case PASSPORT = 'PASSPORT';

    case POPULATION_REGISTER = 'POPULATION_REGISTER';

    case RESIDENCE_PERMIT = 'RESIDENCE_PERMIT';

    case DRIVERS_LICENCE = 'DRIVERS_LICENCE';

    case COMPANY_REGISTER = 'COMPANY_REGISTER';

    case COMPANY_STATEMENT = 'COMPANY_STATEMENT';

    case BANK_ACCOUNT = 'BANK_ACCOUNT';

    case ONLINE_PAYMENT_ACCOUNT = 'ONLINE_PAYMENT_ACCOUNT';

    case UTILITY_ACCOUNT = 'UTILITY_ACCOUNT';

    case BANK_STATEMENT = 'BANK_STATEMENT';

    case TAX_STATEMENT = 'TAX_STATEMENT';

    case ADDRESS_DATABASE = 'ADDRESS_DATABASE';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


