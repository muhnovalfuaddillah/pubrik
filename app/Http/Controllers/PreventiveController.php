<?php

namespace App\Http\Controllers;

use App\Models\PreventiveSchedule;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PreventiveController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $query = PreventiveSchedule::with(['machine', 'engineer'])->orderBy('scheduled_date', 'asc');

        // Teknisi hanya melihat jadwal perawatan preventif yang ditugaskan kepadanya
        if (!$currentUser->canViewAllData()) {
            $query->where('engineer_id', $currentUser->id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'overdue')
                      ->orWhere(function ($q) {
                          $q->where('status', 'scheduled')->whereDate('scheduled_date', '<', Carbon::today());
                      });
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('frequency')) {
            $query->where('frequency', $request->frequency);
        }

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }

        $schedules = $query->paginate(15)->withQueryString();
        $machines = Machine::orderBy('id', 'asc')->get();
        $engineers = User::engineeringPersonnel();

        $statsQuery = PreventiveSchedule::query();
        if (!$currentUser->canViewAllData()) {
            $statsQuery->where('engineer_id', $currentUser->id);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'scheduled' => (clone $statsQuery)->where('status', 'scheduled')->whereDate('scheduled_date', '>=', Carbon::today())->count(),
            'overdue' => (clone $statsQuery)->where(function ($q) {
                $q->where('status', 'overdue')
                  ->orWhere(function ($sub) {
                      $sub->where('status', 'scheduled')->whereDate('scheduled_date', '<', Carbon::today());
                  });
            })->count(),
            'completed' => (clone $statsQuery)->where('status', 'completed')->count(),
        ];

        return view('preventive.index', compact('schedules', 'machines', 'engineers', 'stats', 'currentUser'));
    }

    public function create(Request $request)
    {
        $currentUser = auth()->user();
        $machineId = $request->get('machine_id');
        $selectedMachine = $machineId ? Machine::find($machineId) : null;
        $machines = Machine::orderBy('id', 'asc')->get();
        $engineers = User::engineeringPersonnel();

        return view('preventive.create', compact('machines', 'selectedMachine', 'engineers', 'currentUser'));
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();

        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'engineer_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'frequency' => 'required|in:daily,weekly,monthly,quarterly,semi_annual,yearly',
            'scheduled_date' => 'required|date',
            'status' => 'required|in:scheduled,in_progress,completed',
            'completion_notes' => 'nullable|string',
            'photo_evidence' => 'nullable|image|max:8192',
        ]);

        if (!$currentUser->canViewAllData() && empty($validated['engineer_id'])) {
            $validated['engineer_id'] = $currentUser->id;
        }

        if ($request->hasFile('photo_evidence')) {
            $validated['photo_evidence'] = $request->file('photo_evidence')->store('preventive', 'public');
        }

        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = Carbon::now();
        }

        $schedule = PreventiveSchedule::create($validated);

        return redirect()->route('preventive.index')
            ->with('success', "Jadwal preventif '{$schedule->title}' berhasil ditambahkan!");
    }

    public function complete(Request $request, $id)
    {
        $schedule = PreventiveSchedule::findOrFail($id);

        $validated = $request->validate([
            'completion_notes' => 'required|string',
            'photo_evidence' => 'nullable|image|max:8192',
            'engineer_id' => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('photo_evidence')) {
            $validated['photo_evidence'] = $request->file('photo_evidence')->store('preventive', 'public');
        }

        if (empty($validated['engineer_id']) && empty($schedule->engineer_id)) {
            $validated['engineer_id'] = auth()->id();
        }

        $validated['status'] = 'completed';
        $validated['completed_at'] = Carbon::now();

        $schedule->update($validated);

        return redirect()->route('preventive.index')
            ->with('success', "Preventive maintenance '{$schedule->title}' berhasil diselesaikan!");
    }
}
