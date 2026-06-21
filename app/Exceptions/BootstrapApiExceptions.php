<?php

namespace App\Exceptions;

use App\Support\ApiResponder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\SecretMissingException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Throwable;

final class BootstrapApiExceptions
{
    public static function register(Exceptions $exceptions): void
    {
        $exceptions->render(function (ValidationException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::fromValidationException($e);
            }
        });

        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(__('api.not_found'), 404);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    $e->getMessage() !== '' ? $e->getMessage() : __('api.http_not_found'),
                    $e->getStatusCode()
                );
            }
        });

        $exceptions->render(function (UnauthorizedHttpException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    $e->getMessage() !== '' ? $e->getMessage() : __('api.unauthenticated'),
                    $e->getStatusCode()
                );
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    $e->getMessage() !== '' ? $e->getMessage() : __('api.unauthenticated'),
                    401
                );
            }
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    $e->getMessage() !== '' ? $e->getMessage() : __('api.forbidden'),
                    403
                );
            }
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    __('api.too_many_requests'),
                    $e->getStatusCode(),
                    ['retry_after' => $e->getHeaders()['Retry-After'] ?? null]
                );
            }
        });

        $exceptions->render(function (ApiException $e, Request $request) {
            if (is_api_request($request)) {
                return ApiResponder::error(
                    $e->getMessage(),
                    $e->httpStatus,
                    $e->errors
                );
            }
        });

        $exceptions->render(function (SecretMissingException $e, Request $request) {
            if (is_api_request($request)) {
                report($e);

                return ApiResponder::error(__('api.jwt_secret_missing'), 500);
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! is_api_request($request)) {
                return null;
            }

            if ($e instanceof ValidationException
                || $e instanceof ModelNotFoundException
                || $e instanceof NotFoundHttpException
                || $e instanceof UnauthorizedHttpException
                || $e instanceof AuthenticationException
                || $e instanceof AuthorizationException
                || $e instanceof ThrottleRequestsException
                || $e instanceof ApiException
                || $e instanceof SecretMissingException
            ) {
                return null;
            }

            report($e);

            $details = config('app.debug')
                ? ['exception' => get_class($e)]
                : null;

            return ApiResponder::error(__('api.server_error'), 500, $details);
        });
    }
}
