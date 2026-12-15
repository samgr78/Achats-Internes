<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reception_lines', function (Blueprint $table) {
            $table->id();
            // Composition: deleted with their reception
            $table->foreignId('reception_id')->constrained()->cascadeOnDelete();
            $table->foreignId('request_line_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('received_quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reception_lines');
    }
};
