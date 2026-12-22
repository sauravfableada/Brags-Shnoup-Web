<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\Paginator;
use App\Hashing\WordpressHasher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Helpers/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
   public function boot(): void
    {
        Paginator::useBootstrap();

        // Show only 1 page on each side of the current page
        Paginator::defaultView('pagination::bootstrap-4');
        Paginator::defaultSimpleView('pagination::simple-bootstrap-4');

        // Global pagination setting
        Paginator::useBootstrap();

    Hash::extend('wordpress', function () {
        return new WordpressHasher();
    });
    }
}

