<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\Discount;
use App\Services\DiscountService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

final class CartSummaryService
{
    public function __construct(private readonly DiscountService $discounts) {}

    /**
     * @param Collection<int, Cart> $items
     * @return array{
     *     subtotal: float,
     *     discount: ?Discount,
     *     discount_amount: float,
     *     discounted_subtotal: float,
     *     discount_code: ?string,
     *     delivery_fee: float,
     *     order_total: float
     * }
     */
    public function summarize(Collection $items, ?string $discountCode = null): array
    {
        $subtotal = $this->calculateSubtotal($items);

        try {
            $quote = $this->discounts->quote($subtotal, $discountCode);
        } catch (ValidationException) {
            $discountCode = null;
            $quote = $this->discounts->quote($subtotal, null);
        }

        $deliveryFee = (float) config('storefront.delivery_fee', 30.00);
        $discount = $quote['discount'];

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'discount_amount' => (float) $quote['discount_amount'],
            'discounted_subtotal' => (float) $quote['total'],
            'discount_code' => $discount?->code,
            'delivery_fee' => $deliveryFee,
            'order_total' => round((float) $quote['total'] + $deliveryFee, 2),
        ];
    }

    public function subtotalForUser(int $userId): float
    {
        $items = Cart::query()
            ->with('product:id,price')
            ->where('user_id', $userId)
            ->get();

        return $this->calculateSubtotal($items);
    }

    /**
     * @param Collection<int, Cart> $items
     * @return array{
     *     cart_count: int,
     *     quantity: int,
     *     item_total: float,
     *     subtotal: float,
     *     discount_amount: float,
     *     discount_code: ?string,
     *     order_total: float
     * }
     */
    public function snapshot(Collection $items, int $productId, ?string $discountCode = null): array
    {
        $summary = $this->summarize($items, $discountCode);
        $item = $items->firstWhere('product_id', $productId);

        return [
            'cart_count' => (int) $items->sum('quantity'),
            'quantity' => (int) ($item?->quantity ?? 0),
            'item_total' => $item === null
                ? 0.0
                : round((float) $item->product->price * $item->quantity, 2),
            'subtotal' => $summary['subtotal'],
            'discount_amount' => $summary['discount_amount'],
            'discount_code' => $summary['discount_code'],
            'order_total' => $summary['order_total'],
        ];
    }

    /** @param Collection<int, Cart> $items */
    private function calculateSubtotal(Collection $items): float
    {
        return round($items->sum(
            fn (Cart $item): float => (float) $item->product->price * $item->quantity
        ), 2);
    }
}
