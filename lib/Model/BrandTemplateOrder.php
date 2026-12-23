<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listBrandTemplates` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum BrandTemplateOrder: string
{
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
    /** By subject, ascending. */
    case SUBJECT = 'subject';
    /** By subject, descending. */
    case SUBJECT_DESC = '-subject';
    /** By text, ascending. */
    case TEXT = 'text';
    /** By text, descending. */
    case TEXT_DESC = '-text';
    /** By html, ascending. */
    case HTML = 'html';
    /** By html, descending. */
    case HTML_DESC = '-html';
}

