<?php

declare(strict_types=1);

namespace App\Casts;

use App\ValueObjects\Uuid;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent Cast: string <-> Uuid ValueObject.
 *
 * @implements CastsAttributes<Uuid, string>
 */
class UuidCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Uuid
    {
        return $value !== null ? new Uuid($value) : null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof Uuid) {
            return $value->value;
        }

        return (string) $value;
    }
}
