<?php

namespace App\Enums;

/**
 * Machine-readable API error/success codes (OpenAPI / clients).
 */
enum ApiErrorCode: string
{
    case Ok = 'OK';

    case ValidationError = 'VALIDATION_ERROR';

    case NotFound = 'NOT_FOUND';

    case Unauthorized = 'UNAUTHORIZED';

    case Forbidden = 'FORBIDDEN';

    case Conflict = 'CONFLICT';

    case TooManyRequests = 'TOO_MANY_REQUESTS';

    case ServerError = 'SERVER_ERROR';

    case BusinessRule = 'BUSINESS_RULE';
}
