<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Storefront\HomeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StorefrontCatalogQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_best_sellers_are_ordered_by_completed_sales_quantity(): void
    {
        $category = Category::query()->create(['name' => 'Meals']);

        $bestSeller = Product::factory()->create([
            'name' => 'Best seller',
            'category_id' => $category->getKey(),
        ]);

        $secondBestSeller = Product::factory()->create([
            'name' => 'Second best seller',
            'category_id' => $category->getKey(),
        ]);

        $pendingProduct = Product::factory()->create([
            'name' => 'Pending order product',
            'category_id' => $category->getKey(),
        ]);

        $this->recordOrderItem($bestSeller, 'completed', 5);
        $this->recordOrderItem($secondBestSeller, 'completed', 2);
        $this->recordOrderItem($pendingProduct, 'pending', 100);

        $bestSellingIds = app(HomeService::class)
            ->homePage()['best_selling']
            ->modelKeys();

        $this->assertSame([
            $bestSeller->getKey(),
            $secondBestSeller->getKey(),
        ], $bestSellingIds);
    }

    public function test_cart_service_keeps_one_row_and_increments_existing_quantity(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $category = Category::query()->create(['name' => 'Meals']);
        $product = Product::factory()->create([
            'category_id' => $category->getKey(),
        ]);

        $cartService = app(CartService::class);
        $cartService->addOrIncrement((int) $user->getKey(), (int) $product->getKey());
        $cartService->addOrIncrement((int) $user->getKey(), (int) $product->getKey());

        $this->assertDatabaseCount('carts', 1);
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 2,
        ]);
    }

    private function recordOrderItem(Product $product, string $status, int $quantity): void
    {
        $order = Order::query()->create([
            'user_id' => null,
            'amount' => $quantity * 50,
            'currency' => 'EGP',
            'status' => $status,
        ]);

        OrderItem::query()->create([
            'order_id' => $order->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => $quantity,
            'price' => 50,
        ]);
    }
}
