<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EngineeringStaffController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();
        $query = User::withCount([
            'repairs',
            'repairs as completed_repairs_count' => fn($q) => $q->where('status', 'completed'),
            'preventiveSchedules',
            'preventiveSchedules as completed_pm_count' => fn($q) => $q->where('status', 'completed'),
            'workOrders',
            'workOrders as completed_wo_count' => fn($q) => $q->where('status', 'closed'),
            'checklists',
        ]);

        // Teknisi hanya dapat melihat data profil dirinya sendiri
        if (!$currentUser->canViewAllData()) {
            $query->where('id', $currentUser->id);
        }

        $engineers = $query->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $activityQuery = ActivityLog::with(['user', 'machine'])->latest('created_at');
        if (!$currentUser->canViewAllData()) {
            $activityQuery->where('user_id', $currentUser->id);
        }
        $activityLogs = $activityQuery->take(20)->get();

        return view('engineers.index', compact('engineers', 'activityLogs', 'currentUser'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('engineers.index')
                ->with('error', 'Hanya Administrator yang memiliki wewenang untuk menambahkan akun engineering baru.');
        }

        return view('engineers.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('engineers.index')
                ->with('error', 'Hanya Administrator yang memiliki wewenang untuk menambahkan akun engineering baru.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:owner,gm,manager_saponification,manager_packing,supervisor,admin,engineer,operator',
            'position' => 'required|string|max:100',
            'assigned_area' => 'required|string|max:100',
            'specialization' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        $user = User::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id() ?? $user->id,
            'action_type' => 'user_created',
            'description' => "Akun engineering {$user->name} ({$user->position}) berhasil dibuat oleh Administrator.",
        ]);

        return redirect()->route('engineers.index')
            ->with('success', "Akun engineering {$user->name} berhasil ditambahkan!");
    }

    public function edit($id)
    {
        $currentUser = auth()->user();

        // Teknisi hanya bisa mengedit profilnya sendiri
        if (!$currentUser->canViewAllData() && $currentUser->id != $id) {
            return redirect()->route('engineers.index')
                ->with('error', 'Anda hanya memiliki hak akses untuk mengubah data akun Anda sendiri.');
        }

        $engineer = User::findOrFail($id);
        return view('engineers.edit', compact('engineer'));
    }

    public function update(Request $request, $id)
    {
        $currentUser = auth()->user();

        // Teknisi hanya bisa mengedit profilnya sendiri
        if (!$currentUser->canViewAllData() && $currentUser->id != $id) {
            return redirect()->route('engineers.index')
                ->with('error', 'Anda hanya berhak memperbarui profil Anda sendiri.');
        }

        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:100',
        ];

        // Hanya Administrator / Owner / GM yang dapat mengubah role, posisi, area penugasan, dan status aktif
        if ($currentUser->isAdmin()) {
            $rules['role'] = 'required|in:owner,gm,manager_saponification,manager_packing,supervisor,admin,engineer,operator';
            $rules['position'] = 'required|string|max:100';
            $rules['assigned_area'] = 'required|string|max:100';
            $rules['is_active'] = 'required|boolean';
        }

        $validated = $request->validate($rules);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        ActivityLog::create([
            'user_id' => $currentUser->id,
            'action_type' => 'user_updated',
            'description' => "Profil akun engineering {$user->name} berhasil diperbarui.",
        ]);

        return redirect()->route('engineers.index')
            ->with('success', "Data profil akun {$user->name} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $currentUser = auth()->user();

        // Hanya Owner, GM, atau Administrator yang berhak menghapus akun
        if (!$currentUser->isAdmin()) {
            return redirect()->route('engineers.index')
                ->with('error', 'Hanya Owner, GM, atau Administrator yang memiliki wewenang untuk menghapus akun.');
        }

        // Tidak boleh menghapus akun yang sedang aktif login
        if ($currentUser->id == $id) {
            return redirect()->route('engineers.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        $user = User::findOrFail($id);
        $userName = $user->name;
        $userRole = $user->role;

        // Catat Audit Trail sebelum dihapus
        ActivityLog::create([
            'user_id' => $currentUser->id,
            'action_type' => 'user_deleted',
            'description' => "Akun {$userName} ({$userRole}) berhasil dihapus oleh {$currentUser->name}.",
        ]);

        $user->delete();

        return redirect()->route('engineers.index')
            ->with('success', "Akun personel {$userName} ({$userRole}) telah berhasil dihapus dari sistem!");
    }
}
