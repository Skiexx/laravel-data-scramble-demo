<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Casts\UuidDataCast;
use App\ValueObjects\Uuid;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

class ProductSearchData extends Data
{
    public function __construct(
        #[WithCast(UuidDataCast::class)]
        public ?Uuid $sellerId,
        public ?string $search,
        public int $page = 1,
    ) {
    }
}
