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
        $query = PurchaseRequisition::with(['user', 'machine'])
            ->orderBy('created_at', 'desc');

        // Filter Stage ('all', 'pr', 'po', 'closed')
        $currentStage = $request->query('stage', 'all');
        if (in_array($currentStage, ['pr', 'po', 'closed'])) {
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
                  ->orWhere('vendor_name', 'LIKE', "%{$search}%");
            });
        }

        $requisitions = $query->paginate(12)->withQueryString();

        // Metrics & Counters
        $totalCount = PurchaseRequisition::count();
        $prCount = PurchaseRequisition::where('stage', 'pr')->count();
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
     * Display the specified PR with full 3-stage visual timeline & photos.
     */
    public function show($id)
    {
        $pr = PurchaseRequisition::with(['user', 'poUser', 'closedUser', 'machine'])
            ->findOrFail($id);

        return view('pr.show', compact('pr'));
    }

    /**
     * Advance to Stage 2: PO (Purchase Order Issued).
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
            'po_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $request->file('po_photo')->store('pr_photos', 'public');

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
            ->with('success', __('Tahap 2 Berhasil: Dokumen PO vendor berhasil diunggah. Status kini PO Terbit.'));
    }

    /**
     * Advance to Stage 3: Close Order (Goods Received & Verified).
     */
    public function updateToClosed(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'received_by' => 'required|string|max:255',
            'closed_date' => 'nullable|date',
            'close_notes' => 'nullable|string',
            'close_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $photoPath = $request->file('close_photo')->store('pr_photos', 'public');

        $pr->update([
            'received_by' => $validated['received_by'],
            'closed_date' => $validated['closed_date'] ?? now()->toDateString(),
            'close_notes' => $validated['close_notes'] ?? null,
            'close_photo' => $photoPath,
            'closed_user_id' => Auth::id(),
            'stage' => 'closed',
        ]);

        return redirect()->route('pr.show', $pr->id)
            ->with('success', __('Tahap 3 Selesai: Bukti fisik barang diterima berhasil disimpan. Order Resmi Ditutup (Close Order).'));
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

        // Delete photo files if present
        if ($pr->pr_photo && Storage::disk('public')->exists($pr->pr_photo)) {
            Storage::disk('public')->delete($pr->pr_photo);
        }
        if ($pr->po_photo && Storage::disk('public')->exists($pr->po_photo)) {
            Storage::disk('public')->delete($pr->po_photo);
        }
        if ($pr->close_photo && Storage::disk('public')->exists($pr->close_photo)) {
            Storage::disk('public')->delete($pr->close_photo);
        }

        $prNumber = $pr->pr_number;
        $pr->delete();

        return redirect()->route('pr.index')
            ->with('success', "Data Purchase Requisition ({$prNumber}) berhasil dihapus oleh {$user->name}.");
    }
}
