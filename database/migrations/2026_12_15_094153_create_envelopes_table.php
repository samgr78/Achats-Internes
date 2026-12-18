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
        if (Schema::hasTable('envelopes')) {
            return;
        }

        Schema::create('envelopes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedBigInteger('limit_cents');
            $table->unsignedBigInteger('reserved_cents')->default(0);
            $table->timestamps();

            $table->unique(['service_id', 'starts_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $batches = DB::table(config('database.migrations.table', 'migrations'))
            ->whereIn('migration', ['2026_12_15_095825_create_envelopes_table', '2026_12_15_094153_create_envelopes_table'])
            ->pluck('batch', 'migration');

        if (isset($batches['2026_12_15_095825_create_envelopes_table'], $batches['2026_12_15_094153_create_envelopes_table'])
            && $batches['2026_12_15_095825_create_envelopes_table'] < $batches['2026_12_15_094153_create_envelopes_table']) {
            return;
        }

        Schema::dropIfExists('envelopes');
    }
};
