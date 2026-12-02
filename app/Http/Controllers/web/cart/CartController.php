<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Cart;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Services\Cart\CartService;
use App\Services\DiscountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class CartController extends Controller
{
    public function __construct(private readonly DiscountService $discountService) {}

    public function index(): View|RedirectResponse
    {
        $userId = Auth::id();

        abort_if($userId === null, 403);

        $cart = Cart::query()
            ->with('product.category')
            ->where('user_id', $userId)
            ->get();

        $total = $cart->sum(
            fn (Cart $item): float => (float) $item->product->price * $item->quantity
        );

        try {
            $quote = $this->discountService->quote((float) $total, session('discount_code'));
        } catch (ValidationException $exception) {
            session()->forget('discount_code');

            return redirect()
                ->route('get-cart.index')
                ->withErrors($exception->errors());
        }

        $deliveryFee = (float) config('storefront.delivery_fee', 30.00);

        return view('web.cart.index', [
            'cart' => $cart,
            'total' => $total,
            'discount' => $quote['discount'],
            'discountAmount' => $quote['discount_amount'],
            'discountedSubtotal' => $quote['total'],
            'discountCode' => $quote['discount']?->code,
            'deliveryFee' => $deliveryFee,
            'orderTotal' => round($quote['total'] + $deliveryFee, 2),
        ]);
    }

    public function decrease(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $updated = Cart::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $product->getKey())
            ->where('quantity', '>', 1)
            ->decrement('quantity', 1, ['updated_at' => now()]);

        if ($updated === 0) {
            $exists = Cart::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $product->getKey())
                ->exists();

            return $exists
                ? $this->failureResponse($request, 'The minimum quantity is one.')
                : $this->notFoundResponse($request);
        }

        return $this->cartMutationResponse($request, $product, 'Quantity updated.');
    }

    public function increase(Product $product, CartService $cartService, Request $request): JsonResponse|RedirectResponse
    {
        $cartService->addOrIncrement((int) Auth::id(), (int) $product->getKey());

        return $this->cartMutationResponse($request, $product, 'Quantity updated.');
    }

    public function add(Product $product, CartService $cartService, Request $request): JsonResponse|RedirectResponse
    {
        $cartService->addOrIncrement((int) Auth::id(), (int) $product->getKey());

        return $this->cartMutationResponse($request, $product, 'Added to your cart.');
    }

    public function remove(int $id, Request $request): JsonResponse|RedirectResponse
    {
        $deleted = Cart::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $id)
            ->delete();

        if ($deleted === 0) {
            return $this->notFoundResponse($request);
        }

        if (! $request->expectsJson()) {
            return back()->with('success', 'Item removed from your cart.');
        }

        return response()->json([
            'message' => 'Item removed from your cart.',
            'product_id' => $id,
            'quantity' => 0,
        ] + $this->cartSnapshot($id));
    }

    private function cartMutationResponse(Request $request, Product $product, string $message): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return back()->with('success', $message);
        }

        return response()->json([
            'message' => $message,
            'product_id' => $product->getKey(),
        ] + $this->cartSnapshot((int) $product->getKey()));
    }

    private function failureResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->withErrors(['cart' => $message]);
    }

    private function notFoundResponse(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'This item is no longer in your cart.'], 404);
        }

        return back()->with('error', 'This item is no longer in your cart.');
    }


    /**
     * @return array{
     *     cart_count: int,
     *     quantity: int,
     *     item_total: float,
     *     subtotal: float,
     *     discount_amount: float,
     *     order_total: float
     * }
     */
    private function cartSnapshot(int $productId): array
    {
        $items = Cart::query()
            ->with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = round($items->sum(
            fn (Cart $item): float => (float) $item->product->price * $item->quantity
        ), 2);

        try {
            $quote = $this->discountService->quote($subtotal, session('discount_code'));
        } catch (ValidationException) {
            session()->forget('discount_code');
            $quote = $this->discountService->quote($subtotal, null);
        }

        $item = $items->firstWhere('product_id', $productId);

        return [
            'cart_count' => (int) $items->sum('quantity'),
            'quantity' => (int) ($item?->quantity ?? 0),
            'item_total' => $item === null
                ? 0.0
                : round((float) $item->product->price * $item->quantity, 2),
            'subtotal' => $subtotal,
            'discount_amount' => (float) $quote['discount_amount'],
            'order_total' => round((float) $quote['total'] + (float) config('storefront.delivery_fee', 30.00), 2),
        ];
    }

}
