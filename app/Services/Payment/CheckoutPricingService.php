<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Models\Product;
use App\Services\DiscountService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

final class CheckoutPricingService
{
    public function __construct(private readonly DiscountService $discounts) {}

    /**
     * All monetary values are calculated from database prices and storefront configuration.
     * This method is expected to run inside the caller's database transaction.
     *
     * @param array<int, array{product_id:mixed, quantity:mixed}> $requestedItems
     * @return array{
     *   items: array<int, array{product_id:int, quantity:int, unit_price:float}>,
     *   subtotal:float,
     *   discount_id:?int,
     *   discount_amount:float,
     *   discounted_subtotal:float,
     *   delivery_fee:float,
     *   total:float,
     *   currency:string
     * }
     */
    public function quote(array $requestedItems, ?string $discountCode): array
    {
        if ($requestedItems === []) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $quantities = [];

        foreach ($requestedItems as $item) {
            $productId = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

            if (! $productId || ! $quantity || $quantity < 1) {
                throw ValidationException::withMessages([
                    'cart' => 'The cart contains an invalid item.',
                ]);
            }

            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
        }

        /** @var Collection<int, Product> $products */
        $products = Product::query()
            ->whereIn('id', array_keys($quantities))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($quantities)) {
            throw ValidationException::withMessages([
                'cart' => 'One or more products are no longer available.',
            ]);
        }

        $items = [];
        $subtotal = 0.0;

        foreach ($quantities as $productId => $quantity) {
            $unitPrice = round((float) $products->get($productId)->price, 2);
            if ($unitPrice <= 0) {
                throw ValidationException::withMessages([
                    'cart' => 'The cart contains a product with an invalid price.',
                ]);
            }

            $items[] = [
                'product_id' => (int) $productId,
                'quantity' => (int) $quantity,
                'unit_price' => $unitPrice,
            ];
            $subtotal += $unitPrice * $quantity;
        }

        $subtotal = round($subtotal, 2);
        $discountQuote = $this->discounts->quote(
            $subtotal,
            $discountCode,
            lockForUpdate: true,
        );
        $deliveryFee = round((float) config('storefront.delivery_fee', 30.00), 2);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount_id' => $discountQuote['discount']?->getKey(),
            'discount_amount' => round((float) $discountQuote['discount_amount'], 2),
            'discounted_subtotal' => round((float) $discountQuote['total'], 2),
            'delivery_fee' => $deliveryFee,
            'total' => round((float) $discountQuote['total'] + $deliveryFee, 2),
            'currency' => strtoupper((string) config('storefront.currency', 'EGP')),
        ];
    }
}
