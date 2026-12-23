<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Api;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use InvalidArgumentException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RealtimeRegister\ApiException;
use RealtimeRegister\ApiResponse;
use RealtimeRegister\Configuration;
use RealtimeRegister\Exception\TransportException;
use RealtimeRegister\HeaderSelector;
use RealtimeRegister\ObjectSerializer;

/**
 * The ssl operations of the Realtime Register api: `$client->ssl` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class SslApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'decodeCsr' => [
            'type' => '\RealtimeRegister\Model\CsrInfoResponse',
            'success' => [200 => '\RealtimeRegister\Model\CsrInfoResponse', ],
        ],
        'downloadCertificate' => [
            'type' => 'string',
            'success' => [200 => 'string', ],
        ],
        'generateAuthKey' => [
            'type' => '\RealtimeRegister\Model\AuthKeyResponse',
            'success' => [200 => '\RealtimeRegister\Model\AuthKeyResponse', ],
        ],
        'getCertificate' => [
            'type' => '\RealtimeRegister\Model\Certificate',
            'success' => [200 => '\RealtimeRegister\Model\Certificate', ],
        ],
        'getSslProduct' => [
            'type' => '\RealtimeRegister\Model\SslProduct',
            'success' => [200 => '\RealtimeRegister\Model\SslProduct', ],
        ],
        'importCertificate' => [
            'type' => null,
            'success' => [201 => null, ],
        ],
        'listCertificates' => [
            'type' => '\RealtimeRegister\Model\CertificatesList',
            'success' => [200 => '\RealtimeRegister\Model\CertificatesList', ],
        ],
        'listDcvEmailAddresses' => [
            'type' => 'string[]',
            'success' => [200 => 'string[]', ],
        ],
        'listSslProducts' => [
            'type' => '\RealtimeRegister\Model\SslProductsList',
            'success' => [200 => '\RealtimeRegister\Model\SslProductsList', ],
        ],
        'reissueCertificate' => [
            'type' => '\RealtimeRegister\Model\CertificateResponse',
            'success' => [201 => '\RealtimeRegister\Model\CertificateResponse', 202 => '\RealtimeRegister\Model\CertificateResponse', ],
        ],
        'renewCertificate' => [
            'type' => '\RealtimeRegister\Model\CertificateResponse',
            'success' => [201 => '\RealtimeRegister\Model\CertificateResponse', 202 => '\RealtimeRegister\Model\CertificateResponse', ],
        ],
        'requestCertificate' => [
            'type' => '\RealtimeRegister\Model\CertificateResponse',
            'success' => [201 => '\RealtimeRegister\Model\CertificateResponse', 202 => '\RealtimeRegister\Model\CertificateResponse', ],
        ],
        'revokeCertificate' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'scheduleValidationCall' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'sendSubscriberAgreement' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
    ];

    /**
     * @internal built by \RealtimeRegister\RealtimeRegisterClient, which gives every api object
     *     the same http client, configuration and cache
     */
    public function __construct(
        private readonly ClientInterface $client,
        private readonly Configuration $config,
        private readonly ?\Psr\SimpleCache\CacheInterface $cache = null,
    ) {
    }

    /**
     * Decode CSR
     *
     * Used to decode a Certificate Signing Request.
     *
     * @param \RealtimeRegister\Model\DecodeCsrCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/decodeCsr/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\CsrInfoResponse
     */
    public function decodeCsr(
        \RealtimeRegister\Model\DecodeCsrCommand $command,
    ): \RealtimeRegister\Model\CsrInfoResponse {
        $response = $this->send('decodeCsr', $this->decodeCsrRequest($command));
        return $response->getData();
    }

    /**
     * decodeCsr(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\DecodeCsrCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/decodeCsr/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CsrInfoResponse>
     */
    public function decodeCsrWithHttpInfo(
        \RealtimeRegister\Model\DecodeCsrCommand $command,
    ): ApiResponse {
        return $this->send('decodeCsr', $this->decodeCsrRequest($command));
    }

    /**
     * decodeCsr(), sent without waiting: the promise resolves to what decodeCsr()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\DecodeCsrCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/decodeCsr/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function decodeCsrAsync(
        \RealtimeRegister\Model\DecodeCsrCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('decodeCsr', $this->decodeCsrRequest($command))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * decodeCsrWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\DecodeCsrCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/decodeCsr/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function decodeCsrAsyncWithHttpInfo(
        \RealtimeRegister\Model\DecodeCsrCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('decodeCsr', $this->decodeCsrRequest($command));
    }

    /**
     * The request of decodeCsr, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function decodeCsrRequest(
        \RealtimeRegister\Model\DecodeCsrCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/ssl/decodecsr';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\DecodeCsrCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('decodeCsr: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Download
     *
     * Used to download a certificate
     *
     * Returns bytes: the api sends them base64 encoded and this method hands back the
     * decoded binary string, ready to write to a file as is.
     * The api's description of its answer: The certificate in the requested format, base64 encoded. ZIP decodes to a zip archive holding the certificate and its chain, one directory per server type; CRT, CSR, PKCS7, CA_BUNDLE and FULLCHAIN to PEM text; CA to a json array of {Filename, Certificate} entries.
     * A body that is not base64 throws an ApiException; downloadCertificateWithHttpInfo() keeps
     * the base64 text as the wire carried it.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\CertificateFormat|null $format The format to download the certificate in
     * @link https://realtimeregister.com/docs/api/ssl/downloadCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return string
     */
    public function downloadCertificate(
        int $certificateId,
        ?\RealtimeRegister\Model\CertificateFormat $format = null,
    ): string {
        $response = $this->send('downloadCertificate', $this->downloadCertificateRequest($certificateId, $format));
        // the wire carries the bytes base64 encoded: the caller gets the bytes themselves,
        // downloadCertificateWithHttpInfo() keeps the wire text
        return ObjectSerializer::decodeByteResponse($response);
    }

    /**
     * downloadCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\CertificateFormat|null $format The format to download the certificate in
     * @link https://realtimeregister.com/docs/api/ssl/downloadCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<string>
     */
    public function downloadCertificateWithHttpInfo(
        int $certificateId,
        ?\RealtimeRegister\Model\CertificateFormat $format = null,
    ): ApiResponse {
        return $this->send('downloadCertificate', $this->downloadCertificateRequest($certificateId, $format));
    }

    /**
     * downloadCertificate(), sent without waiting: the promise resolves to what downloadCertificate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\CertificateFormat|null $format The format to download the certificate in
     * @link https://realtimeregister.com/docs/api/ssl/downloadCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function downloadCertificateAsync(
        int $certificateId,
        ?\RealtimeRegister\Model\CertificateFormat $format = null,
    ): PromiseInterface {
        return $this->sendAsync('downloadCertificate', $this->downloadCertificateRequest($certificateId, $format))
            ->then(static function (ApiResponse $response) {
                return ObjectSerializer::decodeByteResponse($response);
            });
    }

    /**
     * downloadCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\CertificateFormat|null $format The format to download the certificate in
     * @link https://realtimeregister.com/docs/api/ssl/downloadCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function downloadCertificateAsyncWithHttpInfo(
        int $certificateId,
        ?\RealtimeRegister\Model\CertificateFormat $format = null,
    ): PromiseInterface {
        return $this->sendAsync('downloadCertificate', $this->downloadCertificateRequest($certificateId, $format));
    }

    /**
     * The request of downloadCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function downloadCertificateRequest(
        int $certificateId,
        ?\RealtimeRegister\Model\CertificateFormat $format = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($certificateId, $format);
        $resourcePath = '/ssl/certificates/{certificateId}/download';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $format?->value,
            'format',
            false
        ));
        $resourcePath = str_replace(
            '{certificateId}',
            ObjectSerializer::toPathValue($certificateId, 'certificateId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/octet-stream', 'application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Generate authKey
     *
     * Used to generate an authKey for immediate issuance certificates.
     *
     * @param \RealtimeRegister\Model\GenerateAuthKeyCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/generateAuthKey/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\AuthKeyResponse
     */
    public function generateAuthKey(
        \RealtimeRegister\Model\GenerateAuthKeyCommand $command,
    ): \RealtimeRegister\Model\AuthKeyResponse {
        $response = $this->send('generateAuthKey', $this->generateAuthKeyRequest($command));
        return $response->getData();
    }

    /**
     * generateAuthKey(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\GenerateAuthKeyCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/generateAuthKey/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\AuthKeyResponse>
     */
    public function generateAuthKeyWithHttpInfo(
        \RealtimeRegister\Model\GenerateAuthKeyCommand $command,
    ): ApiResponse {
        return $this->send('generateAuthKey', $this->generateAuthKeyRequest($command));
    }

    /**
     * generateAuthKey(), sent without waiting: the promise resolves to what generateAuthKey()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\GenerateAuthKeyCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/generateAuthKey/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function generateAuthKeyAsync(
        \RealtimeRegister\Model\GenerateAuthKeyCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('generateAuthKey', $this->generateAuthKeyRequest($command))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * generateAuthKeyWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\GenerateAuthKeyCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/generateAuthKey/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function generateAuthKeyAsyncWithHttpInfo(
        \RealtimeRegister\Model\GenerateAuthKeyCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('generateAuthKey', $this->generateAuthKeyRequest($command));
    }

    /**
     * The request of generateAuthKey, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function generateAuthKeyRequest(
        \RealtimeRegister\Model\GenerateAuthKeyCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/ssl/authkey';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\GenerateAuthKeyCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('generateAuthKey: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get
     *
     * Used to get information about a certificate
     *
     * @param int $certificateId The certificate ID
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Certificate
     */
    public function getCertificate(
        int $certificateId,
    ): \RealtimeRegister\Model\Certificate {
        $response = $this->send('getCertificate', $this->getCertificateRequest($certificateId, null));
        return $response->getData();
    }

    /**
     * getCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $certificateId The certificate ID
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Certificate>
     */
    public function getCertificateWithHttpInfo(
        int $certificateId,
    ): ApiResponse {
        return $this->send('getCertificate', $this->getCertificateRequest($certificateId, null));
    }

    /**
     * getCertificate(), sent without waiting: the promise resolves to what getCertificate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $certificateId The certificate ID
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCertificateAsync(
        int $certificateId,
    ): PromiseInterface {
        return $this->sendAsync('getCertificate', $this->getCertificateRequest($certificateId, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $certificateId The certificate ID
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCertificateAsyncWithHttpInfo(
        int $certificateId,
    ): PromiseInterface {
        return $this->sendAsync('getCertificate', $this->getCertificateRequest($certificateId, null));
    }

    /**
     * getCertificate() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseCertificate: \RealtimeRegister\Model\Certificate with every
     * property optional. getCertificate() answers the whole model, its required properties
     * non-null.
     *
     * @param int $certificateId The certificate ID
     * @param non-empty-list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getCertificateSparse(
        int $certificateId,
        array $fields,
    ): \RealtimeRegister\Model\SparseCertificate {
        return $this->getCertificateSparseWithHttpInfo(certificateId: $certificateId, fields: $fields)->getData();
    }

    /**
     * getCertificateSparse(), with the status code and the response headers.
     *
     * @param int $certificateId The certificate ID
     * @param non-empty-list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/ssl/getCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseCertificate>
     */
    public function getCertificateSparseWithHttpInfo(
        int $certificateId,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getCertificateSparse requires a fields selection; getCertificate answers the whole model');
        }
        return $this->send('getCertificate', $this->getCertificateRequest($certificateId, $fields), '\RealtimeRegister\Model\SparseCertificate');
    }

    /**
     * The request of getCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getCertificateRequest(
        int $certificateId,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($certificateId, $fields);
        $resourcePath = '/ssl/certificates/{certificateId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\CertificateFields::class);
        $resourcePath = str_replace(
            '{certificateId}',
            ObjectSerializer::toPathValue($certificateId, 'certificateId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get SSL Product
     *
     * Used to get information about a SSL product
     *
     * @param string $product SSL product identifier
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SslProduct
     */
    public function getSslProduct(
        string $product,
    ): \RealtimeRegister\Model\SslProduct {
        $response = $this->send('getSslProduct', $this->getSslProductRequest($product, null));
        return $response->getData();
    }

    /**
     * getSslProduct(), with the status code and the response headers next to the decoded body.
     *
     * @param string $product SSL product identifier
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SslProduct>
     */
    public function getSslProductWithHttpInfo(
        string $product,
    ): ApiResponse {
        return $this->send('getSslProduct', $this->getSslProductRequest($product, null));
    }

    /**
     * getSslProduct(), sent without waiting: the promise resolves to what getSslProduct()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $product SSL product identifier
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSslProductAsync(
        string $product,
    ): PromiseInterface {
        return $this->sendAsync('getSslProduct', $this->getSslProductRequest($product, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getSslProductWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $product SSL product identifier
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSslProductAsyncWithHttpInfo(
        string $product,
    ): PromiseInterface {
        return $this->sendAsync('getSslProduct', $this->getSslProductRequest($product, null));
    }

    /**
     * getSslProduct() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSslProduct: \RealtimeRegister\Model\SslProduct with every
     * property optional. getSslProduct() answers the whole model, its required properties
     * non-null.
     *
     * @param string $product SSL product identifier
     * @param non-empty-list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getSslProductSparse(
        string $product,
        array $fields,
    ): \RealtimeRegister\Model\SparseSslProduct {
        return $this->getSslProductSparseWithHttpInfo(product: $product, fields: $fields)->getData();
    }

    /**
     * getSslProductSparse(), with the status code and the response headers.
     *
     * @param string $product SSL product identifier
     * @param non-empty-list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/ssl/getSslProduct/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSslProduct>
     */
    public function getSslProductSparseWithHttpInfo(
        string $product,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getSslProductSparse requires a fields selection; getSslProduct answers the whole model');
        }
        return $this->send('getSslProduct', $this->getSslProductRequest($product, $fields), '\RealtimeRegister\Model\SparseSslProduct');
    }

    /**
     * getSslProduct(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain getSslProduct() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param string $product SSL product identifier
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\SslProduct
     */
    public function getSslProductCached(
        string $product,
    ): \RealtimeRegister\Model\SslProduct {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'getSslProduct', $product),
            '\RealtimeRegister\Model\SslProduct',
            86400,
            fn () => $this->getSslProduct(product: $product, )
        );
    }

    /**
     * The request of getSslProduct, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getSslProductRequest(
        string $product,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($product, $fields);
        $resourcePath = '/ssl/products/{product}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SslProductFields::class);
        $resourcePath = str_replace(
            '{product}',
            ObjectSerializer::toPathValue($product, 'product'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Import SSL certificate
     *
     * Existing SSL certificates can be imported when migrating to Realtime Register. This can help maintain a complete
     * overview of your certificates.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param \RealtimeRegister\Model\ImportCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/importCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function importCertificate(
        \RealtimeRegister\Model\ImportCertificateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('importCertificate', $this->importCertificateRequest($command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * importCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\ImportCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/importCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function importCertificateWithHttpInfo(
        \RealtimeRegister\Model\ImportCertificateCommand $command,
    ): ApiResponse {
        return $this->send('importCertificate', $this->importCertificateRequest($command));
    }

    /**
     * importCertificate(), sent without waiting: the promise resolves to what importCertificate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\ImportCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/importCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function importCertificateAsync(
        \RealtimeRegister\Model\ImportCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('importCertificate', $this->importCertificateRequest($command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * importCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\ImportCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/importCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function importCertificateAsyncWithHttpInfo(
        \RealtimeRegister\Model\ImportCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('importCertificate', $this->importCertificateRequest($command));
    }

    /**
     * The request of importCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function importCertificateRequest(
        \RealtimeRegister\Model\ImportCertificateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/ssl/import';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        // this command carries the customer in its body; fill in the client's when the
        // caller left it unset, and never overwrite - or demand a client-level customer
        // for - one they set themselves
        if ($command->getCustomer() === null) {
            $command = (clone $command)->setCustomer($this->config->requireCustomer());
        }
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\ImportCertificateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('importCertificate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List certificates
     *
     * Used to list and search certificates.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name                | Type                | Sortable |
     * | ------------------- | ------------------- | -------- |
     * | id                  | Integer             | ✓        |
     * | domainName          | String              | ✓        |
     * | validationType      | Enum                | ✓        |
     * | certificateType     | Enum                | ✓        |
     * | product             | String              | ✓        |
     * | organization        | String              | ✓        |
     * | department          | String              | ✓        |
     * | providerId          | String              | ✓        |
     * | postalCode          | String              | ✓        |
     * | city                | String              | ✓        |
     * | state               | String              | ✓        |
     * | country             | String              | ✓        |
     * | startDate           | Timestamp           | ✓        |
     * | expiryDate          | Timestamp           | ✓        |
     * | subscriptionEndDate | Timestamp           | ✓        |
     * | contact             | String              | ✓        |
     * | coc                 | String              | ✓        |
     * | status              | Enum                | ✓        |
     * | publicKeyAlgorithm  | Enum                | ✓        |
     * | publicKeySize       | Integer             | ✓        |
     * | fingerprint         | String              | ✓        |
     * | process             | Integer             | ✓        |
     * | addressLine         | List <String> |          |
     * | san                 | List <String> |          |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\CertificateFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\CertificateOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\CertificatesList
     */
    public function listCertificates(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\CertificatesList {
        $response = $this->send('listCertificates', $this->listCertificatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listCertificates(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CertificatesList>
     */
    public function listCertificatesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listCertificates', $this->listCertificatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listCertificates(), sent without waiting: the promise resolves to what listCertificates()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listCertificatesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listCertificates', $this->listCertificatesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listCertificatesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listCertificatesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listCertificates', $this->listCertificatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listCertificates() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseCertificatesList: \RealtimeRegister\Model\CertificatesList with every
     * property optional. listCertificates() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listCertificatesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseCertificatesList {
        return $this->listCertificatesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listCertificatesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listCertificates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseCertificatesList>
     */
    public function listCertificatesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listCertificatesSparse requires a fields selection; listCertificates answers the whole model');
        }
        return $this->send('listCertificates', $this->listCertificatesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseCertificatesList');
    }

    /**
     * How many records listCertificates() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countCertificates(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listCertificates(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listCertificates: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listCertificates(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listCertificates()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Certificate>>
     */
    public function listCertificatesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listCertificates(...$parameters), $arguments);
    }

    /**
     * Every Certificate of every page of listCertificates(), one at a time: the pages of
     * listCertificatesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Certificate>
     */
    public function listCertificatesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listCertificatesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listCertificates() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseCertificate.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseCertificate>
     */
    public function exportCertificates(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportCertificates requires a fields selection');
        }
        yield from $this->streamExport(
            'listCertificates',
            $this->listCertificatesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseCertificate'
        );
    }

    /**
     * Every record listCertificates() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\CertificateFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CertificateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\CertificateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportCertificatesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listCertificates',
            $sink,
            $this->listCertificatesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listCertificates, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listCertificatesRequest(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listCertificates must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listCertificates must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listCertificates must be at least 0');
        }
        $resourcePath = '/ssl/certificates';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\CertificateFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\CertificateOrder::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $offset,
            'offset',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit',
            false
        ));
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\CertificateFields::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $total,
            'total',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $export,
            'export',
            false
        ));

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List DCV email addresses
     *
     * Used to get a list of the email addresses that can be used for email based domain control validation
     *
     * @param string $domainName The domain name
     * @param string|null $product The product to get the email addresses for, this determines the certificate authority that is asked
     * @link https://realtimeregister.com/docs/api/ssl/listDcvEmailAddresses/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return string[]
     */
    public function listDcvEmailAddresses(
        string $domainName,
        ?string $product = null,
    ): array {
        $response = $this->send('listDcvEmailAddresses', $this->listDcvEmailAddressesRequest($domainName, $product));
        return $response->getData();
    }

    /**
     * listDcvEmailAddresses(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param string|null $product The product to get the email addresses for, this determines the certificate authority that is asked
     * @link https://realtimeregister.com/docs/api/ssl/listDcvEmailAddresses/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<string[]>
     */
    public function listDcvEmailAddressesWithHttpInfo(
        string $domainName,
        ?string $product = null,
    ): ApiResponse {
        return $this->send('listDcvEmailAddresses', $this->listDcvEmailAddressesRequest($domainName, $product));
    }

    /**
     * listDcvEmailAddresses(), sent without waiting: the promise resolves to what listDcvEmailAddresses()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param string|null $product The product to get the email addresses for, this determines the certificate authority that is asked
     * @link https://realtimeregister.com/docs/api/ssl/listDcvEmailAddresses/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDcvEmailAddressesAsync(
        string $domainName,
        ?string $product = null,
    ): PromiseInterface {
        return $this->sendAsync('listDcvEmailAddresses', $this->listDcvEmailAddressesRequest($domainName, $product))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listDcvEmailAddressesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param string|null $product The product to get the email addresses for, this determines the certificate authority that is asked
     * @link https://realtimeregister.com/docs/api/ssl/listDcvEmailAddresses/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDcvEmailAddressesAsyncWithHttpInfo(
        string $domainName,
        ?string $product = null,
    ): PromiseInterface {
        return $this->sendAsync('listDcvEmailAddresses', $this->listDcvEmailAddressesRequest($domainName, $product));
    }

    /**
     * The request of listDcvEmailAddresses, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listDcvEmailAddressesRequest(
        string $domainName,
        ?string $product = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $product);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of listDcvEmailAddresses is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of listDcvEmailAddresses is shorter than 3 characters');
        }
        $resourcePath = '/ssl/dcvemailaddresslist/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $product,
            'product',
            false
        ));
        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List SSL Products
     *
     * Used to list ssl products.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name            | Type                 | Sortable |
     * | --------------- | -------------------- | -------- |
     * | product         | String               | ✓        |
     * | brand           | String               | ✓        |
     * | name            | String               | ✓        |
     * | validationType  | Enum                 | ✓        |
     * | certificateType | Enum                 | ✓        |
     * | features        | List <Enum>    |          |
     * | periods         | List <Integer> |          |
     * | renewFrom       | List <String>  |          |
     * | warranty        | Integer              | ✓        |
     * | issueTime       | String               | ✓        |
     * | includedDomains | Integer              | ✓        |
     * | maxDomains      | Integer              | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\SslProductFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\SslProductOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SslProductsList
     */
    public function listSslProducts(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SslProductsList {
        $response = $this->send('listSslProducts', $this->listSslProductsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listSslProducts(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SslProductsList>
     */
    public function listSslProductsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listSslProducts', $this->listSslProductsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSslProducts(), sent without waiting: the promise resolves to what listSslProducts()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSslProductsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSslProducts', $this->listSslProductsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listSslProductsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSslProductsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSslProducts', $this->listSslProductsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSslProducts() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSslProductsList: \RealtimeRegister\Model\SslProductsList with every
     * property optional. listSslProducts() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listSslProductsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseSslProductsList {
        return $this->listSslProductsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listSslProductsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/ssl/listSslProducts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSslProductsList>
     */
    public function listSslProductsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listSslProductsSparse requires a fields selection; listSslProducts answers the whole model');
        }
        return $this->send('listSslProducts', $this->listSslProductsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseSslProductsList');
    }

    /**
     * How many records listSslProducts() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countSslProducts(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listSslProducts(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listSslProducts: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listSslProducts(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listSslProducts()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\SslProduct>>
     */
    public function listSslProductsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listSslProducts(...$parameters), $arguments);
    }

    /**
     * Every SslProduct of every page of listSslProducts(), one at a time: the pages of
     * listSslProductsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\SslProduct>
     */
    public function listSslProductsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listSslProductsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listSslProducts() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseSslProduct.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseSslProduct>
     */
    public function exportSslProducts(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportSslProducts requires a fields selection');
        }
        yield from $this->streamExport(
            'listSslProducts',
            $this->listSslProductsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseSslProduct'
        );
    }

    /**
     * Every record listSslProducts() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\SslProductFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportSslProductsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listSslProducts',
            $sink,
            $this->listSslProductsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * listSslProducts(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain listSslProducts() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SslProductFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SslProductOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\SslProductsList
     */
    public function listSslProductsCached(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SslProductsList {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'listSslProducts', $filter, $order, $offset, $limit, $q, $total),
            '\RealtimeRegister\Model\SslProductsList',
            86400,
            fn () => $this->listSslProducts(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, )
        );
    }

    /**
     * The request of listSslProducts, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listSslProductsRequest(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listSslProducts must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listSslProducts must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listSslProducts must be at least 0');
        }
        $resourcePath = '/ssl/products';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\SslProductFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\SslProductOrder::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $offset,
            'offset',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit',
            false
        ));
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SslProductFields::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $total,
            'total',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $export,
            'export',
            false
        ));

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Reissue
     *
     * Used to reissue a certificate
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\ReissueCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/reissueCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function reissueCertificate(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('reissueCertificate', $this->reissueCertificateRequest($certificateId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * reissueCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\ReissueCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/reissueCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function reissueCertificateWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): ApiResponse {
        return $this->send('reissueCertificate', $this->reissueCertificateRequest($certificateId, $command));
    }

    /**
     * reissueCertificate(), sent without waiting: the promise resolves to what reissueCertificate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\ReissueCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/reissueCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function reissueCertificateAsync(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('reissueCertificate', $this->reissueCertificateRequest($certificateId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * reissueCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\ReissueCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/reissueCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function reissueCertificateAsyncWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('reissueCertificate', $this->reissueCertificateRequest($certificateId, $command));
    }

    /**
     * What reissueCertificate() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\ReissueCertificateCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function reissueCertificateAsQuote(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->reissueCertificateRequest($certificateId, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('reissueCertificate', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of reissueCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function reissueCertificateRequest(
        int $certificateId,
        \RealtimeRegister\Model\ReissueCertificateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($certificateId, $command);
        $resourcePath = '/ssl/certificates/{certificateId}/reissue';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{certificateId}',
            ObjectSerializer::toPathValue($certificateId, 'certificateId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\ReissueCertificateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('reissueCertificate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Renew
     *
     * Used to renew a certificate that is about to expire
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RenewCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/renewCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function renewCertificate(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('renewCertificate', $this->renewCertificateRequest($certificateId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * renewCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RenewCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/renewCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function renewCertificateWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): ApiResponse {
        return $this->send('renewCertificate', $this->renewCertificateRequest($certificateId, $command));
    }

    /**
     * renewCertificate(), sent without waiting: the promise resolves to what renewCertificate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RenewCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/renewCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewCertificateAsync(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewCertificate', $this->renewCertificateRequest($certificateId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * renewCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RenewCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/renewCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewCertificateAsyncWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewCertificate', $this->renewCertificateRequest($certificateId, $command));
    }

    /**
     * What renewCertificate() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RenewCertificateCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function renewCertificateAsQuote(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->renewCertificateRequest($certificateId, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('renewCertificate', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of renewCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function renewCertificateRequest(
        int $certificateId,
        \RealtimeRegister\Model\RenewCertificateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($certificateId, $command);
        $resourcePath = '/ssl/certificates/{certificateId}/renew';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{certificateId}',
            ObjectSerializer::toPathValue($certificateId, 'certificateId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RenewCertificateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('renewCertificate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Request
     *
     * Used to request a certificate
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param \RealtimeRegister\Model\RequestCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/requestCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function requestCertificate(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('requestCertificate', $this->requestCertificateRequest($command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * requestCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\RequestCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/requestCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CertificateResponse>
     */
    public function requestCertificateWithHttpInfo(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): ApiResponse {
        return $this->send('requestCertificate', $this->requestCertificateRequest($command));
    }

    /**
     * requestCertificate(), sent without waiting: the promise resolves to what requestCertificate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\RequestCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/requestCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function requestCertificateAsync(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('requestCertificate', $this->requestCertificateRequest($command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * requestCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\RequestCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/requestCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function requestCertificateAsyncWithHttpInfo(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('requestCertificate', $this->requestCertificateRequest($command));
    }

    /**
     * What requestCertificate() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param \RealtimeRegister\Model\RequestCertificateCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function requestCertificateAsQuote(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->requestCertificateRequest($command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('requestCertificate', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of requestCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function requestCertificateRequest(
        \RealtimeRegister\Model\RequestCertificateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/ssl/certificates';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        // this command carries the customer in its body; fill in the client's when the
        // caller left it unset, and never overwrite - or demand a client-level customer
        // for - one they set themselves
        if ($command->getCustomer() === null) {
            $command = (clone $command)->setCustomer($this->config->requireCustomer());
        }
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RequestCertificateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('requestCertificate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Revoke
     *
     * Used to revoke a certificate
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RevokeCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/revokeCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function revokeCertificate(
        int $certificateId,
        \RealtimeRegister\Model\RevokeCertificateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('revokeCertificate', $this->revokeCertificateRequest($certificateId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * revokeCertificate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RevokeCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/revokeCertificate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function revokeCertificateWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\RevokeCertificateCommand $command,
    ): ApiResponse {
        return $this->send('revokeCertificate', $this->revokeCertificateRequest($certificateId, $command));
    }

    /**
     * revokeCertificate(), sent without waiting: the promise resolves to what revokeCertificate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RevokeCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/revokeCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function revokeCertificateAsync(
        int $certificateId,
        \RealtimeRegister\Model\RevokeCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('revokeCertificate', $this->revokeCertificateRequest($certificateId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * revokeCertificateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $certificateId The certificate ID
     * @param \RealtimeRegister\Model\RevokeCertificateCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/revokeCertificate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function revokeCertificateAsyncWithHttpInfo(
        int $certificateId,
        \RealtimeRegister\Model\RevokeCertificateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('revokeCertificate', $this->revokeCertificateRequest($certificateId, $command));
    }

    /**
     * The request of revokeCertificate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function revokeCertificateRequest(
        int $certificateId,
        \RealtimeRegister\Model\RevokeCertificateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($certificateId, $command);
        $resourcePath = '/ssl/certificates/{certificateId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{certificateId}',
            ObjectSerializer::toPathValue($certificateId, 'certificateId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RevokeCertificateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('revokeCertificate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'DELETE',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Schedule validation call
     *
     * Used to schedule a validation call. This call is only available for Sectigo products.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\ScheduleValidationCallCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/scheduleValidationCall/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return void
     */
    public function scheduleValidationCall(
        int $processId,
        \RealtimeRegister\Model\ScheduleValidationCallCommand $command,
    ): void {
        $response = $this->send('scheduleValidationCall', $this->scheduleValidationCallRequest($processId, $command));
    }

    /**
     * scheduleValidationCall(), with the status code and the response headers next to the decoded body.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\ScheduleValidationCallCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/scheduleValidationCall/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function scheduleValidationCallWithHttpInfo(
        int $processId,
        \RealtimeRegister\Model\ScheduleValidationCallCommand $command,
    ): ApiResponse {
        return $this->send('scheduleValidationCall', $this->scheduleValidationCallRequest($processId, $command));
    }

    /**
     * scheduleValidationCall(), sent without waiting: the promise resolves to what scheduleValidationCall()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\ScheduleValidationCallCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/scheduleValidationCall/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function scheduleValidationCallAsync(
        int $processId,
        \RealtimeRegister\Model\ScheduleValidationCallCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('scheduleValidationCall', $this->scheduleValidationCallRequest($processId, $command))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * scheduleValidationCallWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\ScheduleValidationCallCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/scheduleValidationCall/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function scheduleValidationCallAsyncWithHttpInfo(
        int $processId,
        \RealtimeRegister\Model\ScheduleValidationCallCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('scheduleValidationCall', $this->scheduleValidationCallRequest($processId, $command));
    }

    /**
     * The request of scheduleValidationCall, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function scheduleValidationCallRequest(
        int $processId,
        \RealtimeRegister\Model\ScheduleValidationCallCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($processId, $command);
        $resourcePath = '/processes/{processId}/schedule-validation-call';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{processId}',
            ObjectSerializer::toPathValue($processId, 'processId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\ScheduleValidationCallCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('scheduleValidationCall: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Send subscriber agreement
     *
     * Used to send a subscriber agreement for a certificate. This call is only available for Sectigo products.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\SendSubscriberAgreementCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/sendSubscriberAgreement/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return void
     */
    public function sendSubscriberAgreement(
        int $processId,
        \RealtimeRegister\Model\SendSubscriberAgreementCommand $command,
    ): void {
        $response = $this->send('sendSubscriberAgreement', $this->sendSubscriberAgreementRequest($processId, $command));
    }

    /**
     * sendSubscriberAgreement(), with the status code and the response headers next to the decoded body.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\SendSubscriberAgreementCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/sendSubscriberAgreement/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function sendSubscriberAgreementWithHttpInfo(
        int $processId,
        \RealtimeRegister\Model\SendSubscriberAgreementCommand $command,
    ): ApiResponse {
        return $this->send('sendSubscriberAgreement', $this->sendSubscriberAgreementRequest($processId, $command));
    }

    /**
     * sendSubscriberAgreement(), sent without waiting: the promise resolves to what sendSubscriberAgreement()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\SendSubscriberAgreementCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/sendSubscriberAgreement/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function sendSubscriberAgreementAsync(
        int $processId,
        \RealtimeRegister\Model\SendSubscriberAgreementCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('sendSubscriberAgreement', $this->sendSubscriberAgreementRequest($processId, $command))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * sendSubscriberAgreementWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $processId The process ID
     * @param \RealtimeRegister\Model\SendSubscriberAgreementCommand $command
     * @link https://realtimeregister.com/docs/api/ssl/sendSubscriberAgreement/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function sendSubscriberAgreementAsyncWithHttpInfo(
        int $processId,
        \RealtimeRegister\Model\SendSubscriberAgreementCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('sendSubscriberAgreement', $this->sendSubscriberAgreementRequest($processId, $command));
    }

    /**
     * The request of sendSubscriberAgreement, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function sendSubscriberAgreementRequest(
        int $processId,
        \RealtimeRegister\Model\SendSubscriberAgreementCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($processId, $command);
        $resourcePath = '/processes/{processId}/send-subscriber-agreement';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{processId}',
            ObjectSerializer::toPathValue($processId, 'processId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\SendSubscriberAgreementCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('sendSubscriberAgreement: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Sends a request of $operation and reads a success as $as: the operation's own type, or
     * the Sparse one a selection answers with.
     *
     * @return ApiResponse<mixed>
     */
    private function send(string $operation, RequestInterface $request, ?string $as = null): ApiResponse
    {
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure($operation, $e);
        }
        return $this->answer($operation, $request, $response, $as);
    }

    /**
     * send(), without waiting.
     */
    private function sendAsync(string $operation, RequestInterface $request): PromiseInterface
    {
        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                fn (ResponseInterface $response) => $this->answer($operation, $request, $response),
                function ($reason) use ($operation) {
                    throw $reason instanceof TransferException ? $this->failure($operation, $reason) : $reason;
                }
            );
    }

    /**
     * The answer of $operation read as $as, or as the type RESPONSES gives its status; an error
     * status (a guzzle told not to throw on one hands it back) thrown as error() makes it.
     *
     * @return ApiResponse<mixed>
     */
    private function answer(string $operation, RequestInterface $request, ResponseInterface $response, ?string $as = null): ApiResponse
    {
        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode > 299) {
            throw $this->error(
                sprintf('[%d] %s %s', $statusCode, $request->getMethod(), $request->getUri()->getPath()),
                $statusCode,
                $response->getHeaders(),
                (string) $response->getBody()
            );
        }
        $responses = self::RESPONSES[$operation];
        // a success the spec declares without a body, although the operation has one for
        // another status: nothing to decode, and the command did not fail
        $type = array_key_exists($statusCode, $responses['success']) ? $responses['success'][$statusCode] : $responses['type'];
        if ($responses['type'] === null || $type === null) {
            return new ApiResponse(null, $statusCode, $response->getHeaders());
        }
        return $this->handleResponseWithDataType($as ?? $type, $request, $response);
    }

    /**
     * What a call of $operation raises when guzzle did not hand back an answer: the exception
     * of the error status the api answered, or a TransportException when the answer did not
     * come back whole - none at all, or a head whose body broke off, which curl reports with
     * the 2xx it had read attached.
     */
    private function failure(string $operation, TransferException $e): ApiException
    {
        if (!$e instanceof BadResponseException) {
            return $this->transportError($e, $operation);
        }
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        return $this->error(
            sprintf('[%d] %s %s', $statusCode, $e->getRequest()->getMethod(), $e->getRequest()->getUri()->getPath()),
            $statusCode,
            $response->getHeaders(),
            (string) $response->getBody()
        );
    }

    /**
     * The exception for an error status, raised the same way by every method of every
     * operation.
     *
     * A body that reads as the api's SrsError is the exception class of its `type`, on any
     * status - declared by the operation or not: a 503 ProviderUnavailable on a command that
     * declares no 503 is a ProviderUnavailableException. Any other body - empty, not json, or
     * json without the error's `type`, such as a proxy's html page - is no api error: a plain
     * ApiException with the status, headers and raw body, and no model. Every error model the
     * spec declares is an SrsError, so reading such a body as the one declared for its status
     * would only give a model without the type and message it requires.
     *
     * @param string[][]|null $headers
     */
    private function error(string $message, int $statusCode, ?array $headers, ?string $body): ApiException
    {
        return \RealtimeRegister\Exception\ExceptionFactory::fromBody($message, $statusCode, $headers, $body)
            ?? new ApiException($message, $statusCode, $headers, $body);
    }

    /**
     * Sends the request of an export, asking for the body as a stream - which is also what
     * gives it the export deadline: the client's deadline middleware reads `stream` as the
     * mark of an export, and only the export methods set it.
     */
    private function sendStreamed(string $operation, RequestInterface $request): ResponseInterface
    {
        try {
            return $this->client->send($request, [RequestOptions::STREAM => true] + $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure($operation, $e);
        }
    }

    /**
     * The rows of an export, each read as $rowType off the response as the loop asks for it.
     * The export ends at the `]` closing its `entities`; a body that ends before it throws
     * once the rows that came are handed over.
     *
     * @return \Generator<int, mixed>
     */
    private function streamExport(string $operation, RequestInterface $request, string $rowType): \Generator
    {
        $response = $this->sendStreamed($operation, $request);
        $body = $response->getBody();
        $elements = \RealtimeRegister\Pagination::streamEntities($body);
        for ($started = false; ; $started = true) {
            try {
                if ($started) {
                    $elements->next();
                }
                if (!$elements->valid()) {
                    return;
                }
                $element = $elements->current();
            } catch (\RuntimeException $e) {
                // a dropped or stalled stream: guzzle says only "Unable to read from stream"
                throw $this->transportError($e, $operation);
            } catch (\JsonException $e) {
                // a body that ended early, or a row that is not json
                try {
                    $read = $body->tell();
                } catch (\RuntimeException) {
                    $read = false;
                }
                throw $this->cutShort($operation, $response, $read) ?? new ApiException(
                    sprintf('the answer to %s %s is not json: %s', $request->getMethod(), $request->getUri()->getPath(), $e->getMessage()),
                    $response->getStatusCode(),
                    $response->getHeaders(),
                    null,
                    $e
                );
            }
            try {
                $row = ObjectSerializer::deserialize($element, $rowType);
            } catch (\Exception $e) {
                // a row holding a value of another type than its model declares
                throw new ApiException($e->getMessage(), $response->getStatusCode(), $response->getHeaders(), null, $e);
            }
            // outside the try: whatever the caller's loop body throws is theirs
            yield $row;
        }
    }

    /**
     * Copies the body of an export to $sink as it arrives, and answers the bytes written.
     *
     * @param resource $sink
     */
    private function copyExport(string $operation, $sink, RequestInterface $request): int
    {
        $response = $this->sendStreamed($operation, $request);
        $body = $response->getBody();
        $written = 0;
        $json = [0, false, false, false];
        $ended = false;
        while (true) {
            try {
                $chunk = $body->eof() ? '' : $body->read(65536);
            } catch (\RuntimeException $e) {
                // a dropped or stalled stream: guzzle says only "Unable to read from stream"
                throw $this->transportError($e, $operation);
            }
            if ($chunk === '') {
                break;
            }
            $ended = \RealtimeRegister\Pagination::followJson($chunk, $json);
            // fwrite() can take part of a chunk (a full disk, a pipe): what is left goes again,
            // and a write that takes nothing is the sink refusing
            while ($chunk !== '') {
                error_clear_last();
                $count = @fwrite($sink, $chunk);
                if ($count === false || $count === 0) {
                    throw new \RuntimeException(sprintf(
                        '%s: the sink refused the export after %d bytes: %s',
                        $operation,
                        $written,
                        error_get_last()['message'] ?? 'it took nothing'
                    ));
                }
                $written += $count;
                $chunk = (string) substr($chunk, $count);
            }
        }
        $cut = $this->cutShort($operation, $response, $written);
        if ($cut !== null) {
            throw $cut;
        }
        if (!$ended) {
            // the error of the parsed export for a body that ended early
            throw new ApiException(
                sprintf('the answer to %s %s is not json: the body ended before the json it opened was closed', $request->getMethod(), $request->getUri()->getPath()),
                $response->getStatusCode(),
                $response->getHeaders()
            );
        }
        return $written;
    }

    /**
     * The TransportException of a body that ended after $read bytes, short of the
     * Content-Length its head promised, or null when it did not.
     */
    private function cutShort(string $operation, ResponseInterface $response, int|false $read): ?TransportException
    {
        $promised = $response->getHeaderLine('Content-Length');
        if ($promised === '' || $read === false || $read >= (int) $promised) {
            return null;
        }
        return $this->transportError(
            new \RuntimeException("the connection closed after {$read} of the {$promised} bytes it promised"),
            $operation
        );
    }

    /**
     * The answer of a `*Cached` method: the entry under $key, read as $type, or what $fetch
     * answers, kept for $ttl seconds as json. An entry that does not read - not json, not a
     * $type - is a miss, and the api answers in its place.
     */
    private function cached(string $key, string $type, int $ttl, callable $fetch): mixed
    {
        $cache = $this->cache ?? throw new \LogicException('this api object was built without a cache');
        $hit = $cache->get($key);
        if (is_string($hit)) {
            try {
                $value = ObjectSerializer::deserialize(json_decode($hit, false, 512, JSON_THROW_ON_ERROR), $type);
                if ($value !== null) {
                    return $value;
                }
            } catch (\Exception) {
                // read again from the api below, which also replaces the entry
            }
        }
        $result = $fetch();
        $cache->set($key, json_encode(ObjectSerializer::sanitizeForSerialization($result, $type)), $ttl);
        return $result;
    }

    /**
     * What a call raises when no answer came back: a refused connection, a failed DNS lookup
     * or TLS handshake, a deadline that ran out, a stream that dropped or stalled.
     */
    private function transportError(\Throwable $e, string $operation): TransportException
    {
        return new TransportException("{$operation}: no answer from the api: {$e->getMessage()}", $e);
    }

    /**
     * The guzzle options of a call: the debug transcript, when the configuration asks for one.
     *
     * @return array<string, mixed>
     */
    private function createHttpClientOption(): array
    {
        $options = [];
        if ($this->config->getDebug()) {
            // not guzzle's `debug` option, which is curl's verbose output - every header as
            // sent, the api key included, with no way to leave one out
            $debugFile = $this->config->getDebugFile();
            $options[RequestOptions::ON_STATS] = static function (\GuzzleHttp\TransferStats $stats) use ($debugFile): void {
                if (file_put_contents($debugFile, ObjectSerializer::debugTranscript($stats), FILE_APPEND) === false) {
                    throw new \RuntimeException('Failed to write the debug file: ' . $debugFile);
                }
            };
        }
        return $options;
    }

    /**
     * @return ApiResponse<mixed>
     */
    private function handleResponseWithDataType(string $dataType, RequestInterface $request, ResponseInterface $response): ApiResponse
    {
        $content = (string) $response->getBody();
        if ($dataType !== 'string') {
            try {
                $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw new ApiException(
                    sprintf('the answer to %s %s is not json', $request->getMethod(), $request->getUri()->getPath()),
                    $response->getStatusCode(),
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }
        }

        try {
            $data = ObjectSerializer::deserialize($content, $dataType, []);
        } catch (\Exception $e) {
            // an answer without a property its type requires, or holding a value of another
            // type than it declares: the exception carries the response
            throw new ApiException(
                $e->getMessage(),
                $response->getStatusCode(),
                $response->getHeaders(),
                (string) $response->getBody(),
                $e
            );
        }
        return new ApiResponse($data, $response->getStatusCode(), $response->getHeaders());
    }
}
