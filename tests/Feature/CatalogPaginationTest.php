<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CatalogPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_pagination_returns_an_ajax_fragment_with_a_stable_order(): void
    {
        $category = Category::query()->create(['name' => 'Lunch']);

        foreach (range(1, 13) as $number) {
            Product::factory()->create([
                'name' => sprintf('Lunch meal %02d', $number),
                'category_id' => $category->getKey(),
            ]);
        }

        $response = $this->get(
            route('category.show', ['category' => $category, 'page' => 2]),
            ['X-Requested-With' => 'XMLHttpRequest'],
        );

        $response->assertOk()
            ->assertSee('data-catalog-results', false)
            ->assertSee('Lunch meal 01')
            ->assertDontSee('Lunch meal 13');
    }
}
