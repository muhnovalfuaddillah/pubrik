@extends('layouts.app')

@section('title', 'Tambah Mesin / Peralatan Baru - PT. CANADA GREEN GATE')
@section('page_title', 'Tambah Mesin & Peralatan Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Form -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-6">
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
                    <i class="fa-solid fa-square-plus text-blue-600"></i>
                    <span>Registrasi Mesin & Aset Baru</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">Daftarkan mesin produksi, alat kalibrasi, atau peralatan proyek baru ke dalam sistem.</p>
            </div>
            <a href="{{ route('machines.index') }}" class="btn-press px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5 self-start sm:self-auto">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </div>

        <form method="POST" action="{{ route('machines.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Baris 1: Kode Mesin & Nomor Mesin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode Mesin <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code', $suggestedCode) }}" required placeholder="Contoh: MC-101 / CAL-007 / PRJ-009" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold focus:ring-2 focus:ring-blue-500 @error('code') border-rose-400 bg-rose-50/50 @enderror">
                    @error('code')
                        <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span>
                    @else
                        <span class="text-[10px] text-slate-400 mt-1 block">Kode unik identitas mesin (Saran otomatis: {{ $suggestedCode }})</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Mesin Fisik
                    </label>
                    <input type="text" name="machine_number" value="{{ old('machine_number') }}" placeholder="Contoh: P6-003, V063B, TAG-44" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">Nomor plat/tag fisik mesin (jika ada)</span>
                </div>
            </div>

            <!-- Baris 2: Nama Mesin & Divisi / Area Kerja -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Mesin / Peralatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Double-Sigma Mixer / Mesin Las 400A / Checkweigher" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 @error('name') border-rose-400 bg-rose-50/50 @enderror">
                    @error('name')
                        <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Divisi / Area Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="production_area" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-blue-500">
                        <option value="Saponification" {{ old('production_area') == 'Saponification' ? 'selected' : '' }}>1. Saponification (Pengolahan Sabun)</option>
                        <option value="Packing Line" {{ old('production_area') == 'Packing Line' ? 'selected' : '' }}>2. Packing Line (Pengemasan Produk)</option>
                        <option value="Kalibrasi" {{ old('production_area') == 'Kalibrasi' ? 'selected' : '' }}>3. Kalibrasi (Alat Ukur, Sensor & Timbangan)</option>
                        <option value="Tim Project" {{ old('production_area') == 'Tim Project' ? 'selected' : '' }}>4. Tim Project (Bangunan, Mengelas, Pintu & Sipil)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 3: Lokasi & Merek / Tipe Mesin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Lokasi / Line Produksi <span class="text-rose-500">*</span>
                    </label>
                    <input list="location-list" name="location" value="{{ old('location') }}" required placeholder="Pilih atau ketik lokasi (Contoh: Line A, Workshop, Lab QC)" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 @error('location') border-rose-400 bg-rose-50/50 @enderror">
                    <datalist id="location-list">
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}">
                        @endforeach
                    </datalist>
                    @error('location')
                        <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Merek & Tipe Mesin
                    </label>
                    <input type="text" name="brand_type" value="{{ old('brand_type') }}" placeholder="Contoh: ACMA 700 / Miller Maxstar / Mettler ME204" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Baris 4: Nomor Seri, Status Awal & Jam Operasi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Seri (S/N)
                    </label>
                    <input type="text" name="serial_number" value="{{ old('serial_number') }}" placeholder="Contoh: SN-88912401" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Status Awal Mesin <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-blue-500">
                        <option value="running" {{ old('status') == 'running' ? 'selected' : '' }}>Running (Beroperasi Normal)</option>
                        <option value="standby" {{ old('status') == 'standby' ? 'selected' : '' }}>Standby (Siaga)</option>
                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance (Sedang Dirawat)</option>
                        <option value="breakdown" {{ old('status') == 'breakdown' ? 'selected' : '' }}>Breakdown (Rusak)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jam Operasi Awal (Jam)
                    </label>
                    <input type="number" name="operating_hours" value="{{ old('operating_hours', 720) }}" min="0" placeholder="720" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Baris 5: Upload Foto Mesin -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                    Foto Fisik Mesin (Opsional)
                </label>
                <input type="file" name="photo" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700">
                <span class="text-[10px] text-slate-400 mt-1 block">Format: JPG, PNG, JPEG maksimal 8 MB</span>
            </div>

            <!-- Baris 6: Spesifikasi Teknis -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                    Spesifikasi & Identitas Teknis Lengkap
                </label>
                <textarea name="identity_specs" rows="4" placeholder="Masukkan rincian spesifikasi teknis mesin, motor penggerak, daya (kW), jenis gearbox, kapasitas, voltase 380V/220V, ukuran rantai/belt dsb..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs font-mono focus:ring-2 focus:ring-blue-500">{{ old('identity_specs') }}</textarea>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('machines.index') }}" class="btn-press px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black shadow-md shadow-blue-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan & Buat QR Mesin</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
