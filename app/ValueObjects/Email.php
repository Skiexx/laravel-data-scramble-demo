<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;
use Skiexx\LaravelDataScramble\Contracts\OpenApiSchema;
use Skiexx\LaravelDataScramble\Traits\Formats\EmailFormat;
use Stringable;

class Email implements Stringable, OpenApiSchema
{
    use EmailFormat;

    public function __construct(
        public readonly string $value,
    ) {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email: {$value}");
        }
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
