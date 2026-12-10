<?php

namespace App\Providers;

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Livewire\Drawer\Utils;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Vite::useStyleTagAttributes(['data-navigate-track' => true]);
        Vite::useScriptTagAttributes(['data-navigate-track' => true]);

        Livewire::addPersistentMiddleware([
            RoleMiddleware::class,
        ]);

        Livewire::setScriptRoute(function () {
            return Route::get('/livewire/livewire.min.js', function () {
                return Utils::pretendResponseIsFile(
                    base_path('vendor/livewire/livewire/dist/livewire.min.js')
                );
            });
        });
    }
}
