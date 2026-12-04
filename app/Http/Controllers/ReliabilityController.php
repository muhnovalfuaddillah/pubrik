<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Repair;
use App\Services\ReliabilityCalculator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReliabilityController extends Controller
{
    public function index(Request $request)
    {
        $machineId = $request->get('machine_id');
        $area = $request->get('area', 'all');
        $year = $request->get('year', Carbon::now()->year);
        $month = $request->get('month');

        // Otomatis Hitung MTBF, MTTR & Downtime
        $metrics = ReliabilityCalculator::calculateMetrics($machineId, $area, $year, $month);
        $trends = ReliabilityCalculator::getMonthlyTrends($year);

        // Mesin dengan downtime dan kerusakan tertinggi (Top Bad Actors)
        $machines = Machine::with('repairs')
            ->when($area && $area !== 'all', fn($q) => $q->where('production_area', $area))
            ->get()
            ->map(function ($m) use ($year, $month) {
                $repQuery = $m->repairs();
                if ($year) $repQuery->whereYear('reported_at', $year);
                if ($month) $repQuery->whereMonth('reported_at', $month);
                
                $reps = $repQuery->get();
                $count = $reps->count();
                $dtMinutes = $reps->sum('duration_minutes');
                $dtHours = round($dtMinutes / 60, 2);
                $mttr = $count > 0 ? round($dtHours / $count, 2) : 0;
                $mtbf = $count > 0 ? round(max(0, 720 - $dtHours) / $count, 1) : 720;

                return [
                    'id' => $m->id,
                    'code' => $m->code,
                    'name' => $m->name,
                    'area' => $m->production_area,
                    'location' => $m->location,
                    'breakdown_count' => $count,
                    'downtime_hours' => $dtHours,
                    'mttr_hours' => $mttr,
                    'mtbf_hours' => $mtbf,
                ];
            })->sortByDesc('downtime_hours')->values();

        $allMachines = Machine::orderBy('code', 'asc')->get();

        return view('reliability.index', compact('metrics', 'trends', 'machines', 'allMachines', 'machineId', 'area', 'year', 'month'));
    }
}
