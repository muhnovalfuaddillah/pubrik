@extends('layouts.app')

@section('title', 'Edit Personel ' . $engineer->name . ' - Engineering System')
@section('page_title', 'Edit Akun: ' . $engineer->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-xl shadow-md shadow-sky-500/30">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Perbarui Data Akun Personel</h2>
                <span class="text-xs text-slate-500">Ubah jabatan, pembagian area kerja, atau atur ulang password.</span>
            </div>
        </div>
        <a href="{{ route('engineers.index') }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('engineers.update', $engineer->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Baris 1: Nama Lengkap & Username -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $engineer->name) }}" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Username Login <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $engineer->username) }}" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 2: Email & Ubah Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $engineer->email) }}" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan bila tidak ingin ganti" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 3: Jabatan & Hak Akses (Role) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if(auth()->user()->isAdmin())
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Jabatan / Posisi <span class="text-rose-500">*</span></label>
                        <select name="position" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <option value="Owner PT. Canada Green Gate" {{ old('position', $engineer->position) === 'Owner PT. Canada Green Gate' ? 'selected' : '' }}>1. Owner PT. Canada Green Gate</option>
                            <option value="General Manager (GM)" {{ old('position', $engineer->position) === 'General Manager (GM)' ? 'selected' : '' }}>2. GM General Manager</option>
                            <option value="Manager Saponification" {{ old('position', $engineer->position) === 'Manager Saponification' ? 'selected' : '' }}>3. Manager Saponification</option>
                            <option value="Manager Packing" {{ old('position', $engineer->position) === 'Manager Packing' ? 'selected' : '' }}>4. Manager Packing</option>
                            <option value="Supervisor Maintenance" {{ old('position', $engineer->position) === 'Supervisor Maintenance' ? 'selected' : '' }}>Supervisor Maintenance</option>
                            <option value="Teknisi Mekanik" {{ old('position', $engineer->position) === 'Teknisi Mekanik' ? 'selected' : '' }}>Teknisi Mekanik</option>
                            <option value="Teknisi Elektrikal" {{ old('position', $engineer->position) === 'Teknisi Elektrikal' ? 'selected' : '' }}>Teknisi Elektrikal</option>
                            <option value="Teknisi Otomasi & PLC" {{ old('position', $engineer->position) === 'Teknisi Otomasi & PLC' ? 'selected' : '' }}>Teknisi Otomasi & PLC</option>
                            <option value="Teknisi Kalibrasi & Instrumentasi" {{ old('position', $engineer->position) === 'Teknisi Kalibrasi & Instrumentasi' ? 'selected' : '' }}>Teknisi Kalibrasi & Instrumentasi</option>
                            <option value="Tim Project (Laporan Pekerjaan)" {{ old('position', $engineer->position) === 'Tim Project (Laporan Pekerjaan)' ? 'selected' : '' }}>Tim Project (Laporan Pekerjaan)</option>
                            <option value="Operator Produksi" {{ old('position', $engineer->position) === 'Operator Produksi' ? 'selected' : '' }}>Operator Produksi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Hak Akses Sistem (Role) <span class="text-rose-500">*</span></label>
                        <select name="role" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <option value="owner" {{ old('role', $engineer->role) === 'owner' ? 'selected' : '' }}>1. Owner PT. Canada Green Gate (Full Access & Approval)</option>
                            <option value="gm" {{ old('role', $engineer->role) === 'gm' ? 'selected' : '' }}>2. GM General Manager (Pimpinan Operasional Pabrik)</option>
                            <option value="manager_saponification" {{ in_array(old('role', $engineer->role), ['manager_saponification', 'mgr_saponification']) ? 'selected' : '' }}>3. Manager Saponification (Kepala Divisi Saponifikasi)</option>
                            <option value="manager_packing" {{ in_array(old('role', $engineer->role), ['manager_packing', 'mgr_packing']) ? 'selected' : '' }}>4. Manager Packing (Kepala Divisi Packing Line)</option>
                            <option value="supervisor" {{ old('role', $engineer->role) === 'supervisor' ? 'selected' : '' }}>Supervisor Maintenance (Verifikator & Approval)</option>
                            <option value="engineer" {{ old('role', $engineer->role) === 'engineer' ? 'selected' : '' }}>Engineer (Teknisi Lapangan)</option>
                            <option value="admin" {{ old('role', $engineer->role) === 'admin' ? 'selected' : '' }}>Administrator (Super Admin Sistem)</option>
                            <option value="operator" {{ old('role', $engineer->role) === 'operator' ? 'selected' : '' }}>Operator (Lapor Kerusakan & Ceklis)</option>
                        </select>
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Jabatan / Posisi</label>
                        <input type="text" value="{{ $engineer->position }}" disabled class="w-full text-xs font-semibold bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-500 cursor-not-allowed">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Diatur oleh Administrator / Owner</span>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Hak Akses Sistem (Role)</label>
                        <input type="text" value="{{ $engineer->role_label }}" disabled class="w-full text-xs font-semibold bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-500 cursor-not-allowed">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Diatur oleh Administrator / Owner</span>
                    </div>
                @endif
            </div>

            <!-- Baris 4: Pembagian Area & Spesialisasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if(auth()->user()->isAdmin())
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Pembagian Area <span class="text-rose-500">*</span></label>
                        <select name="assigned_area" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <option value="All Areas" {{ old('assigned_area', $engineer->assigned_area) === 'All Areas' ? 'selected' : '' }}>Seluruh Pabrik (All Areas)</option>
                            <option value="Saponification" {{ old('assigned_area', $engineer->assigned_area) === 'Saponification' ? 'selected' : '' }}>Saponification</option>
                            <option value="Packing Line" {{ old('assigned_area', $engineer->assigned_area) === 'Packing Line' ? 'selected' : '' }}>Packing Line</option>
                            <option value="Kalibrasi" {{ old('assigned_area', $engineer->assigned_area) === 'Kalibrasi' ? 'selected' : '' }}>Kalibrasi</option>
                            <option value="Tim Project" {{ old('assigned_area', $engineer->assigned_area) === 'Tim Project' ? 'selected' : '' }}>Tim Project</option>
                        </select>
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Pembagian Area Penugasan</label>
                        <input type="text" value="{{ $engineer->assigned_area ?? 'Semua Area' }}" disabled class="w-full text-xs font-semibold bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-500 cursor-not-allowed">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Diatur oleh Administrator</span>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Keahlian / Spesialisasi</label>
                    <input type="text" name="specialization" value="{{ old('specialization', $engineer->specialization) }}" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 5: Nomor Telepon & Status Akun -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $engineer->phone) }}" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Status Keaktifan Akun</label>
                        <select name="is_active" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <option value="1" {{ old('is_active', $engineer->is_active ?? 1) == 1 ? 'selected' : '' }}>Aktif (Bisa Mengakses Sistem)</option>
                            <option value="0" {{ old('is_active', $engineer->is_active ?? 1) == 0 ? 'selected' : '' }}>Nonaktif (Akses Dikunci)</option>
                        </select>
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Status Akun</label>
                        <input type="text" value="Aktif (Bisa Mengakses Sistem)" disabled class="w-full text-xs font-semibold bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-3.5 py-2.5 cursor-not-allowed">
                    </div>
                @endif
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('engineers.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-extrabold shadow-md shadow-sky-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Akun</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
