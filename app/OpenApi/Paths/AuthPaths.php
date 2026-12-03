<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Post(
    path: '/api/login',
    summary: '/api/login',
    description: 'Authenticate user and issue a Sanctum Bearer token',
    tags: ['Auth'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@skariga.sch.id'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
        new OA\Response(response: 429, description: 'Too many failed login attempts'),
    ]
)]
#[OA\Post(
    path: '/api/forgot-password',
    summary: '/api/forgot-password',
    description: 'Send a password reset link to the registered email address',
    tags: ['Auth'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'siswa@skariga.sch.id'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Post(
    path: '/api/reset-password',
    summary: '/api/reset-password',
    description: 'Reset user password using a broker token',
    tags: ['Auth'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['token', 'email', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'token', type: 'string'),
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8),
                new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', minLength: 8),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/me',
    summary: '/api/me',
    description: 'Retrieve the currently authenticated user profile',
    tags: ['Auth'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
#[OA\Get(
    path: '/api/me/menus',
    summary: '/api/me/menus',
    description: 'Retrieve active navigation menus permitted for the current user role',
    tags: ['Auth'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
#[OA\Post(
    path: '/api/logout',
    summary: '/api/logout',
    description: 'Revoke the current user Sanctum token',
    tags: ['Auth'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
final class AuthPaths {}
