<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Cart;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Services\Cart\CartService;
use App\Services\DiscountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(DiscountService $discountService): View|RedirectResponse
    {
        $userId = Auth::id();

        if ($userId === null) {
            abort(403);
        }

        $cart = Cart::query()
            ->with('product')
            ->where('user_id', $userId)
            ->get();

        $total = $cart->sum(
            fn (Cart $item): float => (float) $item->product->price * $item->quantity
        );

        try {
            $quote = $discountService->quote((float) $total, session('discount_code'));
        } catch (ValidationException $exception) {
            session()->forget('discount_code');

            return redirect()
                ->route('get-cart.index')
                ->withErrors($exception->errors());
        }

        $discount = $quote['discount'];
        $discountAmount = $quote['discount_amount'];
        $discountedSubtotal = $quote['total'];
        $discountCode = $discount?->code;

        return view('web.cart.index', compact(
            'cart',
            'total',
            'discount',
            'discountAmount',
            'discountedSubtotal',
            'discountCode'
        ));
    }

    public function decrease(Product $product): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId === null) {
            return back();
        }

        $cartItem = Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->getKey())
            ->first();

        if ($cartItem === null) {
            return back();
        }

        if ($cartItem->quantity > 1) {
            $cartItem->decrement('quantity');

            return back()->with('success', 'تم تقليل الكمية');
        }

        return back()->withErrors([
            'msg' => 'لا يمكن تقليل الكمية عن 1',
        ]);
    }

    public function increase(Product $product, CartService $cartService): RedirectResponse
    {
        return $this->add($product, $cartService);
    }

    public function add(Product $product, CartService $cartService): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId === null) {
            abort(403);
        }

        $cartService->addOrIncrement($userId, (int) $product->getKey());

        return back();
    }

    public function remove(int $id): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId === null) {
            abort(403);
        }

        Cart::query()
            ->where('user_id', $userId)
            ->where('product_id', $id)
            ->delete();

        return back();
    }
}
