<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('pr_number')->unique(); // PR-2026-0001
            $table->string('title'); // Item Name / Kebutuhan Barang
            $table->text('description')->nullable();
            $table->string('plant')->default('Saponification'); // Saponification, Packing Line, Kalibrasi, Tim Project, General
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Pembuat PR
            
            // Tahap Status: 'pr', 'po', 'closed'
            $table->enum('stage', ['pr', 'po', 'closed'])->default('pr');

            // Tahap 1: PR (Purchase Requisition)
            $table->string('pr_photo'); // Wajib: Foto dokumen PR / spesifikasi barang
            $table->date('pr_date')->default(now());
            $table->decimal('estimated_cost', 15, 2)->nullable();
            $table->text('pr_notes')->nullable();

            // Tahap 2: PO (Purchase Order)
            $table->string('po_number')->nullable();
            $table->string('po_photo')->nullable(); // Foto dokumen PO dari Purchasing / Vendor
            $table->date('po_date')->nullable();
            $table->string('vendor_name')->nullable();
            $table->decimal('actual_cost', 15, 2)->nullable();
            $table->text('po_notes')->nullable();
            $table->foreignId('po_user_id')->nullable()->constrained('users')->nullOnDelete(); // PIC upload PO

            // Tahap 3: Close Order (Barang Diterima & Selesai)
            $table->string('close_photo')->nullable(); // Foto fisik barang datang / surat jalan penerimaan
            $table->date('closed_date')->nullable();
            $table->string('received_by')->nullable(); // Nama penerima di pabrik
            $table->text('close_notes')->nullable();
            $table->foreignId('closed_user_id')->nullable()->constrained('users')->nullOnDelete(); // PIC close order

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requisitions');
    }
};
