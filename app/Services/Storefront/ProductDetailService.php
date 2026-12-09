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
            ->orderByDesc('products.id')
            ->limit(4)
            ->get();

        $excludedIds = $related->modelKeys();
        $productId = (int) $product->getKey();

        $recommended = $this->products->bestSelling(4, $productId, $excludedIds);

        if ($recommended->isEmpty()) {
            $recommended = $this->products->topRated(4, $productId, $excludedIds);
        }

        return [
            'related' => $related,
            'recommended' => $recommended,
        ];
    }
}
