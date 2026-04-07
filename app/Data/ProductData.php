<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Casts\UuidDataCast;
use App\ValueObjects\Uuid;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapOutputName(SnakeCaseMapper::class)]
class ProductData extends Data
{
    public function __construct(
        public int $id,
        #[WithCast(UuidDataCast::class)]
        public Uuid $uuid,
        #[Min(2), Max(255)]
        public string $name,
        public ?string $description,
        #[Min(0)]
        public float $price,
    ) {
    }
}
