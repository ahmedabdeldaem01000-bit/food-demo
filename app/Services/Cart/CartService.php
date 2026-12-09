<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;

final class CartService
{
    /**
     * @return Collection<int, Cart>
     */
    public function itemsFor(int $userId): Collection
    {
        return Cart::query()
            ->with(['product.category'])
            ->where('user_id', $userId)
            ->latest('carts.created_at')
            ->get();
    }

    public function countFor(int $userId): int
    {
        return (int) Cart::query()
            ->where('user_id', $userId)
            ->sum('quantity');
    }

    public function addOrIncrement(int $userId, int $productId): void
    {
        $cartItem = Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId);

        if ($cartItem->increment('quantity', 1, ['updated_at' => now()]) > 0) {
            return;
        }

        try {
            Cart::query()->create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            // A concurrent request may insert the same user/product pair first.
            $updated = Cart::query()
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->increment('quantity', 1, ['updated_at' => now()]);

            if ($updated === 0) {
                throw $exception;
            }
        }
    }

    public function increaseExisting(int $userId, int $productId): bool
    {
        return Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->increment('quantity', 1, ['updated_at' => now()]) > 0;
    }

    public function decreaseExisting(int $userId, int $productId): CartMutationResult
    {
        $cartItem = Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId);

        if ((clone $cartItem)->where('quantity', '>', 1)->decrement('quantity', 1, [
            'updated_at' => now(),
        ]) > 0) {
            return CartMutationResult::UPDATED;
        }

        return $cartItem->exists()
            ? CartMutationResult::MINIMUM_QUANTITY
            : CartMutationResult::NOT_FOUND;
    }

    public function remove(int $userId, int $productId): bool
    {
        return Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete() > 0;
    }
}
