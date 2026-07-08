<?php

declare(strict_types=1);

namespace Kount\Http;

/**
 * Redacts credentials from HTTP headers and bodies before they are handed to
 * request-tracing / logging middleware — the piece a PSR-18 tracing decorator
 * needs so it never records a live secret.
 *
 * Two things are sensitive on the Kount pipeline: the {@see Transport} sends
 * `Authorization: Basic …` on the OAuth token POST and `Authorization: Bearer …`
 * on every order call, and the token endpoint answers with an `access_token`.
 * This helper masks exactly those — the whole `Authorization` header value and
 * any body key whose name *contains* "token" (so `token_type` is masked too;
 * over-redacting a harmless field beats leaking a secret) — and leaves
 * everything else (order payloads, error documents, the token request's
 * `grant_type`/`scope` form body) untouched, so a trace stays faithful.
 *
 * ```php
 * $redactor = new SensitiveDataRedactor();
 * $redactor->redactHeaders($request->getHeaders()); // Authorization => ['***']
 * $redactor->redactBody('{"access_token":"live","expires_in":1200}');
 * //        => {"access_token":"***","expires_in":1200}
 * ```
 */
final readonly class SensitiveDataRedactor
{
    public const string MASK = '***';

    /** @var list<string> lower-cased header names masked entirely */
    private array $sensitiveHeaders;

    /** @var list<string> lower-cased substrings; a body key containing one is masked */
    private array $sensitiveKeySubstrings;

    /**
     * @param list<string> $sensitiveHeaders       header names to mask (case-insensitive)
     * @param list<string> $sensitiveKeySubstrings body-key substrings to match (case-insensitive)
     */
    public function __construct(
        array $sensitiveHeaders = ['authorization', 'proxy-authorization'],
        array $sensitiveKeySubstrings = ['token'],
    ) {
        $this->sensitiveHeaders = array_map(strtolower(...), $sensitiveHeaders);
        $this->sensitiveKeySubstrings = array_map(strtolower(...), $sensitiveKeySubstrings);
    }

    /**
     * Mask sensitive headers, keeping the PSR-7 getHeaders() shape. Header
     * names are matched case-insensitively; a masked header keeps its original
     * casing but its value list becomes a single {@see MASK} entry.
     *
     * @param array<array-key, array<string>> $headers PSR-7 getHeaders() output (string[][])
     *
     * @return array<array-key, array<string>>
     */
    public function redactHeaders(array $headers): array
    {
        $redacted = [];
        foreach ($headers as $name => $values) {
            $redacted[$name] = in_array(strtolower((string) $name), $this->sensitiveHeaders, true)
                ? [self::MASK]
                : $values;
        }

        return $redacted;
    }

    /**
     * Mask sensitive keys in a JSON body. Only JSON objects/arrays are
     * rewritten; a body that is not JSON (a form-urlencoded token request, an
     * HTML gateway error page, plain text) or that is null/empty is returned
     * verbatim so the trace is never mangled.
     */
    public function redactBody(?string $body): ?string
    {
        if ($body === null || $body === '') {
            return $body;
        }

        $decoded = json_decode($body, associative: true);
        if (!is_array($decoded)) {
            return $body;
        }

        $encoded = json_encode($this->redactArray($decoded), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Re-encoding cannot realistically fail here (the value came from a
        // successful json_decode), but never return an empty trace on the
        // off-chance it does.
        return $encoded === false ? $body : $encoded;
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return array<array-key, mixed>
     */
    private function redactArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($key) && $this->isSensitiveKey($key)) {
                $data[$key] = self::MASK;

                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->redactArray($value);
            }
        }

        return $data;
    }

    private function isSensitiveKey(string $key): bool
    {
        $key = strtolower($key);
        foreach ($this->sensitiveKeySubstrings as $substring) {
            if (str_contains($key, $substring)) {
                return true;
            }
        }

        return false;
    }
}
