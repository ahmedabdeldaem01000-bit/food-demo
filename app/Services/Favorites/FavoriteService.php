<?php

declare(strict_types=1);

namespace App\Services\Favorites;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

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
            ->get();
    }

    public function toggle(User $user, int $productId): bool
    {
        Product::query()->findOrFail($productId);
        $result = $user->favorites()->toggle($productId);

        return $result['attached'] !== [];
    }
}
