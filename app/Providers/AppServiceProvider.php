<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Discount;
use App\Models\Product;
use App\Observers\DiscountObserver;
use App\Observers\ProductObserver;
use App\View\Composers\StorefrontHeaderComposer;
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
        Product::observe(ProductObserver::class);
        Discount::observe(DiscountObserver::class);

        View::composer('web.layout.header', StorefrontHeaderComposer::class);
    }
}
