<?php

namespace App\OpenApi;

use App\Interfaces\Http\Controllers\Api\User\UserController;
use OpenApi\Attributes as OA;

/**
 * OpenAPI for {@see UserController}.
 */
#[OA\Tag(name: 'Users', description: 'User resources')]
#[OA\Schema(
    schema: 'User',
    required: ['id', 'name', 'email'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Ada Lovelace'),
        new OA\Property(property: 'email', type: 'string', format: 'email'),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ]
)]
#[OA\PathItem(
    path: '/api/v1/users',
    get: new OA\Get(
        operationId: 'usersIndex',
        description: 'Paginated users (filters via UserRepository::buildQuery — search/sort from query).',
        summary: 'List users',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', maximum: 100)),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OA\Items(ref: '#/components/schemas/User')
                                ),
                                new OA\Property(
                                    property: 'meta',
                                    properties: [
                                        new OA\Property(
                                            property: 'pagination',
                                            properties: [
                                                new OA\Property(property: 'current_page', type: 'integer'),
                                                new OA\Property(property: 'last_page', type: 'integer'),
                                                new OA\Property(property: 'per_page', type: 'integer'),
                                                new OA\Property(property: 'total', type: 'integer'),
                                                new OA\Property(property: 'from', type: 'integer', nullable: true),
                                                new OA\Property(property: 'to', type: 'integer', nullable: true),
                                            ],
                                            type: 'object'
                                        ),
                                    ],
                                    type: 'object'
                                ),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    ),
)]
final class UserControllerOpenApi {}
