<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\Machine;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $periodType = $request->get('period', 'all');
        $plantFilter = $request->get('plant') ?? $request->get('area') ?? 'all';

        $query = Checklist::with(['machine', 'user'])->latest('check_date');

        // Teknisi hanya dapat melihat data ceklis miliknya sendiri
        if (!$currentUser->canViewAllData()) {
            $query->where('user_id', $currentUser->id);
        }

        // Filter per Periode (Harian, Bulanan, Tahunan)
        if ($periodType !== 'all') {
            $query->where('period_type', $periodType);
        }

        // Filter per Plant Pabrik
        if ($plantFilter !== 'all') {
            $query->whereHas('machine', fn($q) => $q->where('production_area', $plantFilter));
        }

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }

        if ($request->filled('status')) {
            $query->where('overall_status', $request->status);
        }

        $checklists = $query->paginate(15)->withQueryString();
        $machines = Machine::orderBy('code', 'asc')->get();

        $countQuery = Checklist::query();
        if (!$currentUser->canViewAllData()) {
            $countQuery->where('user_id', $currentUser->id);
        }

        $counts = [
            'daily' => (clone $countQuery)->where('period_type', 'daily')->count(),
            'monthly' => (clone $countQuery)->where('period_type', 'monthly')->count(),
            'yearly' => (clone $countQuery)->where('period_type', 'yearly')->count(),
            'critical' => (clone $countQuery)->where('overall_status', 'critical')->count(),
        ];

        // Hitung Ceklis per Plant Pabrik
        $plantCounts = [
            'all' => (clone $countQuery)->count(),
            'Saponification' => (clone $countQuery)->whereHas('machine', fn($q) => $q->where('production_area', 'Saponification'))->count(),
            'Packing Line' => (clone $countQuery)->whereHas('machine', fn($q) => $q->where('production_area', 'Packing Line'))->count(),
            'Kalibrasi' => (clone $countQuery)->whereHas('machine', fn($q) => $q->where('production_area', 'Kalibrasi'))->count(),
            'Tim Project' => (clone $countQuery)->whereHas('machine', fn($q) => $q->where('production_area', 'Tim Project'))->count(),
        ];

        $plants = [
            'Saponification' => [
                'name' => 'Plant Saponification',
                'desc' => 'Pengolahan Sabun (52 Mesin)',
                'icon' => 'fa-soap',
                'color' => 'cyan',
            ],
            'Packing Line' => [
                'name' => 'Plant Packing Line',
                'desc' => 'Pengemasan & Karton (34 Mesin)',
                'icon' => 'fa-boxes-packing',
                'color' => 'indigo',
            ],
            'Kalibrasi' => [
                'name' => 'Divisi Kalibrasi',
                'desc' => 'Sensor, Timbangan & Gauge (6 Alat)',
                'icon' => 'fa-scale-balanced',
                'color' => 'amber',
            ],
            'Tim Project' => [
                'name' => 'Tim Project & Fasilitas',
                'desc' => 'Pekerjaan Fasilitas & Las (8 Unit)',
                'icon' => 'fa-file-lines',
                'color' => 'emerald',
            ],
        ];

        return view('checklists.index', compact('checklists', 'machines', 'periodType', 'plantFilter', 'counts', 'plantCounts', 'plants', 'currentUser'));
    }

    public function create(Request $request)
    {
        $currentUser = auth()->user();
        $machineId = $request->get('machine_id');
        $selectedMachine = $machineId ? Machine::find($machineId) : null;
        $selectedPlant = $selectedMachine ? $selectedMachine->production_area : ($request->get('plant') ?? 'all');
        $machines = Machine::orderBy('production_area', 'asc')->orderBy('code', 'asc')->get();
        
        // Semua personel aktif tersedia di dropdown inspeksi; personel non-leadership tetap terkunci pada store()
        $engineers = $currentUser->canViewAllData() ? User::engineeringPersonnel() : User::where('id', $currentUser->id)->get();
        $periodType = $request->get('period', 'daily');

        $plants = [
            'Saponification' => [
                'name' => 'Plant Saponification',
                'short' => 'Saponifikasi',
                'desc' => 'Pengolahan Sabun',
                'icon' => 'fa-soap',
                'badge' => 'bg-cyan-50 text-cyan-700 border-cyan-300',
                'color' => 'cyan',
                'count' => $machines->where('production_area', 'Saponification')->count(),
            ],
            'Packing Line' => [
                'name' => 'Plant Packing Line',
                'short' => 'Packing Line',
                'desc' => 'Pengemasan & Wrapping',
                'icon' => 'fa-boxes-packing',
                'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-300',
                'color' => 'indigo',
                'count' => $machines->where('production_area', 'Packing Line')->count(),
            ],
            'Kalibrasi' => [
                'name' => 'Divisi Kalibrasi',
                'short' => 'Kalibrasi',
                'desc' => 'Timbangan & Sensor',
                'icon' => 'fa-scale-balanced',
                'badge' => 'bg-amber-50 text-amber-700 border-amber-300',
                'color' => 'amber',
                'count' => $machines->where('production_area', 'Kalibrasi')->count(),
            ],
            'Tim Project' => [
                'name' => 'Tim Project & Fasilitas',
                'short' => 'Tim Project',
                'desc' => 'Konstruksi & Utilitas',
                'icon' => 'fa-helmet-safety',
                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-300',
                'color' => 'emerald',
                'count' => $machines->where('production_area', 'Tim Project')->count(),
            ],
        ];

        return view('checklists.create', compact('machines', 'selectedMachine', 'selectedPlant', 'plants', 'engineers', 'periodType', 'currentUser'));
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();

        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'user_id' => 'required|exists:users,id',
            'period_type' => 'required|in:daily,monthly,yearly',
            'check_date' => 'required|date',
            'shift' => 'nullable|string|max:50',
            'overall_status' => 'required|in:normal,warning,critical',
            'notes' => 'nullable|string',
            'photo_evidence' => 'nullable|image|max:8192',
            'items' => 'nullable|array',
        ]);

        // Kunci user_id ke akun yang login jika bukan admin/supervisor
        if (!$currentUser->canViewAllData()) {
            $validated['user_id'] = $currentUser->id;
        }

        if ($request->hasFile('photo_evidence')) {
            $validated['photo_evidence'] = $request->file('photo_evidence')->store('checklists', 'public');
        }

        $items = $request->input('items', []);
        $validated['items_summary'] = $items;
        $validated['check_time'] = Carbon::now()->format('H:i:s');

        // Hitung persentase OK
        $totalItems = count($items);
        $okItems = 0;
        foreach ($items as $itm) {
            if (($itm['status'] ?? '') === 'OK') {
                $okItems++;
            }
        }
        $validated['completion_percentage'] = $totalItems > 0 ? round(($okItems / $totalItems) * 100) : 100;

        $checklist = Checklist::create($validated);
        $machine = Machine::find($validated['machine_id']);

        // Audit Trail Log
        ActivityLog::create([
            'user_id' => $currentUser->id,
            'action_type' => 'checklist_submitted',
            'description' => "Personel {$currentUser->name} mengisi ceklis {$checklist->period_label} mesin {$machine->name} ({$machine->code}) di Plant {$machine->production_area} dengan status {$checklist->overall_status}.",
        ]);

        return redirect()->route('checklists.show', $checklist->id)
            ->with('success', "Ceklis {$checklist->period_label} untuk mesin {$machine->name} ({$machine->code}) Plant {$machine->production_area} berhasil disimpan!");
    }

    public function show($id)
    {
        $checklist = Checklist::with(['machine', 'user'])->findOrFail($id);
        $currentUser = auth()->user();

        // Isolasi data: teknisi hanya boleh melihat miliknya sendiri
        if (!$currentUser->canViewAllData() && $checklist->user_id !== $currentUser->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat data ceklis personel lain.');
        }

        return view('checklists.show', compact('checklist', 'currentUser'));
    }

    public function destroy($id)
    {
        $checklist = Checklist::with('machine')->findOrFail($id);
        $currentUser = auth()->user();

        // Hanya Owner, GM, Admin, Supervisor atau pembuatnya sendiri yang boleh menghapus
        if (!$currentUser->canViewAllData() && $checklist->user_id !== $currentUser->id) {
            return redirect()->route('checklists.index')
                ->with('error', 'Anda tidak memiliki hak akses untuk menghapus lembar ceklis ini.');
        }

        $machineCode = $checklist->machine?->code ?? '-';
        $period = $checklist->period_label;

        ActivityLog::create([
            'user_id' => $currentUser->id,
            'action_type' => 'checklist_deleted',
            'description' => "Lembar ceklis {$period} mesin {$machineCode} dihapus oleh {$currentUser->name}.",
        ]);

        $checklist->delete();

        return redirect()->route('checklists.index')
            ->with('success', "Data lembar ceklis {$period} ({$machineCode}) berhasil dihapus!");
    }
}
