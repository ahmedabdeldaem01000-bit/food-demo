<?php

declare(strict_types=1);

namespace App\Services\Catalog;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

final class ProductQueryService
{
    public function categoryById(int $id): Category
    {
        return Category::query()
            ->with('products')
            ->findOrFail($id);
    }

    /** @return Collection<int, Category> */
    public function allCategories(): Collection
    {
        return Category::query()
            ->orderBy('name')
            ->get();
    }

    /** @return Collection<int, Product> */
    public function topRated(): Collection
    {
        return Product::query()
            ->with('category')
            ->orderByDesc('review')
            ->orderBy('id')
            ->limit(10)
            ->get();
    }
}
