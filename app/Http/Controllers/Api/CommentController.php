<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Requests\CreateCommentRequest;
use App\Http\Resources\CommentResource;

/**
 * Стандартный контроллер без laravel-data.
 * FormRequest на вход, JsonResource на выход.
 * Проверяет что оригинальное поведение Scramble не сломалось.
 */
class CommentController
{
    /** Список комментариев. Возвращает коллекцию JsonResource. */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return CommentResource::collection([]);
    }

    /** Получить комментарий. Возвращает именованный JsonResource. */
    public function show(int $comment): CommentResource
    {
        return new CommentResource((object) [
            'id' => $comment,
            'body' => 'Test comment',
            'author_name' => 'John',
            'author_email' => 'john@example.com',
            'parent_id' => null,
            'created_at' => now()->toISOString(),
        ]);
    }

    /** Создать комментарий. FormRequest на вход, JsonResource на выход. */
    public function store(CreateCommentRequest $request): CommentResource
    {
        return new CommentResource((object) array_merge(
            ['id' => 1],
            $request->validated(),
            ['created_at' => now()->toISOString()],
        ));
    }
}
