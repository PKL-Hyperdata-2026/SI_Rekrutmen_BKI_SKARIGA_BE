<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/admin/students',
    summary: '/api/admin/students',
    description: 'List active 12th-grade students (paginated, filtered, or for_select=1 & eligible=1)',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/ForSelectParam'),
        new OA\Parameter(name: 'eligible', in: 'query', description: 'Set to 1 for candidates eligible to upgrade to alumni', schema: new OA\Schema(type: 'integer', enum: [0, 1])),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/students/options',
    summary: '/api/admin/students/options',
    description: 'Dropdown options for the student form (majors, classes, statuses, portfolio types)',
    tags: ['Students'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/students',
    summary: '/api/admin/students',
    description: 'Create a new active student',
    tags: ['Students'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['full_name', 'email', 'nis', 'major_id', 'class_id'],
            properties: [
                new OA\Property(property: 'full_name', type: 'string', example: 'Budi Santoso'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'budi@student.skariga.sch.id'),
                new OA\Property(property: 'phone', type: 'string', example: '081234567890'),
                new OA\Property(property: 'nis', type: 'string', example: '2024001'),
                new OA\Property(property: 'major_id', type: 'string', example: '1'),
                new OA\Property(property: 'class_id', type: 'string', example: '1'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/admin/students/{student}',
    summary: '/api/admin/students/{student}',
    description: 'Retrieve student details along with portfolio files',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/students/{student}',
    summary: '/api/admin/students/{student}',
    description: 'Update student details',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'full_name', type: 'string'),
                new OA\Property(property: 'email', type: 'string', format: 'email'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'nis', type: 'string'),
                new OA\Property(property: 'major_id', type: 'string', example: '1'),
                new OA\Property(property: 'class_id', type: 'string', example: '1'),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/students/{student}',
    summary: '/api/admin/students/{student}',
    description: 'Soft delete a student',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/students/{student}/portfolios',
    summary: '/api/admin/students/{student}/portfolios',
    description: 'Upload a student portfolio file by admin',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                required: ['category_id', 'title', 'file'],
                properties: [
                    new OA\Property(property: 'category_id', type: 'string', example: '1'),
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'file', type: 'string', format: 'binary'),
                ]
            )
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Delete(
    path: '/api/admin/students/{student}/portfolios/{portfolio}',
    summary: '/api/admin/students/{student}/portfolios/{portfolio}',
    description: 'Delete a student portfolio file by admin',
    tags: ['Students'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1')),
        new OA\Parameter(name: 'portfolio', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1')),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/alumni',
    summary: '/api/admin/alumni',
    description: 'List alumni (paginated, search, filter, sort)',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/alumni/options',
    summary: '/api/admin/alumni/options',
    description: 'Dropdown options for the alumni form',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/alumni',
    summary: '/api/admin/alumni',
    description: 'Upgrade a registered student account to alumni',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['student_id', 'graduation_year'],
            properties: [
                new OA\Property(property: 'student_id', type: 'string', example: '1'),
                new OA\Property(property: 'graduation_year', type: 'integer', example: 2026),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/alumni/{alumni}',
    summary: '/api/admin/alumni/{alumni}',
    description: 'Retrieve alumni details',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'alumni', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/alumni/{alumni}',
    summary: '/api/admin/alumni/{alumni}',
    description: 'Update alumni details',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'alumni', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'full_name', type: 'string'),
                new OA\Property(property: 'graduation_year', type: 'integer', example: 2026),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/alumni/{alumni}',
    summary: '/api/admin/alumni/{alumni}',
    description: 'Soft delete alumni and deactivate the linked user account',
    tags: ['Alumni'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'alumni', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/tracer-studies',
    summary: '/api/admin/tracer-studies',
    description: 'List alumni tracer studies (paginated, search, filter, sort)',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/tracer-studies/metrics',
    summary: '/api/admin/tracer-studies/metrics',
    description: 'Aggregated tracer study metrics',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/tracer-studies/options',
    summary: '/api/admin/tracer-studies/options',
    description: 'Dropdown options for tracer study',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/tracer-studies/sync',
    summary: '/api/admin/tracer-studies/sync',
    description: 'Sync placed alumni records into the tracer study table',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/tracer-studies',
    summary: '/api/admin/tracer-studies',
    description: 'Create an alumni tracer study record',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['student_alumni_id', 'career_status'],
            properties: [
                new OA\Property(property: 'student_alumni_id', type: 'string', example: '1'),
                new OA\Property(property: 'career_status', type: 'string', enum: ['bekerja', 'wirausaha', 'lanjut_studi', 'mencari_pekerjaan']),
                new OA\Property(property: 'company_name', type: 'string', nullable: true),
                new OA\Property(property: 'job_title', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/tracer-studies/{tracerStudy}',
    summary: '/api/admin/tracer-studies/{tracerStudy}',
    description: 'Retrieve tracer study details',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'tracerStudy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/tracer-studies/{tracerStudy}',
    summary: '/api/admin/tracer-studies/{tracerStudy}',
    description: 'Update an alumni tracer study record',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'tracerStudy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'career_status', type: 'string', enum: ['bekerja', 'wirausaha', 'lanjut_studi', 'mencari_pekerjaan']),
                new OA\Property(property: 'company_name', type: 'string', nullable: true),
                new OA\Property(property: 'job_title', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/tracer-studies/{tracerStudy}',
    summary: '/api/admin/tracer-studies/{tracerStudy}',
    description: 'Soft delete a tracer study record',
    tags: ['Tracer Studies (Admin)'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'tracerStudy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
final class AdminStudentAlumniPaths {}
