<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * The IsProxy interface: domain availability over a line protocol of its own on a host of its
 * own, so it is no part of RealtimeRegisterClient. The host and the key are the caller's to
 * supply.
 *
 * A session with IsProxy. It opens at the first call and stays open, which is what makes the
 * interface fast: close() ends it, as does the end of this object.
 *
 * Every session is encrypted: STARTTLS first, a certificate verified against the host, and only
 * then the key. A server that refuses is an error, and the key is never sent in the clear.
 */
final class IsProxy
{
    public const DEFAULT_PORT = 2001;

    /** How long to wait for the connection itself, in seconds. */
    public const DEFAULT_CONNECT_TIMEOUT = 10.0;

    /** How long to wait for the next line of an answer, in seconds. */
    public const DEFAULT_READ_TIMEOUT = 60.0;

    /** How many checks go out at once: both sides stop to write once their buffers fill up. */
    private const BURST = 100;

    /** @var resource|null */
    private $socket = null;

    /** @var array<string, string> what enable() turned on, for the next session */
    private array $enabled = [];

    /**
     * @throws \InvalidArgumentException when the key holds whitespace or a control character,
     *     which would end the command it goes in. The message never carries the key.
     */
    public function __construct(
        private readonly string $host,
        #[\SensitiveParameter] private readonly string $apiKey,
        private readonly int $port = self::DEFAULT_PORT,
        private readonly float $readTimeout = self::DEFAULT_READ_TIMEOUT,
        private readonly float $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT,
    ) {
        self::refuseInCommand($apiKey, 'the api key');
    }

    public function __destruct()
    {
        $this->close();
    }

    /**
     * @throws IsProxyConnectionException when there is no session or no readable answer
     * @throws \InvalidArgumentException  when the name holds whitespace or a control character
     */
    public function check(string $domain, string $tld): IsProxyDomain
    {
        return $this->checkMany($domain, [$tld])[0];
    }

    /**
     * Checks the name under each tld at once, as the api answers them side by side. The result
     * has the order of the tlds, without a repeated one.
     *
     * @param string[] $tlds
     *
     * @return list<IsProxyDomain>
     *
     * @throws IsProxyConnectionException when there is no session or no readable answer
     * @throws \InvalidArgumentException  when a name holds whitespace or a control character
     */
    public function checkMany(string $domain, array $tlds): array
    {
        $names = [];
        foreach ($tlds as $tld) {
            $name = "{$domain}.{$tld}";
            self::refuseInCommand($name, 'the domain name');
            $names[$name] = $name;
        }
        $results = [];
        foreach (array_chunk(array_values($names), self::BURST) as $burst) {
            array_push($results, ...$this->onSession(fn () => $this->checkBurst($burst)));
        }
        return $results;
    }

    /**
     * Turns on a function of the interface - `premium` adds a price to a premium name and
     * `reason` why a name is invalid, where the api gives one - for this session and the next.
     *
     * @return bool whether the api took it
     *
     * @throws IsProxyConnectionException when there is no session
     * @throws \InvalidArgumentException  when the name holds whitespace or a control character
     */
    public function enable(string $function): bool
    {
        self::refuseInCommand($function, 'the function');
        return $this->onSession(function () use ($function) {
            if (!$this->sendEnable($function)) {
                return false;
            }
            $this->enabled[$function] = $function;
            return true;
        });
    }

    /** Ends the session, if there is one. The next call opens another. */
    public function close(): void
    {
        if ($this->socket !== null) {
            @fwrite($this->socket, "QUIT\r\n");
            $this->drop();
        }
    }

    /**
     * Runs the exchange on the session, and once more on a new one if a session left open from
     * earlier fails: the api closes one it has had enough of, which shows only when it is used.
     * Nothing here changes anything at the api, so a second try is safe.
     *
     * @template T
     * @param callable(): T $exchange
     * @return T
     */
    private function onSession(callable $exchange): mixed
    {
        $reused = $this->socket !== null;
        try {
            $this->connect();
            return $exchange();
        } catch (IsProxyConnectionException $e) {
            if (!$reused) {
                throw $e;
            }
            $this->connect();
            return $exchange();
        }
    }

