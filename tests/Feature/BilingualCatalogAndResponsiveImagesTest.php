<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Media\ImageUrlResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class BilingualCatalogAndResponsiveImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_names_descriptions_and_ingredients_follow_the_active_locale(): void
    {
        $category = Category::factory()->create([
            'name' => 'Egyptian Favorites',
            'name_ar' => 'أكلات مصرية',
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->getKey(),
            'name' => 'Egyptian Koshari',
            'name_ar' => 'كشري مصري',
            'description' => 'Rice, lentils, pasta and chickpeas.',
            'description_ar' => 'أرز وعدس ومكرونة وحمص.',
            'ingredients' => [['name' => 'Rice']],
            'ingredients_ar' => [['name' => 'أرز']],
        ]);

        $previousLocale = app()->getLocale();

        try {
            app()->setLocale('en');
            $this->assertSame('Egyptian Favorites', $category->display_name);
            $this->assertSame('Egyptian Koshari', $product->display_name);
            $this->assertSame('Rice, lentils, pasta and chickpeas.', $product->display_description);
            $this->assertSame([['name' => 'Rice']], $product->display_ingredients);

            app()->setLocale('ar');
            $this->assertSame('أكلات مصرية', $category->display_name);
            $this->assertSame('كشري مصري', $product->display_name);
            $this->assertSame('أرز وعدس ومكرونة وحمص.', $product->display_description);
            $this->assertSame([['name' => 'أرز']], $product->display_ingredients);
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_resolver_builds_responsive_webp_urls_for_unsplash_images(): void
    {
        $resolver = app(ImageUrlResolver::class);
        $srcset = $resolver->srcset(
            'https://images.unsplash.com/photo-example',
            'images/products/image1.jpg',
        );

        $this->assertStringContainsString('w=480', $srcset);
        $this->assertStringContainsString('w=960', $srcset);
        $this->assertStringContainsString('w=1440', $srcset);
        $this->assertStringContainsString('fm=webp', $srcset);
    }

    public function test_resolver_builds_responsive_thumbnail_urls_for_commons_images(): void
    {
        $resolver = app(ImageUrlResolver::class);
        $source = 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e9/Egyptian_food_Koshary.jpg/1280px-Egyptian_food_Koshary.jpg';
        $srcset = $resolver->srcset($source, 'images/products/image1.jpg');

        $this->assertStringContainsString('/480px-Egyptian_food_Koshary.jpg 480w', $srcset);
        $this->assertStringContainsString('/960px-Egyptian_food_Koshary.jpg 960w', $srcset);
        $this->assertStringContainsString('/1280px-Egyptian_food_Koshary.jpg 1280w', $srcset);
    }
}
