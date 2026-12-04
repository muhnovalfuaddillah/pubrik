<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\SparePartCatalog;
use App\Models\Machine;
use App\Models\User;
use App\Models\Repair;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'catalog'); // catalog or usage

        $catalogs = SparePartCatalog::orderBy('category', 'asc')->orderBy('name', 'asc')->get();
        $usages = SparePart::with(['machine', 'user', 'repair'])->latest('replaced_date')->paginate(15);

        $stats = [
            'total_catalog' => SparePartCatalog::count(),
            'total_stock' => SparePartCatalog::sum('stock'),
            'low_stock' => SparePartCatalog::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'total_cost_spent' => SparePart::sum('cost'),
        ];

        return view('spare-parts.index', compact('tab', 'catalogs', 'usages', 'stats'));
    }

    public function createCatalog()
    {
        return view('spare-parts.create-catalog');
    }

    public function storeCatalog(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:spare_part_catalogs,code',
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:30',
            'price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'location_bin' => 'nullable|string|max:100',
        ]);

        $part = SparePartCatalog::create($validated);

        ActivityLog::create([
            'action_type' => 'sparepart_added',
            'description' => "Komponen baru ditambahkan ke katalog: {$part->code} - {$part->name} (Stok: {$part->stock})",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Komponen {$part->name} berhasil ditambahkan!");
    }

    public function updateStock(Request $request, $id)
    {
        $part = SparePartCatalog::findOrFail($id);
        $request->validate(['add_stock' => 'required|integer']);

        $part->increment('stock', $request->add_stock);

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Stok {$part->name} berhasil diperbarui (+{$request->add_stock} {$part->unit})!");
    }

    public function create(Request $request)
    {
        $machineId = $request->get('machine_id');
        $repairId = $request->get('repair_id');
        $selectedMachine = $machineId ? Machine::find($machineId) : null;
        $machines = Machine::orderBy('code', 'asc')->get();
        $engineers = User::engineeringPersonnel();
        $catalogs = SparePartCatalog::where('stock', '>', 0)->get();

        $repairs = Repair::when($machineId, fn($q) => $q->where('machine_id', $machineId))
            ->latest('reported_at')
            ->take(50)
            ->get();

        return view('spare-parts.create', compact('machines', 'selectedMachine', 'engineers', 'catalogs', 'repairs', 'repairId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'catalog_id' => 'nullable|exists:spare_part_catalogs,id',
            'repair_id' => 'nullable|exists:repairs,id',
            'part_name' => 'required|string|max:255',
            'part_code' => 'nullable|string|max:100',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:50',
            'cost' => 'nullable|numeric|min:0',
            'replaced_date' => 'required|date',
            'user_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        // Auto deduct stock if chosen from catalog
        if ($request->filled('catalog_id')) {
            $cat = SparePartCatalog::find($request->catalog_id);
            if ($cat) {
                $cat->decrement('stock', $validated['quantity']);
            }
        }

        $part = SparePart::create($validated);

        ActivityLog::create([
            'user_id' => $validated['user_id'] ?? null,
            'machine_id' => $validated['machine_id'],
            'action_type' => 'sparepart_replaced',
            'description' => "Penggantian {$part->quantity} {$part->unit} {$part->part_name} pada {$part->machine->name}",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'usage'])
            ->with('success', "Pencatatan penggantian part '{$part->part_name}' berhasil disimpan!");
    }
}
