@extends('layouts.app')

@section('title', 'Edit Mesin: ' . $machine->name . ' - PT. CANADA GREEN GATE')
@section('page_title', 'Edit Data Mesin: ' . $machine->code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Form -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-6">
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <span class="font-mono text-xs font-black text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded border border-blue-200">
                        {{ $machine->code }}
                    </span>
                    <span class="text-xs font-bold text-slate-500">
                        {{ $machine->production_area }} &bull; {{ $machine->location }}
                    </span>
                </div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
                    <i class="fa-solid fa-pen-to-square text-blue-600"></i>
                    <span>Edit Informasi Mesin & Aset</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">Perbarui identitas fisik, divisi penempatan, status operasional, atau spesifikasi teknis.</p>
            </div>
            <a href="{{ route('machines.show', $machine->id) }}" class="btn-press px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5 self-start sm:self-auto">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Detail</span>
            </a>
        </div>

        <form method="POST" action="{{ route('machines.update', $machine->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Baris 1: Kode Mesin & Nomor Mesin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode Mesin <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code', $machine->code) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold focus:ring-2 focus:ring-blue-500 @error('code') border-rose-400 bg-rose-50/50 @enderror">
                    @error('code')
                        <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Mesin Fisik
                    </label>
                    <input type="text" name="machine_number" value="{{ old('machine_number', $machine->machine_number) }}" placeholder="Contoh: P6-003, V063B" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Baris 2: Nama Mesin & Divisi / Area Kerja -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Mesin / Peralatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $machine->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 @error('name') border-rose-400 bg-rose-50/50 @enderror">
                    @error('name')
                        <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Divisi / Area Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="production_area" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-blue-500">
                        <option value="Saponification" {{ old('production_area', $machine->production_area) == 'Saponification' ? 'selected' : '' }}>1. Saponification (Pengolahan Sabun)</option>
                        <option value="Packing Line" {{ old('production_area', $machine->production_area) == 'Packing Line' ? 'selected' : '' }}>2. Packing Line (Pengemasan Produk)</option>
                        <option value="Kalibrasi" {{ old('production_area', $machine->production_area) == 'Kalibrasi' ? 'selected' : '' }}>3. Kalibrasi (Alat Ukur, Sensor & Timbangan)</option>
                        <option value="Tim Project" {{ old('production_area', $machine->production_area) == 'Tim Project' ? 'selected' : '' }}>4. Tim Project (Bangunan, Mengelas, Pintu & Sipil)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 3: Lokasi & Merek / Tipe Mesin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Lokasi / Line Produksi <span class="text-rose-500">*</span>
                    </label>
                    <input list="location-list" name="location" value="{{ old('location', $machine->location) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 @error('location') border-rose-400 bg-rose-50/50 @enderror">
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
                    <input type="text" name="brand_type" value="{{ old('brand_type', $machine->brand_type) }}" placeholder="Contoh: ACMA 700 / Miller / Mettler" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Baris 4: Nomor Seri, Status & Jam Operasi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Seri (S/N)
                    </label>
                    <input type="text" name="serial_number" value="{{ old('serial_number', $machine->serial_number) }}" placeholder="Contoh: SN-88912401" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Status Mesin <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-blue-500">
                        <option value="running" {{ old('status', $machine->status) == 'running' ? 'selected' : '' }}>Running (Beroperasi Normal)</option>
                        <option value="standby" {{ old('status', $machine->status) == 'standby' ? 'selected' : '' }}>Standby (Siaga)</option>
                        <option value="maintenance" {{ old('status', $machine->status) == 'maintenance' ? 'selected' : '' }}>Maintenance (Sedang Dirawat)</option>
                        <option value="breakdown" {{ old('status', $machine->status) == 'breakdown' ? 'selected' : '' }}>Breakdown (Rusak)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jam Operasi (Running Hours)
                    </label>
                    <input type="number" name="operating_hours" value="{{ old('operating_hours', $machine->operating_hours) }}" min="0" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Baris 5: Ganti Foto Mesin -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti Foto Mesin (Opsional)
                </label>
                @if($machine->photo)
                    <div class="mb-2 flex items-center space-x-3 p-2 bg-slate-50 rounded-xl border border-slate-200">
                        <img src="{{ route('media.show', ['path' => ltrim($machine->photo, '/')]) }}" alt="Foto Mesin" class="w-12 h-12 object-cover rounded-lg border border-slate-200">
                        <span class="text-xs text-slate-500 font-semibold">Foto saat ini tersimpan di server. Pilih file baru untuk menggantinya.</span>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700">
            </div>

            <!-- Baris 6: Spesifikasi Teknis -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                    Spesifikasi & Identitas Teknis Lengkap
                </label>
                <textarea name="identity_specs" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs font-mono focus:ring-2 focus:ring-blue-500">{{ old('identity_specs', $machine->identity_specs) }}</textarea>
            </div>

            <!-- Tombol Aksi Bawah: Hapus & Simpan -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus mesin {{ $machine->name }} ({{ $machine->code }})? Semua riwayat kerusakan, checklist dan jadwal preventive akan dihapus secara permanen.')){ document.getElementById('delete-machine-form').submit(); }" class="btn-press px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-trash"></i>
                    <span>Hapus Mesin Ini</span>
                </button>

                <div class="flex items-center space-x-2.5 justify-end">
                    <a href="{{ route('machines.show', $machine->id) }}" class="btn-press px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Batal
                    </a>
                    <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black shadow-md shadow-blue-600/30 flex items-center space-x-2">
                        <i class="fa-solid fa-save"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Hidden Delete Form -->
        <form id="delete-machine-form" method="POST" action="{{ route('machines.destroy', $machine->id) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>

</div>
@endsection
