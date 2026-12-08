<?php

declare(strict_types=1);

namespace GianTiaga\SpiralOpenApi\Tests\Fixtures\Schema;

use GianTiaga\SpiralOpenApi\Attribute\OpenApiProperty;

final readonly class ScalarUnionResource
{
    /** @param string|int|bool|list<string>|null $value */
    public function __construct(
        #[OpenApiProperty(required: true)]
        public string|int|bool|array|null $value,
    ) {}
}
