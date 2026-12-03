<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/notification',
    summary: '/api/notification',
    description: 'List notifications for the current user (paginated)',
    tags: ['Notifications'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', default: 15)),
    ],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
#[OA\Get(
    path: '/api/notification/unread',
    summary: '/api/notification/unread',
    description: 'Retrieve unread notification count and list',
    tags: ['Notifications'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
#[OA\Patch(
    path: '/api/notification/read-all',
    summary: '/api/notification/read-all',
    description: 'Mark all user notifications as read',
    tags: ['Notifications'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
    ]
)]
#[OA\Patch(
    path: '/api/notification/{notification}/read',
    summary: '/api/notification/{notification}/read',
    description: 'Mark a single notification as read',
    tags: ['Notifications'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(name: 'notification', in: 'path', required: true, description: 'Notification UUID (unencrypted)', schema: new OA\Schema(type: 'string', format: 'uuid')),
    ],
    responses: [
        new OA\Response(response: 200, ref: '#/components/responses/SuccessResponse'),
        new OA\Response(response: 401, ref: '#/components/responses/UnauthenticatedResponse'),
        new OA\Response(response: 404, ref: '#/components/responses/NotFoundResponse'),
    ]
)]
final class NotificationPaths {}
