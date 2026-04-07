<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\CreateProductData;
use App\Data\ProductData;
use App\Data\ProductSearchData;
use App\ValueObjects\Uuid;
use Illuminate\Http\Resources\Json\JsonResource;
use Skiexx\LaravelDataScramble\Attributes\ResponseData;

class ProductController
{
    /** Поиск продуктов. Data с Uuid через Cast как query параметры. */
    #[ResponseData(ProductData::class, collection: true)]
    public function index(ProductSearchData $filter): JsonResource
    {
        return JsonResource::collection([]);
    }

    /** Получить продукт по UUID. Прямой возврат Data. */
    public function show(string $product): ProductData
    {
        return new ProductData(
            id: 1,
            uuid: new Uuid('550e8400-e29b-41d4-a716-446655440000'),
            name: 'Test Product',
            description: 'A test product',
            price: 29.99,
        );
    }

    /** Создать продукт. Uuid приходит через Cast из строки. */
    #[ResponseData(ProductData::class, status: 201)]
    public function store(CreateProductData $data): JsonResource
    {
        return new JsonResource([]);
    }
}
