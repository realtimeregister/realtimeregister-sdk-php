<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listProviderDowntimeWindows` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum ProviderDowntimeWindowOrder: string
{
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By startDate, ascending. */
    case START_DATE = 'startDate';
    /** By startDate, descending. */
    case START_DATE_DESC = '-startDate';
    /** By endDate, ascending. */
    case END_DATE = 'endDate';
    /** By endDate, descending. */
    case END_DATE_DESC = '-endDate';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
}

