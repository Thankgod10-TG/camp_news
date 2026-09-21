<?php

namespace App\Providers;

use App\Models\Admin\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Announcement;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
{
       if (app()->environment('production')) {
        URL::forceScheme('https');
    }

}
}