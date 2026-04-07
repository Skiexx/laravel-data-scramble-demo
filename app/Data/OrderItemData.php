<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;

class OrderItemData extends Data
{
    public function __construct(
        public int $productId,
        #[Min(1), Max(9999)]
        public int $quantity,
        public float $price,
    ) {
    }
}
