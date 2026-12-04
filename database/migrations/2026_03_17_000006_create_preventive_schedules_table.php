<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preventive_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('frequency')->default('monthly'); // daily, weekly, monthly, quarterly, semi_annual, yearly
            $table->date('scheduled_date');
            $table->string('status')->default('scheduled'); // scheduled, in_progress, completed, overdue, cancelled
            $table->dateTime('completed_at')->nullable();
            $table->text('completion_notes')->nullable();
            $table->string('photo_evidence')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preventive_schedules');
    }
};
