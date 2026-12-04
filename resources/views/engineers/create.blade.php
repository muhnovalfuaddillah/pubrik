@extends('layouts.app')

@section('title', 'Tambah Personel Engineering - Engineering System')
@section('page_title', 'Tambah Akun Personel Engineering')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-xl shadow-md shadow-sky-500/30">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Formulir Tambah Personel Engineering</h2>
                <span class="text-xs text-slate-500">Buat akun teknisi baru untuk pembagian area dan pencatatan aktivitas.</span>
            </div>
        </div>
        <a href="{{ route('engineers.index') }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('engineers.store') }}" class="space-y-4">
            @csrf

            <!-- Baris 1: Nama Lengkap & Username -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Hendra Pratama" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Username Login <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="hendra_eng" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 2: Email & Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="hendra@pabrik.com" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 3: Jabatan & Hak Akses (Role) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Jabatan / Posisi <span class="text-rose-500">*</span></label>
                    <select name="position" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Owner PT. Canada Green Gate">1. Owner PT. Canada Green Gate</option>
                        <option value="General Manager (GM)">2. GM General Manager</option>
                        <option value="Manager Saponification">3. Manager Saponification</option>
                        <option value="Manager Packing">4. Manager Packing</option>
                        <option value="Supervisor Maintenance">Supervisor Maintenance</option>
                        <option value="Teknisi Mekanik" selected>Teknisi Mekanik</option>
                        <option value="Teknisi Elektrikal">Teknisi Elektrikal</option>
                        <option value="Teknisi Otomasi & PLC">Teknisi Otomasi & PLC</option>
                        <option value="Teknisi Kalibrasi & Instrumentasi">Teknisi Kalibrasi & Instrumentasi</option>
                        <option value="Tim Project (Laporan Pekerjaan)">Tim Project (Laporan Pekerjaan)</option>
                        <option value="Operator Produksi">Operator Produksi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Hak Akses Sistem (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="owner">1. Owner PT. Canada Green Gate (Full Access & Approval)</option>
                        <option value="gm">2. GM General Manager (Pimpinan Operasional Pabrik)</option>
                        <option value="manager_saponification">3. Manager Saponification (Kepala Divisi Saponifikasi)</option>
                        <option value="manager_packing">4. Manager Packing (Kepala Divisi Packing Line)</option>
                        <option value="supervisor">Supervisor Maintenance (Verifikator & Approval)</option>
                        <option value="engineer" selected>Engineer (Teknisi Lapangan)</option>
                        <option value="admin">Administrator (Super Admin Sistem)</option>
                        <option value="operator">Operator (Lapor Kerusakan & Ceklis)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 4: Pembagian Area & Spesialisasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Pembagian Area <span class="text-rose-500">*</span></label>
                    <select name="assigned_area" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="All Areas">Seluruh Pabrik (All Areas)</option>
                        <option value="Saponification">Saponification</option>
                        <option value="Packing Line">Packing Line</option>
                        <option value="Kalibrasi">Kalibrasi</option>
                        <option value="Tim Project">Tim Project</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Keahlian / Spesialisasi</label>
                    <input type="text" name="specialization" value="{{ old('specialization') }}" placeholder="Contoh: Mesin Wrapper & Bundler" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 5: Nomor Telepon HP -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('engineers.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-extrabold shadow-md shadow-sky-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-user-check"></i>
                    <span>Simpan Akun Personel</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
