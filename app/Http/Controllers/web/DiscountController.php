<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Services\Cart\CartSummaryService;
use App\Services\DiscountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function apply(
        Request $request,
        DiscountService $discountService,
        CartSummaryService $cartSummary,
    ): RedirectResponse { 
        $validated = $request->validate([
            'discount_code' => ['required', 'string', 'max:64'],
        ]);

        $subtotal = $cartSummary->subtotalForUser((int) $request->user()->getKey());

        if ($subtotal <= 0) {
            return back()->withErrors(['discount_code' => __('ui.flash.discount_cart_required')]);
        }

        $quote = $discountService->quote((float) $subtotal, $validated['discount_code']);
        $request->session()->put('discount_code', $quote['discount']->code);

        return back()->with('success', __('ui.flash.discount_applied', ['amount' => number_format($quote['discount_amount'], 2)]));
    }

    public function remove(Request $request): RedirectResponse
    {
        $request->session()->forget('discount_code');

        return back()->with('success', __('ui.flash.discount_removed'));
    }
}
