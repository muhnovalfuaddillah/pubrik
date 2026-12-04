<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. MC-001
            $table->string('name');
            $table->string('machine_number')->nullable();
            $table->string('location'); // Line A, Line B, Line C, Line D, Comp. Area, etc.
            $table->text('identity_specs')->nullable(); // motor, gearbox, serial number, etc.
            $table->string('status')->default('running'); // running, maintenance, breakdown, standby
            $table->string('qr_token')->unique();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machines');
    }
};
