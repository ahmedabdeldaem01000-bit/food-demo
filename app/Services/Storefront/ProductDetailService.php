<?php

declare(strict_types=1);

namespace App\Services\Storefront;

use App\Models\Product;
use App\Services\Catalog\ProductQueryService;
use Illuminate\Support\Collection;

final class ProductDetailService
{
    public function __construct(private readonly ProductQueryService $products) {}

    /** @return array{related: Collection, recommended: Collection} */
    public function for(Product $product): array
    {
        $related = $this->products->storefrontProducts()
            ->where('products.category_id', $product->category_id)
            ->where('products.id', '<>', $product->getKey())
            ->latest('products.created_at')
            ->limit(4)
            ->get();

        $recommended = $this->products->bestSelling(4, (int) $product->getKey());

        if ($recommended->isEmpty()) {
            $recommended = $this->products->topRated(4, (int) $product->getKey());
        }

        return [
            'related' => $related,
            'recommended' => $recommended,
        ];
    }
}
