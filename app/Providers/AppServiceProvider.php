<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view) {
            $view->with('systemSettings', [
                'site_name' => Setting::get('site_name', config('app.name', 'Laravel')),
                'site_email' => Setting::get('site_email', 'info@example.com'),
                'support_phone' => Setting::get('support_phone', '+1 234 567 890'),
                'homepage_title' => Setting::get('homepage_title', 'Optimize your site performance with a free audit'),
                'meta_description' => Setting::get('meta_description', 'Delivering next-level Adobe Commerce solutions that boost performance and conversions.'),
                'meta_keywords' => Setting::get('meta_keywords', 'Adobe Commerce, e-commerce, performance, web development, migration'),
                'copyright' => Setting::get('copyright', 'Copyright © 2026 Your Company. All rights reserved.'),
                'maintenance_mode' => Setting::get('maintenance_mode', '0'),
            ]);
        });
    }
}
