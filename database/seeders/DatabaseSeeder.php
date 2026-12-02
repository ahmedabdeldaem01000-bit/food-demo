<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // Demo accounts and sample data are enabled explicitly in config/demo.php.
        if (! config('demo.enabled', false)) {
            return;
        }

        $this->call([
            UsersSeeder::class,
        ]);

        $hasBusinessData = Category::query()->exists()
            || Product::query()->exists()
            || Order::query()->exists()
            || Payment::query()->exists();

        if ($hasBusinessData) {
            return;
        }

        $this->call([
            CategoriesSeeder::class,
            ProductSeeder::class,
            OrdersSeeder::class,
            PaymentsSeeder::class,
        ]);
    }
}
