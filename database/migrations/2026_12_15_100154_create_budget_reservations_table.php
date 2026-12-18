<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('envelope_id')->constrained()->restrictOnDelete();
            $table->foreignId('purchase_request_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->dateTime('reserved_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_reservations');
    }
};
