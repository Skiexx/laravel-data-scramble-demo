<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\ArticleData;
use App\Data\ArticleFilterData;
use App\Data\CreateArticleData;
use App\ValueObjects\Email;
use App\ValueObjects\IsActive;
use App\ValueObjects\Quantity;
use App\ValueObjects\Slug;
use App\ValueObjects\Tags;
use App\ValueObjects\Timestamp;
use App\ValueObjects\Uuid;
use Illuminate\Http\Resources\Json\JsonResource;
use Skiexx\LaravelDataScramble\Attributes\ResponseData;

class ArticleController
{
    /** Список статей. Query-параметры с ValueObjects (Slug, Email, IsActive). */
    #[ResponseData(ArticleData::class, paginated: true)]
    public function index(ArticleFilterData $filter): JsonResource
    {
        return JsonResource::collection([]);
    }

    /** Получить статью. Ответ со всеми ValueObjects. */
    public function show(string $article): ArticleData
    {
        return new ArticleData(
            id: 1,
            uuid: new Uuid('550e8400-e29b-41d4-a716-446655440000'),
            slug: new Slug('hello-world'),
            title: 'Hello World',
            body: 'Content here...',
            authorEmail: new Email('author@example.com'),
            tags: new Tags(['php', 'laravel', 'openapi']),
            isPublished: new IsActive(true),
            viewCount: new Quantity(42),
            publishedAt: new Timestamp('2024-01-15T10:00:00Z'),
            archivedAt: null,
        );
    }

    /** Создать статью. Body с ValueObjects (Slug, Email, Tags). */
    #[ResponseData(ArticleData::class, status: 201)]
    public function store(CreateArticleData $data): JsonResource
    {
        return new JsonResource([]);
    }
}
