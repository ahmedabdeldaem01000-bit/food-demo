<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\Models\Cart;
use Illuminate\Database\UniqueConstraintViolationException;

final class CartService
{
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
            // Another request inserted the same item after the initial UPDATE.
            $updated = Cart::query()
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->increment('quantity', 1, ['updated_at' => now()]);

            if ($updated === 0) {
                throw $exception;
            }
        }
    }
}
