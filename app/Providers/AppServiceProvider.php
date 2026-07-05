<?php

namespace App\Providers;

use App\Services\PaymentManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(PaymentManager::class, function ($app) {
            return new PaymentManager();
        });
    }

    public function boot()
    {
        //
    }
}
