<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Machine;
use App\Models\User;
use App\Models\SparePart;
use App\Models\SparePartCatalog;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CorrectiveController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $query = Repair::with(['machine', 'engineer', 'reportedBy', 'verifiedBy', 'spareParts'])->latest('reported_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('damage_severity')) {
            $query->where('damage_severity', $request->damage_severity);
        }

        if ($request->filled('area')) {
            $query->whereHas('machine', fn($q) => $q->where('production_area', $request->area));
        }

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }

        if ($request->filled('engineer_id')) {
            $query->where('engineer_id', $request->engineer_id);
        }

        $repairs = $query->paginate(25)->withQueryString();
        $machines = Machine::orderBy('code', 'asc')->get();
        $engineers = User::engineeringPersonnel();

        $statsQuery = Repair::query();

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'open' => (clone $statsQuery)->whereIn('status', ['reported', 'in_progress', 'pending_parts'])->count(),
            'completed' => (clone $statsQuery)->where('status', 'completed')->count(),
            'total_downtime_hours' => round((clone $statsQuery)->sum('duration_minutes') / 60, 2),
            'avg_repair_hours' => (clone $statsQuery)->count() > 0 ? round(((clone $statsQuery)->sum('duration_minutes') / 60) / (clone $statsQuery)->count(), 2) : 0,
        ];

        return view('corrective.index', compact('repairs', 'machines', 'engineers', 'stats', 'currentUser'));
    }

    public function create(Request $request)
    {
        $currentUser = auth()->user();
        $machineId = $request->get('machine_id');
        $selectedMachine = $machineId ? Machine::find($machineId) : null;
        $machines = Machine::orderBy('code', 'asc')->get();
        $engineers = User::engineeringPersonnel();
        $suggestedTicket = Repair::generateTicketNumber('CR');

        return view('corrective.create', compact('machines', 'selectedMachine', 'engineers', 'suggestedTicket', 'currentUser'));
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();

        $validated = $request->validate([
            'ticket_number' => 'required|string|max:100|unique:repairs,ticket_number',
            'machine_id' => 'required|exists:machines,id',
            'damage_type' => 'required|string',
            'damage_severity' => 'required|in:Ringan,Sedang,Berat',
            'title' => 'required|string|max:255',
            'problem_description' => 'required|string',
            'root_cause' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'engineer_id' => 'nullable|exists:users,id',
            'reported_at' => 'required|date',
            'photo_before' => 'nullable|image|max:8192',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('photo_before')) {
            $validated['photo_before'] = $request->file('photo_before')->store('repairs', 'public');
        }

        $validated['status'] = 'reported';
        $validated['type'] = 'breakdown';
        $validated['reported_by_id'] = $currentUser->id;

        $repair = Repair::create($validated);

        // Update machine status to breakdown
        $machine = Machine::find($validated['machine_id']);
        if ($machine) {
            $machine->update(['status' => 'breakdown']);
        }

        ActivityLog::create([
            'user_id' => $validated['engineer_id'] ?? $currentUser->id,
            'machine_id' => $validated['machine_id'],
            'action_type' => 'breakdown_reported',
            'description' => "Laporan Kerusakan {$repair->ticket_number}: {$repair->title} ({$machine?->name})",
        ]);

        return redirect()->route('corrective.show', $repair->id)
            ->with('success', "Laporan kerusakan {$repair->ticket_number} berhasil dicatat!");
    }

    public function show($id)
    {
        $repair = Repair::with(['machine', 'engineer', 'reportedBy', 'verifiedBy', 'spareParts'])->findOrFail($id);
        $engineers = User::engineeringPersonnel();
        $catalogs = SparePartCatalog::where('stock', '>', 0)->orderBy('name')->get();

        return view('corrective.show', compact('repair', 'engineers', 'catalogs'));
    }

    public function updateProgress(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:reported,in_progress,pending_parts,completed',
            'engineer_id' => 'nullable|exists:users,id',
            'root_cause' => 'nullable|string',
            'action_taken' => 'nullable|string',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'photo_after' => 'nullable|image|max:8192',
            'verified_by_id' => 'nullable|exists:users,id',
            'verification_notes' => 'nullable|string',
            'rating_score' => 'nullable|integer|min:1|max:5',
            'notes' => 'nullable|string',
            'catalog_part_id' => 'nullable|exists:spare_part_catalogs,id',
            'part_name' => 'nullable|string|max:255',
            'part_code' => 'nullable|string|max:100',
            'part_qty' => 'nullable|numeric|min:0.1',
            'part_unit' => 'nullable|string|max:50',
            'part_cost' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('photo_after')) {
            $validated['photo_after'] = $request->file('photo_after')->store('repairs', 'public');
        }

        // Auto-assign teknisi yang mengerjakan jika PIC belum dipilih saat dikerjakan/diselesaikan
        if (in_array($validated['status'], ['in_progress', 'completed']) && empty($validated['engineer_id']) && empty($repair->engineer_id)) {
            $validated['engineer_id'] = auth()->id();
        }

        // Automatic Duration & Downtime Calculation
        if ($validated['status'] === 'in_progress' && !$repair->started_at && empty($validated['started_at'])) {
            $validated['started_at'] = Carbon::now();
        }

        if ($validated['status'] === 'completed') {
            $start = !empty($validated['started_at'])
                ? Carbon::parse($validated['started_at'])
                : ($repair->started_at ?: ($repair->reported_at ?: Carbon::now()));
            $end = !empty($validated['completed_at'])
                ? Carbon::parse($validated['completed_at'])
                : Carbon::now();

            if ($end->lt($start)) {
                if ($repair->reported_at && $end->gte($repair->reported_at)) {
                    $start = $repair->reported_at;
                } else {
                    $end = (clone $start)->addMinute();
                }
            }

            $validated['started_at'] = $start;
            $validated['completed_at'] = $end;

            // Carbon 3 diffInMinutes() signed by default; gunakan absolute (true) & urutan start->end
            $durationMinutes = max(1, (int) round($start->diffInMinutes($end, true)));
            $validated['duration_minutes'] = $durationMinutes;
            $validated['downtime_hours'] = round($durationMinutes / 60, 2);

            if (!empty($validated['verified_by_id'])) {
                $validated['verified_at'] = Carbon::now();
            }

            // Restore machine to running status
            if ($repair->machine) {
                $repair->machine->update(['status' => 'running']);
            }
        }

        // Handle inline spare part replacement (manual or catalog with auto stock deduction)
        if ($request->filled('catalog_part_id') || $request->filled('part_name')) {
            $qty = $request->filled('part_qty') ? (float) $request->part_qty : 1;
            $partName = $request->part_name;
            $partCode = $request->part_code;
            $partUnit = $request->part_unit ?: 'pcs';
            $cost = $request->filled('part_cost') ? (float) $request->part_cost : null;

            if ($request->filled('catalog_part_id')) {
                $cat = SparePartCatalog::find($request->catalog_part_id);
                if ($cat) {
                    $partName = $partName ?: $cat->name;
                    $partCode = $partCode ?: $cat->code;
                    $partUnit = $request->filled('part_unit') ? $request->part_unit : ($cat->unit ?: 'pcs');
                    $cost = $request->filled('part_cost') ? (float) $request->part_cost : ($cat->price * $qty);

                    // Auto deduct stock
                    $cat->decrement('stock', $qty);
                }
            }

            if (!empty($partName)) {
                SparePart::create([
                    'repair_id' => $repair->id,
                    'machine_id' => $repair->machine_id,
                    'user_id' => $validated['engineer_id'] ?? $repair->engineer_id ?? auth()->id(),
                    'part_name' => $partName,
                    'part_code' => $partCode,
                    'quantity' => $qty,
                    'unit' => $partUnit,
                    'cost' => $cost,
                    'replaced_date' => Carbon::today(),
                    'notes' => 'Dipasang saat perbaikan ' . $repair->ticket_number,
                ]);
            }
        }

        // Hapus field non-kolom repairs sebelum $repair->update()
        unset(
            $validated['catalog_part_id'],
            $validated['part_name'],
            $validated['part_code'],
            $validated['part_qty'],
            $validated['part_unit'],
            $validated['part_cost']
        );

        $repair->update($validated);

        ActivityLog::create([
            'user_id' => $validated['engineer_id'] ?? $repair->engineer_id,
            'machine_id' => $repair->machine_id,
            'action_type' => 'repair_updated',
            'description' => "Tiket {$repair->ticket_number} diperbarui: Status {$repair->status}" . ($repair->status === 'completed' ? " (Downtime: {$repair->downtime_hours} Jam)" : ''),
        ]);

        return redirect()->route('corrective.show', $repair->id)
            ->with('success', "Status perbaikan {$repair->ticket_number} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        $currentUser = auth()->user();

        if (!$currentUser->isAdmin()) {
            return redirect()->route('corrective.index')
                ->with('error', 'Hanya Owner, GM, atau Administrator yang memiliki wewenang menghapus tiket perbaikan.');
        }

        $ticket = $repair->ticket_number;

        ActivityLog::create([
            'user_id' => $currentUser->id,
            'machine_id' => $repair->machine_id,
            'action_type' => 'repair_deleted',
            'description' => "Tiket perbaikan {$ticket} dihapus oleh {$currentUser->name}.",
        ]);

        $repair->delete();

        return redirect()->route('corrective.index')
            ->with('success', "Tiket perbaikan {$ticket} berhasil dihapus dari sistem!");
    }
}
