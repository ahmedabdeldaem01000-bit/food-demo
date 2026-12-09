<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            // Supports product-centric sales aggregation and category reports.
            $table->index(['product_id', 'order_id'], 'order_items_product_order_idx');
        });

        Schema::table('payments', function (Blueprint $table): void {
            // Supports latest successful payment per order and date-filtered reports.
            $table->index(['status', 'order_id', 'id'], 'payments_status_order_id_idx');
            $table->index(['created_at', 'status'], 'payments_created_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropIndex('payments_created_status_idx');
            $table->dropIndex('payments_status_order_id_idx');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropIndex('order_items_product_order_idx');
        });
    }
};
