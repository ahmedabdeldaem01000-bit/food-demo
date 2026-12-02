<?php

declare(strict_types=1);

namespace App\Services\Catalog;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ProductQueryService
{
    public function storefrontProducts(): Builder
    {
        $query = Product::query()->select('products.*')->with('category');
        $userId = auth()->id();

        if ($userId !== null) {
            $query->withExists([
                'favoritedBy as is_favorite' => fn (Builder $favorites): Builder => $favorites
                    ->where('user_id', $userId),
            ]);
        }

        return $query;
    }

    /** @return Collection<int, Product> */
    public function latest(int $limit = 10): Collection
    {
        return $this->storefrontProducts()
            ->latest('products.created_at')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /** @return Collection<int, Product> */
    public function bestSelling(int $limit = 10, ?int $excludeProductId = null): Collection
    {
        $salesByProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('order_items.product_id')
            ->selectRaw('SUM(order_items.quantity) as units_sold')
            ->groupBy('order_items.product_id');

        return $this->storefrontProducts()
            ->joinSub($salesByProduct, 'product_sales', function (JoinClause $join): void {
                $join->on('product_sales.product_id', '=', 'products.id');
            })
            ->when($excludeProductId !== null, fn (Builder $query): Builder => $query
                ->where('products.id', '<>', $excludeProductId))
            ->orderByDesc('product_sales.units_sold')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /** @return Collection<int, Product> */
    public function topRated(int $limit = 10, ?int $excludeProductId = null): Collection
    {
        return $this->storefrontProducts()
            ->when($excludeProductId !== null, fn (Builder $query): Builder => $query
                ->where('products.id', '<>', $excludeProductId))
            ->orderByDesc('products.review')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /** @return Collection<int, Category> */
    public function allCategories(): Collection
    {
        return Category::query()
            ->select(['id', 'name', 'image'])
            ->withCount('products')
            ->orderBy('name')
            ->get();
    }
}
