<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer(['layouts.public', 'layouts.admin', 'admin.auth.login'], function ($view): void {
            $view->with('siteSettings', Setting::allMap());
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
