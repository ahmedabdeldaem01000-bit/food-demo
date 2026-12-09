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
        Schema::table('orders', function (Blueprint $table): void {
            $table->text('gateway_approval_url')->nullable()->after('gateway_currency');
            $table->char('checkout_fingerprint', 64)->nullable()->after('gateway_approval_url');
            $table->unique('checkout_fingerprint', 'orders_checkout_fingerprint_unique');
            $table->timestamp('cart_cleared_at')->nullable()->after('checkout_fingerprint');
        });

        // Legacy completed orders were already removed from the cart by the old callback.
        DB::table('orders')
            ->where('status', 'completed')
            ->whereNull('cart_cleared_at')
            ->update(['cart_cleared_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropUnique('orders_checkout_fingerprint_unique');
            $table->dropColumn(['gateway_approval_url', 'checkout_fingerprint', 'cart_cleared_at']);
        });
    }
};
