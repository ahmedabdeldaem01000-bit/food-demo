<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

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

    /**
     * Paginated order history for the storefront page. Only the product fields
     * rendered by the order-history view are loaded.
     *
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForUser(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->order()
            ->select(['id', 'user_id', 'amount', 'currency', 'status', 'created_at'])
            ->with(['items:id,order_id,product_id,quantity', 'items.product:id,name,name_ar,image,slug'])
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(max(1, min($perPage, 50)))
            ->withQueryString();
    }
}
