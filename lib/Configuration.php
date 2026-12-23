<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * What a client talks to and as whom: `$client->configuration` of a RealtimeRegisterClient,
 * which builds it. Its api objects share it, so a change here reaches every one of them.
 */
final class Configuration
{
    private string $authorization;

    private string $userAgent = 'rtr-php/0.1.2';

    private bool $debug = false;

    private string $debugFile = 'php://output';

    /**
     * @internal built by RealtimeRegisterClient
     *
     * @throws \InvalidArgumentException when the api key holds a control character
     */
    public function __construct(
        private readonly string $host,
        #[\SensitiveParameter] string $apiKey,
        private readonly ?string $customer = null,
    ) {
        $this->setApiKey($apiKey);
    }

    /** The base url every request goes to, the environment's or the one the client was given. */
    public function getHost(): string
    {
        return $this->host;
    }

    /**
     * Replaces the api key, for every api object of the client.
     *
     * A key with a control character in it - a line break, a tab, a NUL - is refused: it
     * cannot go into a header, and a line break would end the header and start another.
     * The refusal does not quote the key, it goes to logs.
     *
     * @throws \InvalidArgumentException when the key is empty or holds a control character
     */
    public function setApiKey(#[\SensitiveParameter] string $apiKey): static
    {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('an api key is required');
        }
        if (preg_match('/[\x00-\x1F\x7F]/', $apiKey, $match)) {
            $names = ["\r" => 'a carriage return', "\n" => 'a line feed', "\t" => 'a tab'];
            throw new \InvalidArgumentException(sprintf(
                'the api key contains a control character (%s): it cannot go into a header, so it is refused.'
                . ' A key read from a file or an environment variable often ends in a line break: trim it',
                $names[$match[0]] ?? sprintf('byte 0x%02X', ord($match[0]))
            ));
        }
        $this->authorization = "ApiKey {$apiKey}";
        return $this;
    }

    /**
     * The `Authorization` header every request carries.
     *
     * @internal
     */
    public function authorization(): string
    {
        return $this->authorization;
    }

    /** The customer handle this client speaks for, or null. */
    public function getCustomer(): ?string
    {
        return $this->customer;
    }

    /**
     * The customer handle, for an operation that is scoped to one.
     *
     * @internal
     *
     * @throws \InvalidArgumentException when the client was built without one
     */
    public function requireCustomer(): string
    {
        if ($this->customer === null || $this->customer === '') {
            throw new \InvalidArgumentException(
                'this operation is scoped to a customer, and the client was built without one:'
                . ' new RealtimeRegisterClient($apiKey, customer: $customer)'
            );
        }
        return $this->customer;
    }

    /** Replaces the `User-Agent` every request carries. */
    public function setUserAgent(string $userAgent): static
    {
        $this->userAgent = $userAgent;
        return $this;
    }

    public function getUserAgent(): string
    {
        return $this->userAgent;
    }

    /**
     * Writes a transcript of every request and answer to the debug file: the method, the url,
     * the headers - the api key masked - and the status.
     */
    public function setDebug(bool $debug): static
    {
        $this->debug = $debug;
        return $this;
    }

    public function getDebug(): bool
    {
        return $this->debug;
    }

    /** Where the debug transcript goes: a file name or a php stream, `php://output` by default. */
    public function setDebugFile(string $debugFile): static
    {
        $this->debugFile = $debugFile;
        return $this;
    }

    public function getDebugFile(): string
    {
        return $this->debugFile;
    }
}
