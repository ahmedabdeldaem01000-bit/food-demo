<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->string('name_ar')->nullable()->after('name');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->string('name_ar')->nullable()->after('name');
            $table->text('description_ar')->nullable()->after('description');
            $table->json('ingredients_ar')->nullable()->after('ingredients');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['name_ar', 'description_ar', 'ingredients_ar']);
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('name_ar');
        });
    }
};
