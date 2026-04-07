<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\UuidCast;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'uuid',
        'name',
        'description',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'uuid' => UuidCast::class,
            'price' => 'float',
        ];
    }
}
