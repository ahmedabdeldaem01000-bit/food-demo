<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final class OrderHistoryService
{
    /**
     * @return Collection<int, Order>
     */
    public function forUser(User $user): Collection
    {
        return $user->order()
            ->with(['items.product', 'payment'])
            ->latest()
            ->get();
    }
}
