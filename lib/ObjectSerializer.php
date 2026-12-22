<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

use DateTimeInterface;
use GuzzleHttp\Psr7\Utils;
use RealtimeRegister\Model\ModelInterface;

/**
 * Writes models to the json the api reads and reads the json it answers into models. A
 * webhook's body reads with \RealtimeRegister\RealtimeRegisterClient::parseNotification().
 *
 * @internal the generated operations and models call this
 */
class ObjectSerializer
{
    /**
     * A date-time as the api reads one: to the second, with milliseconds only when there are
     * any, and its offset (`2026-01-02T03:04:05+01:00`, `2026-01-02T03:04:05.120+01:00`).
     */
    private static function formatDateTime(DateTimeInterface $value): string
    {
        $milliseconds = $value->format('v');
        return $value->format('Y-m-d\TH:i:s') . ($milliseconds === '000' ? '' : '.' . $milliseconds) . $value->format('P');
    }

    /**
     * Serialize data
     *
     * @param mixed       $data   the data to serialize
     * @param string|null $type   the OpenAPIToolsType of the data
     * @param string|null $format the format of the OpenAPITools type of the data
     *
     * @return scalar|object|array|null serialized form of $data
     */
    public static function sanitizeForSerialization(mixed $data, ?string $type = null, ?string $format = null): mixed
    {
        if ($format === 'byte' && is_string($data)) {
            // `format: byte`: the caller holds the bytes, the wire carries their base64
            return base64_encode($data);
        }

        if (is_scalar($data) || null === $data) {
            return $data;
        }

        // any date - \DateTimeImmutable as much as \DateTime. The stock check named
        // \DateTime only, so an immutable date went out as `{}`
        if ($data instanceof \DateTimeInterface) {
            return ($format === 'date') ? $data->format('Y-m-d') : self::formatDateTime($data);
        }

        if ($data instanceof \BackedEnum) {
            return $data->value;
        }

        if (is_array($data)) {
            // a php array is a list or a map by what the schema says it is, not by
            // its keys. json_encode looks at the keys, so an empty map went out as `[]`, a
            // map keyed "0".."n-1" as a list, and a list with a gap in its keys (an
            // array_filter) as an object. A map is a json object, empty or
            // not; a list is a json array, its keys renumbered. A value the schema does not
            // type (inside `object`) has nothing else to go by and keeps json_encode's rule.
            if (is_string($type) && str_ends_with($type, '[]')) {
                $itemType = substr($type, 0, -2);
                return array_map(
                    fn ($value) => self::sanitizeForSerialization($value, $itemType, $format),
                    array_values($data)
                );
            }
            $itemType = self::mapValueType($type);
            if ($itemType !== null) {
                $values = new \stdClass();
                foreach ($data as $key => $value) {
                    $values->{(string) $key} = self::sanitizeForSerialization($value, $itemType, $format);
                }
                return $values;
            }
            foreach ($data as $property => $value) {
                $data[$property] = self::sanitizeForSerialization($value);
            }
            return $type === 'object' ? (object) $data : $data;
        }

        if (is_object($data)) {
            $values = [];
            if ($data instanceof ModelInterface) {
                $formats = $data::openAPIFormats();
                foreach ($data::openAPITypes() as $property => $openAPIType) {
                    $getter = $data::getters()[$property];
                    $value = $data->$getter();
                    if ($value !== null && !in_array($openAPIType, ['\DateTime', '\SplFileObject', 'array', 'bool', 'boolean', 'byte', 'float', 'int', 'integer', 'mixed', 'number', 'object', 'string', 'void'], true)) {
                        if (is_subclass_of($openAPIType, '\BackedEnum')) {
                            if (is_scalar($value)) {
                                $value = $openAPIType::tryFrom($value);
                                if ($value === null) {
                                    $imploded = implode("', '", array_map(fn($case) => $case->value, $openAPIType::cases()));
                                    throw new \InvalidArgumentException(
                                        sprintf(
                                            "Invalid value for enum '%s', must be one of: '%s'",
                                            $openAPIType::class,
                                            $imploded
                                        )
                                    );
                                }
                            }
                        }
                    }
                    if (($data::isNullable($property) && $data->isNullableSetToNull($property)) || $value !== null) {
                        $values[$data::attributeMap()[$property]] = self::sanitizeForSerialization($value, $openAPIType, $formats[$property]);
                    }
                }
            } else {
                foreach ($data as $property => $value) {
                    $values[$property] = self::sanitizeForSerialization($value);
                }
            }
            return (object) $values;
        } else {
            return (string)$data;
        }
    }

