<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/admin/access-menus',
    summary: '/api/admin/access-menus',
    description: 'Retrieve the role-to-menu permission matrix',
    tags: ['Access Menus'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 403, ref: '#/components/responses/ForbiddenResponse'),
    ]
)]
#[OA\Post(
    path: '/api/admin/access-menus',
    summary: '/api/admin/access-menus',
    description: 'Update navigation menu permissions for a specific role',
    tags: ['Access Menus'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['role', 'menu_ids'],
            properties: [
                new OA\Property(property: 'role', type: 'string', enum: ['superadmin', 'admin', 'hrd', 'siswa', 'alumni']),
                new OA\Property(property: 'menu_ids', type: 'array', items: new OA\Items(type: 'string', example: '1')),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/users',
    summary: '/api/admin/users',
    description: 'List application users (paginated, role filter, search)',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(name: 'role', in: 'query', schema: new OA\Schema(type: 'string', enum: ['superadmin', 'admin', 'hrd', 'siswa', 'alumni'])),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/users/options',
    summary: '/api/admin/users/options',
    description: 'Dropdown role options for the user form',
    tags: ['Users'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/users',
    summary: '/api/admin/users',
    description: 'Create a new user',
    tags: ['Users'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['full_name', 'email', 'password', 'role'],
            properties: [
                new OA\Property(property: 'full_name', type: 'string', example: 'Staff BKI'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'staff@skariga.sch.id'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8),
                new OA\Property(property: 'role', type: 'string', enum: ['superadmin', 'admin', 'hrd', 'siswa', 'alumni']),
                new OA\Property(property: 'company_id', type: 'string', nullable: true, example: '1'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/users/{user}',
    summary: '/api/admin/users/{user}',
    description: 'Retrieve user details',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/users/{user}',
    summary: '/api/admin/users/{user}',
    description: 'Update user details and role',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'full_name', type: 'string'),
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'role', type: 'string', enum: ['superadmin', 'admin', 'hrd', 'siswa', 'alumni']),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/users/{user}',
    summary: '/api/admin/users/{user}',
    description: 'Soft delete a user',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/users/{user}/toggle-active',
    summary: '/api/admin/users/{user}/toggle-active',
    description: 'Toggle user active status',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/users/{user}/reset-password',
    summary: '/api/admin/users/{user}/reset-password',
    description: 'Override user password by superadmin',
    tags: ['Users'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8),
                new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', minLength: 8),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
final class SuperadminPaths {}
