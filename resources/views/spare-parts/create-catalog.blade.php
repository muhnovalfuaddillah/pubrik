@extends('layouts.app')

@section('title', 'Tambah Katalog Spare Part - Engineering System')
@section('page_title', 'Tambah Katalog Spare Part Gudang')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-xl shadow-md shadow-orange-500/30">
                <i class="fa-solid fa-boxes-packing"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Formulir Katalog Komponen Baru</h2>
                <span class="text-xs text-slate-500">Daftarkan komponen standar pabrik untuk pemotongan stok otomatis saat reparasi.</span>
            </div>
        </div>
        <a href="{{ route('spare-parts.index') }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('spare-parts.store-catalog') }}" class="space-y-4">
            @csrf

            <!-- Baris 1: Kode Part & Nama Komponen -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Kode Spare Part <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: BRG-6205-2RS" required class="w-full text-xs font-black bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-orange-700">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nama Part Komponen <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Deep Groove Ball Bearing 6205" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 2: Kategori & Lokasi Rak -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Kategori Komponen <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Bearing & Bushing">Bearing & Bushing</option>
                        <option value="Belt & Rantai">Belt & Rantai</option>
                        <option value="Seal & O-Ring">Seal & O-Ring</option>
                        <option value="Elektrikal & Sensor">Elektrikal & Sensor</option>
                        <option value="Pneumatik & Valve">Pneumatik & Valve</option>
                        <option value="Pelumas & Kimia">Pelumas & Oli</option>
                        <option value="Mekanis & Fastener">Mekanis & Fastener</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Lokasi Rak Penyimpanan (Bin)</label>
                    <input type="text" name="location_bin" value="{{ old('location_bin') }}" placeholder="Contoh: Rak A-02 / Laci 05" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 3: Stok Awal, Satuan & Batas Minimum -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Stok Awal Fisik <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Satuan <span class="text-rose-500">*</span></label>
                    <select name="unit" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Pcs">Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Liter">Liter</option>
                        <option value="Roll">Roll</option>
                        <option value="Meter">Meter</option>
                        <option value="Box">Box</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Batas Minimum Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="minimum_stock" value="{{ old('minimum_stock', 2) }}" min="0" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 4: Harga Satuan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', 50000) }}" min="0" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('spare-parts.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold shadow-md shadow-orange-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Katalog Part</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
