<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\IntegerFormat;

class Quantity implements OpenApiSchema
{
    use IntegerFormat;

    public function __construct(
        public readonly int $value,
    ) {
    }

    public static function openApiSchema(): array
    {
        return static::openApiType();
    }
}
