<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Invoicebox\Invoicebox;

class InvoiceboxServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(Invoicebox::class, function(){
            $version = config('app.invoicebox.api_version');

            $config = [
                'shop_id' => config('app.invoicebox.shop_id'),
                'shop_code' => config('app.invoicebox.shop_code'),
                'key' => config('app.invoicebox.key'),
                'user' => config('app.invoicebox.user'),
                'password' => config('app.invoicebox.password'),
            ];

            return new Invoicebox($version, $config);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    }
}
