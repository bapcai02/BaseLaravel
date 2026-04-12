<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCode;
use Exception;
use Throwable;

/**
 * Domain / application errors that should map to a JSON API envelope.
 */
class ApiException extends Exception
{
    public function __construct(
        string $message,
        public readonly ApiErrorCode $errorCode,
        public readonly int $httpStatus = 400,
        public readonly mixed $errors = null,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }
}
