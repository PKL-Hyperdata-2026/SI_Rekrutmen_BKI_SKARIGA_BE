<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/admin/job-vacancies',
    summary: '/api/admin/job-vacancies',
    description: 'List job vacancies (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/job-vacancies/options',
    summary: '/api/admin/job-vacancies/options',
    description: 'Dropdown options for the job vacancy form',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/admin/job-vacancies',
    summary: '/api/admin/job-vacancies',
    description: 'Create a new job vacancy (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['company_id', 'title', 'quota', 'start_date', 'end_date'],
            properties: [
                new OA\Property(property: 'company_id', type: 'string', example: '1'),
                new OA\Property(property: 'title', type: 'string', example: 'Junior Backend Developer'),
                new OA\Property(property: 'quota', type: 'integer', example: 5),
                new OA\Property(property: 'start_date', type: 'string', format: 'date', example: '2026-12-01'),
                new OA\Property(property: 'end_date', type: 'string', format: 'date', example: '2026-12-31'),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/job-vacancies/{jobVacancy}',
    summary: '/api/admin/job-vacancies/{jobVacancy}',
    description: 'Retrieve job vacancy details (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/job-vacancies/{jobVacancy}',
    summary: '/api/admin/job-vacancies/{jobVacancy}',
    description: 'Update a job vacancy (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'title', type: 'string'),
                new OA\Property(property: 'quota', type: 'integer'),
                new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published', 'closed']),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/admin/job-vacancies/{jobVacancy}',
    summary: '/api/admin/job-vacancies/{jobVacancy}',
    description: 'Soft delete a job vacancy (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/job-vacancies/{jobVacancy}/toggle-active',
    summary: '/api/admin/job-vacancies/{jobVacancy}/toggle-active',
    description: 'Toggle job vacancy active status (admin)',
    tags: ['Admin Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/attendances/vacancies',
    summary: '/api/admin/attendances/vacancies',
    description: 'Filter options for job vacancies that have selection stages',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/attendances/stage-summaries',
    summary: '/api/admin/attendances/stage-summaries',
    description: 'Aggregated pending attendance queue counters per selection stage',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/attendances/queue',
    summary: '/api/admin/attendances/queue',
    description: 'Applicant attendance queue awaiting admin validation',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/attendances/history',
    summary: '/api/admin/attendances/history',
    description: 'History of applicant attendance validation decisions',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Patch(
    path: '/api/admin/attendances/bulk-validate',
    summary: '/api/admin/attendances/bulk-validate',
    description: 'Bulk validate queued applicant attendances',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['attendance_ids', 'validation_status'],
            properties: [
                new OA\Property(property: 'attendance_ids', type: 'array', items: new OA\Items(type: 'string', example: '1')),
                new OA\Property(property: 'validation_status', type: 'string', enum: ['verified', 'rejected']),
                new OA\Property(property: 'notes', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/admin/attendances/{attendance}/validate',
    summary: '/api/admin/attendances/{attendance}/validate',
    description: 'Validate a single applicant attendance record',
    tags: ['Attendance Validation'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'attendance', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['validation_status'],
            properties: [
                new OA\Property(property: 'validation_status', type: 'string', enum: ['verified', 'rejected']),
                new OA\Property(property: 'notes', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/recruitment-selections',
    summary: '/api/admin/recruitment-selections',
    description: 'View-only recruitment selection monitoring for admin',
    tags: ['Recruitment Selections'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/admin/reports/options',
    summary: '/api/admin/reports/options',
    description: 'Filter options for admin reports',
    tags: ['Admin Reports'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/reports/recruitment',
    summary: '/api/admin/reports/recruitment',
    description: 'Recruitment summary and metrics report',
    tags: ['Admin Reports'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/reports/attendance',
    summary: '/api/admin/reports/attendance',
    description: 'Selection stage attendance summary report',
    tags: ['Admin Reports'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/reports/absorption',
    summary: '/api/admin/reports/absorption',
    description: 'Alumni employment absorption report per major',
    tags: ['Admin Reports'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/reports/tracer-study',
    summary: '/api/admin/reports/tracer-study',
    description: 'Tracer study evaluation and job retention report',
    tags: ['Admin Reports'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/message-templates',
    summary: '/api/admin/message-templates',
    description: 'List email and system notification message templates',
    tags: ['Message Templates'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/admin/message-templates/{message_template}',
    summary: '/api/admin/message-templates/{message_template}',
    description: 'Retrieve message template details and placeholder variables',
    tags: ['Message Templates'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'message_template', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/admin/message-templates/{message_template}',
    summary: '/api/admin/message-templates/{message_template}',
    description: 'Update message template subject, body, and active flag',
    tags: ['Message Templates'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'message_template', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'subject', type: 'string'),
                new OA\Property(property: 'body', type: 'string'),
                new OA\Property(property: 'is_active', type: 'boolean'),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
final class AdminRecruitmentPaths {}
