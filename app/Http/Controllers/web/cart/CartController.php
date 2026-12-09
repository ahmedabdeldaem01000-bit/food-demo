<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Cart;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Cart\CartMutationResult;
use App\Services\Cart\CartService;
use App\Services\Cart\CartSummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CartSummaryService $cartSummary,
    ) {}

    public function index(): View|RedirectResponse
    {
        $userId = (int) Auth::id();
        $cart = $this->cartService->itemsFor($userId);
        $summary = $this->cartSummary->summarize($cart, session('discount_code'));

        if (session()->has('discount_code') && $summary['discount_code'] === null) {
            session()->forget('discount_code');

            return redirect()
                ->route('get-cart.index')
                ->withErrors(['discount_code' => __('ui.flash.discount_unavailable')]);
        }

        return view('web.cart.index', [
            'cart' => $cart,
            'total' => $summary['subtotal'],
            'discount' => $summary['discount'],
            'discountAmount' => $summary['discount_amount'],
            'discountedSubtotal' => $summary['discounted_subtotal'],
            'discountCode' => $summary['discount_code'],
            'deliveryFee' => $summary['delivery_fee'],
            'orderTotal' => $summary['order_total'],
        ]);
    }

    public function decrease(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $result = $this->cartService->decreaseExisting(
            (int) Auth::id(),
            (int) $product->getKey(),
        );

        if ($result === CartMutationResult::MINIMUM_QUANTITY) {
            return $this->failureResponse($request, __('ui.flash.minimum_quantity'));
        }

        if ($result === CartMutationResult::NOT_FOUND) {
            return $this->notFoundResponse($request);
        }

        return $this->cartMutationResponse($request, $product, __('ui.flash.quantity_updated'));
    }

    public function increase(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $updated = $this->cartService->increaseExisting(
            (int) Auth::id(),
            (int) $product->getKey(),
        );

        if (! $updated) {
            return $this->notFoundResponse($request);
        }

        return $this->cartMutationResponse($request, $product, __('ui.flash.quantity_updated'));
    }

    public function add(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->addOrIncrement(
            (int) Auth::id(),
            (int) $product->getKey(),
        );

        return $this->cartMutationResponse($request, $product, __('ui.flash.added_to_cart'));
    }

    public function remove(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $deleted = $this->cartService->remove(
            (int) Auth::id(),
            (int) $product->getKey(),
        );

        if (! $deleted) {
            return $this->notFoundResponse($request);
        }

        if (! $request->expectsJson()) {
            return back()->with('success', __('ui.flash.item_removed'));
        }

        return $this->jsonResponse([
            'message' => __('ui.flash.item_removed'),
            'product_id' => $product->getKey(),
        ] + $this->cartSnapshot((int) $product->getKey()));
    }

    private function cartMutationResponse(
        Request $request,
        Product $product,
        string $message,
    ): JsonResponse|RedirectResponse {
        if (! $request->expectsJson()) {
            return back()->with('success', $message);
        }

        return $this->jsonResponse([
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
            return response()->json(['message' => __('ui.flash.item_missing')], 404);
        }

        return back()->with('error', __('ui.flash.item_missing'));
    }

    /** @param array<string, mixed> $data */
    private function jsonResponse(array $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status, [], JSON_PRESERVE_ZERO_FRACTION);
    }

    /** @return array<string, int|float|string|null> */
    private function cartSnapshot(int $productId): array
    {
        $items = $this->cartService->itemsFor((int) Auth::id());
        $snapshot = $this->cartSummary->snapshot($items, $productId, session('discount_code'));

        if (session()->has('discount_code') && $snapshot['discount_code'] === null) {
            session()->forget('discount_code');
        }

        return $snapshot;
    }
}
