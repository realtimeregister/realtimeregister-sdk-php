<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The IDN standard the TLD applies:
* `IDNA2003` - IDNA2003
* `IDNA2008` - IDNA2008
* `UTS46` - UTS46
* `UTS46_2003` - UTS46 in 2003 mode
* `UTS46_2003_TRANSITIONAL` - UTS46 in 2003 transitional mode
* `IDNT` - IDNT
 *
 */
enum IdnType: string
{
    case IDNA2003 = 'IDNA2003';

    case IDNA2008 = 'IDNA2008';

    case UTS46 = 'UTS46';

    case UTS46_2003 = 'UTS46_2003';

    case UTS46_2003_TRANSITIONAL = 'UTS46_2003_TRANSITIONAL';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


