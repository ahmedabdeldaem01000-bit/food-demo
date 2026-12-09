<?php

declare(strict_types=1);

namespace App\Services\Storefront;

use App\Services\Catalog\ProductQueryService;
use App\Services\DiscountService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

final class HomeService
{
    public function __construct(
        private readonly ProductQueryService $products,
        private readonly DiscountService $discounts,
    ) {}

    /** @return array{heroSlides: Collection, latest: Collection, best_selling: Collection, top_rated: Collection, sectionsWithProducts: Collection, offers: Collection} */
    public function homePage(): array
    {
        if (app()->environment('testing') || auth()->check()) {
            return $this->buildHomePage();
        }

        return Cache::remember(
            'storefront.home.v3.'.app()->getLocale(),
            now()->addSeconds(45),
            fn (): array => $this->buildHomePage(),
        );
    }

    /** @return array{heroSlides: Collection, latest: Collection, best_selling: Collection, top_rated: Collection, sectionsWithProducts: Collection, offers: Collection} */
    private function buildHomePage(): array
    {
        $bestSelling = $this->products->bestSelling(8);
        $latest = $this->products->latest(8);
        $topRated = $this->products->topRated(8);

        $heroSlides = collect(config('storefront.home_hero_slides', []))
            ->values()
            ->map(function (array $slide, int $index): array {
                $slideNumber = $index + 1;

                foreach (['alt', 'eyebrow', 'heading', 'highlight', 'description', 'tagline', 'dish'] as $field) {
                    $key = "ui.hero.slides.{$slideNumber}.{$field}";
                    $translated = __($key);
                    if ($translated !== $key) {
                        $slide[$field] = $translated;
                    }
                }

                return $slide;
            });

        return [
            'heroSlides' => $heroSlides,
            'latest' => $latest,
            'best_selling' => $bestSelling,
            'top_rated' => $topRated,
            'sectionsWithProducts' => $this->products->allCategories(),
            'offers' => $this->discounts->availableCoupons()->take(6),
        ];
    }

}
