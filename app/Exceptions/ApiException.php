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
    public ApiErrorCode $errorCode;

    public int $httpStatus;

    /** @var mixed */
    public $errors;

    public function __construct(
        string $message,
        ApiErrorCode $errorCode,
        int $httpStatus = 400,
        $errors = null,
        ?Throwable $previous = null
    ) {
        $this->errorCode = $errorCode;
        $this->httpStatus = $httpStatus;
        $this->errors = $errors;

        parent::__construct($message, 0, $previous);
    }
}
