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
 * The sitelock operations of the Realtime Register api: `$client->sitelock` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class SitelockApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'createSiteLockAccount' => [
            'type' => null,
            'success' => [201 => null, ],
        ],
        'createSiteLockSite' => [
            'type' => null,
            'success' => [202 => null, ],
        ],
        'createSiteLockSso' => [
            'type' => '\RealtimeRegister\Model\SiteLockSsoResponse',
            'success' => [200 => '\RealtimeRegister\Model\SiteLockSsoResponse', ],
        ],
        'deleteSiteLockAccount' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'deleteSiteLockSite' => [
            'type' => null,
            'success' => [202 => null, ],
        ],
        'getSiteLockAccount' => [
            'type' => '\RealtimeRegister\Model\SiteLockAccount',
            'success' => [200 => '\RealtimeRegister\Model\SiteLockAccount', ],
        ],
        'getSiteLockSite' => [
            'type' => '\RealtimeRegister\Model\SiteLockSite',
            'success' => [200 => '\RealtimeRegister\Model\SiteLockSite', ],
        ],
        'listSiteLockAccounts' => [
            'type' => '\RealtimeRegister\Model\SiteLockAccountsList',
            'success' => [200 => '\RealtimeRegister\Model\SiteLockAccountsList', ],
        ],
        'listSiteLockSites' => [
            'type' => '\RealtimeRegister\Model\SiteLockSitesList',
            'success' => [200 => '\RealtimeRegister\Model\SiteLockSitesList', ],
        ],
        'resetSiteLockAccountPassword' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'updateSiteLockSite' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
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
     * Create Account
     *
     * Used to create a new SiteLock account with a site
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\CreateSiteLockAccountCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createSiteLockAccount(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createSiteLockAccount', $this->createSiteLockAccountRequest($username, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createSiteLockAccount(), with the status code and the response headers next to the decoded body.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\CreateSiteLockAccountCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createSiteLockAccountWithHttpInfo(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): ApiResponse {
        return $this->send('createSiteLockAccount', $this->createSiteLockAccountRequest($username, $command));
    }

    /**
     * createSiteLockAccount(), sent without waiting: the promise resolves to what createSiteLockAccount()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\CreateSiteLockAccountCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockAccountAsync(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockAccount', $this->createSiteLockAccountRequest($username, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createSiteLockAccountWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\CreateSiteLockAccountCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockAccountAsyncWithHttpInfo(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockAccount', $this->createSiteLockAccountRequest($username, $command));
    }

    /**
     * What createSiteLockAccount() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\CreateSiteLockAccountCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function createSiteLockAccountAsQuote(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->createSiteLockAccountRequest($username, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('createSiteLockAccount', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of createSiteLockAccount, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createSiteLockAccountRequest(
        string $username,
        \RealtimeRegister\Model\CreateSiteLockAccountCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($username, $command);
        if (strlen($username) > 64) {
            throw new InvalidArgumentException('$username of createSiteLockAccount is longer than 64 characters');
        }
        if (strlen($username) < 8) {
            throw new InvalidArgumentException('$username of createSiteLockAccount is shorter than 8 characters');
        }
        $resourcePath = '/sitelock/accounts/{username}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{username}',
            ObjectSerializer::toPathValue($username, 'username'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateSiteLockAccountCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createSiteLockAccount: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Create Site
     *
     * Used to create a new SiteLock site
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\CreateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createSiteLockSite(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createSiteLockSite', $this->createSiteLockSiteRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createSiteLockSite(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\CreateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createSiteLockSiteWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): ApiResponse {
        return $this->send('createSiteLockSite', $this->createSiteLockSiteRequest($domainName, $command));
    }

    /**
     * createSiteLockSite(), sent without waiting: the promise resolves to what createSiteLockSite()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\CreateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockSiteAsync(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockSite', $this->createSiteLockSiteRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createSiteLockSiteWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\CreateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockSiteAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockSite', $this->createSiteLockSiteRequest($domainName, $command));
    }

    /**
     * What createSiteLockSite() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\CreateSiteLockSiteCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function createSiteLockSiteAsQuote(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->createSiteLockSiteRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('createSiteLockSite', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of createSiteLockSite, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createSiteLockSiteRequest(
        string $domainName,
        \RealtimeRegister\Model\CreateSiteLockSiteCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of createSiteLockSite is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of createSiteLockSite is shorter than 3 characters');
        }
        $resourcePath = '/sitelock/sites/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateSiteLockSiteCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createSiteLockSite: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Create SiteLock SSO
     *
     * Used to create a single sign-on SiteLock url to login with.
     *
     * @param string $username The username of the account
     * @param string|null $site The site to open after signing on
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSso/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SiteLockSsoResponse
     */
    public function createSiteLockSso(
        string $username,
        ?string $site = null,
    ): \RealtimeRegister\Model\SiteLockSsoResponse {
        $response = $this->send('createSiteLockSso', $this->createSiteLockSsoRequest($username, $site));
        return $response->getData();
    }

    /**
     * createSiteLockSso(), with the status code and the response headers next to the decoded body.
     *
     * @param string $username The username of the account
     * @param string|null $site The site to open after signing on
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSso/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SiteLockSsoResponse>
     */
    public function createSiteLockSsoWithHttpInfo(
        string $username,
        ?string $site = null,
    ): ApiResponse {
        return $this->send('createSiteLockSso', $this->createSiteLockSsoRequest($username, $site));
    }

    /**
     * createSiteLockSso(), sent without waiting: the promise resolves to what createSiteLockSso()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $username The username of the account
     * @param string|null $site The site to open after signing on
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSso/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockSsoAsync(
        string $username,
        ?string $site = null,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockSso', $this->createSiteLockSsoRequest($username, $site))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * createSiteLockSsoWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $username The username of the account
     * @param string|null $site The site to open after signing on
     * @link https://realtimeregister.com/docs/api/sitelock/createSiteLockSso/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createSiteLockSsoAsyncWithHttpInfo(
        string $username,
        ?string $site = null,
    ): PromiseInterface {
        return $this->sendAsync('createSiteLockSso', $this->createSiteLockSsoRequest($username, $site));
    }

    /**
     * The request of createSiteLockSso, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createSiteLockSsoRequest(
        string $username,
        ?string $site = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($username, $site);
        if ($site !== null && strlen($site) > 255) {
            throw new InvalidArgumentException('$site of createSiteLockSso is longer than 255 characters');
        }
        if ($site !== null && strlen($site) < 3) {
            throw new InvalidArgumentException('$site of createSiteLockSso is shorter than 3 characters');
        }
        $resourcePath = '/sitelock/accounts/{username}/sso';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $site,
            'site',
            false
        ));
        $resourcePath = str_replace(
            '{username}',
            ObjectSerializer::toPathValue($username, 'username'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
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
     * Delete SiteLock account
     *
     * Used to delete a SiteLock account, all sites must be removed before a account can be deleted.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteSiteLockAccount(
        string $username,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteSiteLockAccount', $this->deleteSiteLockAccountRequest($username));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteSiteLockAccount(), with the status code and the response headers next to the decoded body.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteSiteLockAccountWithHttpInfo(
        string $username,
    ): ApiResponse {
        return $this->send('deleteSiteLockAccount', $this->deleteSiteLockAccountRequest($username));
    }

    /**
     * deleteSiteLockAccount(), sent without waiting: the promise resolves to what deleteSiteLockAccount()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteSiteLockAccountAsync(
        string $username,
    ): PromiseInterface {
        return $this->sendAsync('deleteSiteLockAccount', $this->deleteSiteLockAccountRequest($username))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteSiteLockAccountWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteSiteLockAccountAsyncWithHttpInfo(
        string $username,
    ): PromiseInterface {
        return $this->sendAsync('deleteSiteLockAccount', $this->deleteSiteLockAccountRequest($username));
    }

    /**
     * The request of deleteSiteLockAccount, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteSiteLockAccountRequest(
        string $username,
    ): Request {
        ObjectSerializer::refuseUnrecognized($username);
        $resourcePath = '/sitelock/accounts/{username}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{username}',
            ObjectSerializer::toPathValue($username, 'username'),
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
     * Delete SiteLock site
     *
     * Used to delete a SiteLock site and all its addOns
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteSiteLockSite(
        string $domainName,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteSiteLockSite', $this->deleteSiteLockSiteRequest($domainName));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteSiteLockSite(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteSiteLockSiteWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('deleteSiteLockSite', $this->deleteSiteLockSiteRequest($domainName));
    }

    /**
     * deleteSiteLockSite(), sent without waiting: the promise resolves to what deleteSiteLockSite()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteSiteLockSiteAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('deleteSiteLockSite', $this->deleteSiteLockSiteRequest($domainName))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteSiteLockSiteWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/deleteSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteSiteLockSiteAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('deleteSiteLockSite', $this->deleteSiteLockSiteRequest($domainName));
    }

    /**
     * The request of deleteSiteLockSite, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteSiteLockSiteRequest(
        string $domainName,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of deleteSiteLockSite is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of deleteSiteLockSite is shorter than 3 characters');
        }
        $resourcePath = '/sitelock/sites/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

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
            'DELETE',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get SiteLock account
     *
     * Used to get a SiteLock account
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SiteLockAccount
     */
    public function getSiteLockAccount(
        string $username,
    ): \RealtimeRegister\Model\SiteLockAccount {
        $response = $this->send('getSiteLockAccount', $this->getSiteLockAccountRequest($username, null));
        return $response->getData();
    }

    /**
     * getSiteLockAccount(), with the status code and the response headers next to the decoded body.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SiteLockAccount>
     */
    public function getSiteLockAccountWithHttpInfo(
        string $username,
    ): ApiResponse {
        return $this->send('getSiteLockAccount', $this->getSiteLockAccountRequest($username, null));
    }

    /**
     * getSiteLockAccount(), sent without waiting: the promise resolves to what getSiteLockAccount()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSiteLockAccountAsync(
        string $username,
    ): PromiseInterface {
        return $this->sendAsync('getSiteLockAccount', $this->getSiteLockAccountRequest($username, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getSiteLockAccountWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $username The username of the account
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSiteLockAccountAsyncWithHttpInfo(
        string $username,
    ): PromiseInterface {
        return $this->sendAsync('getSiteLockAccount', $this->getSiteLockAccountRequest($username, null));
    }

    /**
     * getSiteLockAccount() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSiteLockAccount: \RealtimeRegister\Model\SiteLockAccount with every
     * property optional. getSiteLockAccount() answers the whole model, its required properties
     * non-null.
     *
     * @param string $username The username of the account
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getSiteLockAccountSparse(
        string $username,
        array $fields,
    ): \RealtimeRegister\Model\SparseSiteLockAccount {
        return $this->getSiteLockAccountSparseWithHttpInfo(username: $username, fields: $fields)->getData();
    }

    /**
     * getSiteLockAccountSparse(), with the status code and the response headers.
     *
     * @param string $username The username of the account
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockAccount/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSiteLockAccount>
     */
    public function getSiteLockAccountSparseWithHttpInfo(
        string $username,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getSiteLockAccountSparse requires a fields selection; getSiteLockAccount answers the whole model');
        }
        return $this->send('getSiteLockAccount', $this->getSiteLockAccountRequest($username, $fields), '\RealtimeRegister\Model\SparseSiteLockAccount');
    }

    /**
     * The request of getSiteLockAccount, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getSiteLockAccountRequest(
        string $username,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($username, $fields);
        $resourcePath = '/sitelock/accounts/{username}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SiteLockAccountFields::class);
        $resourcePath = str_replace(
            '{username}',
            ObjectSerializer::toPathValue($username, 'username'),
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
     * Get SiteLock site
     *
     * Used to get a SiteLock site
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SiteLockSite
     */
    public function getSiteLockSite(
        string $domainName,
    ): \RealtimeRegister\Model\SiteLockSite {
        $response = $this->send('getSiteLockSite', $this->getSiteLockSiteRequest($domainName, null));
        return $response->getData();
    }

    /**
     * getSiteLockSite(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SiteLockSite>
     */
    public function getSiteLockSiteWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('getSiteLockSite', $this->getSiteLockSiteRequest($domainName, null));
    }

    /**
     * getSiteLockSite(), sent without waiting: the promise resolves to what getSiteLockSite()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSiteLockSiteAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getSiteLockSite', $this->getSiteLockSiteRequest($domainName, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getSiteLockSiteWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name of the site
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getSiteLockSiteAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getSiteLockSite', $this->getSiteLockSiteRequest($domainName, null));
    }

    /**
     * getSiteLockSite() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSiteLockSite: \RealtimeRegister\Model\SiteLockSite with every
     * property optional. getSiteLockSite() answers the whole model, its required properties
     * non-null.
     *
     * @param string $domainName The domain name of the site
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getSiteLockSiteSparse(
        string $domainName,
        array $fields,
    ): \RealtimeRegister\Model\SparseSiteLockSite {
        return $this->getSiteLockSiteSparseWithHttpInfo(domainName: $domainName, fields: $fields)->getData();
    }

    /**
     * getSiteLockSiteSparse(), with the status code and the response headers.
     *
     * @param string $domainName The domain name of the site
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/sitelock/getSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSiteLockSite>
     */
    public function getSiteLockSiteSparseWithHttpInfo(
        string $domainName,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getSiteLockSiteSparse requires a fields selection; getSiteLockSite answers the whole model');
        }
        return $this->send('getSiteLockSite', $this->getSiteLockSiteRequest($domainName, $fields), '\RealtimeRegister\Model\SparseSiteLockSite');
    }

    /**
     * The request of getSiteLockSite, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getSiteLockSiteRequest(
        string $domainName,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $fields);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of getSiteLockSite is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of getSiteLockSite is shorter than 3 characters');
        }
        $resourcePath = '/sitelock/sites/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SiteLockSiteFields::class);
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
     * List SiteLock accounts
     *
     * Used to list SiteLock accounts.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name        | Type                | Sortable |
     * | ----------- | ------------------- | -------- |
     * | brand       | String              | ✓        |
     * | username    | String              | ✓        |
     * | createdDate | Timestamp           | ✓        |
     * | updatedDate | Timestamp           | ✓        |
     * | site        | List <String> |          |
     * | plan        | String              |          |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\SiteLockAccountFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\SiteLockAccountOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SiteLockAccountsList
     */
    public function listSiteLockAccounts(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SiteLockAccountsList {
        $response = $this->send('listSiteLockAccounts', $this->listSiteLockAccountsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listSiteLockAccounts(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SiteLockAccountsList>
     */
    public function listSiteLockAccountsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listSiteLockAccounts', $this->listSiteLockAccountsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSiteLockAccounts(), sent without waiting: the promise resolves to what listSiteLockAccounts()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSiteLockAccountsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSiteLockAccounts', $this->listSiteLockAccountsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listSiteLockAccountsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSiteLockAccountsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSiteLockAccounts', $this->listSiteLockAccountsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSiteLockAccounts() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSiteLockAccountsList: \RealtimeRegister\Model\SiteLockAccountsList with every
     * property optional. listSiteLockAccounts() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listSiteLockAccountsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseSiteLockAccountsList {
        return $this->listSiteLockAccountsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listSiteLockAccountsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockAccounts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSiteLockAccountsList>
     */
    public function listSiteLockAccountsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listSiteLockAccountsSparse requires a fields selection; listSiteLockAccounts answers the whole model');
        }
        return $this->send('listSiteLockAccounts', $this->listSiteLockAccountsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseSiteLockAccountsList');
    }

    /**
     * How many records listSiteLockAccounts() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countSiteLockAccounts(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listSiteLockAccounts(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listSiteLockAccounts: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listSiteLockAccounts(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listSiteLockAccounts()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\SiteLockAccount>>
     */
    public function listSiteLockAccountsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listSiteLockAccounts(...$parameters), $arguments);
    }

    /**
     * Every SiteLockAccount of every page of listSiteLockAccounts(), one at a time: the pages of
     * listSiteLockAccountsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\SiteLockAccount>
     */
    public function listSiteLockAccountsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listSiteLockAccountsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listSiteLockAccounts() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseSiteLockAccount.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseSiteLockAccount>
     */
    public function exportSiteLockAccounts(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportSiteLockAccounts requires a fields selection');
        }
        yield from $this->streamExport(
            'listSiteLockAccounts',
            $this->listSiteLockAccountsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseSiteLockAccount'
        );
    }

    /**
     * Every record listSiteLockAccounts() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\SiteLockAccountFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockAccountFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SiteLockAccountOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportSiteLockAccountsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listSiteLockAccounts',
            $sink,
            $this->listSiteLockAccountsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listSiteLockAccounts, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listSiteLockAccountsRequest(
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
            throw new InvalidArgumentException('$offset of listSiteLockAccounts must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listSiteLockAccounts must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listSiteLockAccounts must be at least 0');
        }
        $resourcePath = '/sitelock/accounts';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\SiteLockAccountFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\SiteLockAccountOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SiteLockAccountFields::class);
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
     * List SiteLock sites
     *
     * Used to list SiteLock sites.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name             | Type                   | Sortable |
     * | ---------------- | ---------------------- | -------- |
     * | domainName       | String                 | ✓        |
     * | createdDate      | Timestamp              | ✓        |
     * | updatedDate      | Timestamp              | ✓        |
     * | renewalDate      | Timestamp              | ✓        |
     * | account          | String                 | ✓        |
     * | plan             | String                 | ✓        |
     * | addOnId          | List <Integer>   |          |
     * | addOnRenewalDate | List <Timestamp> |          |
     * | addOnProduct     | String                 |          |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\SiteLockSiteFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\SiteLockSiteOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\SiteLockSitesList
     */
    public function listSiteLockSites(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SiteLockSitesList {
        $response = $this->send('listSiteLockSites', $this->listSiteLockSitesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listSiteLockSites(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\SiteLockSitesList>
     */
    public function listSiteLockSitesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listSiteLockSites', $this->listSiteLockSitesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSiteLockSites(), sent without waiting: the promise resolves to what listSiteLockSites()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSiteLockSitesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSiteLockSites', $this->listSiteLockSitesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listSiteLockSitesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listSiteLockSitesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listSiteLockSites', $this->listSiteLockSitesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listSiteLockSites() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseSiteLockSitesList: \RealtimeRegister\Model\SiteLockSitesList with every
     * property optional. listSiteLockSites() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listSiteLockSitesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseSiteLockSitesList {
        return $this->listSiteLockSitesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listSiteLockSitesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/sitelock/listSiteLockSites/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseSiteLockSitesList>
     */
    public function listSiteLockSitesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listSiteLockSitesSparse requires a fields selection; listSiteLockSites answers the whole model');
        }
        return $this->send('listSiteLockSites', $this->listSiteLockSitesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseSiteLockSitesList');
    }

    /**
     * How many records listSiteLockSites() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countSiteLockSites(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listSiteLockSites(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listSiteLockSites: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listSiteLockSites(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listSiteLockSites()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\SiteLockSite>>
     */
    public function listSiteLockSitesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listSiteLockSites(...$parameters), $arguments);
    }

    /**
     * Every SiteLockSite of every page of listSiteLockSites(), one at a time: the pages of
     * listSiteLockSitesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\SiteLockSite>
     */
    public function listSiteLockSitesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listSiteLockSitesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listSiteLockSites() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseSiteLockSite.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseSiteLockSite>
     */
    public function exportSiteLockSites(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportSiteLockSites requires a fields selection');
        }
        yield from $this->streamExport(
            'listSiteLockSites',
            $this->listSiteLockSitesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseSiteLockSite'
        );
    }

    /**
     * Every record listSiteLockSites() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\SiteLockSiteFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\SiteLockSiteFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\SiteLockSiteOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportSiteLockSitesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listSiteLockSites',
            $sink,
            $this->listSiteLockSitesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listSiteLockSites, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listSiteLockSitesRequest(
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
            throw new InvalidArgumentException('$offset of listSiteLockSites must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listSiteLockSites must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listSiteLockSites must be at least 0');
        }
        $resourcePath = '/sitelock/sites';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\SiteLockSiteFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\SiteLockSiteOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\SiteLockSiteFields::class);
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
     * Account password reset
     *
     * Used to reset the password of a sitelock account.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/resetSiteLockAccountPassword/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function resetSiteLockAccountPassword(
        string $username,
        \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('resetSiteLockAccountPassword', $this->resetSiteLockAccountPasswordRequest($username, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * resetSiteLockAccountPassword(), with the status code and the response headers next to the decoded body.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/resetSiteLockAccountPassword/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function resetSiteLockAccountPasswordWithHttpInfo(
        string $username,
        \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command,
    ): ApiResponse {
        return $this->send('resetSiteLockAccountPassword', $this->resetSiteLockAccountPasswordRequest($username, $command));
    }

    /**
     * resetSiteLockAccountPassword(), sent without waiting: the promise resolves to what resetSiteLockAccountPassword()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/resetSiteLockAccountPassword/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function resetSiteLockAccountPasswordAsync(
        string $username,
        \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('resetSiteLockAccountPassword', $this->resetSiteLockAccountPasswordRequest($username, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * resetSiteLockAccountPasswordWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $username The username of the account
     * @param \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/resetSiteLockAccountPassword/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function resetSiteLockAccountPasswordAsyncWithHttpInfo(
        string $username,
        \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('resetSiteLockAccountPassword', $this->resetSiteLockAccountPasswordRequest($username, $command));
    }

    /**
     * The request of resetSiteLockAccountPassword, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function resetSiteLockAccountPasswordRequest(
        string $username,
        \RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($username, $command);
        $resourcePath = '/sitelock/accounts/{username}/resetpassword';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{username}',
            ObjectSerializer::toPathValue($username, 'username'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\ResetSiteLockAccountPasswordCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('resetSiteLockAccountPassword: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update Site
     *
     * Used to update a SiteLock site
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/updateSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateSiteLockSite(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateSiteLockSite', $this->updateSiteLockSiteRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateSiteLockSite(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/updateSiteLockSite/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateSiteLockSiteWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): ApiResponse {
        return $this->send('updateSiteLockSite', $this->updateSiteLockSiteRequest($domainName, $command));
    }

    /**
     * updateSiteLockSite(), sent without waiting: the promise resolves to what updateSiteLockSite()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/updateSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateSiteLockSiteAsync(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateSiteLockSite', $this->updateSiteLockSiteRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateSiteLockSiteWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command
     * @link https://realtimeregister.com/docs/api/sitelock/updateSiteLockSite/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateSiteLockSiteAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateSiteLockSite', $this->updateSiteLockSiteRequest($domainName, $command));
    }

    /**
     * What updateSiteLockSite() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name of the site
     * @param \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function updateSiteLockSiteAsQuote(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->updateSiteLockSiteRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('updateSiteLockSite', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of updateSiteLockSite, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateSiteLockSiteRequest(
        string $domainName,
        \RealtimeRegister\Model\UpdateSiteLockSiteCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of updateSiteLockSite is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of updateSiteLockSite is shorter than 3 characters');
        }
        $resourcePath = '/sitelock/sites/{domainName}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateSiteLockSiteCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateSiteLockSite: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
