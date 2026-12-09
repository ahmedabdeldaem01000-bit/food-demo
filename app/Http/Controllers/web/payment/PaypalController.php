<?php

namespace App\Http\Controllers\web\Payment;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Services\Cart\OrderCartReconciliationService;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaypalController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        private readonly OrderCartReconciliationService $cartReconciliation,
    ) {}


    public function createPayment(Request $request): RedirectResponse|JsonResponse
    {
        $userId = auth()->id();

        $cart = Cart::query()
            ->where('user_id', $userId)
            ->get();

        if ($cart->isEmpty()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('ui.flash.cart_empty'),
                ], 422);
            }

            return redirect()->back()->with('error', __('ui.flash.cart_empty'));
        }

        $paypalData = $this->paymentService->createPayment(
            $userId,
            $cart->map(fn (Cart $item): array => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ])->all(),
            session('discount_code')
        );

        if ($request->expectsJson()) {
            return response()->json([
                'redirect_url' => $paypalData['approval_url'],
            ]);
        }

        return redirect($paypalData['approval_url']);
    }
    public function paymentSuccess(Request $request): View|RedirectResponse
    {
        try {
            $token = $request->query('token');
            if (! is_string($token) || $token === '') {
                throw new \RuntimeException('PayPal token is missing.');
            }

            $order = Order::query()
                ->with(['items', 'discount'])
                ->where('user_id', auth()->id())
                ->where(function ($query) use ($token): void {
                    $query->where('gateway_order_id', $token)
                        ->orWhere('paypal_order_id', $token);
                })
                ->firstOrFail();

            $wasAlreadyCompleted = $order->status === 'completed';

            if (! $wasAlreadyCompleted) {
                if ($order->status === 'cancelled') {
                    // Only a locally cancelled order needs the recovery override.
                    // Normal pending captures keep the standard two-argument call.
                    $this->paymentService->capturePayment(
                        $token,
                        (int) auth()->id(),
                        allowProviderApprovedCancelledOrder: true,
                    );
                } else {
                    $this->paymentService->capturePayment(
                        $token,
                        (int) auth()->id(),
                    );
                }
                $order->refresh()->load(['items', 'discount']);
            }

            if ($order->status === 'completed') {
                $this->cartReconciliation->consumePurchasedItems($order);

                $cleanupSessionKey = 'paid_order_cleanup_' . $order->getKey();
                if (! (bool) $request->session()->get($cleanupSessionKey, false)) {
                    $this->forgetUsedDiscountCode($request, $order);
                    $request->session()->put($cleanupSessionKey, true);
                }

                return redirect()->route(
                    $wasAlreadyCompleted ? 'paypal.alreadyDone' : 'home.index'
                );
            }

            throw new \RuntimeException('PayPal did not confirm the order as completed.');
        } catch (\Throwable $exception) {
            Log::error('PayPal capture failed.', [
                'token' => $request->query('token'),
                'user_id' => auth()->id(),
                'message' => $exception->getMessage(),
            ]);

            return view('web.payment.failed');
        }
    }

    /** Do not discard a different coupon selected while the customer was at PayPal. */
    private function forgetUsedDiscountCode(Request $request, Order $order): void
    {
        $currentCode = mb_strtoupper(trim((string) $request->session()->get('discount_code', '')));
        $usedCode = mb_strtoupper(trim((string) $order->discount?->code));

        if ($currentCode !== '' && $usedCode !== '' && hash_equals($usedCode, $currentCode)) {
            $request->session()->forget('discount_code');
        }
    }
    public function paymentCancel(Request $request): JsonResponse|RedirectResponse
    {
        $token = $request->query('token');

        if (is_string($token) && $token !== '') {
            $order = Order::query()
                ->where('user_id', auth()->id())
                ->where(function ($query) use ($token): void {
                    $query->where('gateway_order_id', $token)
                        ->orWhere('paypal_order_id', $token);
                })
                ->first();

            // A completed provider capture takes precedence over a late browser
            // cancellation redirect. Never tell the customer a settled order failed.
            if ($order?->status === 'completed') {
                return $request->expectsJson()
                    ? response()->json(['status' => 'completed'])
                    : redirect()->route('home.index')->with('success', __('ui.flash.payment_success'));
            }

            $this->paymentService->abandonPayment($token, (int) auth()->id());
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => 'cancelled']);
        }

        return redirect()->route('get-cart.index')
            ->with('error', __('ui.flash.payment_incomplete'));
    }
    public function alreadyDone(): View //118
    {
return view('web.payment.success');
    }

    public function webhook(Request $request): JsonResponse
    {
        if (! $this->paymentService->handleWebhook($request)) {
            return response()->json(['status' => 'invalid_signature'], 403);
        }

        return response()->json(['status' => 'ok']);
    }
}
