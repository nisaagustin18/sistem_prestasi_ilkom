<?php

namespace App\Providers;

use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Supaya bisa menulis middleware('role:admin') di route
        Route::aliasMiddleware('role', CekRole::class);
    }
}