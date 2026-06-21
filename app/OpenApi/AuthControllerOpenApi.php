<?php

namespace App\OpenApi;

use App\Http\Controllers\Api\Auth\AuthController;
use OpenApi\Attributes as OA;

/**
 * OpenAPI for {@see AuthController} (paths, tag, JWT security, related schemas).
 */
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'JWT from POST /api/v1/auth/login. Send as: Authorization: Bearer {token}'
)]
#[OA\Tag(name: 'Auth', description: 'JWT login, refresh, profile, logout')]
#[OA\Schema(
    schema: 'LoginCredentials',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email'),
        new OA\Property(property: 'password', type: 'string', format: 'password'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'JwtAccessTokenData',
    title: 'JWT access token payload',
    properties: [
        new OA\Property(
            property: 'access_token',
            type: 'string',
            example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9…',
            description: 'JWT string — copy from a real POST /auth/login response (Try it out), not this placeholder.'
        ),
        new OA\Property(property: 'token_type', type: 'string', example: 'bearer'),
        new OA\Property(property: 'expires_in', type: 'integer', example: 3600, description: 'Seconds until expiry (JWT_TTL × 60)'),
    ],
    type: 'object'
)]
#[OA\PathItem(
    path: '/api/v1/auth/login',
    post: new OA\Post(
        operationId: 'authLogin',
        description: 'Exchange email/password for a JWT access token.',
        summary: 'Login',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/LoginCredentials',
                example: ['email' => 'test@example.com', 'password' => 'password']
            )
        ),
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(property: 'data', ref: '#/components/schemas/JwtAccessTokenData'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Invalid credentials'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    ),
)]
#[OA\PathItem(
    path: '/api/v1/auth/logout',
    post: new OA\Post(
        operationId: 'authLogout',
        description: 'Invalidate the current JWT (blacklist).',
        summary: 'Logout',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(property: 'data', description: 'Typically {}', type: 'object'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    ),
)]
#[OA\PathItem(
    path: '/api/v1/auth/me',
    get: new OA\Get(
        operationId: 'authMe',
        description: 'Current user from JWT.',
        summary: 'Current user',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(property: 'data', ref: '#/components/schemas/User'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    ),
)]
#[OA\PathItem(
    path: '/api/v1/auth/refresh',
    post: new OA\Post(
        operationId: 'authRefresh',
        description: 'Issue a new access token using a valid (possibly expired within refresh window) JWT.',
        summary: 'Refresh JWT',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    allOf: [
                        new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'),
                        new OA\Schema(
                            properties: [
                                new OA\Property(property: 'data', ref: '#/components/schemas/JwtAccessTokenData'),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Token missing or invalid'),
        ]
    ),
)]
final class AuthControllerOpenApi {}
