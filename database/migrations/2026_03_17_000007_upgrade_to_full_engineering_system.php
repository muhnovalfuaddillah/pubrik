<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Upgrade machines table with production_area, brand_type, serial_number, operating_hours
        Schema::table('machines', function (Blueprint $table) {
            $table->string('production_area')->default('Packing Line')->after('location'); // Saponification, Packing Line
            $table->string('brand_type')->nullable()->after('production_area');
            $table->string('serial_number')->nullable()->after('brand_type');
            $table->integer('operating_hours')->default(720)->after('status'); // Monthly running hours base
        });

        // 2. Upgrade users table with username, assigned_area, position, is_active, last_login_at
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('assigned_area')->nullable()->after('specialization'); // Saponification, Packing Line, Semua Area
            $table->string('position')->nullable()->after('assigned_area');
            $table->boolean('is_active')->default(true)->after('role');
            $table->dateTime('last_login_at')->nullable()->after('is_active');
        });

        // 3. Upgrade checklists table with completion_percentage, check_time
        Schema::table('checklists', function (Blueprint $table) {
            $table->time('check_time')->nullable()->after('check_date');
            $table->integer('completion_percentage')->default(100)->after('overall_status');
        });

        // 4. Upgrade repairs table (Corrective Maintenance)
        Schema::table('repairs', function (Blueprint $table) {
            $table->string('damage_type')->nullable()->after('type'); // Mekanik, Elektrik, Pneumatik, Sensor/PLC, Utility
            $table->string('damage_severity')->default('Sedang')->after('priority'); // Ringan, Sedang, Berat
            $table->decimal('downtime_hours', 8, 2)->nullable()->after('duration_minutes');
            $table->foreignId('verified_by_id')->nullable()->after('photo_after')->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable()->after('verified_by_id');
            $table->text('verification_notes')->nullable()->after('verified_at');
            $table->tinyInteger('rating_score')->nullable()->after('verification_notes'); // 1-5 rating
        });

        // 5. Upgrade preventive_schedules table
        Schema::table('preventive_schedules', function (Blueprint $table) {
            $table->string('photo_before')->nullable()->after('photo_evidence');
            $table->string('photo_after')->nullable()->after('photo_before');
            $table->json('checklist_items')->nullable()->after('photo_after');
            $table->text('parts_replaced')->nullable()->after('checklist_items');
        });

        // 6. Create work_orders table (WO PM & WO Project)
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_number')->unique(); // e.g. WO-PM-2026-0001, WO-PRJ-2026-0001
            $table->enum('wo_type', ['pm', 'project'])->default('pm');
            $table->string('title');
            $table->text('description');
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->string('production_area')->nullable(); // Saponification, Packing Line
            $table->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('target_date')->nullable();
            $table->integer('progress_percentage')->default(0); // 0 - 100%
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('closed_at')->nullable();
            $table->json('checklist_tasks')->nullable();
            $table->string('documentation_photo')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 7. Create spare_part_catalogs table
        Schema::create('spare_part_catalogs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category'); // Mekanik, Elektrik, Pneumatik, Pelumas, Sensor & Instrumen, Transmisi
            $table->integer('stock')->default(0);
            $table->string('unit')->default('pcs');
            $table->decimal('price', 14, 2)->default(0);
            $table->integer('minimum_stock')->default(5);
            $table->string('location_bin')->nullable();
            $table->timestamps();
        });

        // 8. Create activity_logs table (Semua aktivitas tercatat)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->string('action_type'); // checklist, repair, preventive, wo, sparepart
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('spare_part_catalogs');
        Schema::dropIfExists('work_orders');

        Schema::table('preventive_schedules', function (Blueprint $table) {
            $table->dropColumn(['photo_before', 'photo_after', 'checklist_items', 'parts_replaced']);
        });

        Schema::table('repairs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by_id');
            $table->dropColumn(['damage_type', 'damage_severity', 'downtime_hours', 'verified_at', 'verification_notes', 'rating_score']);
        });

        Schema::table('checklists', function (Blueprint $table) {
            $table->dropColumn(['check_time', 'completion_percentage']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'assigned_area', 'position', 'is_active', 'last_login_at']);
        });

        Schema::table('machines', function (Blueprint $table) {
            $table->dropColumn(['production_area', 'brand_type', 'serial_number', 'operating_hours']);
        });
    }
};
