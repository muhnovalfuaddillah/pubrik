<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('period_type', ['daily', 'monthly', 'yearly'])->default('daily');
            $table->date('check_date');
            $table->string('shift')->nullable();
            $table->string('overall_status')->default('normal'); // normal, warning, critical
            $table->text('notes')->nullable();
            $table->string('photo_evidence')->nullable();
            $table->json('items_summary')->nullable(); // Pass/Fail checks per item
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklists');
    }
};
