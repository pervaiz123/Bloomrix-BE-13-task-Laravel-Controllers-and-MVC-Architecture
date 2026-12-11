<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Register application services. */
    public function register(): void
    {
        // Register application bindings here when needed.
    }

    /** Bootstrap application services. */
    public function boot(): void
    {
        // Configure application-wide behaviour here when needed.
    }
}
