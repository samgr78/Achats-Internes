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
        $addBudgetColumns = ! Schema::hasColumn('envelopes', 'service_id');
        $addUniqueServiceName = ! Schema::hasIndex('services', ['name'], 'unique');

        if ($addBudgetColumns && DB::table('envelopes')->exists()) {
            throw new RuntimeException('Les anciennes enveloppes doivent être rattachées à un service avec un budget avant la migration.');
        }

        if ($addUniqueServiceName && DB::table('services')->select('name')->groupBy('name')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new RuntimeException('Les noms de service en double doivent être corrigés avant la migration.');
        }

        if (Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('last_name', 'name');
            });
        }

        if (Schema::hasColumn('users', 'active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('active', 'is_active');
            });
        }

        if (Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('first_name')->nullable()->change();
            });
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('first_name')->nullable();
            });
        }

        DB::table('users')->where('role', 'admin')->update(['role' => 'administrator']);

        if ($addUniqueServiceName) {
            Schema::table('services', function (Blueprint $table) {
                $table->unique('name');
            });
        }

        if ($addBudgetColumns) {
            Schema::table('envelopes', function (Blueprint $table) {
                $table->foreignId('service_id')->constrained()->restrictOnDelete();
                $table->date('starts_on');
                $table->date('ends_on');
                $table->unsignedBigInteger('limit_cents');
                $table->unsignedBigInteger('reserved_cents')->default(0);
                $table->unique(['service_id', 'starts_on']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The shared schema retains migrated users and budgets on rollback.
    }
};
