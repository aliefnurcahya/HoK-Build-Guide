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

    public function boot(): void
    {
        \Illuminate\Database\Eloquent\Relations\Relation::morphMap([
            'hero' => \App\Models\Hero::class,
            'item' => \App\Models\Item::class,
        ]);

        // Auto-seed if database is empty on HTTP request
        if (!app()->runningInConsole()) {
            try {
                if (\App\Models\User::count() === 0) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed');
                }
            } catch (\Exception $e) {
                // Ignore if tables do not exist yet
            }
        }
    }
}
