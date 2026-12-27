<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer('components.layouts.public', function (BladeView $view): void {
            $siteSettings = Setting::query()
                ->where('group', 'footer')
                ->pluck('value', 'key');

            $view->with('siteSettings', $siteSettings);
        });
    }
}
