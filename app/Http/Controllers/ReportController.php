<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\PreventiveSchedule;
use App\Models\Repair;
use App\Models\WorkOrder;
use App\Models\SparePart;
use App\Models\User;
use App\Models\Machine;
use App\Services\ReliabilityCalculator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'reliability'); // reliability, checklist, preventive, corrective, wo, spareparts
        $year = $request->get('year', Carbon::now()->year);
        $month = $request->get('month');
        $area = $request->get('area', 'all');
        $line = $request->get('line', 'all');

        // Daftar area
        $availableAreas = ['Saponification', 'Packing Line', 'Kalibrasi', 'Tim Project'];

        // Daftar line berdasarkan area yang dipilih
        $linesQuery = Machine::select('location')->whereNotNull('location')->where('location', '!=', '');
        if ($area !== 'all') {
            $linesQuery->where('production_area', $area);
        }
        $availableLines = $linesQuery->distinct()->orderBy('location')->pluck('location')->toArray();

        $data = [];
        $reliabilityMachines = collect();

        $currentUser = auth()->user();

        if ($reportType === 'reliability') {
            $data = ReliabilityCalculator::calculateMetrics(null, $area, $year, $month, $line);
            
            // Detail tabel keandalan per mesin
            $machinesQuery = Machine::when($area !== 'all', fn($q) => $q->where('production_area', $area))
                ->when($line !== 'all', fn($q) => $q->where('location', $line))
                ->with(['repairs' => function($q) use ($year, $month) {
                    if ($year) $q->whereYear('reported_at', $year);
                    if ($month) $q->whereMonth('reported_at', $month);
                }])
                ->orderBy('code', 'asc');
            $reliabilityMachines = $machinesQuery->get();
        } elseif ($reportType === 'checklist') {
            $data = Checklist::with(['machine', 'user'])
                ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('user_id', $currentUser->id))
                ->when($year, fn($q) => $q->whereYear('check_date', $year))
                ->when($month, fn($q) => $q->whereMonth('check_date', $month))
                ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                ->latest('check_date')
                ->get();
        } elseif ($reportType === 'preventive') {
            $data = PreventiveSchedule::with(['machine', 'engineer'])
                ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('engineer_id', $currentUser->id))
                ->when($year, fn($q) => $q->whereYear('scheduled_date', $year))
                ->when($month, fn($q) => $q->whereMonth('scheduled_date', $month))
                ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                ->orderBy('scheduled_date', 'desc')
                ->get();
        } elseif ($reportType === 'corrective') {
            $data = Repair::with(['machine', 'engineer', 'reportedBy', 'verifiedBy'])
                ->when($year, fn($q) => $q->whereYear('reported_at', $year))
                ->when($month, fn($q) => $q->whereMonth('reported_at', $month))
                ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                ->latest('reported_at')
                ->get();
        } elseif ($reportType === 'wo') {
            $data = WorkOrder::with(['machine', 'engineer'])
                ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('engineer_id', $currentUser->id))
                ->when($year, fn($q) => $q->whereYear('created_at', $year))
                ->when($month, fn($q) => $q->whereMonth('created_at', $month))
                ->when($area !== 'all', fn($q) => $q->where('production_area', $area))
                ->when($line !== 'all', fn($q) => $q->where(function($sub) use ($line) {
                    $sub->whereHas('machine', fn($m) => $m->where('location', $line))
                        ->orWhere('description', 'LIKE', "%{$line}%");
                }))
                ->latest('created_at')
                ->get();
        } elseif ($reportType === 'spareparts') {
            $data = SparePart::with(['machine', 'user', 'repair'])
                ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('user_id', $currentUser->id))
                ->when($year, fn($q) => $q->whereYear('replaced_date', $year))
                ->when($month, fn($q) => $q->whereMonth('replaced_date', $month))
                ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                ->latest('replaced_date')
                ->get();
        }

        return view('reports.index', compact('reportType', 'year', 'month', 'area', 'line', 'availableAreas', 'availableLines', 'data', 'reliabilityMachines'));
    }

    public function export(Request $request)
    {
        $reportType = $request->get('type', 'corrective');
        $year = $request->get('year');
        $month = $request->get('month');
        $area = $request->get('area', 'all');
        $line = $request->get('line', 'all');

        $fileName = "laporan_{$reportType}_" . ($area !== 'all' ? str_replace(' ', '_', $area) . '_' : '') . ($line !== 'all' ? str_replace(' ', '_', $line) . '_' : '') . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $currentUser = auth()->user();

        $callback = function() use ($reportType, $year, $month, $area, $line, $currentUser) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            if ($reportType === 'corrective') {
                fputcsv($file, ['No Tiket', 'Kode Mesin', 'Nama Mesin', 'Area', 'Line / Lokasi', 'Tipe Masalah', 'Tingkat Kerusakan', 'Masalah', 'Tindakan', 'Teknisi PIC', 'Durasi (Menit)', 'Downtime (Jam)', 'Status', 'Tanggal Lapor']);
                $repairs = Repair::with(['machine', 'engineer'])
                    ->when($year, fn($q) => $q->whereYear('reported_at', $year))
                    ->when($month, fn($q) => $q->whereMonth('reported_at', $month))
                    ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                    ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                    ->latest('reported_at')
                    ->get();

                foreach ($repairs as $r) {
                    fputcsv($file, [
                        $r->ticket_number,
                        $r->machine?->code,
                        $r->machine?->name,
                        $r->machine?->production_area,
                        $r->machine?->location,
                        $r->damage_type,
                        $r->damage_severity,
                        $r->title,
                        $r->action_taken,
                        $r->engineer?->name ?? 'Belum Ditugaskan',
                        $r->duration_minutes,
                        $r->downtime_hours,
                        $r->status_badge['label'],
                        $r->reported_at?->format('Y-m-d H:i'),
                    ]);
                }
            } elseif ($reportType === 'checklist') {
                fputcsv($file, ['Tanggal', 'Shift', 'Kode Mesin', 'Nama Mesin', 'Area', 'Line / Lokasi', 'Periode', 'Status Hasil', 'Kelengkapan %', 'Teknisi Pemeriksa']);
                $checklists = Checklist::with(['machine', 'user'])
                    ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('user_id', $currentUser->id))
                    ->when($year, fn($q) => $q->whereYear('check_date', $year))
                    ->when($month, fn($q) => $q->whereMonth('check_date', $month))
                    ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                    ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                    ->latest('check_date')
                    ->get();

                foreach ($checklists as $c) {
                    fputcsv($file, [
                        $c->check_date?->format('Y-m-d'),
                        $c->shift,
                        $c->machine?->code,
                        $c->machine?->name,
                        $c->machine?->production_area,
                        $c->machine?->location,
                        $c->period_label,
                        $c->report_status['label'],
                        $c->completion_percentage . '%',
                        $c->user?->name,
                    ]);
                }
            } elseif ($reportType === 'spareparts') {
                fputcsv($file, ['Tanggal Ganti', 'Kode Mesin', 'Nama Mesin', 'Area', 'Line / Lokasi', 'Nama Part', 'Kode Part', 'Jumlah', 'Satuan', 'Total Biaya (Rp)', 'Teknisi PIC']);
                $parts = SparePart::with(['machine', 'user'])
                    ->when($year, fn($q) => $q->whereYear('replaced_date', $year))
                    ->when($month, fn($q) => $q->whereMonth('replaced_date', $month))
                    ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                    ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                    ->latest('replaced_date')
                    ->get();

                foreach ($parts as $p) {
                    fputcsv($file, [
                        $p->replaced_date?->format('Y-m-d'),
                        $p->machine?->code,
                        $p->machine?->name,
                        $p->machine?->production_area,
                        $p->machine?->location,
                        $p->part_name,
                        $p->part_code,
                        $p->quantity,
                        $p->unit,
                        $p->cost,
                        $p->user?->name,
                    ]);
                }
            } elseif ($reportType === 'wo') {
                fputcsv($file, ['No. WO', 'Tipe WO', 'Judul Pekerjaan', 'Area', 'Line / Lokasi Mesin', 'Nama Mesin Terkait', 'PIC Teknisi', 'Target Deadline', 'Progress %', 'Status', 'Tanggal Dibuat']);
                $wos = WorkOrder::with(['machine', 'engineer'])
                    ->when($year, fn($q) => $q->whereYear('created_at', $year))
                    ->when($month, fn($q) => $q->whereMonth('created_at', $month))
                    ->when($area !== 'all', fn($q) => $q->where('production_area', $area))
                    ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                    ->latest('created_at')
                    ->get();

                foreach ($wos as $w) {
                    fputcsv($file, [
                        $w->wo_number,
                        $w->wo_type === 'project' ? 'WO Project' : 'WO PM',
                        $w->title,
                        $w->production_area,
                        $w->machine?->location ?? '-',
                        $w->machine ? $w->machine->code . ' - ' . $w->machine->name : 'Seluruh Area',
                        $w->engineer?->name ?? 'Belum Ditugaskan',
                        $w->target_date?->format('Y-m-d'),
                        $w->progress_percentage . '%',
                        $w->status_badge['label'],
                        $w->created_at->format('Y-m-d H:i'),
                    ]);
                }
            } elseif ($reportType === 'preventive') {
                fputcsv($file, ['Jadwal Tanggal', 'Judul PM', 'Kode Mesin', 'Nama Mesin', 'Area', 'Line / Lokasi', 'Periode', 'Teknisi PIC', 'Status']);
                $pms = PreventiveSchedule::with(['machine', 'engineer'])
                    ->when($year, fn($q) => $q->whereYear('scheduled_date', $year))
                    ->when($month, fn($q) => $q->whereMonth('scheduled_date', $month))
                    ->when($area !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('production_area', $area)))
                    ->when($line !== 'all', fn($q) => $q->whereHas('machine', fn($m) => $m->where('location', $line)))
                    ->orderBy('scheduled_date', 'desc')
                    ->get();

                foreach ($pms as $pm) {
                    fputcsv($file, [
                        $pm->scheduled_date?->format('Y-m-d'),
                        $pm->title,
                        $pm->machine?->code,
                        $pm->machine?->name,
                        $pm->machine?->production_area,
                        $pm->machine?->location,
                        $pm->frequency_label,
                        $pm->engineer?->name ?? 'Belum Ditugaskan',
                        $pm->status_badge['label'],
                    ]);
                }
            } elseif ($reportType === 'reliability') {
                fputcsv($file, ['Kode Mesin', 'Nama Mesin', 'Area', 'Line / Lokasi', 'Frekuensi Rusak (Kali)', 'Total Downtime (Jam)', 'MTTR (Jam)', 'MTBF (Jam)']);
                $machines = Machine::when($area !== 'all', fn($q) => $q->where('production_area', $area))
                    ->when($line !== 'all', fn($q) => $q->where('location', $line))
                    ->with(['repairs' => function($q) use ($year, $month) {
                        if ($year) $q->whereYear('reported_at', $year);
                        if ($month) $q->whereMonth('reported_at', $month);
                    }])
                    ->get();

                foreach ($machines as $m) {
                    $reps = $m->repairs;
                    $count = $reps->count();
                    $dtHours = round($reps->sum('duration_minutes') / 60, 2);
                    $mttr = $count > 0 ? round($dtHours / $count, 2) : 0;
                    $mtbf = $count > 0 ? round(max(0, 720 - $dtHours) / $count, 1) : 720;
                    fputcsv($file, [
                        $m->code,
                        $m->name,
                        $m->production_area,
                        $m->location,
                        $count,
                        $dtHours,
                        $mttr,
                        $mtbf,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
