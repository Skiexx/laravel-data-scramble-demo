<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Casts\UuidDataCast;
use App\ValueObjects\Email;
use App\ValueObjects\IsActive;
use App\ValueObjects\Quantity;
use App\ValueObjects\Slug;
use App\ValueObjects\Tags;
use App\ValueObjects\Timestamp;
use App\ValueObjects\Uuid;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapOutputName(SnakeCaseMapper::class)]
class ArticleData extends Data
{
    public function __construct(
        public int $id,
        #[WithCast(UuidDataCast::class)]
        public Uuid $uuid,
        public Slug $slug,
        public string $title,
        public ?string $body,
        public Email $authorEmail,
        public Tags $tags,
        public IsActive $isPublished,
        public Quantity $viewCount,
        public Timestamp $publishedAt,
        public ?Timestamp $archivedAt,
    ) {
    }
}
