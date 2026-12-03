<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/hrd/dashboard',
    summary: '/api/hrd/dashboard',
    description: 'HRD company recruitment metrics overview',
    tags: ['HRD Dashboard'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-vacancies/statistics',
    summary: '/api/hrd/job-vacancies/statistics',
    description: 'HRD job vacancy statistics (active and draft_closed)',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-vacancies/options',
    summary: '/api/hrd/job-vacancies/options',
    description: 'Dropdown options for the HRD job vacancy form',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-vacancies',
    summary: '/api/hrd/job-vacancies',
    description: 'List job vacancies owned by the HRD company',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Post(
    path: '/api/hrd/job-vacancies',
    summary: '/api/hrd/job-vacancies',
    description: 'Create a new job vacancy (HRD)',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'quota', 'start_date', 'end_date'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Production Operator'),
                new OA\Property(property: 'description', type: 'string'),
                new OA\Property(property: 'requirements', type: 'string'),
                new OA\Property(property: 'quota', type: 'integer', example: 10),
                new OA\Property(property: 'start_date', type: 'string', format: 'date', example: '2026-12-01'),
                new OA\Property(property: 'end_date', type: 'string', format: 'date', example: '2026-12-31'),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-vacancies/{jobVacancy}',
    summary: '/api/hrd/job-vacancies/{jobVacancy}',
    description: 'Retrieve HRD job vacancy details',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/hrd/job-vacancies/{jobVacancy}',
    summary: '/api/hrd/job-vacancies/{jobVacancy}',
    description: 'Update an HRD job vacancy',
    tags: ['HRD Job Vacancies'],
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
    path: '/api/hrd/job-vacancies/{jobVacancy}',
    summary: '/api/hrd/job-vacancies/{jobVacancy}',
    description: 'Soft delete an HRD job vacancy',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/hrd/job-vacancies/{jobVacancy}/toggle-active',
    summary: '/api/hrd/job-vacancies/{jobVacancy}/toggle-active',
    description: 'Toggle HRD job vacancy active status',
    tags: ['HRD Job Vacancies'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/applicant-reviews/options',
    summary: '/api/hrd/applicant-reviews/options',
    description: 'Applicant review filter options (company vacancies and review_statuses)',
    tags: ['Applicant Reviews'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/applicant-reviews',
    summary: '/api/hrd/applicant-reviews',
    description: 'List company-scoped applicants with summary counters and pagination',
    tags: ['Applicant Reviews'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'job_vacancy_id', in: 'query', schema: new OA\Schema(type: 'string')),
        new OA\Parameter(name: 'review_status', in: 'query', schema: new OA\Schema(type: 'string', enum: ['semua', 'perlu_review', 'lolos_berkas', 'ditolak'])),
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/hrd/applicant-reviews/{id}',
    summary: '/api/hrd/applicant-reviews/{id}',
    description: 'Retrieve applicant details, portfolio files, selection result, and stage history',
    tags: ['Applicant Reviews'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/hrd/applicant-reviews/{id}/review',
    summary: '/api/hrd/applicant-reviews/{id}/review',
    description: 'Submit single applicant administrative review decision (lolos/tidak_lolos)',
    tags: ['Applicant Reviews'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['decision'],
            properties: [
                new OA\Property(property: 'decision', type: 'string', enum: ['lolos', 'tidak_lolos']),
                new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Required when decision=tidak_lolos'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Post(
    path: '/api/hrd/applicant-reviews/bulk-review',
    summary: '/api/hrd/applicant-reviews/bulk-review',
    description: 'Submit bulk administrative review decisions (1-100 applications)',
    tags: ['Applicant Reviews'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['application_ids', 'decision'],
            properties: [
                new OA\Property(property: 'application_ids', type: 'array', items: new OA\Items(type: 'string', example: '1')),
                new OA\Property(property: 'decision', type: 'string', enum: ['lolos', 'tidak_lolos']),
                new OA\Property(property: 'notes', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/test-schedules/options',
    summary: '/api/hrd/test-schedules/options',
    description: 'Active HRD vacancy options and master test stage types',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/test-schedules',
    summary: '/api/hrd/test-schedules',
    description: 'List HRD test agendas and schedules',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Post(
    path: '/api/hrd/test-schedules',
    summary: '/api/hrd/test-schedules',
    description: 'Create a test schedule and auto-allocate eligible applicants',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['job_vacancy_id', 'stage_type_id', 'scheduled_date', 'start_time', 'location'],
            properties: [
                new OA\Property(property: 'job_vacancy_id', type: 'string', example: '1'),
                new OA\Property(property: 'stage_type_id', type: 'string', example: '1'),
                new OA\Property(property: 'scheduled_date', type: 'string', format: 'date', example: '2026-12-15'),
                new OA\Property(property: 'start_time', type: 'string', example: '09:00'),
                new OA\Property(property: 'location', type: 'string', example: 'SMK PGRI 3 Malang Hall'),
                new OA\Property(property: 'send_notification', type: 'boolean', example: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/hrd/test-schedules/{id}',
    summary: '/api/hrd/test-schedules/{id}',
    description: 'Retrieve test schedule details',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/hrd/test-schedules/{id}',
    summary: '/api/hrd/test-schedules/{id}',
    description: 'Update a test schedule',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'scheduled_date', type: 'string', format: 'date'),
                new OA\Property(property: 'start_time', type: 'string', example: '09:00'),
                new OA\Property(property: 'location', type: 'string'),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/hrd/test-schedules/{id}',
    summary: '/api/hrd/test-schedules/{id}',
    description: 'Soft delete a test schedule',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/test-schedules/{id}/participants',
    summary: '/api/hrd/test-schedules/{id}/participants',
    description: 'List test schedule participants and their attendance status',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/hrd/test-schedules/{id}/remind-all',
    summary: '/api/hrd/test-schedules/{id}/remind-all',
    description: 'Send bulk test reminders to participants who have not checked in',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/hrd/test-schedules/{id}/participants/{participantId}/remind',
    summary: '/api/hrd/test-schedules/{id}/participants/{participantId}/remind',
    description: 'Send a test reminder to an individual participant',
    tags: ['Test Schedules'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1')),
        new OA\Parameter(name: 'participantId', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1')),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/selection-results/options',
    summary: '/api/hrd/selection-results/options',
    description: 'Dropdown options for HRD vacancies, selection stages, and result statuses',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/selection-results',
    summary: '/api/hrd/selection-results',
    description: 'List HRD applicant selection results',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Post(
    path: '/api/hrd/selection-results/publish',
    summary: '/api/hrd/selection-results/publish',
    description: 'Publish vacancy selection results and dispatch notifications',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['job_vacancy_id'],
            properties: [new OA\Property(property: 'job_vacancy_id', type: 'string', example: '1')]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/hrd/selection-results/draft',
    summary: '/api/hrd/selection-results/draft',
    description: 'Revert vacancy selection results publication status to draft',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['job_vacancy_id'],
            properties: [new OA\Property(property: 'job_vacancy_id', type: 'string', example: '1')]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/hrd/selection-results/{id}',
    summary: '/api/hrd/selection-results/{id}',
    description: 'Save selection evaluation scores and upload acceptance letter',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                properties: [
                    new OA\Property(property: 'psychotest_score', type: 'number', example: 85),
                    new OA\Property(property: 'interview_score', type: 'number', example: 90),
                    new OA\Property(property: 'mcu_score', type: 'number', example: 88),
                    new OA\Property(property: 'decision', type: 'string', enum: ['diterima', 'tidak_diterima', 'cadangan', 'pending']),
                    new OA\Property(property: 'notes', type: 'string', nullable: true),
                    new OA\Property(property: 'letter', type: 'string', format: 'binary'),
                ]
            )
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Patch(
    path: '/api/hrd/selection-results/{id}/decision',
    summary: '/api/hrd/selection-results/{id}/decision',
    description: 'Update final graduation/selection decision inline',
    tags: ['Selection Results'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['decision'],
            properties: [new OA\Property(property: 'decision', type: 'string', enum: ['diterima', 'tidak_diterima', 'cadangan', 'pending'])]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-placements/metrics',
    summary: '/api/hrd/job-placements/metrics',
    description: 'Job placement evaluation metrics (total, 3, 6, 12 months)',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-placements/options',
    summary: '/api/hrd/job-placements/options',
    description: 'Dropdown options for HRD job placements',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/hrd/students-alumni',
    summary: '/api/hrd/students-alumni',
    description: 'Async-select options of students/alumni for job placement',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-placements',
    summary: '/api/hrd/job-placements',
    description: 'List HRD company job placements',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Post(
    path: '/api/hrd/job-placements',
    summary: '/api/hrd/job-placements',
    description: 'Create a new job placement record',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['student_alumni_id', 'placement_status_id', 'accepted_date'],
            properties: [
                new OA\Property(property: 'student_alumni_id', type: 'string', example: '1'),
                new OA\Property(property: 'placement_status_id', type: 'string', example: '1'),
                new OA\Property(property: 'accepted_date', type: 'string', format: 'date', example: '2026-12-01'),
                new OA\Property(property: 'start_date', type: 'string', format: 'date', example: '2026-12-10'),
                new OA\Property(property: 'notes', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Get(
    path: '/api/hrd/job-placements/{jobPlacement}',
    summary: '/api/hrd/job-placements/{jobPlacement}',
    description: 'Retrieve job placement details',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobPlacement', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/hrd/job-placements/{jobPlacement}',
    summary: '/api/hrd/job-placements/{jobPlacement}',
    description: 'Update a job placement record',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobPlacement', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'placement_status_id', type: 'string', example: '1'),
                new OA\Property(property: 'notes', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Delete(
    path: '/api/hrd/job-placements/{jobPlacement}',
    summary: '/api/hrd/job-placements/{jobPlacement}',
    description: 'Soft delete a job placement record',
    tags: ['Job Placements'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobPlacement', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
final class HrdPaths {}
