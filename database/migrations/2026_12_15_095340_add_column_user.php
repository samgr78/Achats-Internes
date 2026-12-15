<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'last_name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('last_name');
            $table->string('role')->default('requester')->after('password'); // requester, validator, buyer, admin
            $table->boolean('active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'role', 'active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('last_name', 'name');
        });
    }
};
