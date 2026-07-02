<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * The OAuth2 token endpoint rejected the client credentials, returned an
 * unusable token response, or the API kept answering 401 after a forced
 * token refresh.
 */
class AuthenticationException extends \RuntimeException implements KountException
{
}
