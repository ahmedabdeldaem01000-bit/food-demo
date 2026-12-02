<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class StorefrontHeaderComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();

        if ($user === null) {
            $view->with([
                'cartCount' => 0,
                ]);

            return;
        }

        $cartCount = Cart::query()
            ->where('user_id', $user->getKey())
            ->sum('quantity');

        $view->with([
            'cartCount' => $cartCount,
        ]);
    }
}