    /**
     * The type of a map's values - `int` for `array<string,int>` or `map[string,int]` -
     * or null when $type is no map.
     */
    private static function mapValueType(?string $type): ?string
    {
        if ($type === null || !preg_match('/^(?:array<[^,]*,(.*)>|map\[[^,]*,(.*)\])$/s', $type, $match)) {
            return null;
        }
        return $match[1] !== '' ? $match[1] : $match[2];
    }

    /**
     * Shorter timestamp microseconds to 6 digits length.
     *
     * @param string $timestamp Original timestamp
     *
     * @return string the shorten timestamp
     */
    public static function sanitizeTimestamp(string $timestamp): string
    {
        return preg_replace('/(:\d{2}.\d{6})\d*/', '$1', $timestamp);
    }

    /**
     * Take value and turn it into a string suitable for inclusion in
     * the path, by url-encoding.
     *
     * "", "." and ".." are refused: in the url they are no segment at all, the url's dot
     * segments are resolved, and the call would reach another endpoint.
     *
     * @param string $value a string which will be part of the path
     * @param string $name  the path parameter's name, for the refusal
     *
     * @throws \InvalidArgumentException for "", "." or ".."
     * @return string the serialized object
     */
    public static function toPathValue(string $value, string $name = 'value'): string
    {
        $segment = self::toString($value);
        if ($segment === '' || $segment === '.' || $segment === '..') {
            throw new \InvalidArgumentException(
                "path parameter $name is \"$segment\": a path parameter cannot be empty, \".\" or \"..\""
            );
        }
        return rawurlencode($segment);
    }

    /**
     * A query parameter as the pair buildQuery() writes: every one an operation takes is a
     * scalar - a string, an integer, a boolean or an enum's value - and goes out as
     * `name=value`. One left out (null), or an empty string, is no pair at all when the
     * parameter is optional, and `name=` when it is required.
     *
     * @return array<string, string|int|bool>
     */
    public static function toQueryValue(string|int|bool|null $value, string $paramName, bool $required): array
    {
        if ($value === null || $value === '') {
            return $required ? [$paramName => ''] : [];
        }
        return [$paramName => $value];
    }

    /**
     * Take value and turn it into a string suitable for inclusion in
     * the parameter. If it's a string, pass through unchanged
     * If it's a datetime object, format it in ISO8601
     * If it's a boolean, convert it to "true" or "false".
     *
     * @param string|int|float|bool|\DateTimeInterface $value the value of the parameter
     *
     * @return string the header string
     */
    public static function toString(string|int|float|bool|\DateTimeInterface $value): string
    {
        if ($value instanceof \DateTimeInterface) { // datetime in ISO8601 format, immutable or not
            return self::formatDateTime($value);
        } elseif (is_bool($value)) {
            return $value ? 'true' : 'false';
        } else {
            return (string) $value;
        }
    }

    /** Above zero while an error body is read: see deserializeLeniently(). */
    private static int $lenient = 0;

    /**
     * deserialize(), minus the check that a model holds what it requires: for an api error
     * body, whose exception has to carry its status whatever the body leaves out. A 500 that
     * answers `{"type":"InternalSRSError"}` is still the 500, an InternalSRSException.
     *
     * @param string[]|null $httpHeaders
     */
    public static function deserializeLeniently(mixed $data, string $class, ?array $httpHeaders = null): mixed
    {
        self::$lenient++;
        try {
            return self::deserialize($data, $class, $httpHeaders);
        } finally {
            self::$lenient--;
        }
    }

