<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\CreateUserData;
use App\Data\UpdateUserData;
use App\Data\UserData;
use App\Data\UserFilterData;
use App\Enums\UserRole;
use Illuminate\Http\Resources\Json\JsonResource;
use Skiexx\LaravelDataScramble\Attributes\ResponseData;

class UserController
{
    /** Список пользователей с фильтрацией и пагинацией. */
    #[ResponseData(UserData::class, paginated: true)]
    public function index(UserFilterData $filter): JsonResource
    {
        // В реальном приложении тут будет User::query()->paginate()
        return JsonResource::collection([]);
    }

    /** Получить пользователя по ID. Прямой возврат Data-класса без JsonResource. */
    public function show(int $user): UserData
    {
        return new UserData(
            id: $user,
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com',
            phone: '+7-999-123-45-67',
            role: UserRole::User,
            address: null,
        );
    }

    /** Создать пользователя. Data на вход, JsonResource на выход с 201. */
    #[ResponseData(UserData::class, status: 201)]
    public function store(CreateUserData $data): JsonResource
    {
        return new JsonResource([]);
    }

    /** Обновить пользователя. #[FromRouteParameter] в Data для path param. */
    #[ResponseData(UserData::class)]
    public function update(UpdateUserData $data): JsonResource
    {
        return new JsonResource([]);
    }

    /** Удалить пользователя. Простой ответ без Data. */
    public function destroy(int $user): JsonResource
    {
        return new JsonResource(['deleted' => true]);
    }
}
