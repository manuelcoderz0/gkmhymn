<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        $source = base_path('custom.sqlite');
        $fallback = public_path('custom.sqlite');
        $destination = database_path('custom.sqlite');

        if (! file_exists($destination)) {
            if (file_exists($source)) {
                copy($source, $destination);
            } elseif (file_exists($fallback)) {
                copy($fallback, $destination);
            }
        }
    }
}
