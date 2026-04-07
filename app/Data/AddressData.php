<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;

class AddressData extends Data
{
    public function __construct(
        #[Min(2), Max(255)]
        public string $city,
        #[Min(2), Max(255)]
        public string $street,
        public ?string $zip,
        public ?string $country,
    ) {
    }
}
