<?php

declare(strict_types=1);

namespace Kount\Tests\Integration;

use Kount\KountCommerceApi;
use Kount\Models\Components\OrderPostBody;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Opt-in live smoke test against the Kount sandbox: one real OAuth2 token
 * exchange plus one order evaluation. Evidence, never a CI gate — it only
 * runs when KOUNT_SANDBOX_CLIENT_ID / KOUNT_SANDBOX_CLIENT_SECRET are set
 * (optionally KOUNT_SANDBOX_SERVER_URL / KOUNT_SANDBOX_TOKEN_URL to pin the
 * still-unverified default hosts).
 */
#[Group('live')]
final class SandboxSmokeTest extends TestCase
{
    public function testTokenExchangeAndOrderEvaluationAgainstSandbox(): void
    {
        $clientId = getenv('KOUNT_SANDBOX_CLIENT_ID') ?: null;
        $clientSecret = getenv('KOUNT_SANDBOX_CLIENT_SECRET') ?: null;

        if ($clientId === null || $clientSecret === null) {
            self::markTestSkipped('KOUNT_SANDBOX_CLIENT_ID / KOUNT_SANDBOX_CLIENT_SECRET not set.');
        }

        $builder = KountCommerceApi::builder()
            ->setOAuth($clientId, $clientSecret, tokenUrl: getenv('KOUNT_SANDBOX_TOKEN_URL') ?: null)
            ->useSandbox();

        $serverUrl = getenv('KOUNT_SANDBOX_SERVER_URL') ?: null;
        if ($serverUrl !== null) {
            $builder->setServerUrl($serverUrl);
        }

        $sdk = $builder->build();

        $result = $sdk->orders->evaluate(
            new OrderPostBody(
                merchantOrderId: 'sdk-smoke-' . bin2hex(random_bytes(6)),
                deviceSessionId: bin2hex(random_bytes(16)),
            ),
            riskInquiry: true,
        );

        self::assertNotNull($result->order, 'sandbox must return an order envelope');
        self::assertNotNull($result->order->riskInquiry?->decision, 'sandbox must return a risk decision');
    }
}
