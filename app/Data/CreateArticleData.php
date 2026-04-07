<?php

declare(strict_types=1);

namespace App\Data;

use App\ValueObjects\Email;
use App\ValueObjects\Slug;
use App\ValueObjects\Tags;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;

class CreateArticleData extends Data
{
    public function __construct(
        public Slug $slug,
        #[Min(3), Max(255)]
        public string $title,
        public ?string $body,
        public Email $authorEmail,
        public Tags $tags,
    ) {
    }
}
