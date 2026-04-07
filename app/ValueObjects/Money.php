<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\NumberFormat;

class Money implements OpenApiSchema
{
    use NumberFormat;

    public function __construct(
        public readonly float $amount,
        public readonly string $currency = 'RUB',
    ) {
    }

    public static function openApiSchema(): array
    {
        return static::openApiType();
    }
}
