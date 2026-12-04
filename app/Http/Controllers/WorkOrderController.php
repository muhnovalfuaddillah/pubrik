<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Machine;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $type = $request->get('type', 'all'); // all, pm, project
        $query = WorkOrder::with(['machine', 'engineer'])->latest('created_at');

        // Teknisi hanya melihat Work Order miliknya sendiri (Tim Project melihat WO Project-nya)
        if (!$currentUser->canViewAllData()) {
            $query->where(function ($q) use ($currentUser) {
                $q->where('engineer_id', $currentUser->id);
                if ($currentUser->isProjectTeam()) {
                    $q->orWhere('wo_type', 'project');
                }
            });
        }

        if ($type !== 'all') {
            $query->where('wo_type', $type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('area')) {
            $query->where('production_area', $request->area);
        }

        $workOrders = $query->paginate(15)->withQueryString();

        $statsQuery = WorkOrder::query();
        if (!$currentUser->canViewAllData()) {
            $statsQuery->where(function ($q) use ($currentUser) {
                $q->where('engineer_id', $currentUser->id);
                if ($currentUser->isProjectTeam()) {
                    $q->orWhere('wo_type', 'project');
                }
            });
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'pm' => (clone $statsQuery)->where('wo_type', 'pm')->count(),
            'project' => (clone $statsQuery)->where('wo_type', 'project')->count(),
            'open' => (clone $statsQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $statsQuery)->where('status', 'in_progress')->count(),
            'closed' => (clone $statsQuery)->where('status', 'closed')->count(),
        ];

        return view('work-orders.index', compact('workOrders', 'stats', 'type', 'currentUser'));
    }

    public function create()
    {
        $currentUser = auth()->user();
        $machines = Machine::orderBy('code', 'asc')->get();
        $engineers = User::engineeringPersonnel();
        $suggestedNumber = 'WO-' . (request('type') === 'project' ? 'PRJ' : 'PM') . '-' . date('Y') . '-' . sprintf('%04d', WorkOrder::count() + 1);

        return view('work-orders.create', compact('machines', 'engineers', 'suggestedNumber', 'currentUser'));
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();

        $validated = $request->validate([
            'wo_number' => 'required|string|unique:work_orders,wo_number',
            'wo_type' => 'required|in:pm,project',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'machine_id' => 'nullable|exists:machines,id',
            'production_area' => 'required|string',
            'engineer_id' => 'nullable|exists:users,id',
            'target_date' => 'nullable|date',
            'progress_percentage' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:open,in_progress,closed',
            'documentation_photo' => 'nullable|image|max:8192',
            'tasks' => 'nullable|array',
        ]);

        if (!$currentUser->canViewAllData() && empty($validated['engineer_id'])) {
            $validated['engineer_id'] = $currentUser->id;
        }

        if ($request->hasFile('documentation_photo')) {
            $validated['documentation_photo'] = $request->file('documentation_photo')->store('work_orders', 'public');
        }

        if ($validated['status'] === 'in_progress') {
            $validated['started_at'] = Carbon::now();
        } elseif ($validated['status'] === 'closed') {
            $validated['closed_at'] = Carbon::now();
            $validated['progress_percentage'] = 100;
        }

        // Checklist tasks structuring
        if ($request->filled('tasks')) {
            $taskList = [];
            foreach ($request->tasks as $t) {
                if (!empty($t['task'])) {
                    $taskList[] = [
                        'task' => $t['task'],
                        'done' => isset($t['done']) && $t['done'] == 1,
                    ];
                }
            }
            $validated['checklist_tasks'] = $taskList;
        }

        $wo = WorkOrder::create($validated);

        ActivityLog::create([
            'user_id' => $validated['engineer_id'] ?? null,
            'machine_id' => $validated['machine_id'] ?? null,
            'action_type' => 'wo_created',
            'description' => "Work Order {$wo->wo_number} ({$wo->type_badge['label']}) dibuat: {$wo->title}",
        ]);

        return redirect()->route('work-orders.show', $wo->id)
            ->with('success', "Work Order {$wo->wo_number} berhasil dibuat!");
    }

    public function show($id)
    {
        $currentUser = auth()->user();
        $workOrder = WorkOrder::with(['machine', 'engineer'])->findOrFail($id);

        if (!$currentUser->canViewAllData() && $workOrder->engineer_id !== $currentUser->id && !($currentUser->isProjectTeam() && $workOrder->wo_type === 'project')) {
            return redirect()->route('work-orders.index')
                ->with('error', 'Anda hanya memiliki hak akses untuk melihat surat perintah kerja (WO) Anda sendiri.');
        }

        $engineers = User::engineeringPersonnel();

        return view('work-orders.show', compact('workOrder', 'engineers', 'currentUser'));
    }

    public function updateProgress(Request $request, $id)
    {
        $wo = WorkOrder::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
            'progress_percentage' => 'required|integer|min:0|max:100',
            'engineer_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
            'documentation_photo' => 'nullable|image|max:8192',
        ]);

        if ($request->hasFile('documentation_photo')) {
            $validated['documentation_photo'] = $request->file('documentation_photo')->store('work_orders', 'public');
        }

        // Auto-assign teknisi yang mengerjakan jika PIC belum terisi saat progres/selesai
        if (in_array($validated['status'], ['in_progress', 'closed']) && empty($validated['engineer_id']) && empty($wo->engineer_id)) {
            $validated['engineer_id'] = auth()->id();
        }

        if ($validated['status'] === 'in_progress' && !$wo->started_at) {
            $validated['started_at'] = Carbon::now();
        }

        if ((int) $validated['progress_percentage'] === 100 && $validated['status'] !== 'closed') {
            $validated['status'] = 'closed';
        }

        if ($validated['status'] === 'closed') {
            $validated['started_at'] = $wo->started_at ?: Carbon::now();
            $validated['closed_at'] = $wo->closed_at ?: Carbon::now();
            $validated['progress_percentage'] = 100;
        }

        // Update task checkboxes if submitted
        if ($request->has('tasks')) {
            $updatedTasks = [];
            foreach ($request->tasks as $t) {
                $updatedTasks[] = [
                    'task' => $t['task'],
                    'done' => isset($t['done']) && $t['done'] == 1,
                ];
            }
            $validated['checklist_tasks'] = $updatedTasks;
        }

        $wo->update($validated);

        ActivityLog::create([
            'user_id' => $wo->engineer_id,
            'machine_id' => $wo->machine_id,
            'action_type' => 'wo_updated',
            'description' => "Work Order {$wo->wo_number} diperbarui: Status {$wo->status}, Progress {$wo->progress_percentage}%",
        ]);

        return redirect()->route('work-orders.show', $wo->id)
            ->with('success', "Progress Work Order {$wo->wo_number} berhasil diperbarui!");
    }
}
