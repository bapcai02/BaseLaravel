<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    openapi: '3.0.0',
    info: new OA\Info(
        title: 'BaseLaravel API',
        version: '1.0.0',
        description: 'REST API documented with L5 Swagger (OpenAPI 3).'
    ),
    servers: [
        new OA\Server(url: '/', description: 'Current host'),
    ]
)]
#[OA\Schema(
    schema: 'ApiSuccessEnvelope',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(property: 'data', description: 'Payload or {} when empty'),
        new OA\Property(
            property: 'meta',
            description: 'Pagination under meta.pagination when listing; otherwise often {}',
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'ApiErrorEnvelope',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(
            property: 'error',
            properties: [
                new OA\Property(property: 'code', type: 'integer', description: 'HTTP status code'),
                new OA\Property(property: 'details', nullable: true, description: 'Validation errors object or null'),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
final class OpenApiInfo {}
