<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum('pr','po','closed') menjadi VARCHAR(30) agar mendukung 5 tahap: pr, submitted, hold, po, closed
        DB::statement("ALTER TABLE purchase_requisitions MODIFY COLUMN stage VARCHAR(30) NOT NULL DEFAULT 'pr'");

        Schema::table('purchase_requisitions', function (Blueprint $table) {
            // Tahap 2: Diajukan
            if (!Schema::hasColumn('purchase_requisitions', 'submitted_date')) {
                $table->date('submitted_date')->nullable()->after('pr_notes');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'submitted_by')) {
                $table->string('submitted_by')->nullable()->after('submitted_date');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'submitted_photo')) {
                $table->string('submitted_photo')->nullable()->after('submitted_by');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'submitted_notes')) {
                $table->text('submitted_notes')->nullable()->after('submitted_photo');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'submitted_user_id')) {
                $table->foreignId('submitted_user_id')->nullable()->after('submitted_notes')->constrained('users')->nullOnDelete();
            }

            // Tahap 3: Hold
            if (!Schema::hasColumn('purchase_requisitions', 'hold_date')) {
                $table->date('hold_date')->nullable()->after('submitted_user_id');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'hold_reason')) {
                $table->text('hold_reason')->nullable()->after('hold_date');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'hold_photo')) {
                $table->string('hold_photo')->nullable()->after('hold_reason');
            }
            if (!Schema::hasColumn('purchase_requisitions', 'hold_user_id')) {
                $table->foreignId('hold_user_id')->nullable()->after('hold_photo')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('submitted_user_id');
            $table->dropConstrainedForeignId('hold_user_id');
            $table->dropColumn([
                'submitted_date',
                'submitted_by',
                'submitted_photo',
                'submitted_notes',
                'hold_date',
                'hold_reason',
                'hold_photo',
            ]);
        });
    }
};
