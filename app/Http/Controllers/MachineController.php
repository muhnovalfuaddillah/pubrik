<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Checklist;
use App\Models\Repair;
use App\Models\SparePart;
use App\Models\PreventiveSchedule;
use App\Models\WorkOrder;
use App\Services\ReliabilityCalculator;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index(Request $request)
    {
        $query = Machine::query();

        if ($request->filled('area') && $request->area !== 'all') {
            $query->where('production_area', $request->area);
        }

        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('brand_type', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('machine_number', 'like', "%{$search}%")
                  ->orWhere('identity_specs', 'like', "%{$search}%");
            });
        }

        $machines = $query->orderBy('code', 'asc')->paginate(20)->withQueryString();
        $locations = Machine::select('location')->distinct()->orderBy('location')->pluck('location');

        $counts = [
            'all' => Machine::count(),
            'saponification' => Machine::where('production_area', 'Saponification')->count(),
            'packing' => Machine::where('production_area', 'Packing Line')->count(),
            'kalibrasi' => Machine::where('production_area', 'Kalibrasi')->count(),
            'project' => Machine::where('production_area', 'Tim Project')->count(),
            'running' => Machine::where('status', 'running')->count(),
            'maintenance' => Machine::where('status', 'maintenance')->count(),
            'breakdown' => Machine::where('status', 'breakdown')->count(),
        ];

        return view('machines.index', compact('machines', 'locations', 'counts'));
    }

    public function show($id)
    {
        if ($id instanceof \Illuminate\Http\Request) {
            $id = func_num_args() > 1 ? func_get_arg(1) : request()->route('machine');
        }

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

        $metrics = ReliabilityCalculator::calculateMetrics($machine->id);

        return view('machines.show', compact('machine', 'metrics'));
    }

    public function create()
    {
        $locations = Machine::select('location')->distinct()->orderBy('location')->pluck('location');
        
        // Buat kode saran yang dijamin unik dan belum pernah dipakai
        $maxId = Machine::max('id') ?? 0;
        $candidateNum = $maxId + 1;
        $suggestedCode = sprintf('MC-%03d', $candidateNum);
        while (Machine::where('code', $suggestedCode)->exists()) {
            $candidateNum++;
            $suggestedCode = sprintf('MC-%03d', $candidateNum);
        }

        return view('machines.create', compact('locations', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:machines,code',
            'name' => 'required|string|max:255',
            'production_area' => 'required|in:Saponification,Packing Line,Kalibrasi,Tim Project',
            'location' => 'required|string|max:100',
            'brand_type' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'machine_number' => 'nullable|string|max:100',
            'operating_hours' => 'nullable|numeric|min:0',
            'identity_specs' => 'nullable|string',
            'status' => 'required|in:running,maintenance,breakdown,standby',
            'photo' => 'nullable|image|max:8192',
        ], [
            'code.required' => 'Kode mesin wajib diisi.',
            'code.unique' => 'Kode mesin ":input" sudah terdaftar! Gunakan kode lain.',
            'name.required' => 'Nama mesin / peralatan wajib diisi.',
            'production_area.required' => 'Divisi / Area kerja wajib dipilih.',
            'location.required' => 'Lokasi / Line penempatan mesin wajib diisi.',
            'status.required' => 'Status operasional mesin wajib dipilih.',
            'photo.image' => 'File foto harus berupa gambar (JPG, PNG, JPEG).',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('machines', 'public');
        }

        $validated['operating_hours'] = $validated['operating_hours'] ?? 720;
        $sanitizedCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $validated['code']));
        $validated['qr_token'] = 'QR-' . $sanitizedCode . '-' . strtoupper(substr(md5($validated['code'] . time()), 0, 6));

        $machine = Machine::create($validated);

        return redirect()->route('machines.show', $machine->id)
            ->with('success', "Mesin {$machine->name} ({$machine->code}) berhasil ditambahkan ke sistem!");
    }

    public function edit($id)
    {
        $machine = Machine::findOrFail($id);
        $locations = Machine::select('location')->distinct()->orderBy('location')->pluck('location');

        return view('machines.edit', compact('machine', 'locations'));
    }

    public function update(Request $request, $id)
    {
        $machine = Machine::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:machines,code,' . $machine->id,
            'name' => 'required|string|max:255',
            'production_area' => 'required|in:Saponification,Packing Line,Kalibrasi,Tim Project',
            'location' => 'required|string|max:100',
            'brand_type' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'machine_number' => 'nullable|string|max:100',
            'operating_hours' => 'nullable|numeric|min:0',
            'identity_specs' => 'nullable|string',
            'status' => 'required|in:running,maintenance,breakdown,standby',
            'photo' => 'nullable|image|max:8192',
        ], [
            'code.required' => 'Kode mesin wajib diisi.',
            'code.unique' => 'Kode mesin ":input" sudah digunakan oleh mesin lain!',
            'name.required' => 'Nama mesin / peralatan wajib diisi.',
            'production_area.required' => 'Divisi / Area kerja wajib dipilih.',
            'location.required' => 'Lokasi / Line penempatan mesin wajib diisi.',
            'status.required' => 'Status operasional mesin wajib dipilih.',
            'photo.image' => 'File foto harus berupa gambar (JPG, PNG, JPEG).',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('machines', 'public');
        }

        $machine->update($validated);

        return redirect()->route('machines.show', $machine->id)
            ->with('success', "Data mesin {$machine->name} ({$machine->code}) berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $machine = Machine::findOrFail($id);
        $name = $machine->name;
        $code = $machine->code;

        $machine->delete();

        return redirect()->route('machines.index')
            ->with('success', "Mesin {$name} ({$code}) berhasil dihapus dari sistem.");
    }

    public function qrPrint(Request $request)
    {
        $query = Machine::query();

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        if ($request->filled('area') && $request->area !== 'all') {
            $query->where('production_area', $request->area);
        }

        if ($request->filled('location') && $request->location !== 'all') {
            $query->where('location', $request->location);
        }

        $machines = $query->orderBy('code', 'asc')->get();
        $locations = Machine::select('location')->distinct()->whereNotNull('location')->orderBy('location')->pluck('location');
        $areas = Machine::select('production_area')->distinct()->whereNotNull('production_area')->orderBy('production_area')->pluck('production_area');

        return view('machines.qr-print', compact('machines', 'locations', 'areas'));
    }
}
