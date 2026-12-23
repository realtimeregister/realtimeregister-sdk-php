<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The format to download the certificate in:
* `ZIP` - A zip archive holding the certificate and its chain, one directory per server type
* `CRT` - The certificate as PEM text
* `CSR` - The certificate signing request as PEM text
* `PKCS7` - The certificate and its chain as a PKCS#7 container in PEM text
* `CA` - A json array of {Filename, Certificate} entries holding the chain
* `CA_BUNDLE` - The chain as PEM text
* `FULLCHAIN` - The certificate followed by its chain as PEM text
 *
 */
enum CertificateFormat: string
{
    case ZIP = 'ZIP';

    case CRT = 'CRT';

    case CSR = 'CSR';

    case PKCS7 = 'PKCS7';

    case CA = 'CA';

    case CA_BUNDLE = 'CA_BUNDLE';

    case FULLCHAIN = 'FULLCHAIN';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


