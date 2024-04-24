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
        $this->app->bind(Invoicebox::class, function () {
            $version = config('app.invoicebox.api_version');

            $config = [
                'shop_id' => config('app.invoicebox.shop_id'),
                'token' => config('app.invoicebox.token'),
                'key' => config('app.invoicebox.key'),
                'sub_version' => config('app.invoicebox.sub_version', 'v3')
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
