<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\CreateOrderData;
use App\Data\OrderData;
use App\Enums\OrderStatus;
use Illuminate\Http\Resources\Json\JsonResource;
use Skiexx\LaravelDataScramble\Attributes\ResponseData;

class OrderController
{
    /** Список заказов пользователя. Коллекция с data-оберткой. */
    #[ResponseData(OrderData::class, collection: true)]
    public function index(int $user): JsonResource
    {
        return JsonResource::collection([]);
    }

    /** Получить заказ. Прямой возврат Data без JsonResource. */
    public function show(int $user, int $order): OrderData
    {
        return new OrderData(
            id: $order,
            userId: $user,
            status: OrderStatus::Pending,
            totalAmount: 99.99,
            items: [],
            shippingAddress: new \App\Data\AddressData('Moscow', 'Main St', '101000', 'RU'),
            createdAt: now(),
            shippedAt: null,
        );
    }

    /** Создать заказ. Вложенные Data-объекты на вход (items, address). */
    #[ResponseData(OrderData::class, status: 201)]
    public function store(int $user, CreateOrderData $data): JsonResource
    {
        return new JsonResource([]);
    }
}
