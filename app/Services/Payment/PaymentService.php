<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Contracts\Payments\PaymentGateway;
use App\Data\Payments\GatewayCapture;
use App\Data\Payments\GatewayOrderEvent;
use App\Exceptions\Payments\PaymentCaptureMismatch;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Services\Cart\OrderCartReconciliationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaymentService
{
    private readonly OrderCartReconciliationService $cartReconciliation;

    public function __construct(
        private readonly PaymentGateway $gateway,
        private readonly CheckoutPricingService $pricing,
        ?OrderCartReconciliationService $cartReconciliation = null,
    ) {
        $this->cartReconciliation = $cartReconciliation ?? app(OrderCartReconciliationService::class);
    }

    /**
     * @param array<int, array{product_id:mixed, quantity:mixed}> $items
     * @return array<string, int|float|string>
     */
    public function createPayment(
        int $userId,
        array $items,
        ?string $discountCode = null,
        ?string $returnUrl = null,
        ?string $cancelUrl = null,
    ): array {
        $fingerprint = $this->checkoutFingerprint($userId, $items, $discountCode);

        [$order, $quote] = DB::transaction(function () use (
            $userId,
            $items,
            $discountCode,
            $fingerprint,
        ): array {
            // Serialize checkout creation per customer. This prevents two quick
            // requests from opening separate orders for the same cart snapshot.
            User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();

            $expirationCutoff = now()->subMinutes($this->orderExpirationMinutes());

            // Expire every stale pending session for this customer/provider, not
            // only an identical cart fingerprint. Otherwise old open sessions can
            // keep reserving coupons and may still be paid from another browser tab.
            $expiredOrders = Order::query()
                ->where('user_id', $userId)
                ->where('payment_provider', $this->gateway->name())
                ->where('status', 'pending')
                ->where('created_at', '<', $expirationCutoff)
                ->lockForUpdate()
                ->get();

            foreach ($expiredOrders as $expiredOrder) {
                $expiredOrder->forceFill([
                    'status' => 'cancelled',
                    'checkout_fingerprint' => null,
                ])->save();
            }

            // A customer can have only one active payment session per provider.
            // A different cart/coupon must not open a second payable order while
            // the first PayPal order is still live, or both orders could be paid.
            $activePendingOrders = Order::query()
                ->with('items')
                ->where('user_id', $userId)
                ->where('payment_provider', $this->gateway->name())
                ->where('status', 'pending')
                ->where('created_at', '>=', $expirationCutoff)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($activePendingOrders->count() > 1) {
                throw ValidationException::withMessages([
                    'payment' => 'Multiple pending payment sessions were found. Please contact support before starting another checkout.',
                ]);
            }

            $existingOrder = $activePendingOrders->first();
            if ($existingOrder !== null) {
                if (! hash_equals((string) $existingOrder->checkout_fingerprint, $fingerprint)) {
                    throw ValidationException::withMessages([
                        'payment' => 'You already have a pending payment. Complete or cancel it before starting another checkout.',
                    ]);
                }

                return [$existingOrder, $this->quoteFromOrder($existingOrder)];
            }

            $quote = $this->pricing->quote($items, $discountCode);

            $order = Order::query()->create([
                'user_id' => $userId,
                'amount' => $quote['total'],
                'currency' => $quote['currency'],
                'status' => 'pending',
                'discount_id' => $quote['discount_id'],
                'discount_amount' => $quote['discount_amount'],
                'payment_provider' => $this->gateway->name(),
                'checkout_fingerprint' => $fingerprint,
            ]);

            foreach ($quote['items'] as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->getKey(),
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['unit_price'],
                ]);
            }

            return [$order, $quote];
        });

        // A repeated checkout request returns the exact same provider approval
        // URL. The browser can safely retry after a lost HTTP response.
        if (
            is_string($order->gateway_order_id)
            && $order->gateway_order_id !== ''
            && is_string($order->gateway_approval_url)
            && $order->gateway_approval_url !== ''
        ) {
            return $this->checkoutResult($order, $quote);
        }

        try {
            $checkout = $this->gateway->createCheckout(
                $order,
                $returnUrl ?? route('paypal.success'),
                $cancelUrl ?? route('paypal.cancel'),
            );

            $order = DB::transaction(function () use ($order, $checkout): Order {
                $lockedOrder = Order::query()
                    ->whereKey($order->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status !== 'pending') {
                    throw new RuntimeException('Order state changed while the payment session was being created.');
                }

                $lockedOrder->forceFill([
                    'gateway_order_id' => $checkout->providerOrderId,
                    'gateway_amount' => $checkout->amount,
                    'gateway_currency' => $checkout->currency,
                    'gateway_approval_url' => $checkout->approvalUrl,
                    // Keep the legacy PayPal reference for existing reports and callbacks.
                    'paypal_order_id' => $this->gateway->name() === 'paypal'
                        ? $checkout->providerOrderId
                        : $lockedOrder->paypal_order_id,
                ])->save();

                return $lockedOrder;
            });
        } catch (Throwable $exception) {
            // A timeout can happen after PayPal has created the remote order.
            // Keep the local pending order and its fingerprint so the next
            // request retries with the same PayPal idempotency key (local order ID).
            // Local pricing/configuration validation errors are definitive and
            // should release the coupon reservation immediately.
            if ($exception instanceof ValidationException) {
                $this->releasePendingCheckout($order);
            }

            Log::error('Payment gateway checkout creation failed.', [
                'order_id' => $order->getKey(),
                'gateway' => $this->gateway->name(),
                'retryable_order' => ! ($exception instanceof ValidationException),
                'exception' => $exception->getMessage(),
            ]);

            throw $exception;
        }

        return $this->checkoutResult($order, $quote);
    }

    /** @return array<string, mixed> */
    public function capturePayment(
        string $providerOrderId,
        ?int $userId = null,
        bool $allowProviderApprovedCancelledOrder = false,
    ): array {
        $order = $this->findOrderByProviderReference($providerOrderId);

        if ($userId !== null && (int) $order->user_id !== $userId) {
            abort(404);
        }

        if ($order->status === 'completed') {
            return [
                'status' => 'COMPLETED',
                'order_id' => $order->getKey(),
                'message' => 'Payment already completed.',
            ];
        }

        $allowedStatuses = $allowProviderApprovedCancelledOrder
            ? ['pending', 'cancelled']
            : ['pending'];

        if (! in_array($order->status, $allowedStatuses, true)) {
            throw ValidationException::withMessages([
                'payment' => 'This order cannot be paid.',
            ]);
        }

        // Do not reject a late browser return solely by local age. PayPal is the
        // authority on whether the approved order can still be captured. A verified
        // CHECKOUT.ORDER.APPROVED webhook is also allowed to recover a locally
        // expired order while PayPal still considers it payable.
        $capture = $this->gateway->capture($providerOrderId);
        $this->assertCaptureMatchesOrder($order, $capture);
        $this->completeOrder(
            $order,
            $capture,
            allowCancelledOrder: $allowProviderApprovedCancelledOrder,
        );

        return $capture->payload;
    }

    /**
     * A browser redirect to PayPal's cancel URL is not proof that the provider
     * invalidated its remote order. Keep the local reservation so a second
     * payable session cannot be created while the first provider order is live.
     */
    public function abandonPayment(string $providerOrderId, ?int $userId = null): void
    {
        $order = Order::query()
            ->where('payment_provider', $this->gateway->name())
            ->where(function ($query) use ($providerOrderId): void {
                $query->where('gateway_order_id', $providerOrderId)
                    ->orWhere('paypal_order_id', $providerOrderId);
            })
            ->when($userId !== null, fn ($query) => $query->where('user_id', $userId))
            ->first();

        if ($order !== null && $order->status === 'pending') {
            Log::info('Customer returned from the PayPal approval page without completing checkout.', [
                'order_id' => $order->getKey(),
                'gateway' => $this->gateway->name(),
            ]);
        }
    }

    /** @deprecated A browser cancel redirect does not cancel the remote PayPal order. */
    public function cancelPayment(string $providerOrderId, ?int $userId = null): void
    {
        $this->abandonPayment($providerOrderId, $userId);
    }

    /** Verify the provider signature before processing any webhook data. */
    public function handleWebhook(Request $request): bool
    {
        if (! $this->gateway->verifyWebhook($request)) {
            return false;
        }

        $orderEvent = $this->gateway->orderEventFromWebhook($request);
        if ($orderEvent !== null) {
            return $this->handleOrderWebhookEvent($orderEvent);
        }

        $capture = $this->gateway->captureFromWebhook($request);
        if ($capture === null) {
            return true;
        }

        $order = Order::query()
            ->where('payment_provider', $this->gateway->name())
            ->where(function ($query) use ($capture): void {
                $query->where('gateway_order_id', $capture->providerOrderId)
                    ->orWhere('paypal_order_id', $capture->providerOrderId);
            })
            ->first();

        if (! $order) {
            Log::warning('Verified payment webhook references an unknown order.', [
                'gateway' => $this->gateway->name(),
                'provider_order_id' => $capture->providerOrderId,
            ]);

            return true;
        }

        try {
            $this->assertCaptureMatchesOrder($order, $capture);
        } catch (PaymentCaptureMismatch $exception) {
            // A verified but permanently mismatched event should be acknowledged.
            // Settlement/database failures below bubble up as 5xx so PayPal retries.
            Log::critical('Verified payment webhook did not match the local order.', [
                'order_id' => $order->getKey(),
                'gateway' => $this->gateway->name(),
                'expected_amount' => $order->gateway_amount,
                'expected_currency' => $order->gateway_currency,
                'received_amount' => $capture->amount,
                'received_currency' => $capture->currency,
                'exception' => $exception->getMessage(),
            ]);

            return true;
        }

        // The customer may have hit the PayPal cancel URL while a completed
        // capture webhook was already in flight. A verified completed capture
        // is authoritative: reconcile the local cancelled state to completed.
        $this->completeOrder($order, $capture, allowCancelledOrder: true);

        return true;
    }

    private function handleOrderWebhookEvent(GatewayOrderEvent $event): bool
    {
        $order = Order::query()
            ->where('payment_provider', $this->gateway->name())
            ->where(function ($query) use ($event): void {
                $query->where('gateway_order_id', $event->providerOrderId)
                    ->orWhere('paypal_order_id', $event->providerOrderId);
            })
            ->first();

        if ($order === null) {
            Log::warning('Verified payment order webhook references an unknown local order.', [
                'gateway' => $this->gateway->name(),
                'provider_order_id' => $event->providerOrderId,
                'event_type' => $event->type,
            ]);

            return true;
        }

        if ($event->type === GatewayOrderEvent::APPROVED) {
            if (in_array($order->status, ['completed', 'failed'], true)) {
                return true;
            }

            // Capturing from the verified approval event prevents successful
            // PayPal checkouts from depending on the buyer reaching our return URL.
            $this->capturePayment(
                $event->providerOrderId,
                (int) $order->user_id,
                allowProviderApprovedCancelledOrder: true,
            );

            return true;
        }

        $targetStatus = $event->type === GatewayOrderEvent::DENIED
            ? 'failed'
            : 'cancelled';

        DB::transaction(function () use ($order, $event, $targetStatus): void {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status === 'completed') {
                Log::warning('PayPal sent a failure event for an order already recorded as completed.', [
                    'order_id' => $lockedOrder->getKey(),
                    'provider_order_id' => $event->providerOrderId,
                    'event_type' => $event->type,
                ]);

                return;
            }

            if (in_array($lockedOrder->status, ['pending', 'cancelled', 'failed'], true)) {
                $lockedOrder->forceFill([
                    'status' => $targetStatus,
                    'checkout_fingerprint' => null,
                ])->save();
            }
        });

        return true;
    }

    private function findOrderByProviderReference(string $providerOrderId): Order
    {
        return Order::query()
            ->where('payment_provider', $this->gateway->name())
            ->where(function ($query) use ($providerOrderId): void {
                $query->where('gateway_order_id', $providerOrderId)
                    ->orWhere('paypal_order_id', $providerOrderId);
            })
            ->firstOrFail();
    }

    private function assertCaptureMatchesOrder(Order $order, GatewayCapture $capture): void
    {
        $expectedAmount = $order->gateway_amount;
        $expectedCurrency = strtoupper(trim((string) $order->gateway_currency));
        $receivedCurrency = strtoupper(trim($capture->currency));
        $amountMatches = is_numeric($expectedAmount)
            && is_numeric($capture->amount)
            && abs(round((float) $capture->amount, 2) - round((float) $expectedAmount, 2)) < 0.005;
        $referenceMatches = $capture->merchantReference === null
            || trim($capture->merchantReference) === (string) $order->getKey();

        if (
            strtoupper(trim($capture->status)) !== 'COMPLETED'
            || trim($capture->transactionId) === ''
            || ! $referenceMatches
            || ! $amountMatches
            || $receivedCurrency === ''
            || $receivedCurrency !== $expectedCurrency
        ) {
            Log::critical('Payment gateway capture does not match the stored order.', [
                'order_id' => $order->getKey(),
                'gateway' => $this->gateway->name(),
                'expected_amount' => $expectedAmount,
                'received_amount' => $capture->amount,
                'expected_currency' => $expectedCurrency,
                'received_currency' => $receivedCurrency,
                'status' => $capture->status,
                'transaction_id_present' => trim($capture->transactionId) !== '',
                'merchant_reference_matches' => $referenceMatches,
            ]);

            throw new PaymentCaptureMismatch('Payment status, amount, or currency did not match the order.');
        }
    }

    private function completeOrder(
        Order $order,
        GatewayCapture $capture,
        bool $allowCancelledOrder = false,
    ): void {
        DB::transaction(function () use ($order, $capture, $allowCancelledOrder): void {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status === 'completed') {
                $this->cartReconciliation->consumePurchasedItems($lockedOrder);

                return;
            }

            $allowedStatuses = $allowCancelledOrder
                ? ['pending', 'cancelled']
                : ['pending'];

            if (
                ! in_array($lockedOrder->status, $allowedStatuses, true)
                || ! in_array($capture->providerOrderId, [
                    $lockedOrder->gateway_order_id,
                    $lockedOrder->paypal_order_id,
                ], true)
            ) {
                throw new RuntimeException('Order state changed before payment was recorded.');
            }

            if ($lockedOrder->status === 'cancelled') {
                Log::warning('A verified PayPal capture completed after the local order was cancelled.', [
                    'order_id' => $lockedOrder->getKey(),
                    'gateway_order_id' => $capture->providerOrderId,
                    'transaction_id' => $capture->transactionId,
                ]);
            }

            $existingPayment = Payment::query()
                ->where(function ($query) use ($capture): void {
                    $query->where(function ($providerQuery) use ($capture): void {
                        $providerQuery
                            ->where('gateway', $this->gateway->name())
                            ->where('gateway_transaction_id', $capture->transactionId);
                    })
                        ->orWhere('paypal_capture_id', $capture->transactionId);
                })
                ->first();

            if ($existingPayment !== null) {
                if ((int) $existingPayment->order_id !== (int) $lockedOrder->getKey()) {
                    throw new RuntimeException('Gateway transaction is already linked to another order.');
                }

                $lockedOrder->forceFill([
                    'status' => 'completed',
                    'checkout_fingerprint' => null,
                ])->save();
                $this->cartReconciliation->consumePurchasedItems($lockedOrder);

                return;
            }

            if ($lockedOrder->discount_id !== null) {
                Discount::query()
                    ->whereKey($lockedOrder->discount_id)
                    ->lockForUpdate()
                    ->firstOrFail()
                    ->increment('usage_count');
            }

            $lockedOrder->forceFill([
                'status' => 'completed',
                'checkout_fingerprint' => null,
            ])->save();

            Payment::query()->create([
                'order_id' => (string) $lockedOrder->getKey(),
                'status' => 'completed',
                'amount' => $capture->amount,
                'currency' => $capture->currency,
                'method' => $this->gateway->name(),
                'gateway' => $this->gateway->name(),
                'gateway_transaction_id' => $capture->transactionId,
                'paypal_capture_id' => $this->gateway->name() === 'paypal'
                    ? $capture->transactionId
                    : null,
            ]);

            // Run inside the same transaction as payment/order settlement. A cart
            // failure rolls everything back so a webhook retry can safely settle it.
            $this->cartReconciliation->consumePurchasedItems($lockedOrder);
        });
    }

    /**
     * Build a stable key for an identical customer/cart/discount/provider attempt.
     * The order ID then becomes the stable PayPal idempotency reference.
     *
     * @param array<int, array{product_id:mixed, quantity:mixed}> $items
     */
    private function checkoutFingerprint(int $userId, array $items, ?string $discountCode): string
    {
        $quantities = [];

        foreach ($items as $item) {
            $productId = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

            if (! $productId || ! $quantity || $quantity < 1) {
                throw ValidationException::withMessages([
                    'cart' => 'The cart contains an invalid item.',
                ]);
            }

            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
        }

        ksort($quantities);

        return hash('sha256', json_encode([
            'user_id' => $userId,
            'gateway' => $this->gateway->name(),
            'currency' => strtoupper((string) config('storefront.currency', 'EGP')),
            'discount_code' => mb_strtoupper(trim((string) $discountCode)),
            'items' => $quantities,
        ], JSON_THROW_ON_ERROR));
    }

    /** @return array{items:array<int, mixed>, subtotal:float, discount_amount:float, delivery_fee:float, total:float, currency:string} */
    private function quoteFromOrder(Order $order): array
    {
        $subtotal = round((float) $order->items->sum(
            fn (OrderItem $item): float => (float) $item->price * (int) $item->quantity
        ), 2);
        $discountAmount = round((float) $order->discount_amount, 2);
        $deliveryFee = round((float) $order->amount - ($subtotal - $discountAmount), 2);

        return [
            'items' => [],
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'delivery_fee' => max(0.0, $deliveryFee),
            'total' => (float) $order->amount,
            'currency' => (string) $order->currency,
        ];
    }

    /** @return array<string, int|float|string> */
    private function checkoutResult(Order $order, array $quote): array
    {
        $result = [
            'approval_url' => (string) $order->gateway_approval_url,
            'gateway_order_id' => (string) $order->gateway_order_id,
            'order_id' => (int) $order->getKey(),
            'amount' => (float) $order->amount,
            'currency' => (string) $order->currency,
            'gateway_amount' => (float) $order->gateway_amount,
            'gateway_currency' => (string) $order->gateway_currency,
            'subtotal' => (float) $quote['subtotal'],
            'discount_amount' => (float) $quote['discount_amount'],
            'delivery_fee' => (float) $quote['delivery_fee'],
        ];

        if ($this->gateway->name() === 'paypal') {
            $result['paypal_order_id'] = (string) $order->gateway_order_id;
        }

        return $result;
    }

    private function releasePendingCheckout(Order $order): void
    {
        try {
            DB::transaction(function () use ($order): void {
                $lockedOrder = Order::query()
                    ->whereKey($order->getKey())
                    ->lockForUpdate()
                    ->first();

                if ($lockedOrder !== null && $lockedOrder->status === 'pending') {
                    $lockedOrder->forceFill([
                        'status' => 'cancelled',
                        'checkout_fingerprint' => null,
                    ])->save();
                }
            });
        } catch (Throwable $cleanupException) {
            Log::critical('Unable to release a failed checkout reservation.', [
                'order_id' => $order->getKey(),
                'exception' => $cleanupException->getMessage(),
            ]);
        }
    }

    private function orderExpirationMinutes(): int
    {
        return max(1, (int) config('paypal.order_expiration_minutes', 720));
    }
}
