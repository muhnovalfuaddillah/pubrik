<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PurchaseRequisitionController extends Controller
{
    /**
     * Display a listing of Purchase Requisitions (Dashboard).
     */
    public function index(Request $request)
    {
        $query = PurchaseRequisition::with(['user', 'submittedUser', 'holdUser', 'poUser', 'closedUser', 'machine'])
            ->orderBy('created_at', 'desc');

        // Filter Stage ('all', 'pr', 'submitted', 'hold', 'po', 'closed')
        $currentStage = $request->query('stage', 'all');
        if (in_array($currentStage, ['pr', 'submitted', 'hold', 'po', 'closed'])) {
            $query->where('stage', $currentStage);
        }

        // Filter Plant
        $currentPlant = $request->query('plant', 'all');
        if ($currentPlant && $currentPlant !== 'all') {
            $query->where('plant', $currentPlant);
        }

        // Filter Search
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('pr_number', 'LIKE', "%{$search}%")
                  ->orWhere('po_number', 'LIKE', "%{$search}%")
                  ->orWhere('title', 'LIKE', "%{$search}%")
                  ->orWhere('vendor_name', 'LIKE', "%{$search}%")
                  ->orWhere('submitted_by', 'LIKE', "%{$search}%")
                  ->orWhere('hold_reason', 'LIKE', "%{$search}%");
            });
        }

        $requisitions = $query->paginate(12)->withQueryString();

        // Metrics & Counters (5 Tahap)
        $totalCount = PurchaseRequisition::count();
        $prCount = PurchaseRequisition::where('stage', 'pr')->count();
        $submittedCount = PurchaseRequisition::where('stage', 'submitted')->count();
        $holdCount = PurchaseRequisition::where('stage', 'hold')->count();
        $poCount = PurchaseRequisition::where('stage', 'po')->count();
        $closedCount = PurchaseRequisition::where('stage', 'closed')->count();

        $plants = ['Saponification', 'Packing Line', 'Kalibrasi', 'Tim Project', 'General'];

        // Plant counts
        $plantCounts = [];
        foreach ($plants as $p) {
            $plantCounts[$p] = PurchaseRequisition::where('plant', $p)->count();
        }

        return view('pr.index', compact(
            'requisitions',
            'currentStage',
            'currentPlant',
            'totalCount',
            'prCount',
            'submittedCount',
            'holdCount',
            'poCount',
            'closedCount',
            'plants',
            'plantCounts'
        ));
    }

    /**
     * Show the form for creating a new Stage 1 PR.
     */
    public function create()
    {
        $plants = ['Saponification', 'Packing Line', 'Kalibrasi', 'Tim Project', 'General'];
        $machines = Machine::orderBy('production_area')
            ->orderBy('name')
            ->get();

        return view('pr.create', compact('plants', 'machines'));
    }

    /**
     * Store a newly created Stage 1 PR with mandatory photo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pr_number' => 'required|string|max:100|unique:purchase_requisitions,pr_number',
            'title' => 'required|string|max:255',
            'plant' => 'required|string',
            'machine_id' => 'nullable|exists:machines,id',
            'estimated_cost' => 'nullable|numeric|min:0',
            'pr_date' => 'nullable|date',
            'pr_notes' => 'nullable|string',
            'pr_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'pr_number.required' => 'Nomor PR wajib diisi secara manual.',
            'pr_number.unique' => 'Nomor PR ":input" sudah digunakan! Silakan masukkan Nomor PR lain.',
        ]);

        // Upload photo
        $photoPath = $request->file('pr_photo')->store('pr_photos', 'public');

        $pr = PurchaseRequisition::create([
            'pr_number' => trim($validated['pr_number']),
            'title' => $validated['title'],
            'description' => $request->input('description'),
            'plant' => $validated['plant'],
            'machine_id' => $validated['machine_id'] ?? null,
            'user_id' => Auth::id(),
            'stage' => 'pr',
            'pr_photo' => $photoPath,
            'pr_date' => $validated['pr_date'] ?? now()->toDateString(),
            'estimated_cost' => $validated['estimated_cost'] ?? null,
            'pr_notes' => $validated['pr_notes'] ?? null,
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 1 Berhasil: Pengajuan PR telah dibuat dengan foto dokumen.'));
    }

    /**
     * Display the specified PR with full 5-stage visual timeline & photos.
     */
    public function show($id)
    {
        $pr = PurchaseRequisition::with(['user', 'submittedUser', 'holdUser', 'poUser', 'closedUser', 'machine'])
            ->findOrFail($id);

        return view('pr.show', compact('pr'));
    }

    /**
     * Show full edit form for all 5 stages & fields.
     */
    public function edit($id)
    {
        $pr = PurchaseRequisition::findOrFail($id);
        $plants = ['Saponification', 'Packing Line', 'Kalibrasi', 'Tim Project', 'General'];
        $machines = Machine::orderBy('production_area')
            ->orderBy('name')
            ->get();
        $stages = PurchaseRequisition::stages();

        return view('pr.edit', compact('pr', 'plants', 'machines', 'stages'));
    }

    /**
     * Update any/all fields and stage photos of a PR.
     */
    public function update(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'pr_number' => 'required|string|max:100|unique:purchase_requisitions,pr_number,' . $pr->id,
            'title' => 'required|string|max:255',
            'plant' => 'required|string',
            'machine_id' => 'nullable|exists:machines,id',
            'stage' => 'required|in:pr,submitted,hold,po,closed',
            // Tahap 1: PR
            'pr_date' => 'nullable|date',
            'estimated_cost' => 'nullable|numeric|min:0',
            'pr_notes' => 'nullable|string',
            'pr_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            // Tahap 2: Diajukan
            'submitted_date' => 'nullable|date',
            'submitted_by' => 'nullable|string|max:255',
            'submitted_notes' => 'nullable|string',
            'submitted_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            // Tahap 3: Hold
            'hold_date' => 'nullable|date',
            'hold_reason' => 'nullable|string',
            'hold_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            // Tahap 4: PO
            'po_number' => 'nullable|string|max:100',
            'vendor_name' => 'nullable|string|max:255',
            'actual_cost' => 'nullable|numeric|min:0',
            'po_date' => 'nullable|date',
            'po_notes' => 'nullable|string',
            'po_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            // Tahap 5: Close Order / Barang Datang
            'received_by' => 'nullable|string|max:255',
            'closed_date' => 'nullable|date',
            'close_notes' => 'nullable|string',
            'close_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'pr_number.required' => 'Nomor PR wajib diisi.',
            'pr_number.unique' => 'Nomor PR ":input" sudah digunakan oleh pengajuan lain!',
        ]);

        $data = [
            'pr_number' => trim($validated['pr_number']),
            'title' => $validated['title'],
            'description' => $request->input('description', $pr->description),
            'plant' => $validated['plant'],
            'machine_id' => $validated['machine_id'] ?? null,
            'stage' => $validated['stage'],
            'pr_date' => $validated['pr_date'] ?? $pr->pr_date,
            'estimated_cost' => $validated['estimated_cost'] ?? null,
            'pr_notes' => $validated['pr_notes'] ?? null,
            'submitted_date' => $validated['submitted_date'] ?? ($validated['stage'] === 'submitted' && !$pr->submitted_date ? now()->toDateString() : $pr->submitted_date),
            'submitted_by' => $validated['submitted_by'] ?? ($validated['stage'] === 'submitted' && !$pr->submitted_by ? Auth::user()?->name : $pr->submitted_by),
            'submitted_notes' => $validated['submitted_notes'] ?? null,
            'hold_date' => $validated['hold_date'] ?? ($validated['stage'] === 'hold' && !$pr->hold_date ? now()->toDateString() : $pr->hold_date),
            'hold_reason' => $validated['hold_reason'] ?? null,
            'po_number' => $validated['po_number'] ?? null,
            'vendor_name' => $validated['vendor_name'] ?? null,
            'actual_cost' => $validated['actual_cost'] ?? null,
            'po_date' => $validated['po_date'] ?? ($validated['stage'] === 'po' && !$pr->po_date ? now()->toDateString() : $pr->po_date),
            'po_notes' => $validated['po_notes'] ?? null,
            'received_by' => $validated['received_by'] ?? null,
            'closed_date' => $validated['closed_date'] ?? ($validated['stage'] === 'closed' && !$pr->closed_date ? now()->toDateString() : $pr->closed_date),
            'close_notes' => $validated['close_notes'] ?? null,
        ];

        // Track PIC user IDs if stage changed or data filled
        if ($validated['stage'] === 'submitted' && !$pr->submitted_user_id) {
            $data['submitted_user_id'] = Auth::id();
        }
        if ($validated['stage'] === 'hold' && !$pr->hold_user_id) {
            $data['hold_user_id'] = Auth::id();
        }
        if ($validated['stage'] === 'po' && !$pr->po_user_id) {
            $data['po_user_id'] = Auth::id();
        }
        if ($validated['stage'] === 'closed' && !$pr->closed_user_id) {
            $data['closed_user_id'] = Auth::id();
        }

        // Replace photos only if new files uploaded
        foreach (['pr_photo', 'submitted_photo', 'hold_photo', 'po_photo', 'close_photo'] as $photoField) {
            if ($request->hasFile($photoField)) {
                $old = $pr->{$photoField};
                if ($old && !str_contains($old, 'sample_') && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                $data[$photoField] = $request->file($photoField)->store('pr_photos', 'public');
            }
        }

        $pr->update($data);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', "Data PR {$pr->pr_number} ({$pr->stage_label}) berhasil diperbarui!");
    }

    /**
     * Advance to Stage 2: Diajukan (Submitted).
     */
    public function updateToSubmitted(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'submitted_by' => 'nullable|string|max:255',
            'submitted_date' => 'nullable|date',
            'submitted_notes' => 'nullable|string',
            'submitted_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $pr->submitted_photo;
        if ($request->hasFile('submitted_photo')) {
            $photoPath = $request->file('submitted_photo')->store('pr_photos', 'public');
        }

        $pr->update([
            'submitted_by' => $validated['submitted_by'] ?: (Auth::user()?->name ?? 'Engineering'),
            'submitted_date' => $validated['submitted_date'] ?? now()->toDateString(),
            'submitted_notes' => $validated['submitted_notes'] ?? null,
            'submitted_photo' => $photoPath,
            'submitted_user_id' => Auth::id(),
            'stage' => 'submitted',
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 2 Berhasil: Pengajuan PR kini berstatus Diajukan.'));
    }

    /**
     * Move to Stage 3: Hold.
     */
    public function updateToHold(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'hold_reason' => 'required|string',
            'hold_date' => 'nullable|date',
            'hold_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $pr->hold_photo;
        if ($request->hasFile('hold_photo')) {
            $photoPath = $request->file('hold_photo')->store('pr_photos', 'public');
        }

        $pr->update([
            'hold_reason' => $validated['hold_reason'],
            'hold_date' => $validated['hold_date'] ?? now()->toDateString(),
            'hold_photo' => $photoPath,
            'hold_user_id' => Auth::id(),
            'stage' => 'hold',
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 3 Diperbarui: Status PR kini di-Hold dengan keterangan.'));
    }

    /**
     * Advance to Stage 4: PO (Purchase Order Issued).
     */
    public function updateToPo(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'po_number' => 'required|string|max:100',
            'vendor_name' => 'nullable|string|max:255',
            'actual_cost' => 'nullable|numeric|min:0',
            'po_date' => 'nullable|date',
            'po_notes' => 'nullable|string',
            'po_photo' => ($pr->po_photo ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $pr->po_photo;
        if ($request->hasFile('po_photo')) {
            $photoPath = $request->file('po_photo')->store('pr_photos', 'public');
        }

        $pr->update([
            'po_number' => $validated['po_number'],
            'vendor_name' => $validated['vendor_name'] ?? null,
            'actual_cost' => $validated['actual_cost'] ?? null,
            'po_date' => $validated['po_date'] ?? now()->toDateString(),
            'po_notes' => $validated['po_notes'] ?? null,
            'po_photo' => $photoPath,
            'po_user_id' => Auth::id(),
            'stage' => 'po',
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 4 Berhasil: Dokumen PO vendor berhasil diunggah. Status kini PO Terbit.'));
    }

    /**
     * Advance to Stage 5: Close Order / Barang Datang (Goods Received & Verified).
     */
    public function updateToClosed(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'received_by' => 'required|string|max:255',
            'closed_date' => 'nullable|date',
            'close_notes' => 'nullable|string',
            'close_photo' => ($pr->close_photo ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $pr->close_photo;
        if ($request->hasFile('close_photo')) {
            $photoPath = $request->file('close_photo')->store('pr_photos', 'public');
        }

        $pr->update([
            'received_by' => $validated['received_by'],
            'closed_date' => $validated['closed_date'] ?? now()->toDateString(),
            'close_notes' => $validated['close_notes'] ?? null,
            'close_photo' => $photoPath,
            'closed_user_id' => Auth::id(),
            'stage' => 'closed',
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 5 Selesai: Bukti fisik barang datang berhasil disimpan. Close Order / Barang Datang.'));
    }

    /**
     * Delete a PR record (Leadership / Admin only).
     */
    public function destroy($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->canDeleteData()) {
            return redirect()->back()->with('error', 'Akses ditolak: Anda tidak memiliki wewenang untuk menghapus data PR.');
        }

        $pr = PurchaseRequisition::findOrFail($id);

        // Delete photo files if present (skip shared sample images)
        foreach (['pr_photo', 'submitted_photo', 'hold_photo', 'po_photo', 'close_photo'] as $photoField) {
            $file = $pr->{$photoField};
            if ($file && !str_contains($file, 'sample_') && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        $prNumber = $pr->pr_number;
        $pr->delete();

        return redirect()->route('pr.index')
            ->with('success', "Data Purchase Requisition ({$prNumber}) berhasil dihapus oleh {$user->name}.");
    }
}
