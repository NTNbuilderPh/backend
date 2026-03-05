<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
<<<<<<< HEAD
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
=======

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
>>>>>>> 0cc900adc7c1e4674913685c9fad351822ffbbfd
    public function register(): void
    {
        //
    }

<<<<<<< HEAD
    public function boot(): void
    {
        Schema::defaultStringLength(191);
=======
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
>>>>>>> 0cc900adc7c1e4674913685c9fad351822ffbbfd
    }
}
