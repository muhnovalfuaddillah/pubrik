<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Repair;
use App\Models\Checklist;
use App\Models\WorkOrder;
use App\Models\PreventiveSchedule;
use Illuminate\Http\Request;

class ProductionAreaController extends Controller
{
    public function index()
    {
        $areas = [
            'Saponification' => [
                'name' => 'Area Saponification',
                'full_name' => 'Area Saponification (Pengolahan Sabun)',
                'slug' => 'Saponification',
                'category' => 'Mesin Produksi Pengolahan',
                'description' => 'Silo bahan baku, double-sigma mixer, elevator, plodder, soap cutter, compressor, dan water chiller pengolahan sabun.',
                'icon' => 'fa-soap',
                'color' => 'cyan',
                'theme' => [
                    'card_border' => 'border-cyan-200 hover:border-cyan-400',
                    'icon_bg' => 'bg-cyan-600',
                    'badge' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                    'category_color' => 'text-cyan-600',
                    'btn' => 'bg-cyan-600 hover:bg-cyan-700',
                ],
                'total_machines' => Machine::where('production_area', 'Saponification')->count(),
                'running_machines' => Machine::where('production_area', 'Saponification')->where('status', 'running')->count(),
                'breakdown_machines' => Machine::where('production_area', 'Saponification')->where('status', 'breakdown')->count(),
                'maintenance_machines' => Machine::where('production_area', 'Saponification')->where('status', 'maintenance')->count(),
                'active_repairs' => Repair::whereHas('machine', fn($q) => $q->where('production_area', 'Saponification'))->where('status', '!=', 'completed')->count(),
                'active_wo' => WorkOrder::where('production_area', 'Saponification')->where('status', '!=', 'closed')->count(),
            ],
            'Packing Line' => [
                'name' => 'Area Packing Line',
                'full_name' => 'Area Packing Line (Pengemasan & Karton)',
                'slug' => 'Packing Line',
                'category' => 'Mesin Pengemasan & Finished Good',
                'description' => 'Mesin wrapping ACMA, automatic sticker labelling, bundler Resit/Unlu, cartoning KOSKY, carton sealer, dan metal detector.',
                'icon' => 'fa-boxes-packing',
                'color' => 'indigo',
                'theme' => [
                    'card_border' => 'border-indigo-200 hover:border-indigo-400',
                    'icon_bg' => 'bg-indigo-600',
                    'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    'category_color' => 'text-indigo-600',
                    'btn' => 'bg-indigo-600 hover:bg-indigo-700',
                ],
                'total_machines' => Machine::where('production_area', 'Packing Line')->count(),
                'running_machines' => Machine::where('production_area', 'Packing Line')->where('status', 'running')->count(),
                'breakdown_machines' => Machine::where('production_area', 'Packing Line')->where('status', 'breakdown')->count(),
                'maintenance_machines' => Machine::where('production_area', 'Packing Line')->where('status', 'maintenance')->count(),
                'active_repairs' => Repair::whereHas('machine', fn($q) => $q->where('production_area', 'Packing Line'))->where('status', '!=', 'completed')->count(),
                'active_wo' => WorkOrder::where('production_area', 'Packing Line')->where('status', '!=', 'closed')->count(),
            ],
            'Kalibrasi' => [
                'name' => 'Divisi Kalibrasi',
                'full_name' => 'Divisi Kalibrasi & Instrumentasi',
                'slug' => 'Kalibrasi',
                'category' => 'Alat Ukur, Sensor & Timbangan',
                'description' => 'Pemeriksaan berkala akurasi alat ukur, timbangan lab & bulk sabun, temperature controller plodder, steam boiler pressure, dan sertifikasi.',
                'icon' => 'fa-scale-balanced',
                'color' => 'amber',
                'theme' => [
                    'card_border' => 'border-amber-200 hover:border-amber-400',
                    'icon_bg' => 'bg-amber-600',
                    'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'category_color' => 'text-amber-600',
                    'btn' => 'bg-amber-600 hover:bg-amber-700',
                ],
                'total_machines' => Machine::where('production_area', 'Kalibrasi')->count(),
                'running_machines' => Machine::where('production_area', 'Kalibrasi')->where('status', 'running')->count(),
                'breakdown_machines' => Machine::where('production_area', 'Kalibrasi')->where('status', 'breakdown')->count(),
                'maintenance_machines' => Machine::where('production_area', 'Kalibrasi')->where('status', 'maintenance')->count(),
                'active_repairs' => Repair::whereHas('machine', fn($q) => $q->where('production_area', 'Kalibrasi'))->where('status', '!=', 'completed')->count(),
                'active_wo' => WorkOrder::where('production_area', 'Kalibrasi')->where('status', '!=', 'closed')->count(),
            ],
            'Tim Project' => [
                'name' => 'Tim Project',
                'full_name' => 'Engineering Tim Project',
                'slug' => 'Tim Project',
                'category' => 'Khusus Laporan Proyek & Fasilitas',
                'description' => 'Khusus input & pantau laporan pekerjaan: perbaikan bangunan pabrik, pengelasan konstruksi, pembuatan pintu, dan renovasi fasilitas.',
                'icon' => 'fa-file-lines',
                'color' => 'emerald',
                'theme' => [
                    'card_border' => 'border-emerald-200 hover:border-emerald-400',
                    'icon_bg' => 'bg-emerald-600',
                    'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'category_color' => 'text-emerald-600',
                    'btn' => 'bg-emerald-600 hover:bg-emerald-700',
                ],
                'is_project' => true,
                'total_reports' => WorkOrder::where('production_area', 'Tim Project')->count(),
                'in_progress_reports' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'in_progress')->count(),
                'closed_reports' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'closed')->count(),
                'open_reports' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'open')->count(),
                'total_machines' => WorkOrder::where('production_area', 'Tim Project')->count(),
                'running_machines' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'closed')->count(),
                'breakdown_machines' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'open')->count(),
                'maintenance_machines' => WorkOrder::where('production_area', 'Tim Project')->where('status', 'in_progress')->count(),
                'active_repairs' => 0,
                'active_wo' => WorkOrder::where('production_area', 'Tim Project')->where('status', '!=', 'closed')->count(),
            ],
        ];

        return view('areas.index', compact('areas'));
    }

    public function show($areaSlug)
    {
        $decoded = urldecode($areaSlug);
        $clean = strtolower(str_replace(['-', '_'], ' ', $decoded));

        $areaName = match($clean) {
            'saponification' => 'Saponification',
            'packing', 'packing line' => 'Packing Line',
            'kalibrasi' => 'Kalibrasi',
            'project', 'tim project', 'engineering tim project' => 'Tim Project',
            default => 'Saponification',
        };

        $machines = Machine::where('production_area', $areaName)->orderBy('code', 'asc')->get();
        $repairs = Repair::whereHas('machine', fn($q) => $q->where('production_area', $areaName))
            ->with(['machine', 'engineer'])
            ->latest('reported_at')
            ->take(15)
            ->get();
        $checklists = Checklist::whereHas('machine', fn($q) => $q->where('production_area', $areaName))
            ->with(['machine', 'user'])
            ->latest('check_date')
            ->take(15)
            ->get();
        $workOrders = WorkOrder::where('production_area', $areaName)
            ->with(['machine', 'engineer'])
            ->latest('created_at')
            ->get();

        $stats = [
            'total' => $machines->count(),
            'running' => $machines->where('status', 'running')->count(),
            'breakdown' => $machines->where('status', 'breakdown')->count(),
            'maintenance' => $machines->where('status', 'maintenance')->count(),
            'active_wo' => $workOrders->where('status', '!=', 'closed')->count(),
        ];

        return view('areas.show', compact('areaName', 'machines', 'repairs', 'checklists', 'workOrders', 'stats'));
    }
}
