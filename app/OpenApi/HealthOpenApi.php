<?php

namespace App\OpenApi;

use App\Http\Controllers\Api\Health\HealthController;
use OpenApi\Attributes as OA;

/**
 * OpenAPI for {@see HealthController} and Laravel `/up`.
 */
#[OA\Tag(name: 'Health', description: 'Application health (DB / Redis)')]
#[OA\Schema(
    schema: 'HealthStatusData',
    required: ['status', 'checks'],
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'ok'),
        new OA\Property(
            property: 'checks',
            properties: [
                new OA\Property(property: 'database', type: 'boolean', example: true),
                new OA\Property(property: 'redis', type: 'boolean', example: true),
            ],
            type: 'object'
        ),
    ],
    type: 'object'
)]
#[OA\PathItem(
    path: '/api/v1/health',
    get: new OA\Get(
        operationId: 'healthStatus',
        description: 'JSON health check (pings DB/Redis via DiagnosingHealth). Returns 500 if a dependency is down.',
        summary: 'Health check',
        tags: ['Health'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(property: 'data', ref: '#/components/schemas/HealthStatusData'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: 'Database or Redis unreachable'),
        ]
    ),
)]
#[OA\PathItem(
    path: '/up',
    get: new OA\Get(
        operationId: 'healthUp',
        description: 'Laravel built-in liveness probe (HTML). Same DB/Redis checks as GET /api/v1/health.',
        summary: 'Liveness probe (/up)',
        tags: ['Health'],
        responses: [
            new OA\Response(response: 200, description: 'Application up'),
            new OA\Response(response: 500, description: 'Dependency check failed'),
        ]
    ),
)]
final class HealthOpenApi {}
