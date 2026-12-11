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
        $search = trim((string) $request->get('search', ''));
        $category = $request->get('category', 'all');
        $lowStockOnly = $request->boolean('low_stock');

        $catalogQuery = SparePartCatalog::orderBy('category', 'asc')->orderBy('name', 'asc');
        if ($search !== '') {
            $catalogQuery->where(function ($q) use ($search) {
                $q->where('code', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('location_bin', 'LIKE', "%{$search}%");
            });
        }
        if ($category && $category !== 'all') {
            $catalogQuery->where('category', $category);
        }
        if ($lowStockOnly) {
            $catalogQuery->whereColumn('stock', '<=', 'minimum_stock');
        }
        $catalogs = $catalogQuery->get();

        $usageQuery = SparePart::with(['machine', 'user', 'repair'])->latest('replaced_date');
        if ($search !== '') {
            $usageQuery->where(function ($q) use ($search) {
                $q->where('part_name', 'LIKE', "%{$search}%")
                  ->orWhere('part_code', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%")
                  ->orWhereHas('machine', fn($m) => $m->where('code', 'LIKE', "%{$search}%")->orWhere('name', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn($u) => $u->where('name', 'LIKE', "%{$search}%"))
                  ->orWhereHas('repair', fn($r) => $r->where('ticket_number', 'LIKE', "%{$search}%"));
            });
        }
        $usages = $usageQuery->paginate(15)->withQueryString();

        $categories = SparePartCatalog::select('category')->distinct()->orderBy('category')->pluck('category');

        $stats = [
            'total_catalog' => SparePartCatalog::count(),
            'total_stock' => SparePartCatalog::sum('stock'),
            'low_stock' => SparePartCatalog::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'total_usages' => SparePart::count(),
        ];

        return view('spare-parts.index', compact('tab', 'catalogs', 'usages', 'stats', 'search', 'category', 'lowStockOnly', 'categories'));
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
            'minimum_stock' => 'required|integer|min:0',
            'location_bin' => 'nullable|string|max:100',
        ]);

        $validated['price'] = 0;

        $part = SparePartCatalog::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action_type' => 'sparepart_added',
            'description' => "Komponen baru ditambahkan ke katalog: {$part->code} - {$part->name} (Stok: {$part->stock})",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Komponen {$part->name} berhasil ditambahkan!");
    }

    public function editCatalog($id)
    {
        $catalog = SparePartCatalog::findOrFail($id);
        return view('spare-parts.edit-catalog', compact('catalog'));
    }

    public function updateCatalog(Request $request, $id)
    {
        $catalog = SparePartCatalog::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|unique:spare_part_catalogs,code,' . $catalog->id,
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:30',
            'minimum_stock' => 'required|integer|min:0',
            'location_bin' => 'nullable|string|max:100',
        ]);

        $catalog->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action_type' => 'sparepart_updated',
            'description' => "Katalog komponen diperbarui: {$catalog->code} - {$catalog->name} (Stok: {$catalog->stock} {$catalog->unit})",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Komponen {$catalog->name} berhasil diperbarui!");
    }

    public function destroyCatalog($id)
    {
        $user = auth()->user();
        $catalog = SparePartCatalog::findOrFail($id);
        $name = $catalog->name;
        $code = $catalog->code;

        ActivityLog::create([
            'user_id' => $user?->id,
            'action_type' => 'sparepart_deleted',
            'description' => "Katalog komponen {$code} - {$name} dihapus oleh " . ($user?->name ?? 'User') . ".",
        ]);

        $catalog->delete();

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Komponen {$name} ({$code}) berhasil dihapus dari katalog!");
    }

    public function updateStock(Request $request, $id)
    {
        $part = SparePartCatalog::findOrFail($id);
        $qty = $request->input('add_stock') ?? $request->input('adjustment');

        $request->merge(['add_stock' => $qty]);
        $request->validate(['add_stock' => 'required|integer|min:1']);

        $part->increment('stock', (int) $qty);

        return redirect()->route('spare-parts.index', ['tab' => 'catalog'])
            ->with('success', "Stok {$part->name} berhasil diperbarui (+{$qty} {$part->unit})!");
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
            'user_id' => $validated['user_id'] ?? auth()->id(),
            'machine_id' => $validated['machine_id'],
            'action_type' => 'sparepart_replaced',
            'description' => "Penggantian {$part->quantity} {$part->unit} {$part->part_name} pada {$part->machine->name}",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'usage'])
            ->with('success', "Pencatatan penggantian part '{$part->part_name}' berhasil disimpan!");
    }

    public function edit($id)
    {
        $part = SparePart::findOrFail($id);
        $machines = Machine::orderBy('code', 'asc')->get();
        $engineers = User::engineeringPersonnel();
        $repairs = Repair::latest('reported_at')->take(50)->get();

        return view('spare-parts.edit', compact('part', 'machines', 'engineers', 'repairs'));
    }

    public function update(Request $request, $id)
    {
        $part = SparePart::findOrFail($id);

        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'repair_id' => 'nullable|exists:repairs,id',
            'part_name' => 'required|string|max:255',
            'part_code' => 'nullable|string|max:100',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:50',
            'replaced_date' => 'required|date',
            'user_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $part->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'machine_id' => $validated['machine_id'],
            'action_type' => 'sparepart_usage_updated',
            'description' => "Data penggantian part '{$part->part_name}' ({$part->quantity} {$part->unit}) diperbarui.",
        ]);

        return redirect()->route('spare-parts.index', ['tab' => 'usage'])
            ->with('success', "Catatan penggantian part '{$part->part_name}' berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $user = auth()->user();
        $part = SparePart::findOrFail($id);
        $partName = $part->part_name;
        $machineId = $part->machine_id;

        ActivityLog::create([
            'user_id' => $user?->id,
            'machine_id' => $machineId,
            'action_type' => 'sparepart_usage_deleted',
            'description' => "Catatan penggantian part '{$partName}' dihapus oleh " . ($user?->name ?? 'User') . ".",
        ]);

        $part->delete();

        return redirect()->route('spare-parts.index', ['tab' => 'usage'])
            ->with('success', "Catatan penggantian part '{$partName}' berhasil dihapus!");
    }
}