    /**
     * Deserialize a JSON string into an object
     *
     * @param mixed         $data          object or primitive to be deserialized
     * @param string        $class         class name is passed as a string
     * @param string[]|null $httpHeaders   HTTP headers
     *
     * @throws ApiException when a model the answer holds lacks a property it requires
     * @return mixed a single or an array of $class instances
     */
    public static function deserialize(mixed $data, string $class, ?array $httpHeaders = null): mixed
    {
        if (null === $data) {
            return null;
        }

        if (strcasecmp(substr($class, -2), '[]') === 0) {
            $data = is_string($data) ? json_decode($data) : $data;

            if (!is_array($data)) {
                throw new \InvalidArgumentException("Invalid array '$class'");
            }

            $subClass = substr($class, 0, -2);
            $values = [];
            foreach ($data as $key => $value) {
                $values[] = self::deserialize($value, $subClass, null);
            }
            return $values;
        }

        if (preg_match('/^(array<|map\[)/', $class)) { // for associative array e.g. array<string,int>
            $data = is_string($data) ? json_decode($data) : $data;
            settype($data, 'array');
            $inner = substr($class, 4, -1);
            $deserialized = [];
            if (strrpos($inner, ",") !== false) {
                $subClass_array = explode(',', $inner, 2);
                $subClass = $subClass_array[1];
                foreach ($data as $key => $value) {
                    $deserialized[$key] = self::deserialize($value, $subClass, null);
                }
            }
            return $deserialized;
        }

        // an untyped value (Process.command, Notification.payload) is associative
        // arrays all the way down. The stock code cast only the top level, so an object
        // inside it stayed a stdClass and `$command['contacts'][0]['handle']` failed with
        // "Cannot use object of type stdClass as array"
        if ($class === 'object' || $class === 'mixed') {
            return self::untyped($data);
        }

        // a date reads as a \DateTimeImmutable, which nothing a caller does to it can
        // change under the model holding it
        if ($class === '\DateTime') {
            // Some APIs return an invalid, empty string as a
            // date-time property. DateTime::__construct() will return
            // the current time for empty input which is probably not
            // what is meant. The invalid empty string is probably to
            // be interpreted as a missing field/value. Let's handle
            // this graceful.
            if (!empty($data)) {
                try {
                    return new \DateTimeImmutable($data);
                } catch (\Exception $exception) {
                    // Some APIs return a date-time with too high nanosecond
                    // precision for php's DateTime to handle.
                    // With provided regexp 6 digits of microseconds saved
                    return new \DateTimeImmutable(self::sanitizeTimestamp($data));
                }
            } else {
                return null;
            }
        }

        if ($class === '\Psr\Http\Message\StreamInterface') {
            return Utils::streamFor($data);
        }

        if ($class === 'byte') {
            // a `format: byte` field (see the model loop below): base64 on the wire, the
            // bytes themselves in the model
            if (!is_string($data)) {
                throw new \InvalidArgumentException('a byte field holds base64 text, not ' . get_debug_type($data));
            }
            $bytes = self::decodeBase64($data);
            if ($bytes === null) {
                throw new \InvalidArgumentException('a byte field holds text that is not base64');
            }
            return $bytes;
        }

        /** @psalm-suppress ParadoxicalCondition */
        // handle primitive types
        if (in_array($class, ['\DateTime'], true)) {
            return $data;
        } elseif (in_array($class, ['array', 'bool', 'boolean', 'float', 'double', 'int', 'integer', 'object', 'string', 'null'], true)) {
            if (!is_scalar($data) && !in_array($class, ['array', 'object', 'null'], true)) {
                // a list or an object where the model has a scalar is no such model
                throw new \InvalidArgumentException("a $class field holds " . get_debug_type($data));
            }
            // type ref: https://www.php.net/manual/en/function.settype.php
            // byte, mixed, void in the old php client were removed
            settype($data, $class);
            return $data;
        }


        if (is_subclass_of($class, '\BackedEnum')) {
            $data = $class::tryFrom($data);
            if ($data === null && defined($class . '::UNRECOGNIZED')) {
                // a value the api added after this client was generated
                // reads as the placeholder instead of failing the whole answer
                return constant($class . '::UNRECOGNIZED');
            }
            if ($data === null) {
                $imploded = implode("', '", array_map(fn($case) => $case->value, $class::cases()));
                throw new \InvalidArgumentException("Invalid value for enum '$class', must be one of: '$imploded'");
            }
            return $data;
        } else {
            if (is_string($data)) {
                $decoded = json_decode($data);
                // Keep the original string if decode fails (nested values are already PHP strings).
                $data = ($decoded !== null || $data === 'null') ? $decoded : $data;
            }

            if (is_array($data)) {
                $data = (object) $data;
            }

            // If a discriminator is defined and points to a valid subclass, use it: the model
            // its mapping names (an eventType is no class name), else the class the value names.
            $discriminator = $class::DISCRIMINATOR;
            if (!empty($discriminator) && isset($data->{$discriminator}) && is_string($data->{$discriminator})) {
                $value = $data->{$discriminator};
                $subclass = '\RealtimeRegister\Model\\' . ($class::DISCRIMINATOR_MAPPING[$value] ?? $value);
                if (is_subclass_of($subclass, $class)) {
                    $class = $subclass;
                }
            }

            /** @var ModelInterface $instance */
            $instance = new $class();
            foreach ($instance::openAPITypes() as $property => $type) {
                $propertySetter = $instance::setters()[$property];

                if (!isset($propertySetter)) {
                    continue;
                }

                if (!isset($data->{$instance::attributeMap()[$property]})) {
                    if ($instance::isNullable($property)) {
                        $instance->$propertySetter(null);
                    }

                    continue;
                }

                if (isset($data->{$instance::attributeMap()[$property]})) {
                    $propertyValue = $data->{$instance::attributeMap()[$property]};
                    if ($type === 'string' && ($instance::openAPIFormats()[$property] ?? null) === 'byte') {
                        $type = 'byte';
                    }
                    $instance->$propertySetter(self::deserialize($propertyValue, $type, null));
                }
            }

            // a required property the answer left out: the getter's type rules out the null
            $missing = self::$lenient > 0 ? [] : $instance->listMissingRequired();
            if ($missing !== []) {
                throw new ApiException(sprintf(
                    'the answer holds a %s without %s, which it requires',
                    $instance->getModelName(),
                    implode(', ', $missing)
                ));
            }

            return $instance;
        }
    }

