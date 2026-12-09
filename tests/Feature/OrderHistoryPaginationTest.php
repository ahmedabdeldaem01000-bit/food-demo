<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Services\Orders\OrderHistoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class OrderHistoryPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_history_is_paginated_and_scoped_to_the_requested_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        Order::factory()->count(13)->create(['user_id' => $owner->getKey()]);
        Order::factory()->create(['user_id' => $otherUser->getKey()]);

        $orders = app(OrderHistoryService::class)->paginateForUser($owner);

        $this->assertSame(13, $orders->total());
        $this->assertSame(10, $orders->count());
        $this->assertTrue($orders->getCollection()->every(
            fn (Order $order): bool => $order->user_id === $owner->getKey()
        ));
        $this->assertTrue($orders->getCollection()->every(
            fn (Order $order): bool => $order->relationLoaded('items')
                && $order->items->every(fn ($item): bool => $item->relationLoaded('product'))
        ));
        $this->assertFalse($orders->first()->relationLoaded('payment'));
    }
}
