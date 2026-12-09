<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

final class FavoriteFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    public function test_customer_can_toggle_a_favorite_without_creating_duplicate_rows(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->postJson(route('favorites.toggle', $product))
            ->assertOk()
            ->assertJsonPath('product_id', $product->getKey())
            ->assertJsonPath('is_favorite', true);

        $this->assertDatabaseCount('favorites', 1);

        $this->postJson(route('favorites.toggle', $product))
            ->assertOk()
            ->assertJsonPath('is_favorite', false);

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_customer_cannot_toggle_favorites_without_authentication(): void
    {
        $product = $this->createProduct();

        $this->postJson(route('favorites.toggle', $product))
            ->assertUnauthorized();

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_favorites_page_returns_only_the_authenticated_customers_products(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownProduct = $this->createProduct(name: 'My saved meal');
        $otherProduct = $this->createProduct(name: 'Someone elses meal');

        $user->favorites()->attach($ownProduct->getKey());
        $otherUser->favorites()->attach($otherProduct->getKey());

        $this->actingAs($user)
            ->get(route('favorite.showFavorite'))
            ->assertOk()
            ->assertSee('My saved meal')
            ->assertDontSee('Someone elses meal');
    }

    public function test_favorites_pagination_returns_the_ajax_fragment_and_stable_results(): void
    {
        $user = User::factory()->create();
        $products = collect(range(1, 13))->map(fn (int $number): Product =>
            $this->createProduct(name: sprintf('Saved meal %02d', $number))
        );

        $user->favorites()->attach($products->pluck('id')->all());

        $response = $this->actingAs($user)->get(
            route('favorite.showFavorite', ['page' => 2]),
            ['X-Requested-With' => 'XMLHttpRequest'],
        );

        $response->assertOk()
            ->assertSee('data-catalog-results', false)
            ->assertSee('Saved meal 01')
            ->assertDontSee('Saved meal 13');
    }

    private function createProduct(string $name = 'Test meal'): Product
    {
        $category = Category::query()->create(['name' => 'Test category']);

        return Product::factory()->create([
            'name' => $name,
            'category_id' => $category->getKey(),
        ]);
    }
}
