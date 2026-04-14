<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
//use Nette\Utils\Paginator;
use Illuminate\Pagination\Paginator;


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
        //
           Schema::defaultStringLength(191);
           // CONFIGURANDO O PAGINATOR PARA USAR O BOOTSTRAP 5
           Paginator::useBootstrapFive();
    }



}
