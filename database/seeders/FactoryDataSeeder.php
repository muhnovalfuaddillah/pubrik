<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Machine;
use App\Models\Checklist;
use App\Models\Repair;
use App\Models\SparePart;
use App\Models\SparePartCatalog;
use App\Models\WorkOrder;
use App\Models\PreventiveSchedule;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FactoryDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users / Engineering Staff
        $admin = User::updateOrCreate(
            ['email' => 'admin@pabrik.com'],
            [
                'name' => 'Admin Maintenance & Plant Manager',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'specialization' => 'Management & Plant Reliability',
                'assigned_area' => 'Semua Area',
                'position' => 'Plant Maintenance Manager',
                'phone' => '0812-3456-7890',
            ]
        );

        $supervisor = User::updateOrCreate(
            ['email' => 'supervisor@pabrik.com'],
            [
                'name' => 'Danang Setiawan',
                'username' => 'danang',
                'password' => Hash::make('password'),
                'role' => 'supervisor',
                'is_active' => true,
                'specialization' => 'Maintenance Supervisor',
                'assigned_area' => 'Semua Area',
                'position' => 'Maintenance Supervisor',
                'phone' => '0812-9876-5432',
            ]
        );

        $engineerBambang = User::updateOrCreate(
            ['email' => 'bambang@pabrik.com'],
            [
                'name' => 'Bambang Wicaksono',
                'username' => 'bambang',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'is_active' => true,
                'specialization' => 'Mekanik & Transmisi',
                'assigned_area' => 'Saponification',
                'position' => 'Senior Mechanical Engineer',
                'phone' => '0813-1122-3344',
            ]
        );

        $engineerAgus = User::updateOrCreate(
            ['email' => 'agus@pabrik.com'],
            [
                'name' => 'Agus Hendrawan',
                'username' => 'agus',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'is_active' => true,
                'specialization' => 'Elektrik, Inverter & PLC',
                'assigned_area' => 'Semua Area',
                'position' => 'Electrical & Automation Specialist',
                'phone' => '0813-2233-4455',
            ]
        );

        $engineerRian = User::updateOrCreate(
            ['email' => 'rian@pabrik.com'],
            [
                'name' => 'Rian Hidayat',
                'username' => 'rian',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'is_active' => true,
                'specialization' => 'Mekanik & Pneumatik',
                'assigned_area' => 'Packing Line',
                'position' => 'Packing Line Technician',
                'phone' => '0813-3344-5566',
            ]
        );

        $engineerEko = User::updateOrCreate(
            ['email' => 'eko@pabrik.com'],
            [
                'name' => 'Eko Prasetyo',
                'username' => 'eko',
                'password' => Hash::make('password'),
                'role' => 'engineer',
                'is_active' => true,
                'specialization' => 'Utility, Kompresor & Chiller',
                'assigned_area' => 'Saponification',
                'position' => 'Utility & HVAC Engineer',
                'phone' => '0813-4455-6677',
            ]
        );

        $operatorSiti = User::updateOrCreate(
            ['email' => 'operator@pabrik.com'],
            [
                'name' => 'Siti Aminah',
                'username' => 'siti',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'is_active' => true,
                'specialization' => 'Operator Produksi',
                'assigned_area' => 'Packing Line',
                'position' => 'Senior Machine Operator',
                'phone' => '0815-5566-7788',
            ]
        );

        $engineers = [$engineerBambang, $engineerAgus, $engineerRian, $engineerEko];

        // 2. 86 Factory Machines from user's data with Production Area assignment
        $machineRows = [
            [1, "Empety Big Bag (Silo)", "", "Line A", "Saponification", "Mazzoni / Motovario", "UD 1209/1467074", "MOTOR CONVEYOR :SIEMENS (UD 1209/1467074-071.018) 0.75 KW | GEAR BOX CONVEYOR : MOTOVARIO (N:6195159, TYPE NMRV-P 063) | CONVEYOR : MAZZONI | VIBRATOR : MEDOLLA-ITALY MVE 100/3 COS-0.76 KW"],
            [2, "Belt Conveyor Elevator silo ke Mixer", "", "Line A", "Saponification", "Mazzoni", "TRANAS-1027", "MOTOR CONVEYOR :SIEMENS 0.75 KW | GEAR BOX CONVEYOR : MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI TRANAS-1027 YEAR 2014"],
            [3, "Weight Scale PC 900", "", "Line A", "Saponification", "PC 900", "PC900-01", "Weight Scale PC 900 Digital Load Cell & Batch Indicator"],
            [4, "Double-Sigma Mixer", "", "Line A", "Saponification", "MarelliMotori / Rossi", "MR.C21 180", "MOTOR MIXER : MARELLIMOTORI (EN 60034-1, TYPE: BAQ 180 L 4-B5, 22 KW) | GEAR BOX CONVEYOR : ROSSI (TYPE: MR.C21 180 UO2V-48X350)"],
            [5, "Belt Conv. Elevator mix to plod / ploder elevator", "", "Line A", "Saponification", "Mazzoni", "TRANAS-1022", "MOTOR CONVEYOR :SIEMENS 0.75 KW | GEAR BOX : MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI TRANAS-1022 / TRANAS-1031"],
            [6, "Multi-Refining Plodder", "", "Line A", "Saponification", "Mazzoni LB", "EN60204-1.CE117", "MAZZONI LB (NO. EN60204-1.CE117, TYPE 3PH/50 HZ) 88.5 KW"],
            [7, "Electronic Soap Cutter", "", "Line A", "Saponification", "TVE S4-RT8", "60TVE S4.019", "TYPE: TVE S4-RT8, SERIAL NO. 60TVE S4.019"],
            [8, "Recycle Conveyor 1", "", "Line A", "Saponification", "Custom", "-", "Conveyor return sabun potongan reject Line A"],
            [9, "Flashstamping Soap Press (Stur)", "", "Line A", "Saponification", "STUR-7N", "60STUR-7N-072", "TYPE: STUR-7N, SERIAL NO. 60STUR-7N-072"],
            [10, "Metal Detector 01", "", "Line A", "Packing Line", "REHOO", "24B202", "REHOO TYPE: MDC-symmetric D2 300-200 SERIAL NO. : 24B202"],
            [11, "Wraping Machine ACMA", "", "Line A", "Packing Line", "ACMA VU 7350", "0131269602", "ACMA - MACHINE: VU 7350 SERIAL NO. 0131269602"],
            [12, "Recycle Conveyor 2", "", "Line A", "Packing Line", "SENSO DI MARCIA", "-", "SENSO DI MARCIA Conveyor return"],
            [13, "Automatic Machine Sticker Labelling", "", "Line A", "Packing Line", "Model S28", "SN0120426", "MODEL : S28, SERIAL NO.: SN0120426"],
            [14, "Devider Mazonni Machine", "", "Line A", "Packing Line", "ACMA YJ", "0131276902", "ACMA MODEL: YJ, SERIAL NO : 0131276902"],
            [15, "Bundler Machine Resit 1", "", "Line A", "Packing Line", "Resit R420 YBE", "060314", "MODEL : R420 YBE SERIAL NO. 060314"],
            [16, "Bundler Machine Resit 2", "", "Line A", "Packing Line", "Resit R420 YBE", "060315", "MODEL : R420 YBE SERIAL NO. 060315"],

            [17, "Empety Big Bag (Silo)", "", "Line B", "Saponification", "Mazzoni", "TRANAS-1054", "MOTOR CONVEYOR :SIEMENS 0.75 KW | GEAR BOX : MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI"],
            [18, "Belt Conveyor Elevator silo ke Mixer", "", "Line B", "Saponification", "Mazzoni", "TRANAS-1021", "MOTOR CONVEYOR :SIEMENS 0.75 KW | GEAR BOX : MOTOVARIO NMRV-P 063 | MAZZONI TRANAS-1021"],
            [19, "Weight Scale PC 900", "", "Line B", "Saponification", "PC 900", "PC900-02", "Weight Scale PC 900 Digital Load Cell"],
            [20, "Double-Sigma Mixer", "P6-002", "Line B", "Saponification", "Rossi / Marelli", "P6-002", "TYPE . 822-01 NO.P6-002 | MOTOR MIXER : MARELLIMOTORI 22 KW | GEAR BOX : ROSSI MR.C21 180"],
            [21, "Belt Conv. Elevator mix to plod / STUR elevator", "", "Line B", "Saponification", "Mazzoni", "TRANAS-1056", "MOTOR CONVEYOR :SIEMENS 0.75 KW | MOTOVARIO NMRV-P 063 | MAZZONI TRANAS-1056"],
            [22, "Multi-Refining Plodder", "DXB200/M200HER", "Line B", "Saponification", "Mazzoni LB", "2428/2014", "MAZZONI LB 88.5 KW | SERIAL NO. 2428/2014, TYPE.DXB200/M200HER"],
            [23, "Electronic Soap Cutter", "", "Line B", "Saponification", "TVE S4-RT8", "60TVE S4.019-B", "TYPE: TVE S4-RT8, SERIAL NO. 60TVE S4.019"],
            [24, "Recycle Conveyor 1", "", "Line B", "Saponification", "Custom", "-", "Conveyor return sabun Line B"],
            [25, "Flashstamping Soap Press (Stur)", "", "Line B", "Saponification", "STUR-7N", "J.15043.01.01.002", "TYPE: STUR-7N, SERIAL NO. J.15043.01.01.002"],
            [26, "Metal Detector 02", "", "Line B", "Packing Line", "REHOO", "24B201", "REHOO TYPE: MDC-symmetric D2 300-200 SERIAL NO. : 24B201"],
            [27, "Wraping Machine ACMA 7350", "", "Line B", "Packing Line", "ACMA VU 7350", "01501VU004", "MODEL. VU 7350, SERIAL NO : 01501VU004"],
            [28, "Recycle Conveyor 2", "T-261.01C", "Line B", "Packing Line", "NA", "J.15043.01.01.006", "TYPE: NA SERIAL NO. J.15043.01.01.006 ITEM: T-261.01C"],
            [29, "Devider Mazzoni LB Machine", "PX-261.01C", "Line B", "Packing Line", "Mazzoni LB", "J.15043.01.01.005", "TYPE: SERIAL NO. J.15043.01.01.005, ITEM: PX-261.01C"],
            [30, "Recycle Conveyor 2 & 3", "P3-035", "Line B", "Packing Line", "Tranas / Milindia", "999-11", "(2) MODEL: TRANAS SERIAL NO. J.15043.01.01.007 | (3) MILINDIA FLAT BELT CONVEYOR NO.999-11, P3-035"],
            [31, "Bundler Machine Unlu 1", "", "Line B", "Packing Line", "Unlu AZZ 42-CF", "B 261215", "MODEL: AZZ 42-CF AUTO FEED SERI NO. : B 261215"],
            [32, "Bundler Machine Unlu 2", "", "Line B", "Packing Line", "Unlu AZZ 42-CF", "B 261216", "MODEL: AZZ 42-CF AUTO FEED SERI NO. : B 261216"],

            [33, "Empety Big Bag (Silo)", "", "Line C", "Saponification", "Mazzoni", "TRANAS-1054", "MOTOR CONVEYOR :SIEMENS 0.75 KW | GEAR BOX : MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI"],
            [34, "Belt Conveyor Elevator silo ke Mixer", "", "Line C", "Saponification", "Mazzoni", "-", "Belt Conveyor Elevator silo ke Mixer Line C"],
            [35, "Weight Scale PC 900", "", "Line C", "Saponification", "PC 900", "PC900-03", "Weight Scale PC 900 Digital Load Cell"],
            [36, "Double-Sigma Mixer", "P6-002", "Line C", "Saponification", "Rossi / Marelli", "P6-002", "TYPE . 822-01 NO.P6-002 | MOTOR MIXER : MARELLIMOTORI 22 KW | GEAR BOX : ROSSI MR.C21 180"],
            [37, "Belt Conv. Elevator mix to plod / STUR elevator", "", "Line C", "Saponification", "Mazzoni", "TRANAS-1056", "MOTOR CONVEYOR :SIEMENS 0.75 KW | MOTOVARIO NMRV-P 063 | MAZZONI TRANAS-1056 / TRANAS-1025"],
            [38, "Multi-Refining Plodder", "DXB200/M200HER", "Line C", "Saponification", "Mazzoni LB", "2428/2014-C", "MAZZONI LB 88.5 KW | SERIAL NO. 2428/2014, TYPE.DXB200/M200HER"],
            [39, "Electronic Soap Cutter", "P3-013A", "Line C", "Saponification", "Milindia", "999=09", "MILINDIA TAG NO.999=09, P3-013A"],
            [40, "Recycle Conveyor 1", "", "Line C", "Saponification", "Custom", "-", "Recycle conveyor Line C"],
            [41, "Flash stamping Soap Press (Stur)", "", "Line C", "Saponification", "STUR-7N", "J.15043.01.01.002", "TYPE: STUR-7N, SERIAL NO. J.15043.01.01.002"],
            [42, "Metal Detector 03", "", "Line C", "Packing Line", "REHOO", "24B201-C", "REHOO TYPE: MDC-symmetric D2 300-200 SERIAL NO. : 24B201"],
            [43, "Recycle Conveyor 2", "", "Line C", "Packing Line", "Custom", "-", "Conveyor reject return Line C"],
            [44, "Automatic Packaging Machine", "", "Line C", "Packing Line", "XZB380", "XZB-380-01", "MODEL : XZB380 Automatic Packaging Machine"],
            [45, "Cartoning Machine 1", "", "Line C", "Packing Line", "KOSKY 4800", "K4800-01", "MODEL : KOSKY 4800 Auto Cartoner"],
            [46, "Cartoning Machine 2", "", "Line C", "Packing Line", "KOSKY 4800", "K4800-02", "MODEL : KOSKY 4800 Auto Cartoner"],
            [47, "Recycle Conveyor 3", "", "Line C", "Packing Line", "Custom", "-", "Recycle Conveyor secondary Line C"],
            [48, "Bundler Machine Unlu", "", "Line C", "Packing Line", "Unlu AZZ 42-CF", "B 261216-C", "MODEL: AZZ 42-CF AUTO FEED SERI NO. : B 261216"],

            [49, "Empety Big Bag (Silo)", "", "Line D", "Saponification", "Mazzoni", "TRANAS-1054", "MOTOR CONVEYOR :SIEMENS 0.75 KW | MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI"],
            [50, "Belt Conveyor Elevator silo ke Mixer", "", "Line D", "Saponification", "Mazzoni", "TRANAS-1027", "MOTOR CONVEYOR :SIEMENS 0.75 KW | MOTOVARIO NMRV-P 063 | CONVEYOR : MAZZONI"],
            [51, "Weight Scale PC 900", "", "Line D", "Saponification", "PC 900", "PC900-04", "Weight Scale PC 900 Digital Load Cell"],
            [52, "Double-Sigma Mixer", "P6-002", "Line D", "Saponification", "Rossi / Marelli", "P6-002", "TYPE . 822-01 NO.P6-002 | MOTOR MIXER : MARELLIMOTORI 22 KW | ROSSI MR.C21 180"],
            [53, "Roll mill", "", "Line D", "Saponification", "XS440A", "XS440A-01", "MODEL : XS440A Triple Roll Mill"],
            [54, "Belt Conv. Elevator mix to plod / ploder elevator", "", "Line D", "Saponification", "Mazzoni", "TRANAS-1056", "MOTOR CONVEYOR :SIEMENS 0.75 KW | MOTOVARIO NMRV-P 063 | TRANAS-1056 / TRANAS-1025"],
            [55, "Multi-Refining Plodder", "DXB200/M200HER", "Line D", "Saponification", "Mazzoni LB", "2428/2014-D", "MAZZONI LB 88.5 KW | SERIAL NO. 2428/2014, TYPE.DXB200/M200HER"],
            [56, "Electronic Soap Cutter", "P3-013A", "Line D", "Saponification", "Milindia", "999=09-D", "MILINDIA TAG NO.999=09, P3-013A"],
            [57, "Recycle Conveyor 1", "", "Line D", "Saponification", "Custom", "-", "Recycle conveyor Line D"],
            [58, "Flashstamping Soap Press (Stur)", "", "Line D", "Saponification", "Tongji", "XLD480A", "NANTONG TONGJI STAMPER MODEL : XLD480A"],
            [59, "Recycle Conveyor 2", "", "Line D", "Packing Line", "Custom", "-", "Recycle conveyor secondary Line D"],
            [60, "Paper Wrapper tongji", "", "Line D", "Packing Line", "Tongji SCZ160", "SCZ160-01", "MODEL : SCZ160 High Speed Paper Wrapper"],
            [61, "Metal Detector 01", "", "Line D", "Packing Line", "Domini", "AX 150 I", "DOMINI : MODEL AX 150 I"],
            [62, "Recycle Conveyor 3", "", "Line D", "Packing Line", "Custom", "-", "Recycle Conveyor 3 Line D"],
            [63, "Overwrapper", "", "Line D", "Packing Line", "SWM30-AS", "SWM30-01", "MODEL : SWM30-AS Automatic Overwrapper"],

            [64, "Die Chiller unit GCA 11T Stur 1", "", "Comp. Area", "Saponification", "GCA 11T Stur", "S300-WL", "S300-WL Low Temp Die Chiller unit GCA 11T Stur"],
            [65, "Water Chiller GCA 45T Plodder Mixer 1", "", "Comp. Area", "Saponification", "GCA 45T", "S500-WLH", "S500-WLH High Temp Water Chiller GCA 45T Plodder Mixer"],
            [66, "Die Chiller unit GCA 11T Stur 2", "", "Comp. Area", "Saponification", "GCA 11T Stur", "S300-WL-2", "S300-WL Low Temp Die Chiller unit GCA 11T Stur"],
            [67, "Water Chiller GCA 45T Plodder Mixer 2", "", "Comp. Area", "Saponification", "GCA 45T", "S500-WLH-2", "S500-WLH High Temp Water Chiller GCA 45T Plodder Mixer"],
            [68, "Die Chiller unit GCA 11T Stur 3", "", "Comp. Area", "Saponification", "GCA 11T Stur", "S300-WL-3", "S300-WL Low Temp Die Chiller unit GCA 11T Stur"],
            [69, "Water Chiller GCA 45T Plodder Mixer 3", "", "Comp. Area", "Saponification", "GCA 45T", "S500-WLH-3", "S500-WLH High Temp Water Chiller GCA 45T Plodder Mixer"],
            [70, "Air Compressor & Air Dryer", "PALF-60-PD", "Comp. Area", "Saponification", "Screw Compressor", "PALF-60-PD", "PALF-60-PD Screw Air Compressor & Refrigerated Air Dryer"],

            [71, "Panel CAP-BANK", "", "Panel Power Area", "Saponification", "Custom Panel", "CP-01", "Capacitor Bank Panel Power Factor Correction"],
            [72, "Panel Dispensing", "", "Dispencing Area", "Saponification", "Custom Panel", "DSP-01", "Panel Listrik & Kontrol Area Dispensing"],
            [73, "Panel Lighting 02", "", "Area gudang WH", "Packing Line", "Custom Panel", "LGT-02", "Panel Distribusi Penerangan Gudang Warehouse"],
            [74, "Ruang Travo Induk", "", "Travo Area", "Saponification", "Schneider", "TRV-20KV", "Trafo Distribusi Utama Listrik Pabrik 20kV / 380V"],
            [75, "Panel Incoming", "", "Panel Power Area", "Saponification", "LVMDP", "INC-01", "Main Incoming Switchboard LVMDP Panel 380V"],
            [76, "Panel Lighting 01", "", "Area Produksi", "Packing Line", "Custom Panel", "LGT-01", "Panel Penerangan Utama Area Produksi"],
            [77, "Panel Outgoing Utility", "", "Panel Power Area", "Saponification", "Custom Panel", "UTL-01", "Panel Distribusi Listrik Unit Utility & Kompresor"],
            [78, "Panel Outgoing – line A", "", "Panel Power Area", "Saponification", "Custom Panel", "OUT-LA", "Panel Distribusi Tenaga Mesin Line Produksi A"],
            [79, "Panel Outgoing – Line B", "", "Panel Power Area", "Saponification", "Custom Panel", "OUT-LB", "Panel Distribusi Tenaga Mesin Line Produksi B"],
            [80, "Panel Outgoing – Line C", "", "Panel Power Area", "Saponification", "Custom Panel", "OUT-LC", "Panel Distribusi Tenaga Mesin Line Produksi C"],

            [81, "Carton Sealer 1", "V063B", "Area Produksi", "Packing Line", "Model V063B", "V063B-01", "Carton Sealer MODEL V063B"],
            [82, "Carton Sealer 2", "2RB 710 H37", "Area Produksi", "Packing Line", "2RB 710 H37", "A3515716", "2RB 710 H37 A3515716 Carton Sealer Pneumatic"],
            [83, "Carton Sealer 3", "V063B", "Area Produksi", "Packing Line", "Model V063B", "V063B-03", "Carton Sealer MODEL V063B"],
            [84, "Carton Sealer 4", "2RB 710 H37", "Area Produksi", "Packing Line", "2RB 710 H37", "A3515717", "2RB 710 H37 Carton Sealer Pneumatic"],
            [85, "Carton Sealer 5", "V063B", "Area Produksi", "Packing Line", "Model V063B", "V063B-05", "Carton Sealer MODEL V063B"],
            [86, "Carton Sealer 6", "2RB 710 H37", "Area Produksi", "Packing Line", "2RB 710 H37", "A3515718", "2RB 710 H37 Carton Sealer Pneumatic"],
        ];

        $createdMachines = [];
        foreach ($machineRows as $row) {
            $num = $row[0];
            $code = sprintf('MC-%03d', $num);
            $token = 'QR-' . $code . '-' . strtoupper(substr(md5($code . 'pabrik2026'), 0, 6));

            $status = 'running';

            $machine = Machine::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $row[1],
                    'machine_number' => !empty($row[2]) ? $row[2] : null,
                    'location' => $row[3],
                    'production_area' => $row[4],
                    'brand_type' => $row[5],
                    'serial_number' => $row[6],
                    'identity_specs' => $row[7],
                    'status' => $status,
                    'operating_hours' => 720,
                    'qr_token' => $token,
                ]
            );
            $createdMachines[$num] = $machine;
        }

        // 3. Create Spare Part Catalogs (Inventory Management)
        $catalogParts = [
            ['BRG-6205', 'Bearing SKF 6205-2RS', 'Mekanik', 24, 'pcs', 75000, 5, 'Rak A-01'],
            ['BRG-6004', 'Bearing NTN 6004-ZZ', 'Mekanik', 18, 'pcs', 55000, 4, 'Rak A-02'],
            ['BLT-B52', 'V-Belt B-52 Optibelt', 'Transmisi', 12, 'set', 220000, 3, 'Rak B-01'],
            ['SL-487210', 'Oil Seal Viton 48x72x10', 'Mekanik', 8, 'pcs', 60000, 2, 'Rak B-03'],
            ['PCK-PTFE-12', 'Pure PTFE Gland Packing 12mm', 'Mekanik', 15, 'meter', 175000, 3, 'Rak B-04'],
            ['OIL-OMALA-220', 'Gearbox Oil Shell Omala S2 G 220', 'Pelumas', 80, 'liter', 75000, 20, 'Drum Bay 1'],
            ['OIL-VG46', 'Compressor Synthetic Oil ISO VG 46', 'Pelumas', 40, 'liter', 90000, 10, 'Drum Bay 2'],
            ['FLT-SEP-60', 'Air-Oil Separator Filter PALF-60', 'Pneumatik', 4, 'pcs', 1250000, 2, 'Rak C-01'],
            ['FLT-OIL-01', 'Oil Filter Cartridge Screw Compressor', 'Pneumatik', 6, 'pcs', 350000, 2, 'Rak C-02'],
            ['CYL-FESTO-40', 'Pneumatic Cylinder Festo DNC-40-100', 'Pneumatik', 3, 'pcs', 850000, 1, 'Rak C-05'],
            ['SNS-PR12', 'Proximity Sensor Autonics PR12-4DN', 'Sensor & Instrumen', 10, 'pcs', 175000, 3, 'Rak D-01'],
            ['ELC-SSR-40A', 'Solid State Relay (SSR) 40A 24VDC', 'Elektrik', 6, 'pcs', 280000, 2, 'Rak D-03'],
            ['ELC-CNT-25', 'Magnetic Contactor Schneider LC1D25', 'Elektrik', 8, 'pcs', 320000, 2, 'Rak D-04'],
            ['ELC-TOR-14', 'Thermal Overload Relay Schneider LRD14', 'Elektrik', 5, 'pcs', 210000, 2, 'Rak D-05'],
            ['SNS-TC-K', 'Thermocouple Type K M6 Sensor', 'Sensor & Instrumen', 12, 'pcs', 95000, 3, 'Rak D-02'],
            ['TFL-013', 'Teflon Sealing Tape High-Temp 0.13mm', 'Transmisi', 14, 'roll', 140000, 4, 'Rak E-01'],
            ['BLT-HTD-8M', 'Timing Belt HTD 8M-560', 'Transmisi', 6, 'pcs', 230000, 2, 'Rak E-02'],
        ];

        foreach ($catalogParts as $cp) {
            SparePartCatalog::updateOrCreate(
                ['code' => $cp[0]],
                [
                    'name' => $cp[1],
                    'category' => $cp[2],
                    'stock' => $cp[3],
                    'unit' => $cp[4],
                    'price' => $cp[5],
                    'minimum_stock' => $cp[6],
                    'location_bin' => $cp[7],
                ]
            );
        }
    }
}
