<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('engineer')->after('password'); // admin, engineer, supervisor, operator
            $table->string('specialization')->nullable()->after('role'); // Mekanik, Elektrik, Otomasi, Utility
            $table->string('phone')->nullable()->after('specialization');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'specialization', 'phone']);
        });
    }
};
