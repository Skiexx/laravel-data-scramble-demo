<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

class CreateOrderData extends Data
{
    /**
     * @param OrderItemData[] $items
     */
    public function __construct(
        public int $userId,
        #[DataCollectionOf(OrderItemData::class)]
        public array $items,
        public AddressData $shippingAddress,
    ) {
    }
}
