<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listFinancialTransactions` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum FinancialTransactionOrder: string
{
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By date, ascending. */
    case DATE = 'date';
    /** By date, descending. */
    case DATE_DESC = '-date';
    /** By amount, ascending. */
    case AMOUNT = 'amount';
    /** By amount, descending. */
    case AMOUNT_DESC = '-amount';
    /** By processId, ascending. */
    case PROCESS_ID = 'processId';
    /** By processId, descending. */
    case PROCESS_ID_DESC = '-processId';
    /** By processType, ascending. */
    case PROCESS_TYPE = 'processType';
    /** By processType, descending. */
    case PROCESS_TYPE_DESC = '-processType';
    /** By processAction, ascending. */
    case PROCESS_ACTION = 'processAction';
    /** By processAction, descending. */
    case PROCESS_ACTION_DESC = '-processAction';
    /** By processIdentifier, ascending. */
    case PROCESS_IDENTIFIER = 'processIdentifier';
    /** By processIdentifier, descending. */
    case PROCESS_IDENTIFIER_DESC = '-processIdentifier';
    /** By currency, ascending. */
    case CURRENCY = 'currency';
    /** By currency, descending. */
    case CURRENCY_DESC = '-currency';
}

