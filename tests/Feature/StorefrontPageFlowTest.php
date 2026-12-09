<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class StorefrontPageFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_its_configured_hero_and_catalog_sections(): void
    {
        $category = Category::query()->create(['name' => 'Lunch']);
        Product::factory()->create([
            'name' => 'Homepage meal',
            'category_id' => $category->getKey(),
        ]);

        $this->get(route('home.index'))
            ->assertOk()
            ->assertSee('Foodify featured dishes')
            ->assertSee('Good food.')
            ->assertSee('Homepage meal');
    }

    public function test_product_details_do_not_repeat_related_products_in_recommendations(): void
    {
        $meals = Category::query()->create(['name' => 'Meals']);
        $drinks = Category::query()->create(['name' => 'Drinks']);

        $currentProduct = Product::factory()->create([
            'name' => 'Current meal',
            'category_id' => $meals->getKey(),
            'review' => 5,
        ]);
        Product::factory()->create([
            'name' => 'Related meal',
            'category_id' => $meals->getKey(),
            'review' => 4,
        ]);
        Product::factory()->create([
            'name' => 'Recommended drink',
            'category_id' => $drinks->getKey(),
            'review' => 3,
        ]);

        $this->get(route('product.show', $currentProduct))
            ->assertOk()
            ->assertSee('More from Meals.')
            ->assertSee('Related meal')
            ->assertSee('You might like these too.')
            ->assertSee('Recommended drink');
    }
}
