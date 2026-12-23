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
 * The financial operations of the Realtime Register api: `$client->financial` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class FinancialApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'getCredit' => [
            'type' => '\RealtimeRegister\Model\CreditInfo',
            'success' => [200 => '\RealtimeRegister\Model\CreditInfo', ],
        ],
        'getCustomer' => [
            'type' => '\RealtimeRegister\Model\Customer',
            'success' => [200 => '\RealtimeRegister\Model\Customer', ],
        ],
        'getExchangeRates' => [
            'type' => '\RealtimeRegister\Model\ExchangeRate',
            'success' => [200 => '\RealtimeRegister\Model\ExchangeRate', ],
        ],
        'getFinancialTransaction' => [
            'type' => '\RealtimeRegister\Model\FinancialTransaction',
            'success' => [200 => '\RealtimeRegister\Model\FinancialTransaction', ],
        ],
        'getPriceList' => [
            'type' => '\RealtimeRegister\Model\PriceList',
            'success' => [200 => '\RealtimeRegister\Model\PriceList', ],
        ],
        'listExchangeRates' => [
            'type' => '\RealtimeRegister\Model\ExchangeRate[]',
            'success' => [200 => '\RealtimeRegister\Model\ExchangeRate[]', ],
        ],
        'listFinancialTransactions' => [
            'type' => '\RealtimeRegister\Model\FinancialTransactionsList',
            'success' => [200 => '\RealtimeRegister\Model\FinancialTransactionsList', ],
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
     * Get credits
     *
     * Used to retrieve the available credits of the customer account
     *
     * @link https://realtimeregister.com/docs/api/financial/getCredit/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\CreditInfo
     */
    public function getCredit(
    ): \RealtimeRegister\Model\CreditInfo {
        $response = $this->send('getCredit', $this->getCreditRequest());
        return $response->getData();
    }

    /**
     * getCredit(), with the status code and the response headers next to the decoded body.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCredit/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CreditInfo>
     */
    public function getCreditWithHttpInfo(
    ): ApiResponse {
        return $this->send('getCredit', $this->getCreditRequest());
    }

    /**
     * getCredit(), sent without waiting: the promise resolves to what getCredit()
     * returns,
     * and rejects with the exception it throws.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCredit/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCreditAsync(
    ): PromiseInterface {
        return $this->sendAsync('getCredit', $this->getCreditRequest())
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getCreditWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCredit/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCreditAsyncWithHttpInfo(
    ): PromiseInterface {
        return $this->sendAsync('getCredit', $this->getCreditRequest());
    }

    /**
     * The request of getCredit, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getCreditRequest(
    ): Request {
        $resourcePath = '/customers/{customer}/credit';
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
     * Get customer
     *
     * Used to get the customer account
     *
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Customer
     */
    public function getCustomer(
    ): \RealtimeRegister\Model\Customer {
        $response = $this->send('getCustomer', $this->getCustomerRequest(null));
        return $response->getData();
    }

    /**
     * getCustomer(), with the status code and the response headers next to the decoded body.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Customer>
     */
    public function getCustomerWithHttpInfo(
    ): ApiResponse {
        return $this->send('getCustomer', $this->getCustomerRequest(null));
    }

    /**
     * getCustomer(), sent without waiting: the promise resolves to what getCustomer()
     * returns,
     * and rejects with the exception it throws.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCustomerAsync(
    ): PromiseInterface {
        return $this->sendAsync('getCustomer', $this->getCustomerRequest(null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getCustomerWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCustomerAsyncWithHttpInfo(
    ): PromiseInterface {
        return $this->sendAsync('getCustomer', $this->getCustomerRequest(null));
    }

    /**
     * getCustomer() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseCustomer: \RealtimeRegister\Model\Customer with every
     * property optional. getCustomer() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CustomerFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getCustomerSparse(
        array $fields,
    ): \RealtimeRegister\Model\SparseCustomer {
        return $this->getCustomerSparseWithHttpInfo(fields: $fields)->getData();
    }

    /**
     * getCustomerSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CustomerFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/financial/getCustomer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseCustomer>
     */
    public function getCustomerSparseWithHttpInfo(
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getCustomerSparse requires a fields selection; getCustomer answers the whole model');
        }
        return $this->send('getCustomer', $this->getCustomerRequest($fields), '\RealtimeRegister\Model\SparseCustomer');
    }

    /**
     * The request of getCustomer, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getCustomerRequest(
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($fields);
        $resourcePath = '/customers/{customer}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\CustomerFields::class);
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
     * Get exchange rates
     *
     * Used to get current exchange rates used when converting to the requested currency, only USD and EUR supported
     *
     * @param \RealtimeRegister\Model\ConversionCurrency $currency The currency to convert to
     * @link https://realtimeregister.com/docs/api/financial/getExchangeRates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\ExchangeRate
     */
    public function getExchangeRates(
        \RealtimeRegister\Model\ConversionCurrency $currency,
    ): \RealtimeRegister\Model\ExchangeRate {
        $response = $this->send('getExchangeRates', $this->getExchangeRatesRequest($currency));
        return $response->getData();
    }

    /**
     * getExchangeRates(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency $currency The currency to convert to
     * @link https://realtimeregister.com/docs/api/financial/getExchangeRates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\ExchangeRate>
     */
    public function getExchangeRatesWithHttpInfo(
        \RealtimeRegister\Model\ConversionCurrency $currency,
    ): ApiResponse {
        return $this->send('getExchangeRates', $this->getExchangeRatesRequest($currency));
    }

    /**
     * getExchangeRates(), sent without waiting: the promise resolves to what getExchangeRates()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency $currency The currency to convert to
     * @link https://realtimeregister.com/docs/api/financial/getExchangeRates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getExchangeRatesAsync(
        \RealtimeRegister\Model\ConversionCurrency $currency,
    ): PromiseInterface {
        return $this->sendAsync('getExchangeRates', $this->getExchangeRatesRequest($currency))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getExchangeRatesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency $currency The currency to convert to
     * @link https://realtimeregister.com/docs/api/financial/getExchangeRates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getExchangeRatesAsyncWithHttpInfo(
        \RealtimeRegister\Model\ConversionCurrency $currency,
    ): PromiseInterface {
        return $this->sendAsync('getExchangeRates', $this->getExchangeRatesRequest($currency));
    }

    /**
     * The request of getExchangeRates, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getExchangeRatesRequest(
        \RealtimeRegister\Model\ConversionCurrency $currency,
    ): Request {
        ObjectSerializer::refuseUnrecognized($currency);
        $resourcePath = '/exchangerates/{currency}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{currency}',
            ObjectSerializer::toPathValue($currency->value, 'currency'),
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
     * Get financial transaction
     *
     * Used to get a financial transaction
     *
     * @param int $id The transaction ID
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\FinancialTransaction
     */
    public function getFinancialTransaction(
        int $id,
    ): \RealtimeRegister\Model\FinancialTransaction {
        $response = $this->send('getFinancialTransaction', $this->getFinancialTransactionRequest($id, null));
        return $response->getData();
    }

    /**
     * getFinancialTransaction(), with the status code and the response headers next to the decoded body.
     *
     * @param int $id The transaction ID
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\FinancialTransaction>
     */
    public function getFinancialTransactionWithHttpInfo(
        int $id,
    ): ApiResponse {
        return $this->send('getFinancialTransaction', $this->getFinancialTransactionRequest($id, null));
    }

    /**
     * getFinancialTransaction(), sent without waiting: the promise resolves to what getFinancialTransaction()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $id The transaction ID
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getFinancialTransactionAsync(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('getFinancialTransaction', $this->getFinancialTransactionRequest($id, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getFinancialTransactionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $id The transaction ID
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getFinancialTransactionAsyncWithHttpInfo(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('getFinancialTransaction', $this->getFinancialTransactionRequest($id, null));
    }

    /**
     * getFinancialTransaction() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseFinancialTransaction: \RealtimeRegister\Model\FinancialTransaction with every
     * property optional. getFinancialTransaction() answers the whole model, its required properties
     * non-null.
     *
     * @param int $id The transaction ID
     * @param non-empty-list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getFinancialTransactionSparse(
        int $id,
        array $fields,
    ): \RealtimeRegister\Model\SparseFinancialTransaction {
        return $this->getFinancialTransactionSparseWithHttpInfo(id: $id, fields: $fields)->getData();
    }

    /**
     * getFinancialTransactionSparse(), with the status code and the response headers.
     *
     * @param int $id The transaction ID
     * @param non-empty-list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/financial/getFinancialTransaction/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseFinancialTransaction>
     */
    public function getFinancialTransactionSparseWithHttpInfo(
        int $id,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getFinancialTransactionSparse requires a fields selection; getFinancialTransaction answers the whole model');
        }
        return $this->send('getFinancialTransaction', $this->getFinancialTransactionRequest($id, $fields), '\RealtimeRegister\Model\SparseFinancialTransaction');
    }

    /**
     * The request of getFinancialTransaction, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getFinancialTransactionRequest(
        int $id,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($id, $fields);
        $resourcePath = '/billing/financialtransactions/{id}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\FinancialTransactionFields::class);
        $resourcePath = str_replace(
            '{id}',
            ObjectSerializer::toPathValue($id, 'id'),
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
     * Get pricelist
     *
     * Used to get a topical list of prices for all products that are applicable for the specified customer
     *
     * @param \RealtimeRegister\Model\ConversionCurrency|null $currency The currency to convert to. The conversion is done using exchange rates that are updated daily
     * @link https://realtimeregister.com/docs/api/financial/getPriceList/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\PriceList
     */
    public function getPriceList(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): \RealtimeRegister\Model\PriceList {
        $response = $this->send('getPriceList', $this->getPriceListRequest($currency));
        return $response->getData();
    }

    /**
     * getPriceList(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency|null $currency The currency to convert to. The conversion is done using exchange rates that are updated daily
     * @link https://realtimeregister.com/docs/api/financial/getPriceList/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\PriceList>
     */
    public function getPriceListWithHttpInfo(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): ApiResponse {
        return $this->send('getPriceList', $this->getPriceListRequest($currency));
    }

    /**
     * getPriceList(), sent without waiting: the promise resolves to what getPriceList()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency|null $currency The currency to convert to. The conversion is done using exchange rates that are updated daily
     * @link https://realtimeregister.com/docs/api/financial/getPriceList/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getPriceListAsync(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): PromiseInterface {
        return $this->sendAsync('getPriceList', $this->getPriceListRequest($currency))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getPriceListWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency|null $currency The currency to convert to. The conversion is done using exchange rates that are updated daily
     * @link https://realtimeregister.com/docs/api/financial/getPriceList/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getPriceListAsyncWithHttpInfo(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): PromiseInterface {
        return $this->sendAsync('getPriceList', $this->getPriceListRequest($currency));
    }

    /**
     * getPriceList(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain getPriceList() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param \RealtimeRegister\Model\ConversionCurrency|null $currency The currency to convert to. The conversion is done using exchange rates that are updated daily
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\PriceList
     */
    public function getPriceListCached(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): \RealtimeRegister\Model\PriceList {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'getPriceList', $currency),
            '\RealtimeRegister\Model\PriceList',
            86400,
            fn () => $this->getPriceList(currency: $currency, )
        );
    }

    /**
     * The request of getPriceList, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getPriceListRequest(
        ?\RealtimeRegister\Model\ConversionCurrency $currency = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($currency);
        $resourcePath = '/customers/{customer}/pricelist';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $currency?->value,
            'currency',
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
     * List exchange rates
     *
     * Used to list all available exchangerates
     *
     * @link https://realtimeregister.com/docs/api/financial/listExchangeRates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\ExchangeRate[]
     */
    public function listExchangeRates(
    ): array {
        $response = $this->send('listExchangeRates', $this->listExchangeRatesRequest());
        return $response->getData();
    }

    /**
     * listExchangeRates(), with the status code and the response headers next to the decoded body.
     *
     * @link https://realtimeregister.com/docs/api/financial/listExchangeRates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\ExchangeRate[]>
     */
    public function listExchangeRatesWithHttpInfo(
    ): ApiResponse {
        return $this->send('listExchangeRates', $this->listExchangeRatesRequest());
    }

    /**
     * listExchangeRates(), sent without waiting: the promise resolves to what listExchangeRates()
     * returns,
     * and rejects with the exception it throws.
     *
     * @link https://realtimeregister.com/docs/api/financial/listExchangeRates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listExchangeRatesAsync(
    ): PromiseInterface {
        return $this->sendAsync('listExchangeRates', $this->listExchangeRatesRequest())
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listExchangeRatesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @link https://realtimeregister.com/docs/api/financial/listExchangeRates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listExchangeRatesAsyncWithHttpInfo(
    ): PromiseInterface {
        return $this->sendAsync('listExchangeRates', $this->listExchangeRatesRequest());
    }

    /**
     * The request of listExchangeRates, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listExchangeRatesRequest(
    ): Request {
        $resourcePath = '/exchangerates';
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
     * List financial transactions
     *
     * Used to list and search financial transactions.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name                 | Type                 | Sortable |
     * | -------------------- | -------------------- | -------- |
     * | id                   | Integer              | ✓        |
     * | date                 | Timestamp            | ✓        |
     * | amount               | Integer              | ✓        |
     * | processId            | Integer              | ✓        |
     * | processType          | String               | ✓        |
     * | processAction        | String               | ✓        |
     * | processIdentifier    | String               | ✓        |
     * | billableAmount       | List <Integer> |          |
     * | billableProduct      | String               |          |
     * | billableAction       | String               |          |
     * | billableProviderName | String               |          |
     * | currency             | String               | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\FinancialTransactionFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\FinancialTransactionOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\FinancialTransactionsList
     */
    public function listFinancialTransactions(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\FinancialTransactionsList {
        $response = $this->send('listFinancialTransactions', $this->listFinancialTransactionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listFinancialTransactions(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\FinancialTransactionsList>
     */
    public function listFinancialTransactionsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listFinancialTransactions', $this->listFinancialTransactionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listFinancialTransactions(), sent without waiting: the promise resolves to what listFinancialTransactions()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listFinancialTransactionsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listFinancialTransactions', $this->listFinancialTransactionsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listFinancialTransactionsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listFinancialTransactionsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listFinancialTransactions', $this->listFinancialTransactionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listFinancialTransactions() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseFinancialTransactionsList: \RealtimeRegister\Model\FinancialTransactionsList with every
     * property optional. listFinancialTransactions() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listFinancialTransactionsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseFinancialTransactionsList {
        return $this->listFinancialTransactionsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listFinancialTransactionsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/financial/listFinancialTransactions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseFinancialTransactionsList>
     */
    public function listFinancialTransactionsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listFinancialTransactionsSparse requires a fields selection; listFinancialTransactions answers the whole model');
        }
        return $this->send('listFinancialTransactions', $this->listFinancialTransactionsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseFinancialTransactionsList');
    }

    /**
     * How many records listFinancialTransactions() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countFinancialTransactions(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listFinancialTransactions(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listFinancialTransactions: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listFinancialTransactions(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listFinancialTransactions()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\FinancialTransaction>>
     */
    public function listFinancialTransactionsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listFinancialTransactions(...$parameters), $arguments);
    }

    /**
     * Every FinancialTransaction of every page of listFinancialTransactions(), one at a time: the pages of
     * listFinancialTransactionsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\FinancialTransaction>
     */
    public function listFinancialTransactionsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listFinancialTransactionsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listFinancialTransactions() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseFinancialTransaction.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseFinancialTransaction>
     */
    public function exportFinancialTransactions(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportFinancialTransactions requires a fields selection');
        }
        yield from $this->streamExport(
            'listFinancialTransactions',
            $this->listFinancialTransactionsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseFinancialTransaction'
        );
    }

    /**
     * Every record listFinancialTransactions() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\FinancialTransactionFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\FinancialTransactionFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\FinancialTransactionOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportFinancialTransactionsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listFinancialTransactions',
            $sink,
            $this->listFinancialTransactionsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listFinancialTransactions, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listFinancialTransactionsRequest(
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
            throw new InvalidArgumentException('$offset of listFinancialTransactions must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listFinancialTransactions must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listFinancialTransactions must be at least 0');
        }
        $resourcePath = '/billing/financialtransactions';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\FinancialTransactionFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\FinancialTransactionOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\FinancialTransactionFields::class);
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
