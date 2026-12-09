<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

final class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            [
                'category' => 'Egyptian Favorites',
                'name' => 'Egyptian Koshari',
                'name_ar' => 'كشري مصري',
                'description' => 'A classic Egyptian bowl of rice, brown lentils, macaroni and chickpeas, finished with spiced tomato sauce, garlic-vinegar daqqa and crispy onions.',
                'description_ar' => 'كشري مصري أصيل يجمع الأرز والعدس البني والمكرونة والحمص، ويُقدّم مع صلصة طماطم متبلة ودقة الثوم والخل والبصل المقرمش.',
                'kcal' => 640, 'price' => 85.00, 'review' => 4.9,
                'image' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e9/Egyptian_food_Koshary.jpg/1280px-Egyptian_food_Koshary.jpg',
                'ingredients' => ['Rice', 'Brown lentils', 'Macaroni', 'Chickpeas', 'Spiced tomato sauce', 'Garlic-vinegar daqqa', 'Crispy onions'],
                'ingredients_ar' => ['أرز', 'عدس بني', 'مكرونة', 'حمص', 'صلصة طماطم متبلة', 'دقة ثوم وخل', 'بصل مقرمش'],
            ],
            [
                'category' => 'Pizza & Pasta',
                'name' => 'Margherita Pizza',
                'name_ar' => 'بيتزا مارغريتا',
                'description' => 'Thin-crust pizza topped with tomato sauce, fresh mozzarella, basil and a drizzle of olive oil.',
                'description_ar' => 'بيتزا بعجينة رقيقة مغطاة بصلصة الطماطم وجبن الموزاريلا الطازج والريحان ولمسة من زيت الزيتون.',
                'kcal' => 780, 'price' => 175.00, 'review' => 4.8,
                'image' => 'https://images.unsplash.com/photo-1581873372796-635b67ca2008',
                'ingredients' => ['Pizza dough', 'Tomato sauce', 'Mozzarella', 'Fresh basil', 'Olive oil'],
                'ingredients_ar' => ['عجينة بيتزا', 'صلصة طماطم', 'جبن موزاريلا', 'ريحان طازج', 'زيت زيتون'],
            ],
            [
                'category' => 'Burgers & Sandwiches',
                'name' => 'Classic Cheeseburger',
                'name_ar' => 'برجر تشيز كلاسيك',
                'description' => 'A grilled beef patty with melted cheddar, lettuce, tomato, pickles and house burger sauce in a toasted bun.',
                'description_ar' => 'قطعة لحم بقري مشوية مع شيدر ذائب وخس وطماطم ومخلل وصوص البرجر الخاص داخل خبز محمص.',
                'kcal' => 720, 'price' => 165.00, 'review' => 4.8,
                'image' => 'https://images.unsplash.com/photo-1747146132567-e56789e89260',
                'ingredients' => ['Beef patty', 'Cheddar cheese', 'Lettuce', 'Tomato', 'Pickles', 'Burger bun'],
                'ingredients_ar' => ['قطعة لحم بقري', 'جبن شيدر', 'خس', 'طماطم', 'مخلل', 'خبز برجر'],
            ],
            [
                'category' => 'Burgers & Sandwiches',
                'name' => 'Beef Shawarma Pita',
                'name_ar' => 'سندوتش شاورما لحم',
                'description' => 'Seasoned beef strips wrapped in warm pita with tomato, onion, fries and creamy tahini sauce.',
                'description_ar' => 'شرائح لحم بقري متبلة داخل خبز بيتا دافئ مع الطماطم والبصل والبطاطس وصوص الطحينة الكريمي.',
                'kcal' => 610, 'price' => 145.00, 'review' => 4.7,
                'image' => 'https://images.unsplash.com/photo-1529006557810-274b9b2fc783',
                'ingredients' => ['Beef', 'Pita bread', 'Tomato', 'Onion', 'French fries', 'Tahini'],
                'ingredients_ar' => ['لحم بقري', 'خبز بيتا', 'طماطم', 'بصل', 'بطاطس محمرة', 'طحينة'],
            ],
            [
                'category' => 'Grills & Rice',
                'name' => 'Chicken Biryani',
                'name_ar' => 'برياني دجاج',
                'description' => 'Fragrant basmati rice layered with spiced chicken, caramelized onions, fresh herbs and warming biryani spices.',
                'description_ar' => 'أرز بسمتي معطر بطبقات من الدجاج المتبل والبصل المحمر والأعشاب الطازجة وبهارات البرياني.',
                'kcal' => 850, 'price' => 185.00, 'review' => 4.8,
                'image' => 'https://images.unsplash.com/photo-1559528896-c5310744cce8',
                'ingredients' => ['Chicken', 'Basmati rice', 'Yogurt', 'Fried onions', 'Biryani spices', 'Fresh coriander'],
                'ingredients_ar' => ['دجاج', 'أرز بسمتي', 'زبادي', 'بصل محمر', 'بهارات برياني', 'كزبرة طازجة'],
            ],
            [
                'category' => 'Grills & Rice',
                'name' => 'Grilled Chicken Platter',
                'name_ar' => 'طبق دجاج مشوي',
                'description' => 'Herb-marinated grilled chicken served with warm flatbread, roasted vegetables and garlic sauce.',
                'description_ar' => 'دجاج مشوي متبل بالأعشاب يُقدّم مع خبز ساخن وخضروات مشوية وصوص الثوم.',
                'kcal' => 690, 'price' => 195.00, 'review' => 4.7,
                'image' => 'https://images.unsplash.com/photo-1781332148236-223ee9c7bff1',
                'ingredients' => ['Grilled chicken', 'Flatbread', 'Zucchini', 'Bell pepper', 'Garlic sauce'],
                'ingredients_ar' => ['دجاج مشوي', 'خبز مسطح', 'كوسة', 'فلفل ألوان', 'صوص ثوم'],
            ],
            [
                'category' => 'Pizza & Pasta',
                'name' => 'Chicken Alfredo Pasta',
                'name_ar' => 'مكرونة ألفريدو بالدجاج',
                'description' => 'Creamy fettuccine Alfredo with grilled chicken, parmesan, fresh herbs and garlic.',
                'description_ar' => 'مكرونة فيتوتشيني بصوص ألفريدو الكريمي مع الدجاج المشوي والبارميزان والأعشاب والثوم.',
                'kcal' => 760, 'price' => 165.00, 'review' => 4.7,
                'image' => 'https://images.unsplash.com/photo-1748012199657-3f34292cdf70',
                'ingredients' => ['Fettuccine', 'Chicken breast', 'Cream', 'Parmesan', 'Garlic', 'Parsley'],
                'ingredients_ar' => ['مكرونة فيتوتشيني', 'صدور دجاج', 'كريمة', 'جبن بارميزان', 'ثوم', 'بقدونس'],
            ],
            [
                'category' => 'Fresh Salads',
                'name' => 'Greek Salad',
                'name_ar' => 'سلطة يونانية',
                'description' => 'Tomato, cucumber, red onion, olives and feta cheese with an oregano and olive-oil dressing.',
                'description_ar' => 'طماطم وخيار وبصل أحمر وزيتون وجبن فيتا مع تتبيلة زيت الزيتون والأوريجانو.',
                'kcal' => 330, 'price' => 95.00, 'review' => 4.6,
                'image' => 'https://images.unsplash.com/photo-1769481614068-47cfb4d1f125',
                'ingredients' => ['Tomato', 'Cucumber', 'Red onion', 'Kalamata olives', 'Feta cheese', 'Oregano'],
                'ingredients_ar' => ['طماطم', 'خيار', 'بصل أحمر', 'زيتون كالاماتا', 'جبن فيتا', 'أوريجانو'],
            ],
            [
                'category' => 'Egyptian Favorites',
                'name' => 'Falafel & Hummus Plate',
                'name_ar' => 'طبق فلافل وحمص',
                'description' => 'Golden falafel served with smooth hummus, pickles, fresh salad and warm pita bread.',
                'description_ar' => 'أقراص فلافل ذهبية تُقدّم مع حمص ناعم ومخلل وسلطة طازجة وخبز بيتا دافئ.',
                'kcal' => 490, 'price' => 110.00, 'review' => 4.7,
                'image' => 'https://images.unsplash.com/photo-1768812910769-d037b90aee77',
                'ingredients' => ['Falafel', 'Chickpeas', 'Tahini', 'Pickles', 'Tomato', 'Pita bread'],
                'ingredients_ar' => ['فلافل', 'حمص', 'طحينة', 'مخلل', 'طماطم', 'خبز بيتا'],
            ],
            [
                'category' => 'Desserts',
                'name' => 'Classic Tiramisu',
                'name_ar' => 'تيراميسو كلاسيك',
                'description' => 'A chilled Italian dessert with espresso-soaked sponge, mascarpone cream and cocoa.',
                'description_ar' => 'حلوى إيطالية باردة من طبقات الكيك المشبع بالإسبريسو وكريمة الماسكاربوني ورشة كاكاو.',
                'kcal' => 420, 'price' => 95.00, 'review' => 4.9,
                'image' => 'https://images.unsplash.com/photo-1766232333746-b0a2697d6d0d',
                'ingredients' => ['Ladyfingers', 'Espresso', 'Mascarpone', 'Cocoa powder', 'Cream'],
                'ingredients_ar' => ['بسكويت ليدي فينجر', 'إسبريسو', 'جبن ماسكاربوني', 'كاكاو', 'كريمة'],
            ],
            [
                'category' => 'Desserts',
                'name' => 'Berry Pancakes',
                'name_ar' => 'بان كيك بالتوت',
                'description' => 'Fluffy pancakes topped with mixed berries, maple syrup and a light dusting of icing sugar.',
                'description_ar' => 'بان كيك هش مغطى بالتوت المشكل وشراب القيقب ولمسة خفيفة من السكر البودرة.',
                'kcal' => 560, 'price' => 105.00, 'review' => 4.6,
                'image' => 'images/products/image11.jpg',
                'ingredients' => ['Flour', 'Milk', 'Eggs', 'Mixed berries', 'Maple syrup'],
                'ingredients_ar' => ['دقيق', 'لبن', 'بيض', 'توت مشكل', 'شراب القيقب'],
            ],
        ];

        $categories = Category::query()
            ->whereIn('name', array_values(array_unique(array_column($menu, 'category'))))
            ->get()
            ->keyBy('name');

        foreach (array_unique(array_column($menu, 'category')) as $categoryName) {
            if (! $categories->has($categoryName)) {
                throw new RuntimeException("Missing catalog category: {$categoryName}. Run CategoriesSeeder first.");
            }
        }

        $nextProductNumber = $this->nextProductNumber();

        // ProductObserver sends user notifications and mail; catalog seeding must not do that.
        Product::withoutEvents(function () use ($menu, $categories, &$nextProductNumber): void {
            foreach ($menu as $item) {
                /** @var Product $product */
                $product = Product::query()->firstOrNew([
                    'name' => $item['name'],
                    'category_id' => $categories->get($item['category'])->getKey(),
                ]);

                if (! $product->exists) {
                    $product->slug = 'PRODUCT-'.str_pad((string) $nextProductNumber, 4, '0', STR_PAD_LEFT);
                    $nextProductNumber++;
                }

                $product->fill([
                    'name_ar' => $item['name_ar'],
                    'description' => $item['description'],
                    'description_ar' => $item['description_ar'],
                    'kcal' => (string) $item['kcal'],
                    'price' => $item['price'],
                    'review' => $item['review'],
                    'image' => $item['image'],
                    'ingredients' => array_map(
                        static fn (string $ingredient): array => ['name' => $ingredient],
                        $item['ingredients'],
                    ),
                    'ingredients_ar' => array_map(
                        static fn (string $ingredient): array => ['name' => $ingredient],
                        $item['ingredients_ar'],
                    ),
                ])->save();
            }
        });
    }

    private function nextProductNumber(): int
    {
        $numbers = Product::query()
            ->whereNotNull('slug')
            ->where('slug', 'like', 'PRODUCT-%')
            ->pluck('slug')
            ->map(static function (string $slug): int {
                return preg_match('/^PRODUCT-(\d+)$/', $slug, $matches) === 1
                    ? (int) $matches[1]
                    : 0;
            });

        return max(0, (int) $numbers->max()) + 1;
    }
}
