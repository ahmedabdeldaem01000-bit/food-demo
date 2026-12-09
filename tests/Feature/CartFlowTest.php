<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

final class CartFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Queue::fake();
        config()->set('storefront.delivery_fee', 30.00);
    }

    public function test_guest_cannot_mutate_a_cart(): void
    {
        $product = $this->createProduct();

        $this->postJson(route('cart.add', $product))
            ->assertUnauthorized();

        $this->assertDatabaseCount('carts', 0);
    }

    public function test_customer_can_add_update_and_remove_a_cart_item_through_web_routes(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(price: 10.00);

        $this->actingAs($user)
            ->postJson(route('cart.add', $product))
            ->assertOk()
            ->assertJsonPath('product_id', $product->getKey())
            ->assertJsonPath('cart_count', 1)
            ->assertJsonPath('quantity', 1)
            ->assertJsonPath('subtotal', 10.0)
            ->assertJsonPath('order_total', 40.0);

        $this->actingAs($user)
            ->postJson(route('cart.add', $product))
            ->assertOk()
            ->assertJsonPath('cart_count', 2)
            ->assertJsonPath('quantity', 2);

        $this->postJson(route('cart.increase', $product))
            ->assertOk()
            ->assertJsonPath('cart_count', 3)
            ->assertJsonPath('quantity', 3);

        $this->postJson(route('cart.decrease', $product))
            ->assertOk()
            ->assertJsonPath('cart_count', 2)
            ->assertJsonPath('quantity', 2);

        $this->deleteJson(route('cart.remove', $product))
            ->assertOk()
            ->assertJsonPath('cart_count', 0)
            ->assertJsonPath('quantity', 0);

        $this->assertDatabaseMissing('carts', [
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
        ]);
    }

    public function test_cart_json_snapshot_recalculates_the_discount_and_final_total(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(price: 100.00);
        Discount::query()->create([
            'name' => 'Ten percent off',
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order_amount' => 0,
            'is_active' => true,
        ]);
        Cart::query()->create([
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->withSession(['discount_code' => 'SAVE10'])
            ->postJson(route('cart.increase', $product))
            ->assertOk()
            ->assertJsonPath('subtotal', 200.0)
            ->assertJsonPath('discount_amount', 20.0)
            ->assertJsonPath('discount_code', 'SAVE10')
            ->assertJsonPath('order_total', 210.0);
    }

    public function test_increasing_a_missing_cart_item_does_not_recreate_it(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->postJson(route('cart.increase', $product))
            ->assertNotFound()
            ->assertJsonPath('message', 'This item is no longer in your cart.');

        $this->assertDatabaseMissing('carts', [
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
        ]);
    }

    public function test_cart_quantity_cannot_be_decreased_below_one(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        Cart::query()->create([
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->postJson(route('cart.decrease', $product))
            ->assertUnprocessable()
            ->assertJsonPath('message', 'The minimum quantity is one.');

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 1,
        ]);
    }

    public function test_customer_cannot_remove_another_customers_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->createProduct();

        Cart::query()->create([
            'user_id' => $owner->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 2,
        ]);

        $this->actingAs($otherUser)
            ->deleteJson(route('cart.remove', $product))
            ->assertNotFound();

        $this->assertDatabaseHas('carts', [
            'user_id' => $owner->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 2,
        ]);
    }

    public function test_cart_page_displays_only_the_authenticated_customers_items(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->createProduct(price: 10.00, name: 'Grilled chicken bowl');

        Cart::query()->create([
            'user_id' => $owner->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 1,
        ]);
        Cart::query()->create([
            'user_id' => $otherUser->getKey(),
            'product_id' => $product->getKey(),
            'quantity' => 3,
        ]);

        $this->actingAs($owner)
            ->get(route('get-cart.index'))
            ->assertOk()
            ->assertSee('Grilled chicken bowl')
            ->assertSee('40.00');
    }

    private function createProduct(float $price = 25.00, string $name = 'Test meal'): Product
    {
        $category = Category::query()->create(['name' => 'Test category']);

        return Product::factory()->create([
            'name' => $name,
            'category_id' => $category->getKey(),
            'price' => $price,
        ]);
    }
}
