<?php

declare(strict_types=1);

namespace App\Services\Storefront;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeService
{
    /**
     * @return array{
     *     latest: Collection<int, Product>,
     *     best_selling: Collection<int, Product>,
     *     sectionsWithProducts: Collection<int, Category>
     * }
     */
    public function homePage(): array
    {
        return [
            'latest' => $this->latestProducts(6),
            'best_selling' => $this->bestSellingProducts(6),
            'sectionsWithProducts' => $this->sectionsWithProducts(),
        ];
    }

    /** @return Collection<int, Product> */
    private function latestProducts(int $limit): Collection
    {
        return $this->productsForStorefront()
            ->latest('products.created_at')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /**
     * Only completed orders contribute to the best-selling ranking.
     * Pending and cancelled checkouts are not sales.
     *
     * @return Collection<int, Product>
     */
    private function bestSellingProducts(int $limit): Collection
    {
        $salesByProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('order_items.product_id')
            ->selectRaw('SUM(order_items.quantity) as units_sold')
            ->groupBy('order_items.product_id');

        return $this->productsForStorefront()
            ->joinSub($salesByProduct, 'product_sales', function (JoinClause $join): void {
                $join->on('product_sales.product_id', '=', 'products.id');
            })
            ->orderByDesc('product_sales.units_sold')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /** @return Collection<int, Category> */
    private function sectionsWithProducts(): Collection
    {
        return Category::query()
            ->select(['id', 'name', 'image'])
            ->orderBy('name')
            ->get();
    }

    /** @return Builder<Product> */
    private function productsForStorefront(): Builder
    {
        $query = Product::query()
            ->select('products.*')
            ->with('category');

        $userId = auth()->id();

        if ($userId !== null) {
            $query->withExists([
                'favoritedBy as is_favorite' => fn (Builder $favorites): Builder => $favorites
                    ->where('user_id', $userId),
            ]);
        }

        return $query;
    }
}
