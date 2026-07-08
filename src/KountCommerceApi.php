<?php

declare(strict_types=1);

namespace Kount;

/**
 * KountCommerceApi — entry point for the Kount 360 Commerce APIs
 * (Payments Fraud 2.0).
 *
 * ```php
 * $kount = KountCommerceApi::builder()
 *     ->setOAuth('client-id', 'client-secret')
 *     ->build();
 *
 * $decision = $kount->orders->evaluate($orderPostBody);
 * ```
 */
final readonly class KountCommerceApi
{
    /**
     * NOTE: hosts below are the documented Kount 360 endpoints but have not
     * yet been confirmed against a live sandbox credential (the OpenAPI spec
     * only declares the relative path "/commerce"). Override via
     * builder()->setServerUrl() if your Kount onboarding material differs.
     */
    public const string SERVER_PRODUCTION = 'https://api.kount.com/commerce';

    public const string SERVER_SANDBOX = 'https://api-sandbox.kount.com/commerce';

    /**
     * OAuth2 token endpoint (Okta issuer from the OpenAPI spec + the
     * standard Okta /v1/token path). Unverified against live sandbox; the
     * builder lets you override it.
     */
    public const string TOKEN_URL_PRODUCTION = 'https://login.kount.com/oauth2/ausdppksgrbyM0abp357/v1/token';

    /**
     * Sandbox OAuth2 token endpoint (sandbox Okta issuer per the Kount 360
     * docs). Unverified against live sandbox; the builder lets you
     * override it via useSandbox($tokenUrl).
     */
    public const string TOKEN_URL_SANDBOX = 'https://login.kount.com/oauth2/ausdppkujzCPQuIrY357/v1/token';

    public Orders $orders;

    public static function builder(): KountCommerceApiBuilder
    {
        return new KountCommerceApiBuilder();
    }

    public function __construct(public SDKConfiguration $sdkConfiguration)
    {
        $this->orders = new Orders($this->sdkConfiguration);
    }
}
