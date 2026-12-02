<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->mergeDuplicateCartRows();

        Schema::table('carts', function (Blueprint $table): void {
            $table->unique(['user_id', 'product_id'], 'carts_user_product_unique');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->index('created_at', 'products_created_at_idx');
            $table->index(['category_id', 'created_at'], 'products_category_created_idx');
            $table->index('review', 'products_review_idx');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->index('name', 'categories_name_idx');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->index('created_at', 'orders_created_at_idx');
            $table->index(['user_id', 'created_at'], 'orders_user_created_idx');
            $table->index(['status', 'created_at'], 'orders_status_created_idx');
            $table->index(
                ['discount_id', 'status', 'created_at'],
                'orders_discount_status_created_idx'
            );
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->index(['order_id', 'product_id'], 'order_items_order_product_idx');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->index(
                ['order_id', 'status', 'created_at'],
                'payments_order_status_created_idx'
            );
        });

        Schema::table('notifications', function (Blueprint $table): void {
            $table->index(
                ['notifiable_id', 'notifiable_type', 'created_at'],
                'notifications_owner_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table): void {
            $table->dropIndex('notifications_owner_created_idx');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropIndex('payments_order_status_created_idx');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropIndex('order_items_order_product_idx');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex('orders_created_at_idx');
            $table->dropIndex('orders_user_created_idx');
            $table->dropIndex('orders_status_created_idx');
            $table->dropIndex('orders_discount_status_created_idx');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropIndex('categories_name_idx');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_created_at_idx');
            $table->dropIndex('products_category_created_idx');
            $table->dropIndex('products_review_idx');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->dropUnique('carts_user_product_unique');
        });
    }

    private function mergeDuplicateCartRows(): void
    {
        $duplicateGroups = DB::table('carts')
            ->select('user_id', 'product_id')
            ->selectRaw('MIN(id) as keep_id')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('user_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $duplicateIds = DB::table('carts')
                ->where('user_id', $group->user_id)
                ->where('product_id', $group->product_id)
                ->where('id', '<>', $group->keep_id)
                ->pluck('id');

            DB::table('carts')
                ->where('id', $group->keep_id)
                ->update([
                    'quantity' => $group->total_quantity,
                    'updated_at' => now(),
                ]);

            if ($duplicateIds->isNotEmpty()) {
                DB::table('carts')->whereIn('id', $duplicateIds)->delete();
            }
        }
    }
};
