<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ThemeSetting; // ✅ ADD THIS
use Illuminate\Support\Facades\View;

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
         $theme = ThemeSetting::first()->mode ?? 'light';
    View::share('theme', $theme); // 👈 This shares variable with all views
    }
}
