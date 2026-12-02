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
        Schema::table('otps', function (Blueprint $table): void {
            $table->string('purpose', 32)->default('registration');
            $table->string('password')->nullable()->change();
        });

        $duplicates = DB::table('otps')
            ->select('email', 'purpose')
            ->groupBy('email', 'purpose')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $keepId = DB::table('otps')
                ->where('email', $duplicate->email)
                ->where('purpose', $duplicate->purpose)
                ->max('id');

            DB::table('otps')
                ->where('email', $duplicate->email)
                ->where('purpose', $duplicate->purpose)
                ->where('id', '<>', $keepId)
                ->delete();
        }

        Schema::table('otps', function (Blueprint $table): void {
            $table->unique(['email', 'purpose'], 'otps_email_purpose_unique');
            $table->index(['purpose', 'expires_at'], 'otps_purpose_expiry_idx');
        });
    }

    public function down(): void
    {
        DB::table('otps')->whereNull('password')->update(['password' => '']);

        Schema::table('otps', function (Blueprint $table): void {
            $table->dropUnique('otps_email_purpose_unique');
            $table->dropIndex('otps_purpose_expiry_idx');
            $table->dropColumn('purpose');
            $table->string('password')->nullable(false)->change();
        });
    }
};