    /**
     * Build a query string from an array of key value pairs.
     *
     * This function can use the return value of `parse()` to build a query
     * string. This function does not modify the provided keys when an array is
     * encountered (like `http_build_query()` would).
     *
     * @param array     $params              Query string parameters.
     * @param int|false $encoding            Set to false to not encode, PHP_QUERY_RFC3986
     *                                       to encode using RFC3986, or PHP_QUERY_RFC1738
     *                                       to encode using RFC1738.
     */
    public static function buildQuery(array $params, $encoding = PHP_QUERY_RFC3986): string
    {
        if (!$params) {
            return '';
        }

        if ($encoding === false) {
            $encoder = function (string $str): string {
                return $str;
            };
        } elseif ($encoding === PHP_QUERY_RFC3986) {
            $encoder = 'rawurlencode';
        } elseif ($encoding === PHP_QUERY_RFC1738) {
            $encoder = 'urlencode';
        } else {
            throw new \InvalidArgumentException('Invalid type');
        }

        $castBool = fn ($v) => $v ? 'true' : 'false';

        $qs = '';
        foreach ($params as $k => $v) {
            $k = $encoder((string) $k);
            if (!is_array($v)) {
                $qs .= $k;
                $v = is_bool($v) ? $castBool($v) : $v;
                if ($v !== null) {
                    $qs .= '='.$encoder((string) $v);
                }
                $qs .= '&';
            } else {
                foreach ($v as $vv) {
                    $qs .= $k;
                    $vv = is_bool($vv) ? $castBool($vv) : $vv;
                    if ($vv !== null) {
                        $qs .= '='.$encoder((string) $vv);
                    }
                    $qs .= '&';
                }
            }
        }

        return $qs ? substr($qs, 0, -1) : '';
    }

