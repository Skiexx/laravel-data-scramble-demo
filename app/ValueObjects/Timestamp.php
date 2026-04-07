<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\DateFormat;
use Stringable;

class Timestamp implements Stringable, OpenApiSchema
{
    use DateFormat;

    public function __construct(
        public readonly string $value,
    ) {
    }

    public static function openApiSchema(): array
    {
        return static::openApiType();
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
