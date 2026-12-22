<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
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
 * The brands operations of the Realtime Register api: `$client->brands` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class BrandsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'createBrand' => [
            'type' => null,
            'success' => [201 => null, 202 => null, ],
        ],
        'deleteBrand' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'getBrand' => [
            'type' => '\RealtimeRegister\Model\Brand',
            'success' => [200 => '\RealtimeRegister\Model\Brand', ],
        ],
        'getBrandTemplate' => [
            'type' => '\RealtimeRegister\Model\BrandTemplate',
            'success' => [200 => '\RealtimeRegister\Model\BrandTemplate', ],
        ],
        'listBrandTemplates' => [
            'type' => '\RealtimeRegister\Model\BrandTemplatesList',
            'success' => [200 => '\RealtimeRegister\Model\BrandTemplatesList', ],
        ],
        'listBrands' => [
            'type' => '\RealtimeRegister\Model\BrandsList',
            'success' => [200 => '\RealtimeRegister\Model\BrandsList', ],
        ],
        'listLocales' => [
            'type' => '\RealtimeRegister\Model\Locale[]',
            'success' => [200 => '\RealtimeRegister\Model\Locale[]', ],
        ],
        'previewBrandTemplate' => [
            'type' => '\RealtimeRegister\Model\BrandTemplatePreview',
            'success' => [200 => '\RealtimeRegister\Model\BrandTemplatePreview', ],
        ],
        'updateBrand' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'updateBrandTemplate' => [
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
     * Create Brand
     *
     * Used to create a new brand
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\CreateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/createBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createBrand(
        string $handle,
        \RealtimeRegister\Model\CreateBrandCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createBrand', $this->createBrandRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createBrand(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\CreateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/createBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createBrandWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\CreateBrandCommand $command,
    ): ApiResponse {
        return $this->send('createBrand', $this->createBrandRequest($handle, $command));
    }

    /**
     * createBrand(), sent without waiting: the promise resolves to what createBrand()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\CreateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/createBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createBrandAsync(
        string $handle,
        \RealtimeRegister\Model\CreateBrandCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createBrand', $this->createBrandRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createBrandWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\CreateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/createBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createBrandAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\CreateBrandCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createBrand', $this->createBrandRequest($handle, $command));
    }

    /**
     * The request of createBrand, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createBrandRequest(
        string $handle,
        \RealtimeRegister\Model\CreateBrandCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of createBrand is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of createBrand is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateBrandCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createBrand: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Delete Brand
     *
     * Used to delete a brand
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/deleteBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteBrand(
        string $handle,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteBrand', $this->deleteBrandRequest($handle));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteBrand(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/deleteBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteBrandWithHttpInfo(
        string $handle,
    ): ApiResponse {
        return $this->send('deleteBrand', $this->deleteBrandRequest($handle));
    }

    /**
     * deleteBrand(), sent without waiting: the promise resolves to what deleteBrand()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/deleteBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteBrandAsync(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('deleteBrand', $this->deleteBrandRequest($handle))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteBrandWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/deleteBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteBrandAsyncWithHttpInfo(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('deleteBrand', $this->deleteBrandRequest($handle));
    }

    /**
     * The request of deleteBrand, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteBrandRequest(
        string $handle,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of deleteBrand is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of deleteBrand is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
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
     * Get Brand
     *
     * Used to get a brand
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Brand
     */
    public function getBrand(
        string $handle,
    ): \RealtimeRegister\Model\Brand {
        $response = $this->send('getBrand', $this->getBrandRequest($handle, null));
        return $response->getData();
    }

    /**
     * getBrand(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Brand>
     */
    public function getBrandWithHttpInfo(
        string $handle,
    ): ApiResponse {
        return $this->send('getBrand', $this->getBrandRequest($handle, null));
    }

    /**
     * getBrand(), sent without waiting: the promise resolves to what getBrand()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getBrandAsync(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('getBrand', $this->getBrandRequest($handle, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getBrandWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The brand handle
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getBrandAsyncWithHttpInfo(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('getBrand', $this->getBrandRequest($handle, null));
    }

    /**
     * getBrand() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseBrand: \RealtimeRegister\Model\Brand with every
     * property optional. getBrand() answers the whole model, its required properties
     * non-null.
     *
     * @param string $handle The brand handle
     * @param non-empty-list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getBrandSparse(
        string $handle,
        array $fields,
    ): \RealtimeRegister\Model\SparseBrand {
        return $this->getBrandSparseWithHttpInfo(handle: $handle, fields: $fields)->getData();
    }

    /**
     * getBrandSparse(), with the status code and the response headers.
     *
     * @param string $handle The brand handle
     * @param non-empty-list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/brands/getBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseBrand>
     */
    public function getBrandSparseWithHttpInfo(
        string $handle,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getBrandSparse requires a fields selection; getBrand answers the whole model');
        }
        return $this->send('getBrand', $this->getBrandRequest($handle, $fields), '\RealtimeRegister\Model\SparseBrand');
    }

    /**
     * The request of getBrand, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getBrandRequest(
        string $handle,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $fields);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of getBrand is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of getBrand is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\BrandFields::class);
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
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
     * Get Brand template
     *
     * Used to retrieve a brand's template
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\BrandTemplate
     */
    public function getBrandTemplate(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
    ): \RealtimeRegister\Model\BrandTemplate {
        $response = $this->send('getBrandTemplate', $this->getBrandTemplateRequest($brand, $name, null));
        return $response->getData();
    }

    /**
     * getBrandTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\BrandTemplate>
     */
    public function getBrandTemplateWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
    ): ApiResponse {
        return $this->send('getBrandTemplate', $this->getBrandTemplateRequest($brand, $name, null));
    }

    /**
     * getBrandTemplate(), sent without waiting: the promise resolves to what getBrandTemplate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getBrandTemplateAsync(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
    ): PromiseInterface {
        return $this->sendAsync('getBrandTemplate', $this->getBrandTemplateRequest($brand, $name, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getBrandTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getBrandTemplateAsyncWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
    ): PromiseInterface {
        return $this->sendAsync('getBrandTemplate', $this->getBrandTemplateRequest($brand, $name, null));
    }

    /**
     * getBrandTemplate() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseBrandTemplate: \RealtimeRegister\Model\BrandTemplate with every
     * property optional. getBrandTemplate() answers the whole model, its required properties
     * non-null.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param non-empty-list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getBrandTemplateSparse(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        array $fields,
    ): \RealtimeRegister\Model\SparseBrandTemplate {
        return $this->getBrandTemplateSparseWithHttpInfo(brand: $brand, name: $name, fields: $fields)->getData();
    }

    /**
     * getBrandTemplateSparse(), with the status code and the response headers.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param non-empty-list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/brands/getBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseBrandTemplate>
     */
    public function getBrandTemplateSparseWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getBrandTemplateSparse requires a fields selection; getBrandTemplate answers the whole model');
        }
        return $this->send('getBrandTemplate', $this->getBrandTemplateRequest($brand, $name, $fields), '\RealtimeRegister\Model\SparseBrandTemplate');
    }

    /**
     * The request of getBrandTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getBrandTemplateRequest(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($brand, $name, $fields);
        if (strlen($brand) > 40) {
            throw new InvalidArgumentException('$brand of getBrandTemplate is longer than 40 characters');
        }
        if (strlen($brand) < 3) {
            throw new InvalidArgumentException('$brand of getBrandTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{brand}/templates/{name}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\BrandTemplateFields::class);
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{brand}',
            ObjectSerializer::toPathValue($brand, 'brand'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{name}',
            ObjectSerializer::toPathValue($name->value, 'name'),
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
     * List brand templates
     *
     * Used to list and search a brand's templates.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name    | Type   | Sortable |
     * | ------- | ------ | -------- |
     * | name    | Enum   | ✓        |
     * | subject | String | ✓        |
     * | text    | String | ✓        |
     * | html    | String | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\BrandTemplateFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\BrandTemplateOrder.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\BrandTemplatesList
     */
    public function listBrandTemplates(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\BrandTemplatesList {
        $response = $this->send('listBrandTemplates', $this->listBrandTemplatesRequest($brand, $filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listBrandTemplates(), with the status code and the response headers next to the decoded body.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\BrandTemplatesList>
     */
    public function listBrandTemplatesWithHttpInfo(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listBrandTemplates', $this->listBrandTemplatesRequest($brand, $filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listBrandTemplates(), sent without waiting: the promise resolves to what listBrandTemplates()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listBrandTemplatesAsync(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listBrandTemplates', $this->listBrandTemplatesRequest($brand, $filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listBrandTemplatesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listBrandTemplatesAsyncWithHttpInfo(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listBrandTemplates', $this->listBrandTemplatesRequest($brand, $filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listBrandTemplates() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseBrandTemplatesList: \RealtimeRegister\Model\BrandTemplatesList with every
     * property optional. listBrandTemplates() answers the whole model, its required properties
     * non-null.
     *
     * @param string $brand The handle of the brand
     * @param non-empty-list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listBrandTemplatesSparse(
        string $brand,
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseBrandTemplatesList {
        return $this->listBrandTemplatesSparseWithHttpInfo(brand: $brand, filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listBrandTemplatesSparse(), with the status code and the response headers.
     *
     * @param string $brand The handle of the brand
     * @param non-empty-list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrandTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseBrandTemplatesList>
     */
    public function listBrandTemplatesSparseWithHttpInfo(
        string $brand,
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listBrandTemplatesSparse requires a fields selection; listBrandTemplates answers the whole model');
        }
        return $this->send('listBrandTemplates', $this->listBrandTemplatesRequest($brand, $filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseBrandTemplatesList');
    }

    /**
     * How many records listBrandTemplates() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countBrandTemplates(string $brand, ?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listBrandTemplates(brand: $brand, filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listBrandTemplates: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listBrandTemplates(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listBrandTemplates()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\BrandTemplate>>
     */
    public function listBrandTemplatesPages(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['brand' => $brand, 'filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listBrandTemplates(...$parameters), $arguments);
    }

    /**
     * Every BrandTemplate of every page of listBrandTemplates(), one at a time: the pages of
     * listBrandTemplatesPages(), flattened.
     *
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\BrandTemplate>
     */
    public function listBrandTemplatesAll(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listBrandTemplatesPages(brand: $brand, filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listBrandTemplates() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseBrandTemplate.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param string $brand The handle of the brand
     * @param non-empty-list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseBrandTemplate>
     */
    public function exportBrandTemplates(string $brand, array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportBrandTemplates requires a fields selection');
        }
        yield from $this->streamExport(
            'listBrandTemplates',
            $this->listBrandTemplatesRequest(brand: $brand, filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseBrandTemplate'
        );
    }

    /**
     * Every record listBrandTemplates() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param string $brand The handle of the brand
     * @param list<\RealtimeRegister\Model\BrandTemplateFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandTemplateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\BrandTemplateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportBrandTemplatesTo($sink, string $brand, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listBrandTemplates',
            $sink,
            $this->listBrandTemplatesRequest(brand: $brand, filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listBrandTemplates, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listBrandTemplatesRequest(
        string $brand,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($brand, $filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if (strlen($brand) > 40) {
            throw new InvalidArgumentException('$brand of listBrandTemplates is longer than 40 characters');
        }
        if (strlen($brand) < 3) {
            throw new InvalidArgumentException('$brand of listBrandTemplates is shorter than 3 characters');
        }
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listBrandTemplates must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listBrandTemplates must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listBrandTemplates must be at least 0');
        }
        $resourcePath = '/customers/{customer}/brands/{brand}/templates';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\BrandTemplateFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\BrandTemplateOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\BrandTemplateFields::class);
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
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{brand}',
            ObjectSerializer::toPathValue($brand, 'brand'),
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
     * List Brands
     *
     * Used to list and search brands.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name              | Type                | Sortable |
     * | ----------------- | ------------------- | -------- |
     * | handle            | String              | ✓        |
     * | locale            | Enum                | ✓        |
     * | hideOptionalTerms | Boolean             | ✓        |
     * | organization      | String              | ✓        |
     * | addressLine       | List <String> |          |
     * | postalCode        | String              | ✓        |
     * | city              | String              | ✓        |
     * | state             | String              | ✓        |
     * | country           | String              | ✓        |
     * | contactUrl        | String              | ✓        |
     * | url               | String              | ✓        |
     * | email             | String              | ✓        |
     * | contactEmail      | String              | ✓        |
     * | replyToEmail      | String              | ✓        |
     * | voice             | String              | ✓        |
     * | fax               | String              | ✓        |
     * | privacyContact    | String              | ✓        |
     * | abuseContact      | String              | ✓        |
     * | createdDate       | Timestamp           | ✓        |
     * | updatedDate       | Timestamp           | ✓        |
     * | spfInvalidSince   | Timestamp           | ✓        |
     * | dkimInvalidSince  | Timestamp           | ✓        |
     * | dkimSelector      | String              | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\BrandFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\BrandOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\BrandsList
     */
    public function listBrands(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\BrandsList {
        $response = $this->send('listBrands', $this->listBrandsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listBrands(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\BrandsList>
     */
    public function listBrandsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listBrands', $this->listBrandsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listBrands(), sent without waiting: the promise resolves to what listBrands()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listBrandsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listBrands', $this->listBrandsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listBrandsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listBrandsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listBrands', $this->listBrandsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listBrands() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseBrandsList: \RealtimeRegister\Model\BrandsList with every
     * property optional. listBrands() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listBrandsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseBrandsList {
        return $this->listBrandsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listBrandsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/brands/listBrands/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseBrandsList>
     */
    public function listBrandsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listBrandsSparse requires a fields selection; listBrands answers the whole model');
        }
        return $this->send('listBrands', $this->listBrandsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseBrandsList');
    }

    /**
     * How many records listBrands() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countBrands(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listBrands(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listBrands: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listBrands(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listBrands()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Brand>>
     */
    public function listBrandsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listBrands(...$parameters), $arguments);
    }

    /**
     * Every Brand of every page of listBrands(), one at a time: the pages of
     * listBrandsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Brand>
     */
    public function listBrandsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listBrandsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listBrands() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseBrand.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseBrand>
     */
    public function exportBrands(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportBrands requires a fields selection');
        }
        yield from $this->streamExport(
            'listBrands',
            $this->listBrandsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseBrand'
        );
    }

    /**
     * Every record listBrands() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\BrandFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\BrandFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\BrandOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportBrandsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listBrands',
            $sink,
            $this->listBrandsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listBrands, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listBrandsRequest(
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
            throw new InvalidArgumentException('$offset of listBrands must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listBrands must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listBrands must be at least 0');
        }
        $resourcePath = '/customers/{customer}/brands';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\BrandFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\BrandOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\BrandFields::class);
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
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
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
     * List locales
     *
     * List all possibles locales than can be used in brand templates
     *
     * @link https://realtimeregister.com/docs/api/brands/listLocales/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Locale[]
     */
    public function listLocales(
    ): array {
        $response = $this->send('listLocales', $this->listLocalesRequest());
        return $response->getData();
    }

    /**
     * listLocales(), with the status code and the response headers next to the decoded body.
     *
     * @link https://realtimeregister.com/docs/api/brands/listLocales/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Locale[]>
     */
    public function listLocalesWithHttpInfo(
    ): ApiResponse {
        return $this->send('listLocales', $this->listLocalesRequest());
    }

    /**
     * listLocales(), sent without waiting: the promise resolves to what listLocales()
     * returns,
     * and rejects with the exception it throws.
     *
     * @link https://realtimeregister.com/docs/api/brands/listLocales/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listLocalesAsync(
    ): PromiseInterface {
        return $this->sendAsync('listLocales', $this->listLocalesRequest())
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listLocalesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @link https://realtimeregister.com/docs/api/brands/listLocales/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listLocalesAsyncWithHttpInfo(
    ): PromiseInterface {
        return $this->sendAsync('listLocales', $this->listLocalesRequest());
    }

    /**
     * listLocales(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain listLocales() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\Locale[]
     */
    public function listLocalesCached(
    ): array {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'listLocales'),
            '\RealtimeRegister\Model\Locale[]',
            86400,
            fn () => $this->listLocales()
        );
    }

    /**
     * The request of listLocales, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listLocalesRequest(
    ): Request {
        $resourcePath = '/brands/locales';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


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
     * Preview Brand template
     *
     * Used to preview a brand's template, preview is available for all templates except HEADER and FOOTER templates
     *
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param string|null $context The context to request a preview for
     * @link https://realtimeregister.com/docs/api/brands/previewBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\BrandTemplatePreview
     */
    public function previewBrandTemplate(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?string $context = null,
    ): \RealtimeRegister\Model\BrandTemplatePreview {
        $response = $this->send('previewBrandTemplate', $this->previewBrandTemplateRequest($brand, $name, $context));
        return $response->getData();
    }

    /**
     * previewBrandTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param string|null $context The context to request a preview for
     * @link https://realtimeregister.com/docs/api/brands/previewBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\BrandTemplatePreview>
     */
    public function previewBrandTemplateWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?string $context = null,
    ): ApiResponse {
        return $this->send('previewBrandTemplate', $this->previewBrandTemplateRequest($brand, $name, $context));
    }

    /**
     * previewBrandTemplate(), sent without waiting: the promise resolves to what previewBrandTemplate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param string|null $context The context to request a preview for
     * @link https://realtimeregister.com/docs/api/brands/previewBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function previewBrandTemplateAsync(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?string $context = null,
    ): PromiseInterface {
        return $this->sendAsync('previewBrandTemplate', $this->previewBrandTemplateRequest($brand, $name, $context))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * previewBrandTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param string|null $context The context to request a preview for
     * @link https://realtimeregister.com/docs/api/brands/previewBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function previewBrandTemplateAsyncWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?string $context = null,
    ): PromiseInterface {
        return $this->sendAsync('previewBrandTemplate', $this->previewBrandTemplateRequest($brand, $name, $context));
    }

    /**
     * The request of previewBrandTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function previewBrandTemplateRequest(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        ?string $context = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($brand, $name, $context);
        if (strlen($brand) > 40) {
            throw new InvalidArgumentException('$brand of previewBrandTemplate is longer than 40 characters');
        }
        if (strlen($brand) < 3) {
            throw new InvalidArgumentException('$brand of previewBrandTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{brand}/templates/{name}/preview';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $context,
            'context',
            false
        ));
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{brand}',
            ObjectSerializer::toPathValue($brand, 'brand'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{name}',
            ObjectSerializer::toPathValue($name->value, 'name'),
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
     * Update Brand
     *
     * Used to update an existing brand. Only specified fields are updated, to remove an optional field specify it as an empty string ("")
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\UpdateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateBrand(
        string $handle,
        \RealtimeRegister\Model\UpdateBrandCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateBrand', $this->updateBrandRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateBrand(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\UpdateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrand/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateBrandWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\UpdateBrandCommand $command,
    ): ApiResponse {
        return $this->send('updateBrand', $this->updateBrandRequest($handle, $command));
    }

    /**
     * updateBrand(), sent without waiting: the promise resolves to what updateBrand()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\UpdateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateBrandAsync(
        string $handle,
        \RealtimeRegister\Model\UpdateBrandCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateBrand', $this->updateBrandRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateBrandWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The brand handle
     * @param \RealtimeRegister\Model\UpdateBrandCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrand/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateBrandAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\UpdateBrandCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateBrand', $this->updateBrandRequest($handle, $command));
    }

    /**
     * The request of updateBrand, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateBrandRequest(
        string $handle,
        \RealtimeRegister\Model\UpdateBrandCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of updateBrand is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of updateBrand is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{handle}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateBrandCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateBrand: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update brand template
     *
     * Used to update a template for in the brand
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param \RealtimeRegister\Model\UpdateBrandTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateBrandTemplate(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        \RealtimeRegister\Model\UpdateBrandTemplateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateBrandTemplate', $this->updateBrandTemplateRequest($brand, $name, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateBrandTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param \RealtimeRegister\Model\UpdateBrandTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrandTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateBrandTemplateWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        \RealtimeRegister\Model\UpdateBrandTemplateCommand $command,
    ): ApiResponse {
        return $this->send('updateBrandTemplate', $this->updateBrandTemplateRequest($brand, $name, $command));
    }

    /**
     * updateBrandTemplate(), sent without waiting: the promise resolves to what updateBrandTemplate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param \RealtimeRegister\Model\UpdateBrandTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateBrandTemplateAsync(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        \RealtimeRegister\Model\UpdateBrandTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateBrandTemplate', $this->updateBrandTemplateRequest($brand, $name, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateBrandTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $brand The handle of the brand
     * @param \RealtimeRegister\Model\BrandTemplateName $name The name of the template
     * @param \RealtimeRegister\Model\UpdateBrandTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/brands/updateBrandTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateBrandTemplateAsyncWithHttpInfo(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        \RealtimeRegister\Model\UpdateBrandTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateBrandTemplate', $this->updateBrandTemplateRequest($brand, $name, $command));
    }

    /**
     * The request of updateBrandTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateBrandTemplateRequest(
        string $brand,
        \RealtimeRegister\Model\BrandTemplateName $name,
        \RealtimeRegister\Model\UpdateBrandTemplateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($brand, $name, $command);
        if (strlen($brand) > 40) {
            throw new InvalidArgumentException('$brand of updateBrandTemplate is longer than 40 characters');
        }
        if (strlen($brand) < 3) {
            throw new InvalidArgumentException('$brand of updateBrandTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/brands/{brand}/templates/{name}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{brand}',
            ObjectSerializer::toPathValue($brand, 'brand'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{name}',
            ObjectSerializer::toPathValue($name->value, 'name'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateBrandTemplateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateBrandTemplate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
