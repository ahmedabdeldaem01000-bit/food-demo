<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

final class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Egyptian Favorites',
                'name_ar' => 'أكلات مصرية',
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e9/Egyptian_food_Koshary.jpg/1280px-Egyptian_food_Koshary.jpg',
            ],
            [
                'name' => 'Pizza & Pasta',
                'name_ar' => 'بيتزا ومكرونة',
                'image' => 'https://images.unsplash.com/photo-1581873372796-635b67ca2008',
            ],
            [
                'name' => 'Burgers & Sandwiches',
                'name_ar' => 'برجر وسندوتشات',
                'image' => 'https://images.unsplash.com/photo-1747146132567-e56789e89260',
            ],
            [
                'name' => 'Grills & Rice',
                'name_ar' => 'مشويات وأرز',
                'image' => 'https://images.unsplash.com/photo-1559528896-c5310744cce8',
            ],
            [
                'name' => 'Fresh Salads',
                'name_ar' => 'سلطات طازجة',
                'image' => 'https://images.unsplash.com/photo-1769481614068-47cfb4d1f125',
            ],
            [
                'name' => 'Desserts',
                'name_ar' => 'حلويات',
                'image' => 'https://images.unsplash.com/photo-1766232333746-b0a2697d6d0d',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['name' => $category['name']],
                [
                    'name_ar' => $category['name_ar'],
                    'image' => $category['image'],
                ],
            );
        }
    }
}
