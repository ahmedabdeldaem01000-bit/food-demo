<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

/**
 * Removes only the item quantities snapshot as purchased by a completed order.
 * The persisted marker makes webhook retries and browser callbacks idempotent.
 */
final class OrderCartReconciliationService
{
    public function consumePurchasedItems(Order $order): bool
    {
        return DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->cart_cleared_at !== null) {
                return false;
            }

            foreach ($lockedOrder->items as $item) {
                $cartItem = Cart::query()
                    ->where('user_id', $lockedOrder->user_id)
                    ->where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($cartItem === null) {
                    continue;
                }

                $remainingQuantity = (int) $cartItem->quantity - (int) $item->quantity;

                if ($remainingQuantity > 0) {
                    $cartItem->update(['quantity' => $remainingQuantity]);
                } else {
                    $cartItem->delete();
                }
            }

            $lockedOrder->forceFill(['cart_cleared_at' => now()])->save();

            return true;
        });
    }
}
