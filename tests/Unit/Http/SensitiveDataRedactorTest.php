<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Http;

use Kount\Http\SensitiveDataRedactor;
use PHPUnit\Framework\TestCase;

final class SensitiveDataRedactorTest extends TestCase
{
    private SensitiveDataRedactor $redactor;

    protected function setUp(): void
    {
        $this->redactor = new SensitiveDataRedactor();
    }

    public function testMasksBasicAndBearerAuthorizationCaseInsensitively(): void
    {
        self::assertSame(
            [
                'Authorization' => ['***'],
                'authorization' => ['***'],
                'Accept' => ['application/json'],
                'User-Agent' => ['kount-commerce-php-sdk/0.1.0'],
            ],
            $this->redactor->redactHeaders([
                'Authorization' => ['Basic dXNlcjpwYXNz'],
                'authorization' => ['Bearer live-token'],
                'Accept' => ['application/json'],
                'User-Agent' => ['kount-commerce-php-sdk/0.1.0'],
            ]),
        );
    }

    public function testMasksEveryTokenKeyInFlatJsonBodyKeepingOtherFields(): void
    {
        // Substring match, so both access_token and token_type are masked
        // (over-redacting a harmless field is safer than leaking a secret);
        // non-token fields are preserved verbatim.
        self::assertSame(
            '{"access_token":"***","token_type":"***","expires_in":1200,"scope":"k1_integration_api"}',
            $this->redactor->redactBody(
                '{"access_token":"live","token_type":"Bearer","expires_in":1200,"scope":"k1_integration_api"}',
            ),
        );
    }

    public function testMasksTokenKeysNestedInJson(): void
    {
        self::assertSame(
            '{"data":{"refresh_token":"***","items":[{"id_token":"***","name":"widget"}]}}',
            $this->redactor->redactBody(
                '{"data":{"refresh_token":"r","items":[{"id_token":"i","name":"widget"}]}}',
            ),
        );
    }

    public function testLeavesFormHtmlAndEmptyBodiesVerbatim(): void
    {
        self::assertSame(
            'grant_type=client_credentials&scope=k1_integration_api',
            $this->redactor->redactBody('grant_type=client_credentials&scope=k1_integration_api'),
        );
        self::assertSame('<html>gateway error</html>', $this->redactor->redactBody('<html>gateway error</html>'));
        self::assertSame('', $this->redactor->redactBody(''));
        self::assertNull($this->redactor->redactBody(null));
    }

    public function testHonorsCustomHeadersAndKeySubstrings(): void
    {
        $redactor = new SensitiveDataRedactor(
            sensitiveHeaders: ['x-api-key'],
            sensitiveKeySubstrings: ['secret'],
        );

        self::assertSame(
            [
                'X-Api-Key' => ['***'],
                'Authorization' => ['Bearer keep'],
            ],
            $redactor->redactHeaders([
                'X-Api-Key' => ['k'],
                'Authorization' => ['Bearer keep'],
            ]),
        );
        self::assertSame(
            '{"client_secret":"***","access_token":"kept"}',
            $redactor->redactBody('{"client_secret":"s","access_token":"kept"}'),
        );
    }
}
