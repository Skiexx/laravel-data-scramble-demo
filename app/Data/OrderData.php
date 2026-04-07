<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\OrderStatus;
use Carbon\Carbon;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapOutputName(SnakeCaseMapper::class)]
class OrderData extends Data
{
    /**
     * @param OrderItemData[] $items
     */
    public function __construct(
        public int $id,
        public int $userId,
        public OrderStatus $status,
        public float $totalAmount,
        #[DataCollectionOf(OrderItemData::class)]
        public array $items,
        public AddressData $shippingAddress,
        public Carbon $createdAt,
        public ?Carbon $shippedAt,
    ) {
    }
}
