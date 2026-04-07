<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\ArrayFormat;

class Tags implements OpenApiSchema
{
    use ArrayFormat;

    /** @param string[] $items */
    public function __construct(
        public readonly array $items,
    ) {
    }

    public static function openApiSchema(): array
    {
        return static::openApiType();
    }
}
