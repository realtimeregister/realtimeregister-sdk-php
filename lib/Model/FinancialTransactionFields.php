<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of FinancialTransaction can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum FinancialTransactionFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `date`. */
    case DATE = 'date';
    /** `amount`. */
    case AMOUNT = 'amount';
    /** `processId`. */
    case PROCESS_ID = 'processId';
    /** `currency`. */
    case CURRENCY = 'currency';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `processAction`. */
    case PROCESS_ACTION = 'processAction';
    /** `processType`. */
    case PROCESS_TYPE = 'processType';
    /** `processIdentifier`. */
    case PROCESS_IDENTIFIER = 'processIdentifier';
    /** `billables`. */
    case BILLABLES = 'billables';
    /** `chargesPerAccount`. */
    case CHARGES_PER_ACCOUNT = 'chargesPerAccount';
}

