<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Repair;
use App\Models\Checklist;
use App\Models\WorkOrder;
use App\Models\SparePart;
use App\Models\PreventiveSchedule;
use App\Services\ReliabilityCalculator;
use Illuminate\Http\Request;

class MachineHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Machine::query();

        if ($request->filled('area') && $request->area !== 'all') {
            $query->where('production_area', $request->area);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%");
            });
        }

        $machines = $query->withCount(['repairs', 'checklists', 'spareParts', 'preventiveSchedules'])
            ->orderBy('code', 'asc')
            ->paginate(18)
            ->withQueryString();

        return view('history.index', compact('machines'));
    }

    public function show($id)
    {
        $machine = Machine::with([
            'checklists.user',
            'repairs.engineer',
            'repairs.reportedBy',
            'repairs.verifiedBy',
            'repairs.spareParts',
            'spareParts.user',
            'preventiveSchedules.engineer',
            'workOrders.engineer',
        ])->findOrFail($id);

        // Perhitungan otomatis Keandalan Mesin Ini
        $metrics = ReliabilityCalculator::calculateMetrics($machine->id);

        return view('history.show', compact('machine', 'metrics'));
    }
}
