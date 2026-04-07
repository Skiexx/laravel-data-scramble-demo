<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\UserRole;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;

class UserFilterData extends Data
{
    public function __construct(
        public ?string $search,
        public ?UserRole $role,
        #[Min(1), Max(100)]
        public int $page = 1,
        #[Min(1), Max(100)]
        public int $perPage = 15,
    ) {
    }
}