    private function connect(): void
    {
        if ($this->socket !== null) {
            return;
        }
        $context = stream_context_create(['ssl' => [
            'peer_name' => $this->host,
            'verify_peer' => true,
            'verify_peer_name' => true,
        ]]);
        $socket = @stream_socket_client(
            "tcp://{$this->host}:{$this->port}",
            $code,
            $message,
            $this->connectTimeout,
            STREAM_CLIENT_CONNECT,
            $context
        );
        if (!is_resource($socket)) {
            throw new IsProxyConnectionException("cannot connect to IsProxy at {$this->host}:{$this->port}: {$message}");
        }
        $seconds = (int) floor($this->readTimeout);
        stream_set_timeout($socket, $seconds, (int) (($this->readTimeout - $seconds) * 1000000));
        $this->socket = $socket;

        $this->write('STARTTLS');
        $answer = $this->read();
        if (preg_match('/^100\s+ok\b/i', $answer) !== 1) {
            $this->fail("IsProxy refused STARTTLS, so the key was not sent: {$answer}");
        }
        // what is already here came in the clear: read after the handshake, it would pass for an answer from inside it
        if (stream_get_meta_data($socket)['unread_bytes'] > 0) {
            $this->fail("IsProxy at {$this->host} sent more before the encryption than it should, so the key was not sent");
        }
        $methods = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
        if (@stream_socket_enable_crypto($socket, true, $methods) !== true) {
            $this->fail("no TLS session with IsProxy at {$this->host}, so the key was not sent: is its certificate valid for this host?");
        }
        $this->write("LOGIN {$this->apiKey}");
        $answer = $this->read();
        if (preg_match('/^100\s+login ok\b/i', $answer) !== 1) {
            $this->fail("IsProxy refused the login: {$answer}");
        }
        foreach ($this->enabled as $function) {
            if (!$this->sendEnable($function)) {
                $this->fail("IsProxy no longer takes the function {$function}");
            }
        }
    }

    private function sendEnable(string $function): bool
    {
        $this->write("ENABLE {$function}");
        return preg_match('/^100\s+ok\b/i', $this->read()) === 1;
    }

    /**
     * The checks go out together and the answers come as they are ready, in any order.
     *
     * @param list<string> $names
     *
     * @return list<IsProxyDomain>
     */
    private function checkBurst(array $names): array
    {
        $this->write(implode("\r\n", array_map(static fn (string $name) => "IS {$name}", $names)));
        $results = [];
        foreach ($names as $_) {
            $results[] = $this->parse($this->read());
        }
        $positions = array_flip(array_map('strtolower', $names));
        $position = static fn (IsProxyDomain $result) => $positions[strtolower($result->getDomain())] ?? PHP_INT_MAX;
        usort($results, static fn (IsProxyDomain $a, IsProxyDomain $b) => $position($a) <=> $position($b));
        return $results;
    }

    /**
     * `<domain> <status>`, then `(key=value,...)` when a function adds to it, with `(`, `)` and
     * `,` in a value escaped by a backslash. A status this client does not know yet is kept.
     */
    private function parse(string $line): IsProxyDomain
    {
        // `400 not authenticated` has the shape of an answer, and is an error
        if (
            preg_match('/^\d{3}\s/', $line) === 1
            || preg_match('/^(?<domain>\S+)\s+(?<status>[^()\s][^()]*?)(?:\s*\((?<extras>.*)\))?$/', $line, $match) !== 1
        ) {
            $this->fail("an answer from IsProxy that is no check result: {$line}");
        }
        $extras = [];
        if (($match['extras'] ?? '') !== '') {
            foreach (preg_split('/(?<!\\\\),/', $match['extras']) ?: [] as $extra) {
                [$key, $value] = explode('=', $extra, 2) + [1 => ''];
                $extras[$key] = preg_replace('/\\\\([(),])/', '$1', $value) ?? $value;
            }
        }
        return new IsProxyDomain($match['domain'], $match['status'], $extras);
    }

    private function write(string $command): void
    {
        if ($this->socket === null || @fwrite($this->socket, "{$command}\r\n") === false) {
            $this->fail("the connection to IsProxy at {$this->host} was lost");
        }
    }

    private function read(): string
    {
        $line = $this->socket === null ? false : @fgets($this->socket);
        if ($line === false) {
            $timedOut = $this->socket !== null && stream_get_meta_data($this->socket)['timed_out'];
            $this->fail($timedOut
                ? "IsProxy at {$this->host} did not answer within {$this->readTimeout} seconds"
                : "the connection to IsProxy at {$this->host} was lost");
        }
        return trim($line);
    }

    /** Ends the session, as a late answer on it would be read as the answer to the next check. */
    private function fail(string $message): never
    {
        $this->drop();
        throw new IsProxyConnectionException($message);
    }

    private function drop(): void
    {
        if ($this->socket !== null) {
            @fclose($this->socket);
            $this->socket = null;
        }
    }

    /**
     * It goes into a command of words on one line, so anything else would end the word or the
     * command: a line break in a name sends a command of its own, and a space in `IS` makes the
     * first word an api key. The message never carries the value.
     */
    private static function refuseInCommand(#[\SensitiveParameter] string $value, string $what): void
    {
        if ($value === '' || preg_match('/[\s\x00-\x1F\x7F]/', $value) === 1) {
            throw new \InvalidArgumentException("{$what} is empty or holds whitespace or a control character, so it is refused");
        }
    }
}
