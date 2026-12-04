<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PurchaseRequisition;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Support\Facades\File;

class PurchaseRequisitionSeeder extends Seeder
{
    public function run(): void
    {
        // Copy logo as sample photos if needed
        $sourceImage = public_path('images/logo.png');
        $targetDir = storage_path('app/public/pr_photos');
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $prImg = 'pr_photos/sample_pr_form.png';
        $poImg = 'pr_photos/sample_po_doc.png';
        $closeImg = 'pr_photos/sample_goods_arrival.png';

        if (File::exists($sourceImage)) {
            File::copy($sourceImage, storage_path('app/public/' . $prImg));
            File::copy($sourceImage, storage_path('app/public/' . $poImg));
            File::copy($sourceImage, storage_path('app/public/' . $closeImg));
        }

        $owner = User::where('role', 'owner')->first() ?? User::first();
        $mgrSapon = User::where('role', 'manager_saponification')->first() ?? $owner;
        $mgrPacking = User::where('role', 'manager_packing')->first() ?? $owner;
        $staff1 = User::where('position', 'Teknisi Mekanik')->first() ?? $owner;

        $mSapon = Machine::where('production_area', 'Saponification')->first();
        $mPacking = Machine::where('production_area', 'Packing Line')->first();
        $mKalibrasi = Machine::where('production_area', 'Kalibrasi')->first();
        $mProject = Machine::where('production_area', 'Tim Project')->first();

        // 1. Stage 3 (Close Order) - Full Completed
        PurchaseRequisition::updateOrCreate(
            ['pr_number' => 'PR-2026-0001'],
            [
                'title' => 'Mechanical Seal Pump Grundfos CRN 32-4 (High Temp)',
                'description' => 'Penggantian spare part seal pompa sirkulasi sabun cair Saponification yang aus.',
                'plant' => 'Saponification',
                'machine_id' => $mSapon ? $mSapon->id : null,
                'user_id' => $mgrSapon->id,
                'stage' => 'closed',
                // Stage 1
                'pr_photo' => $prImg,
                'pr_date' => now()->subDays(10)->toDateString(),
                'estimated_cost' => 4500000,
                'pr_notes' => 'Part mendesak untuk mencegah kebocoran sabun panas pada pompa transfer.',
                // Stage 2
                'po_number' => 'PO-CGG-2026-0112',
                'po_photo' => $poImg,
                'po_date' => now()->subDays(7)->toDateString(),
                'vendor_name' => 'PT. Grundfos Pompa Indonesia',
                'actual_cost' => 4350000,
                'po_notes' => 'Termin pembayaran 30 hari. Diskon 3% dari pricelist.',
                'po_user_id' => $owner->id,
                // Stage 3
                'close_photo' => $closeImg,
                'closed_date' => now()->subDays(2)->toDateString(),
                'received_by' => 'Budi Santoso (Teknisi Saponifikasi)',
                'close_notes' => 'Barang fisik diterima lengkap dengan sertifikat asli Grundfos. Kondisi mulus & siap dipasang.',
                'closed_user_id' => $staff1->id,
            ]
        );

        // 2. Stage 2 (PO) - PO Issued, Awaiting Goods Arrival
        PurchaseRequisition::updateOrCreate(
            ['pr_number' => 'PR-2026-0002'],
            [
                'title' => 'Solenoid Valve SMC 5-Port 24VDC + Silencer Festo',
                'description' => 'Pengadaan solenoid valve penggerak pneumatic arm conveyor packing carton.',
                'plant' => 'Packing Line',
                'machine_id' => $mPacking ? $mPacking->id : null,
                'user_id' => $mgrPacking->id,
                'stage' => 'po',
                // Stage 1
                'pr_photo' => $prImg,
                'pr_date' => now()->subDays(5)->toDateString(),
                'estimated_cost' => 2800000,
                'pr_notes' => 'Solenoid lama respon lambat menyebabkan delay folding carton.',
                // Stage 2
                'po_number' => 'PO-CGG-2026-0128',
                'po_photo' => $poImg,
                'po_date' => now()->subDays(2)->toDateString(),
                'vendor_name' => 'CV. Mitra Pneumatik Cikarang',
                'actual_cost' => 2750000,
                'po_notes' => 'Estimasi pengiriman via kurir hari Kamis.',
                'po_user_id' => $owner->id,
            ]
        );

        // 3. Stage 1 (PR) - Awaiting PO from Purchasing
        PurchaseRequisition::updateOrCreate(
            ['pr_number' => 'PR-2026-0003'],
            [
                'title' => 'Digital Temperature Controller Autonics TC4S + Thermocouple K-Type',
                'description' => 'Alat sensor dan kontrol suhu pemanas tangki saponifikasi & kalibrasi oven.',
                'plant' => 'Kalibrasi',
                'machine_id' => $mKalibrasi ? $mKalibrasi->id : null,
                'user_id' => $staff1->id,
                'stage' => 'pr',
                // Stage 1
                'pr_photo' => $prImg,
                'pr_date' => now()->subDay()->toDateString(),
                'estimated_cost' => 1950000,
                'pr_notes' => 'Mohon diproses PO ke supplier resmi Autonics.',
            ]
        );

        // 4. Stage 1 (PR) - Tim Project Requisition
        PurchaseRequisition::updateOrCreate(
            ['pr_number' => 'PR-2026-0004'],
            [
                'title' => 'Pipa Stainless Steel 316L Schedule 10 (2 Inch) 6 Batang & Elbow 90',
                'description' => 'Material instalasi jalur perpipaan tangki baru proyek peningkatan kapasitas pabrik.',
                'plant' => 'Tim Project',
                'machine_id' => $mProject ? $mProject->id : null,
                'user_id' => $owner->id,
                'stage' => 'pr',
                // Stage 1
                'pr_photo' => $prImg,
                'pr_date' => now()->toDateString(),
                'estimated_cost' => 8700000,
                'pr_notes' => 'Kebutuhan material instalasi piping sabun sabun cair fase 2.',
            ]
        );
    }
}
