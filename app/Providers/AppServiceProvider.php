<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Payments\PaymentGateway;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Order;
use App\Observers\DiscountObserver;
use App\Observers\ProductObserver;
use App\Observers\OrderObserver;
use App\Services\Payment\PayPalGateway;
use App\View\Composers\StorefrontHeaderComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, PayPalGateway::class);
    }

    public function boot(): void
    {
        Product::observe(ProductObserver::class);
        Order::observe(OrderObserver::class);
        Discount::observe(DiscountObserver::class);

        View::composer('web.layout.header', StorefrontHeaderComposer::class);
    }
}
