<?php

declare(strict_types=1);

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'SuccessEnvelope',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Data retrieved successfully.'),
        new OA\Property(property: 'data', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'PaginatedEnvelope',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Data retrieved successfully.'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta'),
    ]
)]
#[OA\Schema(
    schema: 'ErrorEnvelope',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string', example: 'Unauthorized or resource not found.'),
        new OA\Property(property: 'data', nullable: true, example: null),
    ]
)]
#[OA\Schema(
    schema: 'ValidationErrorEnvelope',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string', example: 'Validation error'),
        new OA\Property(property: 'data', nullable: true, example: null),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            ),
            example: ['email' => ['The email field is required.']]
        ),
    ]
)]
#[OA\Schema(
    schema: 'SelectOption',
    type: 'object',
    properties: [
        new OA\Property(property: 'value', type: 'string', description: 'Encrypted ID string', example: 'eyJpdiI6Ij...'),
        new OA\Property(property: 'label', type: 'string', example: 'PT Mitra Industri (MITRA)'),
        new OA\Property(property: 'extra', type: 'object', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'PaginationMeta',
    type: 'object',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', example: 1),
        new OA\Property(property: 'last_page', type: 'integer', example: 5),
        new OA\Property(property: 'per_page', type: 'integer', example: 15),
        new OA\Property(property: 'total', type: 'integer', example: 72),
    ]
)]
#[OA\Response(
    response: 'SuccessResponse',
    description: 'Request succeeded',
    content: new OA\JsonContent(ref: '#/components/schemas/SuccessEnvelope')
)]
#[OA\Response(
    response: 'PaginatedResponse',
    description: 'Paginated data list',
    content: new OA\JsonContent(ref: '#/components/schemas/PaginatedEnvelope')
)]
#[OA\Response(
    response: 'CreatedResponse',
    description: 'Resource created successfully',
    content: new OA\JsonContent(ref: '#/components/schemas/SuccessEnvelope')
)]
#[OA\Response(
    response: 'UnauthenticatedResponse',
    description: 'Invalid token or unauthenticated (401)',
    content: new OA\JsonContent(ref: '#/components/schemas/ErrorEnvelope')
)]
#[OA\Response(
    response: 'ForbiddenResponse',
    description: 'Role or account does not have permission (403)',
    content: new OA\JsonContent(ref: '#/components/schemas/ErrorEnvelope')
)]
#[OA\Response(
    response: 'NotFoundResponse',
    description: 'Resource not found (404)',
    content: new OA\JsonContent(ref: '#/components/schemas/ErrorEnvelope')
)]
#[OA\Response(
    response: 'ValidationErrorResponse',
    description: 'Validation failed (422)',
    content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorEnvelope')
)]
final class CommonSchemas {}
