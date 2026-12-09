<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\Cart;
use App\Models\Notification;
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
                'unreadNotificationCount' => 0,
            ]);

            return;
        }

        $cartCount = Cart::query()
            ->where('user_id', $user->getKey())
            ->sum('quantity');

        $unreadNotificationCount = Notification::query()
            ->forUser($user)
            ->active()
            ->whereDoesntHave('reads', fn ($query) => $query
                ->where('user_id', $user->getKey())
                ->whereNotNull('read_at'))
            ->count();

        $view->with([
            'cartCount' => $cartCount,
            'unreadNotificationCount' => $unreadNotificationCount,
        ]);
    }
}
