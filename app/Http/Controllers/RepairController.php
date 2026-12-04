<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Machine;
use App\Models\User;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RepairController extends Controller
{
    public function index(Request $request)
    {
        $query = Repair::with(['machine', 'engineer', 'reportedBy', 'spareParts'])->latest('reported_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('engineer_id')) {
            $query->where('engineer_id', $request->engineer_id);
        }

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $repairs = $query->paginate(25)->withQueryString();
        $machines = Machine::orderBy('id', 'asc')->get();
        $engineers = User::engineeringPersonnel();

        $stats = [
            'total' => Repair::count(),
            'open' => Repair::whereIn('status', ['reported', 'in_progress', 'pending_parts'])->count(),
            'completed' => Repair::where('status', 'completed')->count(),
            'urgent' => Repair::where('priority', 'urgent')->where('status', '!=', 'completed')->count(),
        ];

        return view('repairs.index', compact('repairs', 'machines', 'engineers', 'stats'));
    }

    public function create(Request $request)
    {
        $machineId = $request->get('machine_id');
        $selectedMachine = $machineId ? Machine::find($machineId) : null;
        $machines = Machine::orderBy('id', 'asc')->get();
        $users = User::all();
        $engineers = User::engineeringPersonnel();

        $suggestedTicket = Repair::generateTicketNumber('CR');

        return view('repairs.create', compact('machines', 'selectedMachine', 'users', 'engineers', 'suggestedTicket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_number' => 'required|string|unique:repairs,ticket_number',
            'machine_id' => 'required|exists:machines,id',
            'reported_by_id' => 'nullable|exists:users,id',
            'engineer_id' => 'nullable|exists:users,id',
            'type' => 'required|in:breakdown,corrective,preventive_issue,improvement',
            'title' => 'required|string|max:255',
            'problem_description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:reported,in_progress,completed,pending_parts',
            'reported_at' => 'required|date',
            'photo_before' => 'nullable|image|max:8192',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('photo_before')) {
            $validated['photo_before'] = $request->file('photo_before')->store('repairs', 'public');
        }

        if ($validated['status'] === 'in_progress') {
            $validated['started_at'] = Carbon::now();
        }

        $repair = Repair::create($validated);

        // Update machine status to breakdown or maintenance if needed
        $machine = Machine::find($validated['machine_id']);
        if ($validated['type'] === 'breakdown') {
            $machine->update(['status' => 'breakdown']);
        } elseif ($machine->status === 'running') {
            $machine->update(['status' => 'maintenance']);
        }

        return redirect()->route('repairs.show', $repair->id)
            ->with('success', "Tiket perbaikan {$repair->ticket_number} berhasil dibuat!");
    }

    public function show($id)
    {
        $repair = Repair::with(['machine', 'engineer', 'reportedBy', 'spareParts.user'])->findOrFail($id);
        $engineers = User::engineeringPersonnel();

        return view('repairs.show', compact('repair', 'engineers'));
    }

    public function updateProgress(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:reported,in_progress,pending_parts,completed',
            'engineer_id' => 'nullable|exists:users,id',
            'root_cause' => 'nullable|string',
            'action_taken' => 'nullable|string',
            'photo_after' => 'nullable|image|max:8192',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('photo_after')) {
            $validated['photo_after'] = $request->file('photo_after')->store('repairs', 'public');
        }

        if (in_array($validated['status'], ['in_progress', 'completed']) && empty($validated['engineer_id']) && empty($repair->engineer_id)) {
            $validated['engineer_id'] = auth()->id();
        }

        if ($validated['status'] === 'in_progress' && !$repair->started_at) {
            $validated['started_at'] = Carbon::now();
        }

        if ($validated['status'] === 'completed') {
            $start = $repair->started_at ?: ($repair->reported_at ?: Carbon::now());
            $completedAt = Carbon::now();
            if ($completedAt->lt($start)) {
                $completedAt = (clone $start)->addMinute();
            }
            $durationMinutes = max(1, (int) round($start->diffInMinutes($completedAt, true)));
            $validated['started_at'] = $start;
            $validated['completed_at'] = $completedAt;
            $validated['duration_minutes'] = $durationMinutes;
            $validated['downtime_hours'] = round($durationMinutes / 60, 2);

            // Restore machine status to running
            if ($repair->machine) {
                $repair->machine->update(['status' => 'running']);
            }
        }

        // Process spare parts if submitted inline
        if ($request->filled('part_name')) {
            SparePart::create([
                'repair_id' => $repair->id,
                'machine_id' => $repair->machine_id,
                'user_id' => $validated['engineer_id'] ?? $repair->engineer_id,
                'part_name' => $request->part_name,
                'part_code' => $request->part_code,
                'quantity' => $request->part_qty ?? 1,
                'unit' => $request->part_unit ?? 'pcs',
                'cost' => $request->part_cost ? str_replace(['.', ','], '', $request->part_cost) : null,
                'replaced_date' => Carbon::today(),
                'notes' => 'Dipasang pada pengerjaan tiket ' . $repair->ticket_number,
            ]);
        }

        $repair->update($validated);

        return redirect()->route('repairs.show', $repair->id)
            ->with('success', "Status tiket {$repair->ticket_number} berhasil diperbarui!");
    }
}
