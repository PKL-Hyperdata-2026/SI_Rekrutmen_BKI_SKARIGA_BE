<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'SIRBKIS API (SI Rekrutmen BKI SKARIGA)',
    description: 'Official REST API documentation for SI Rekrutmen BKI SKARIGA. ID Note: all resource IDs in production use AES-256-CBC encrypted strings; in non-production environments (local/staging), the DecryptRequest middleware also accepts raw numeric IDs (e.g. "1") for testing.'
)]
#[OA\Server(url: '/', description: 'Current API Server')]
#[OA\OpenApi(
    x: [
        'tagGroups' => [
            [
                'name' => 'Authentication & Shared',
                'tags' => ['Auth', 'Notifications'],
            ],
            [
                'name' => 'Admin Portal',
                'tags' => [
                    'Admin Dashboard',
                    'Departments',
                    'Majors',
                    'Companies',
                    'Standard Types',
                    'Students',
                    'Alumni',
                    'Admin Job Vacancies',
                    'Attendance Validation',
                    'Recruitment Selections',
                    'Tracer Studies (Admin)',
                    'Admin Reports',
                    'Message Templates',
                ],
            ],
            [
                'name' => 'Superadmin',
                'tags' => ['Access Menus', 'Users'],
            ],
            [
                'name' => 'HRD Portal',
                'tags' => [
                    'HRD Dashboard',
                    'HRD Job Vacancies',
                    'Applicant Reviews',
                    'Test Schedules',
                    'Selection Results',
                    'Job Placements',
                ],
            ],
            [
                'name' => 'Student & Alumni Portal',
                'tags' => [
                    'Student Dashboard',
                    'Portfolio',
                    'Job Exploration',
                    'My Applications',
                    'Tracer Study (Alumni)',
                ],
            ],
        ],
    ],
    security: [['sanctum' => []]]
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum',
    description: 'Enter the Sanctum token from POST /api/login (without the Bearer prefix).'
)]
final class OpenApiSpec {}
