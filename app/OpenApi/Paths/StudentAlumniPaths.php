<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/siswa/dashboard/trends',
    summary: '/api/siswa/dashboard/trends',
    description: 'Rolling 6-month trend data (active vacancies vs student applications)',
    tags: ['Student Dashboard'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/siswa/portfolio/profile',
    summary: '/api/siswa/portfolio/profile',
    description: 'Retrieve e-portfolio profile and documents (student/alumni)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/siswa/portfolio/options',
    summary: '/api/siswa/portfolio/options',
    description: 'Dropdown options for the portfolio profile form (student/alumni)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/siswa/portfolio/profile',
    summary: '/api/siswa/portfolio/profile',
    description: 'Update user profile (student/alumni)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'full_name', type: 'string'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'address', type: 'string'),
                new OA\Property(property: 'bio', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/siswa/portfolio/upload',
    summary: '/api/siswa/portfolio/upload',
    description: 'Upload a portfolio document (CV, certificate)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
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
    path: '/api/siswa/portfolio/{portfolio}',
    summary: '/api/siswa/portfolio/{portfolio}',
    description: 'Delete own portfolio document',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'portfolio', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/job-vacancies',
    summary: '/api/job-vacancies',
    description: 'Explore active job vacancies for students & alumni',
    tags: ['Job Exploration'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/job-vacancies/options',
    summary: '/api/job-vacancies/options',
    description: 'Filter options for student & alumni job vacancies',
    tags: ['Job Exploration'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/job-vacancies/{jobVacancy}',
    summary: '/api/job-vacancies/{jobVacancy}',
    description: 'Retrieve job vacancy details for students & alumni',
    tags: ['Job Exploration'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/job-vacancies/{jobVacancy}/apply',
    summary: '/api/job-vacancies/{jobVacancy}/apply',
    description: 'Submit a job application to a vacancy',
    tags: ['Job Exploration'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'jobVacancy', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    requestBody: new OA\RequestBody(
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'cover_letter', type: 'string', nullable: true),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
#[OA\Get(
    path: '/api/my-applications',
    summary: '/api/my-applications',
    description: 'List my job applications (student & alumni)',
    tags: ['My Applications'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(ref: '#/components/parameters/SearchParam'),
        new OA\Parameter(ref: '#/components/parameters/PageParam'),
        new OA\Parameter(ref: '#/components/parameters/PerPageParam'),
    ],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/PaginatedResponse')]
)]
#[OA\Get(
    path: '/api/my-applications/{id}',
    summary: '/api/my-applications/{id}',
    description: 'Retrieve application details and selection stage history',
    tags: ['My Applications'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/alumni/portfolio/profile',
    summary: '/api/alumni/portfolio/profile',
    description: 'Retrieve e-portfolio profile and documents (alumni only)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/alumni/portfolio/options',
    summary: '/api/alumni/portfolio/options',
    description: 'Dropdown options for the portfolio profile form (alumni only)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Put(
    path: '/api/alumni/portfolio/profile',
    summary: '/api/alumni/portfolio/profile',
    description: 'Update user profile (alumni only)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'full_name', type: 'string'),
                new OA\Property(property: 'phone', type: 'string'),
                new OA\Property(property: 'address', type: 'string'),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/alumni/portfolio/upload',
    summary: '/api/alumni/portfolio/upload',
    description: 'Upload a portfolio document (alumni only)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\MediaType(
            mediaType: 'multipart/form-data',
            schema: new OA\Schema(
                required: ['category_id', 'title', 'file'],
                properties: [
                    new OA\Property(property: 'category_id', type: 'string', example: '1'),
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'file', type: 'string', format: 'binary'),
                ]
            )
        )
    ),
    responses: [new OA\Response(response: 201, ref: '#/components/responses/CreatedResponse')]
)]
#[OA\Delete(
    path: '/api/alumni/portfolio/{portfolio}',
    summary: '/api/alumni/portfolio/{portfolio}',
    description: 'Delete own portfolio document (alumni only)',
    tags: ['Portfolio'],
    security: [['sanctum' => []]],
    parameters: [new OA\Parameter(name: 'portfolio', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: '1'))],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Get(
    path: '/api/alumni/tracer-study',
    summary: '/api/alumni/tracer-study',
    description: 'Retrieve alumni tracer study survey submission',
    tags: ['Tracer Study (Alumni)'],
    security: [['sanctum' => []]],
    responses: [new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse')]
)]
#[OA\Post(
    path: '/api/alumni/tracer-study',
    summary: '/api/alumni/tracer-study',
    description: 'Create or update alumni tracer study survey submission',
    tags: ['Tracer Study (Alumni)'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['career_status'],
            properties: [
                new OA\Property(property: 'career_status', type: 'string', enum: ['bekerja', 'wirausaha', 'lanjut_studi', 'mencari_pekerjaan']),
                new OA\Property(property: 'company_name', type: 'string', nullable: true),
                new OA\Property(property: 'job_title', type: 'string', nullable: true),
                new OA\Property(property: 'accepted_date', type: 'string', format: 'date', nullable: true),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 422, ref: '#/components/responses/ValidationErrorResponse'),
    ]
)]
final class StudentAlumniPaths {}
