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
                'unreadCount' => 0,
            ]);

            return;
        }

        $cartCount = Cart::query()
            ->where('user_id', $user->getKey())
            ->count();

        $unreadCount = Notification::query()
            ->where('notifiable_id', (string) $user->getKey())
            ->where(function ($query) use ($user): void {
                $query->where('notifiable_type', $user->getMorphClass())
                    ->orWhereNull('notifiable_type');
            })
            ->whereDoesntHave('reads', function ($query) use ($user): void {
                $query->where('user_id', $user->getKey())
                    ->whereNotNull('read_at');
            })
            ->count();

        $view->with([
            'cartCount' => $cartCount,
            'unreadCount' => $unreadCount,
        ]);
    }
}
