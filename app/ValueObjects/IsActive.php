<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\BooleanFormat;

class IsActive implements OpenApiSchema
{
    use BooleanFormat;

    public function __construct(
        public readonly bool $value,
    ) {
    }

    public static function openApiSchema(): array
    {
        return static::openApiType();
    }
}
