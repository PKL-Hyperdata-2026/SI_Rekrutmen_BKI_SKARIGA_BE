<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/admin/dashboard',
    summary: '/api/admin/dashboard',
    description: 'Admin dashboard KPI summary, recruitment trends, and department absorption distribution',
    tags: ['Admin Dashboard'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
        new OA\Response(response: 403, ref: '#/components/responses/ForbiddenResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/standard-types',
    summary: '/api/admin/standard-types',
    description: 'Async-select lookup for standard types by category',
    tags: ['Standard Types'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'category', in: 'query', required: true, schema: new OA\Schema(type: 'string', example: 'company_industry')),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/departments',
    summary: '/api/admin/departments',
    description: 'List vocational departments (paginated or for_select=1)',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/ForSelectParam'),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse'),
        new OA\Response(response: 403, ref: '#/components/responses/ForbiddenResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/departments/options',
    summary: '/api/admin/departments/options',
    description: 'Department dropdown options',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/departments',
    summary: '/api/admin/departments',
    description: 'Create a new department',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['code', 'name'],
            properties: [
                new OA\Property(property: 'code', type: 'string', example: 'TI'),
                new OA\Property(property: 'name', type: 'string', example: 'Informatics Engineering'),
                new OA\Property(property: 'description', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/departments/{department}',
    summary: '/api/admin/departments/{department}',
    description: 'Retrieve department details',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 404, ref: '#/components/responses/NotFoundResponse'),
    ]
)]
#[OA\Put(
    path: '/api/admin/departments/{department}',
    summary: '/api/admin/departments/{department}',
    description: 'Update a department',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['code', 'name'],
            properties: [
                new OA\Property(property: 'code', type: 'string', example: 'TI'),
                new OA\Property(property: 'name', type: 'string', example: 'Informatics Engineering'),
                new OA\Property(property: 'description', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Delete(
    path: '/api/admin/departments/{department}',
    summary: '/api/admin/departments/{department}',
    description: 'Soft delete a department',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/departments/{department}/toggle-active',
    summary: '/api/admin/departments/{department}/toggle-active',
    description: 'Toggle department active status',
    tags: ['Departments'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/majors',
    summary: '/api/admin/majors',
    description: 'List vocational majors (paginated or for_select=1)',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/ForSelectParam'),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(name: 'department_id', in: 'query', schema: new OA\Schema(type: 'string', example: '1')),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/majors/options',
    summary: '/api/admin/majors/options',
    description: 'Department dropdown options for the major form',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/majors',
    summary: '/api/admin/majors',
    description: 'Create a new major',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['department_id', 'code', 'name'],
            properties: [
                new OA\Property(property: 'department_id', type: 'string', example: '1'),
                new OA\Property(property: 'code', type: 'string', example: 'RPL'),
                new OA\Property(property: 'name', type: 'string', example: 'Software Engineering'),
                new OA\Property(property: 'description', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/majors/{major}',
    summary: '/api/admin/majors/{major}',
    description: 'Retrieve major details',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'major', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/majors/{major}',
    summary: '/api/admin/majors/{major}',
    description: 'Update a major',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'major', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['department_id', 'code', 'name'],
            properties: [
                new OA\Property(property: 'department_id', type: 'string', example: '1'),
                new OA\Property(property: 'code', type: 'string', example: 'RPL'),
                new OA\Property(property: 'name', type: 'string', example: 'Software Engineering'),
                new OA\Property(property: 'description', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/majors/{major}',
    summary: '/api/admin/majors/{major}',
    description: 'Soft delete a major',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'major', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/majors/{major}/toggle-active',
    summary: '/api/admin/majors/{major}/toggle-active',
    description: 'Toggle major active status',
    tags: ['Majors'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'major', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/companies',
    summary: '/api/admin/companies',
    description: 'List partner companies / DUDI (paginated or for_select=1)',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/ForSelectParam'),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/companies/options',
    summary: '/api/admin/companies/options',
    description: 'Company industry dropdown options',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/companies',
    summary: '/api/admin/companies',
    description: 'Register a new partner company',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'PT Mitra Industri'),
                    new OA\Property(property: 'industry_id', type: 'string', example: '1'),
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'phone', type: 'string'),
                    new OA\Property(property: 'address', type: 'string'),
                    new OA\Property(property: 'logo', type: 'string', format: 'binary'),
                ]
            )
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/companies/{company}',
    summary: '/api/admin/companies/{company}',
    description: 'Retrieve partner company details',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/companies/{company}',
    summary: '/api/admin/companies/{company}',
    description: 'Update partner company details',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'PT Mitra Industri'),
                new OA\Property(property: 'industry_id', type: 'string', example: '1'),
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'address', type: 'string'),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/companies/{company}',
    summary: '/api/admin/companies/{company}',
    description: 'Soft delete a partner company',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/companies/{company}/toggle-active',
    summary: '/api/admin/companies/{company}/toggle-active',
    description: 'Toggle partner company active status',
    tags: ['Companies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
final class AdminMasterPaths {}
