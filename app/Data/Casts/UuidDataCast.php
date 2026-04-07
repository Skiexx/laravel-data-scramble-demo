<?php

declare(strict_types=1);

namespace App\Data\Casts;

use App\ValueObjects\Uuid;
use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

/**
 * laravel-data Cast: string -> Uuid ValueObject.
 */
class UuidDataCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): Uuid
    {
        if ($value instanceof Uuid) {
            return $value;
        }

        return new Uuid((string) $value);
    }
}
