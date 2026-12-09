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
            $table->string('payment_provider', 32)->nullable()->after('status');
            $table->string('gateway_order_id')->nullable()->after('payment_provider');
            $table->unique(['payment_provider', 'gateway_order_id'], 'orders_provider_reference_unique');
            $table->decimal('gateway_amount', 12, 2)->nullable()->after('gateway_order_id');
            $table->string('gateway_currency', 3)->nullable()->after('gateway_amount');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->string('gateway', 32)->nullable()->after('method');
            $table->string('gateway_transaction_id')->nullable()->after('gateway');
            $table->unique(['gateway', 'gateway_transaction_id'], 'payments_gateway_transaction_unique');
        });

        DB::table('orders')
            ->whereNotNull('paypal_order_id')
            ->update([
                'payment_provider' => 'paypal',
                'gateway_order_id' => DB::raw('paypal_order_id'),
                // Legacy orders stored the exact PayPal amount/currency in these columns.
                'gateway_amount' => DB::raw('amount'),
                'gateway_currency' => DB::raw('UPPER(currency)'),
            ]);

        DB::table('payments')
            ->whereNotNull('paypal_capture_id')
            ->update([
                'gateway' => 'paypal',
                'gateway_transaction_id' => DB::raw('paypal_capture_id'),
            ]);
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropUnique('payments_gateway_transaction_unique');
            $table->dropColumn(['gateway', 'gateway_transaction_id']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropUnique('orders_provider_reference_unique');
            $table->dropColumn([
                'payment_provider',
                'gateway_order_id',
                'gateway_amount',
                'gateway_currency',
            ]);
        });
    }
};
