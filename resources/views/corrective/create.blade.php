@extends('layouts.app')

@section('title', 'Lapor Mesin Rusak - Engineering System')
@section('page_title', 'Buat Tiket Corrective Maintenance')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center text-xl shadow-md shadow-rose-500/30">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Formulir Laporan Kerusakan Mesin</h2>
                <span class="text-xs text-slate-500">Catat kendala mesin operasional untuk penanganan engineering.</span>
            </div>
        </div>
        <a href="{{ route('corrective.index') }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <!-- FORM INPUT -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('corrective.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Baris 1: Nomor Tiket & Waktu Kerusakan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Nomor Tiket Kerusakan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="ticket_number" value="{{ old('ticket_number', $suggestedTicket) }}" required class="w-full text-xs font-black bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-blue-700 focus:bg-white focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Tanggal & Jam Gangguan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="reported_at" value="{{ old('reported_at', now()->format('Y-m-d\TH:i')) }}" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 2: Pilih Mesin -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    Pilih Mesin Pabrik <span class="text-rose-500">*</span>
                </label>
                <select name="machine_id" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                    <option value="">-- Pilih Salah Satu Mesin (86 Mesin) --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" {{ (old('machine_id', $selectedMachine?->id) == $m->id) ? 'selected' : '' }}>
                            [{{ $m->code }}] {{ $m->name }} - {{ $m->production_area }} ({{ $m->location }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Baris 3: Jenis Kerusakan & Tingkat Kerusakan (Severity) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Jenis Kerusakan <span class="text-rose-500">*</span>
                    </label>
                    <select name="damage_type" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Mekanis" {{ old('damage_type') === 'Mekanis' ? 'selected' : '' }}>Mekanis (Bearing, Gear, Rantai, Belt)</option>
                        <option value="Elektrikal" {{ old('damage_type') === 'Elektrikal' ? 'selected' : '' }}>Elektrikal (Motor, Inverter, Wiring, MCB)</option>
                        <option value="Pneumatik" {{ old('damage_type') === 'Pneumatik' ? 'selected' : '' }}>Pneumatik (Silinder, Selang Bocor, Valve)</option>
                        <option value="Sensor & Otomasi" {{ old('damage_type') === 'Sensor & Otomasi' ? 'selected' : '' }}>Sensor & Otomasi (Sensor Proximity, PLC, Photocell)</option>
                        <option value="Suhu & Overheat" {{ old('damage_type') === 'Suhu & Overheat' ? 'selected' : '' }}>Suhu & Overheat (Heater, Chiller, Oli Panas)</option>
                        <option value="Lainnya" {{ old('damage_type') === 'Lainnya' ? 'selected' : '' }}>Lainnya / Masalah Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Tingkat Kerusakan (Severity) <span class="text-rose-500">*</span>
                    </label>
                    <select name="damage_severity" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Ringan" {{ old('damage_severity') === 'Ringan' ? 'selected' : '' }}>Ringan (Mesin masih bisa jalan pelan / minor adjustment)</option>
                        <option value="Sedang" {{ old('damage_severity') === 'Sedang' ? 'selected' : '' }}>Sedang (Kapasitas turun, perlu penggantian komponen)</option>
                        <option value="Berat" {{ old('damage_severity') === 'Berat' ? 'selected' : '' }}>Berat (Mesin Mati Total / Breakdown Stop Line!)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 4: Judul Masalah / Gejala -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    Ringkasan Gangguan Mesin <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Rantai konveyor lepas / Motor bergetar kencang / Pemanas tidak panas" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
            </div>

            <!-- Baris 5: Deskripsi Rinci Kerusakan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    Deskripsi Masalah & Kronologi Kejadian <span class="text-rose-500">*</span>
                </label>
                <textarea name="problem_description" rows="3" placeholder="Jelaskan kondisi sebelum rusak, suara asing, kode error yang muncul di display, dll." required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">{{ old('problem_description') }}</textarea>
            </div>

            <!-- Baris 6: Dugaan Penyebab (Root Cause) & Prioritas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Dugaan Penyebab Awal (Root Cause)
                    </label>
                    <input type="text" name="root_cause" value="{{ old('root_cause') }}" placeholder="Contoh: Keausan bearing, baut kendor, oli habis" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Prioritas Penanganan <span class="text-rose-500">*</span>
                    </label>
                    <select name="priority" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>URGENT (Stop Produksi Segera)</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High (Prioritas Tinggi)</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium (Standar)</option>
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low (Dapat ditunda shift berikut)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 7: Penugasan Teknisi & Upload Foto Bukti Kerusakan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Teknisi Penanggung Jawab (PIC)
                    </label>
                    <select name="engineer_id" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="">-- Tugaskan Nanti (Antrean) --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ old('engineer_id') == $eng->id ? 'selected' : '' }}>
                                {{ $eng->name }} — {{ $eng->position ?? $eng->role_label }} ({{ $eng->assigned_area ?? 'Semua Area' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        <i class="fa-solid fa-camera mr-1 text-slate-400"></i> Foto Bukti Kerusakan (Sebelum Diperbaiki)
                    </label>
                    <input type="file" name="photo_before" accept="image/*" capture="environment" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                    <span class="text-[10px] text-slate-400 block mt-1">Bisa langsung gunakan kamera HP teknisi di lapangan.</span>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('corrective.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-md shadow-rose-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Simpan & Laporkan Kerusakan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
