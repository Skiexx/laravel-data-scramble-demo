<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Scramble::configure()
            // Только web/ роуты попадают в OpenAPI, internal/ исключены
            ->routes(fn (Route $route) => Str::startsWith($route->uri, 'web/'))
            // Убираем /web из servers URL (strip_prefix уже обрезает web/ из путей)
            ->useConfig([
                'api_path' => '',
            ]);
    }
}
