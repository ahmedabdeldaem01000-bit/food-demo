<?php

declare(strict_types=1);

namespace App\Services\Favorites;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

final class FavoriteService
{
    /**
     * @return Collection<int, Product>
     */
    public function allFor(User $user): Collection
    {
        return $user->favorites()
            ->with('category')
            ->latest('favorites.created_at')
            ->orderByDesc('favorites.id')
            ->get();
    }

    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginateFor(User $user, int $perPage = 12): LengthAwarePaginator
    {
        $favorites = $user->favorites()
            ->with('category')
            ->latest('favorites.created_at')
            ->orderByDesc('favorites.id')
            ->paginate($perPage)
            ->withQueryString();

        foreach ($favorites as $product) {
            $product->setAttribute('is_favorite', true);
        }

        return $favorites;
    }

    public function toggle(User $user, int $productId): bool
    {
        Product::query()->findOrFail($productId);
        $result = $user->favorites()->toggle($productId);

        return $result['attached'] !== [];
    }
}