    /**
     * One exchange as the debug switch writes it: the request line, its headers and body,
     * then the response status and headers. The Authorization header's credential reads
     * [REDACTED] - this goes to logs, and the api key must not.
     */
    public static function debugTranscript(\GuzzleHttp\TransferStats $stats): string
    {
        $request = $stats->getRequest();
        $lines = [sprintf('> %s %s HTTP/%s', $request->getMethod(), $request->getUri(), $request->getProtocolVersion())];
        foreach ($request->getHeaders() as $name => $values) {
            foreach ($values as $value) {
                if (strcasecmp($name, 'Authorization') === 0) {
                    $scheme = strstr($value, ' ', true);
                    $value = ($scheme === false ? '' : $scheme . ' ') . '[REDACTED]';
                }
                $lines[] = "> {$name}: {$value}";
            }
        }
        $body = $request->getBody();
        if ($body->isSeekable() && $body->getSize()) {
            $lines[] = '>';
            $lines[] = (string) $body;
            $body->rewind();
        }
        $response = $stats->getResponse();
        if ($response === null) {
            // what the handler failed with: curl's error number, or - a streamed call, an
            // export, goes through guzzle's stream handler - the exception, which holds the
            // request, its Authorization header and all. Its message, never the whole of it.
            $error = $stats->getHandlerErrorData();
            $lines[] = '< no response: ' . match (true) {
                $error instanceof \Throwable => $error->getMessage(),
                is_scalar($error) => (string) $error,
                default => get_debug_type($error),
            };
        } else {
            $lines[] = sprintf('< HTTP/%s %d %s', $response->getProtocolVersion(), $response->getStatusCode(), $response->getReasonPhrase());
            foreach ($response->getHeaders() as $name => $values) {
                foreach ($values as $value) {
                    $lines[] = "< {$name}: {$value}";
                }
            }
        }
        return implode("\n", $lines) . "\n\n";
    }

    /**
     * A decoded json value with every object as an associative array, nested ones included.
     */
    private static function untyped(mixed $data): mixed
    {
        if ($data instanceof \stdClass) {
            $data = get_object_vars($data);
        }
        return is_array($data) ? array_map([self::class, 'untyped'], $data) : $data;
    }

    /**
     * Decodes standard base64 strictly - padding as sent, whitespace and line breaks
     * around or inside the text ignored - into the bytes it encodes.
     *
     * @return string|null the bytes as a binary string, null if $text is not base64
     */
    public static function decodeBase64(string $text): ?string
    {
        $compact = preg_replace('/\s+/', '', $text);
        if ($compact === null || strlen($compact) % 4 !== 0) {
            return null;
        }
        $bytes = base64_decode($compact, true);
        return $bytes === false ? null : $bytes;
    }

    /**
     * The plain variant of an operation that answers `format: byte`: decodes the base64
     * body the raw `*WithHttpInfo` variant returns into the bytes it carries.
     *
     * @param ApiResponse<string> $response what the raw variant returned: the body is base64 text
     *
     * @throws ApiException when the body is not base64
     * @return string the decoded bytes, a binary string
     */
    public static function decodeByteResponse(ApiResponse $response): string
    {
        $body = $response->getData();
        $statusCode = $response->getStatusCode();
        $headers = $response->getHeaders();
        $bytes = is_string($body) ? self::decodeBase64($body) : null;
        if ($bytes === null) {
            throw new ApiException(
                sprintf('[%d] The response body is not base64, the encoding the api declares for it', $statusCode),
                $statusCode,
                $headers,
                is_string($body) ? $body : null
            );
        }
        return $bytes;
    }

    /**
     * Refuses a request that carries the UNRECOGNIZED case of an enum, in an argument or
     * anywhere in a model.
     *
     * A value the api sent that this client does not know reads as that case, which keeps an
     * answer usable. Sent back - a read-modify-write of a model holding one - it would put the
     * case's text into the request. The case is checked, not the text: a string a caller
     * wrote goes out as written, whatever it spells. Checked where every request is
     * assembled, so a model holding the case still serializes for a cache.
     *
     * @throws \InvalidArgumentException
     */
    public static function refuseUnrecognized(mixed ...$values): void
    {
        foreach ($values as $value) {
            if ($value instanceof \BackedEnum) {
                if ($value->name === 'UNRECOGNIZED') {
                    throw new \InvalidArgumentException('this request carries ' . $value::class . '::UNRECOGNIZED, the case an enum value this client does not know is read as. It is not a value the api accepts, so nothing was sent: set the field to a real value');
                }
            } elseif (is_array($value)) {
                self::refuseUnrecognized(...array_values($value));
            } elseif ($value instanceof ModelInterface) {
                foreach ($value::getters() as $getter) {
                    try {
                        $held = $value->$getter();
                    } catch (\LogicException) {
                        continue; // a required property left unset holds no case
                    }
                    self::refuseUnrecognized($held);
                }
            }
        }
    }
}
