<?php

declare(strict_types=1);

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Parameter(
    parameter: 'PageParam',
    name: 'page',
    in: 'query',
    required: false,
    description: 'Pagination page number',
    schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)
)]
#[OA\Parameter(
    parameter: 'PerPageParam',
    name: 'per_page',
    in: 'query',
    required: false,
    description: 'Number of items per page (1-100)',
    schema: new OA\Schema(type: 'integer', default: 15, minimum: 1, maximum: 100)
)]
#[OA\Parameter(
    parameter: 'SearchParam',
    name: 'search',
    in: 'query',
    required: false,
    description: 'Search keyword',
    schema: new OA\Schema(type: 'string')
)]
#[OA\Parameter(
    parameter: 'ForSelectParam',
    name: 'for_select',
    in: 'query',
    required: false,
    description: 'Set to 1 for AsyncSearchableSelect dropdown format ({ value, label, extra })',
    schema: new OA\Schema(type: 'integer', enum: [0, 1])
)]
final class CommonParameters {}
