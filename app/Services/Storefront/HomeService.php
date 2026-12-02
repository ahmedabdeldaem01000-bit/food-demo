<?php

declare(strict_types=1);

namespace App\Services\Storefront;

use App\Services\Catalog\ProductQueryService;
use App\Services\DiscountService;
use Illuminate\Support\Collection;

final class HomeService
{
    public function __construct(
        private readonly ProductQueryService $products,
        private readonly DiscountService $discounts,
    ) {}

    /** @return array{heroSlides: Collection, latest: Collection, best_selling: Collection, top_rated: Collection, sectionsWithProducts: Collection, offers: Collection} */
    public function homePage(): array
    {
        $bestSelling = $this->products->bestSelling(8);
        $latest = $this->products->latest(8);
        $topRated = $this->products->topRated(8);

        return [
            'heroSlides' => collect(config('storefront.home_hero_slides', [])),
            'latest' => $latest,
            'best_selling' => $bestSelling,
            'top_rated' => $topRated,
            'sectionsWithProducts' => $this->products->allCategories(),
            'offers' => $this->discounts->availableCoupons()->take(6),
        ];
    }

}
