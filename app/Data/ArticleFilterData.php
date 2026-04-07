<?php

declare(strict_types=1);

namespace App\Data;

use App\ValueObjects\Email;
use App\ValueObjects\IsActive;
use App\ValueObjects\Slug;
use Spatie\LaravelData\Data;

class ArticleFilterData extends Data
{
    public function __construct(
        public ?string $search,
        public ?Slug $slug,
        public ?Email $authorEmail,
        public ?IsActive $published,
        public int $page = 1,
        public int $perPage = 20,
    ) {
    }
}
