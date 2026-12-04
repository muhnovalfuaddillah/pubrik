<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Machine;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\Checklist;
use App\Models\Repair;
use App\Models\PreventiveSchedule;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AddKalibrasiAndProjectSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tambah Pengguna Khusus Kalibrasi & Tim Project
        $usersData = [
            [
                'name' => 'Rian Ardiansyah',
                'username' => 'rian.kalibrasi',
                'email' => 'rian.kalibrasi@canadagreengate.com',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'position' => 'Teknisi Kalibrasi & Instrumentasi',
                'assigned_area' => 'Kalibrasi',
                'specialization' => 'Kalibrasi Timbangan, Sensor & Pressure',
                'phone' => '081234567890',
                'is_active' => true,
            ],
            [
                'name' => 'Tim Project',
                'username' => 'project',
                'email' => 'project@canadagreengate.com',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'position' => 'Tim Project (Laporan Pekerjaan)',
                'assigned_area' => 'Tim Project',
                'specialization' => 'Laporan Pekerjaan Sipil, Fabrikasi Pintu & Pengelasan',
                'phone' => '081234567891',
                'is_active' => true,
            ],
        ];

        foreach ($usersData as $u) {
            User::updateOrCreate(['username' => $u['username']], $u);
        }

        $rian = User::where('username', 'rian.kalibrasi')->first();
        $projectUser = User::where('username', 'project')->first();

        // 2. Tambah Mesin / Alat Kalibrasi
        $kalibrasiMachines = [
            [
                'code' => 'CAL-001',
                'name' => 'Timbangan Digital Analitikal Lab ME204',
                'location' => 'Lab Kimia & QC',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'Mettler Toledo ME204',
                'serial_number' => 'MT-CAL-2024-889',
                'machine_number' => 'EQ-CAL-01',
                'identity_specs' => "Kapasitas: 220g\nAkurasi: 0.1 mg\nToleransi: ±0.2 mg\nJadwal Kalibrasi: 6 Bulan Sekali\nSertifikat: KAN Terakreditasi",
                'status' => 'running',
                'operating_hours' => 360,
            ],
            [
                'code' => 'CAL-002',
                'name' => 'Timbangan Platform Bulk Sabun 1.5 Ton',
                'location' => 'Silo & Base Tank',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'CAS Hercules CI-200A',
                'serial_number' => 'CAS-PLT-2023-451',
                'machine_number' => 'EQ-CAL-02',
                'identity_specs' => "Kapasitas: 1500 kg\nAkurasi: 0.5 kg\nSensor: 4 Load Cell IP68\nSertifikasi: Tera Metrologi Legal",
                'status' => 'running',
                'operating_hours' => 720,
            ],
            [
                'code' => 'CAL-003',
                'name' => 'Automatic In-line Checkweigher High Speed Line A',
                'location' => 'Line A - Packing ACMA',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'Anritsu SSV-h Series',
                'serial_number' => 'ANR-SSV-9921',
                'machine_number' => 'EQ-CAL-03',
                'identity_specs' => "Range Penimbangan: 10g - 600g\nAkurasi: ±0.15g\nKecepatan: 250 pcs/menit\nAuto Rejection: Air Jet Pusher",
                'status' => 'running',
                'operating_hours' => 720,
            ],
            [
                'code' => 'CAL-004',
                'name' => 'Checkweigher & Metal Detector Combination Line B',
                'location' => 'Line B - Packing Bundler',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'Yamato CW-MD Comb',
                'serial_number' => 'YMT-7882-CW',
                'machine_number' => 'EQ-CAL-04',
                'identity_specs' => "Range: 20g - 1000g\nAkurasi: ±0.2g\nDeteksi Metal: Fe 1.0mm, Non-Fe 1.5mm, SUS 2.0mm",
                'status' => 'running',
                'operating_hours' => 700,
            ],
            [
                'code' => 'CAL-005',
                'name' => 'Temperature Transmitter & Digital Controller Plodder',
                'location' => 'Panel Plodder & Vacuum',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'Yokogawa UT35A PID',
                'serial_number' => 'YKG-TEMP-441',
                'machine_number' => 'EQ-CAL-05',
                'identity_specs' => "Sensor Input: PT100 RTD 3-Wire\nRange: 0 - 200°C\nOutput: 4-20mA & Relay Alarm",
                'status' => 'running',
                'operating_hours' => 720,
            ],
            [
                'code' => 'CAL-006',
                'name' => 'Steam Boiler Pressure Transmitter & Safety Valve',
                'location' => 'Ruang Utility Boiler',
                'production_area' => 'Kalibrasi',
                'brand_type' => 'Wika S-10 Pressure Transmitter',
                'serial_number' => 'WK-PRS-99120',
                'machine_number' => 'EQ-CAL-06',
                'identity_specs' => "Range Tekanan: 0 - 16 Bar\nOutput: 4-20 mA DC\nAkurasi: 0.25% FS\nSertifikasi: Disnaker Bejana Tekan",
                'status' => 'running',
                'operating_hours' => 720,
            ],
        ];

        foreach ($kalibrasiMachines as $km) {
            $km['qr_token'] = 'QR-' . $km['code'] . '-' . strtoupper(substr(md5($km['code'] . 'CALIB'), 0, 6));
            Machine::updateOrCreate(['code' => $km['code']], $km);
        }

        // 3. Tambah Peralatan & Aset Tim Project (Khusus Sipil, Bangunan, Las, Fabrikasi Pintu & Utility)
        $projectMachines = [
            [
                'code' => 'PRJ-001',
                'name' => 'Mesin Las Heavy Duty Inverter 400A Workshop',
                'location' => 'Workshop Fabrikasi',
                'production_area' => 'Tim Project',
                'brand_type' => 'Miller Maxstar 400 Inverter',
                'serial_number' => 'MLR-400-9831',
                'machine_number' => 'EQ-PRJ-01',
                'identity_specs' => "Daya Listrik: 3-Phase 380V\nKapasitas: 400A (Duty Cycle 100% di 300A)\nAplikasi: Pengelasan Konstruksi Baja WF, Rangka Bangunan & Plat Tebal\nFitur: Hot Start, Arc Force Control",
                'status' => 'running',
                'operating_hours' => 540,
            ],
            [
                'code' => 'PRJ-002',
                'name' => 'Mesin Las Argon TIG High Frequency Stainless Steel',
                'location' => 'Workshop Fabrikasi & Piping',
                'production_area' => 'Tim Project',
                'brand_type' => 'Jasic TIG-315P AC/DC Pulse',
                'serial_number' => 'JSC-TIG-4491',
                'machine_number' => 'EQ-PRJ-02',
                'identity_specs' => "Aplikasi: Pengelasan Pipa Sanitari SS304/SS316, Hopper Sabun & Tangki Bahan Kimia\nGas Shielding: Argon Murni (Ar 99.99%)\nPulse Mode: Pulse Frequency 0.5 - 200 Hz",
                'status' => 'running',
                'operating_hours' => 480,
            ],
            [
                'code' => 'PRJ-003',
                'name' => 'Industrial High Speed Cut-Off Saw / Mesin Bosh',
                'location' => 'Area Fabrikasi Logam',
                'production_area' => 'Tim Project',
                'brand_type' => 'Makita LC1230 Cold Saw',
                'serial_number' => 'MKT-CUT-1182',
                'machine_number' => 'EQ-PRJ-03',
                'identity_specs' => "Diameter Mata Potong: 12 Inch Carbide Tipped\nKecepatan Putar: 1,300 RPM\nAplikasi: Pemotongan Presisi Besi Hollow Pintu, UNP, Siku & Pipa Stainless Tanpa Geram",
                'status' => 'running',
                'operating_hours' => 400,
            ],
            [
                'code' => 'PRJ-004',
                'name' => 'Hydraulic Pipe Bender & Tube Puncher 1/2" - 3"',
                'location' => 'Workshop Utility & Piping',
                'production_area' => 'Tim Project',
                'brand_type' => 'Ridgid Hydraulic Pipe Bender',
                'serial_number' => 'RDG-BND-3312',
                'machine_number' => 'EQ-PRJ-04',
                'identity_specs' => "Kapasitas Tekuk: Pipa Schedule 40 diameter 1/2\" s/d 3\"\nTekanan Hidrolik: 10 Ton\nSudut Tekuk: 0 s/d 90 Derajat",
                'status' => 'running',
                'operating_hours' => 320,
            ],
            [
                'code' => 'PRJ-005',
                'name' => 'Airless Spray Paint & Sandblasting High Pressure',
                'location' => 'Area Sipil & Utility',
                'production_area' => 'Tim Project',
                'brand_type' => 'Graco King 70:1 Airless',
                'serial_number' => 'GRC-KNG-7701',
                'machine_number' => 'EQ-PRJ-05',
                'identity_specs' => "Rasio Tekanan: 70:1 (Max 500 Bar)\nAplikasi: Pelapisan Epoxy Lantai Pabrik, Waterproofing Dinding & Pengecatan Rangka Atap Baja",
                'status' => 'running',
                'operating_hours' => 260,
            ],
            [
                'code' => 'PRJ-006',
                'name' => 'Proyek Fabrikasi & Pemasangan Pintu Geser Gudang Otomatis',
                'location' => 'Gudang Bahan Baku Saponifikasi',
                'production_area' => 'Tim Project',
                'brand_type' => 'In-House Fabrication Project',
                'serial_number' => 'PRJ-DOOR-2026-A',
                'machine_number' => 'EQ-PRJ-06',
                'identity_specs' => "Dimensi Pintu: 4m x 3.5m (Baja Galvanis & Rangka Hollow 50x100)\nSistem: Sliding Door dengan Rel Baja & Safety Sensor\nPekerjaan: Pengelasan, Leveling Lantai & Otomasi Pintu",
                'status' => 'running',
                'operating_hours' => 150,
            ],
            [
                'code' => 'PRJ-007',
                'name' => 'Proyek Renovasi & Penguatan Struktur Rangka Atap Silo',
                'location' => 'Gedung Produksi Saponifikasi',
                'production_area' => 'Tim Project',
                'brand_type' => 'In-House Civil & Steel Project',
                'serial_number' => 'PRJ-ROOF-2026-B',
                'machine_number' => 'EQ-PRJ-07',
                'identity_specs' => "Lingkup Pekerjaan: Pengelasan Struktur Baja UNP 120, Pergantian Galvalum Atap Rusak, Waterproofing & Sealant Talang Air",
                'status' => 'running',
                'operating_hours' => 200,
            ],
            [
                'code' => 'PRJ-008',
                'name' => 'Proyek Fabrikasi Platform, Tangga & Railing Safety',
                'location' => 'Area Produksi & Line ACMA',
                'production_area' => 'Tim Project',
                'brand_type' => 'In-House Stainless Fabrication',
                'serial_number' => 'PRJ-RAIL-2026-C',
                'machine_number' => 'EQ-PRJ-08',
                'identity_specs' => "Material: Stainless Steel 304 Pipe 2\" & Plat Bordes 3mm\nPekerjaan: Pengelasan Argon TIG, Polishing & Anchoring Lantai Beton",
                'status' => 'running',
                'operating_hours' => 180,
            ],
        ];

        foreach ($projectMachines as $pm) {
            $pm['qr_token'] = 'QR-' . $pm['code'] . '-' . strtoupper(substr(md5($pm['code'] . 'PROJ'), 0, 6));
            Machine::updateOrCreate(['code' => $pm['code']], $pm);
        }
    }
}
