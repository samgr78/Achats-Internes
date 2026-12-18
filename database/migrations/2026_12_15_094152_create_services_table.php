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
        if (Schema::hasTable('services')) {
            return;
        }

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $batches = DB::table(config('database.migrations.table', 'migrations'))
            ->whereIn('migration', ['2026_12_15_095640_create_service_table', '2026_12_15_094152_create_services_table'])
            ->pluck('batch', 'migration');

        if (isset($batches['2026_12_15_095640_create_service_table'], $batches['2026_12_15_094152_create_services_table'])
            && $batches['2026_12_15_095640_create_service_table'] < $batches['2026_12_15_094152_create_services_table']) {
            return;
        }

        Schema::dropIfExists('services');
    }
};
