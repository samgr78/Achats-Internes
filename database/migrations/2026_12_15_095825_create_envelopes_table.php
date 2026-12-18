<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Retained for databases that already recorded this dev migration.
    }

    public function down(): void
    {
        // The shared schema migrations own these tables and columns.
    }
};
