<?php

declare(strict_types=1);

namespace Kount\Tests\Support;

use Nyholm\Psr7\Response;

trait BuildsResponses
{
    protected function jsonResponse(int $status, string $body): Response
    {
        return new Response($status, [
            'Content-Type' => 'application/json',
        ], $body);
    }

    protected function tokenResponse(string $token = 'token-1', int $expiresIn = 1200): Response
    {
        return $this->jsonResponse(200, (string) json_encode([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $expiresIn,
            'scope' => 'k1_integration_api',
        ]));
    }

    protected function fixture(string $name): string
    {
        $path = __DIR__ . '/../fixtures/' . $name;
        $content = file_get_contents($path);
        if ($content === false) {
            throw new \RuntimeException('Missing fixture ' . $path);
        }

        return $content;
    }
}
