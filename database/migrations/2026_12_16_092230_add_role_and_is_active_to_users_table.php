<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('requester');
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $legacy = '2026_12_15_095340_add_column_user';
        $current = '2026_12_16_092230_add_role_and_is_active_to_users_table';
        $batches = DB::table(config('database.migrations.table', 'migrations'))
            ->whereIn('migration', [$legacy, $current])->pluck('batch', 'migration');

        if (isset($batches[$legacy], $batches[$current]) && $batches[$legacy] < $batches[$current]) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
