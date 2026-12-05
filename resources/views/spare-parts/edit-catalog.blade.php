@extends('layouts.app')

@section('title', 'Edit Katalog Spare Part - Engineering System')
@section('page_title', 'Edit Katalog Spare Part Gudang')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-xl shadow-md shadow-orange-500/30">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Edit Data Komponen Katalog</h2>
                <span class="text-xs text-slate-500">{{ $catalog->code }} &bull; {{ $catalog->name }}</span>
            </div>
        </div>
        <a href="{{ route('spare-parts.index', ['tab' => 'catalog']) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('spare-parts.update-catalog', $catalog->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Baris 1: Kode Part & Nama Komponen -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Kode Spare Part <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $catalog->code) }}" required class="w-full text-xs font-black bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-orange-700">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nama Part Komponen <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $catalog->name) }}" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 2: Kategori & Lokasi Rak -->
            @php
                $categories = [
                    'Bearing & Bushing',
                    'Belt & Rantai',
                    'Seal & O-Ring',
                    'Elektrikal & Sensor',
                    'Pneumatik & Valve',
                    'Pelumas & Kimia',
                    'Mekanis & Fastener',
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Kategori Komponen <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        @if(!in_array($catalog->category, $categories))
                            <option value="{{ $catalog->category }}" selected>{{ $catalog->category }}</option>
                        @endif
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $catalog->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Lokasi Rak Penyimpanan (Bin)</label>
                    <input type="text" name="location_bin" value="{{ old('location_bin', $catalog->location_bin) }}" placeholder="Contoh: Rak A-02 / Laci 05" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 3: Stok, Satuan & Batas Minimum -->
            @php
                $units = ['Pcs', 'Set', 'Liter', 'Roll', 'Meter', 'Box', 'Kg'];
                $currentUnit = old('unit', $catalog->unit);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Stok Fisik <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $catalog->stock) }}" min="0" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Satuan <span class="text-rose-500">*</span></label>
                    <select name="unit" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        @if(!collect($units)->contains(fn($u) => strcasecmp($u, $currentUnit) === 0))
                            <option value="{{ $currentUnit }}" selected>{{ $currentUnit }}</option>
                        @endif
                        @foreach($units as $u)
                            <option value="{{ $u }}" {{ strcasecmp($currentUnit, $u) === 0 ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Batas Minimum Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="minimum_stock" value="{{ old('minimum_stock', $catalog->minimum_stock) }}" min="0" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                <button type="button" onclick="if(confirm('Hapus komponen {{ $catalog->name }} ({{ $catalog->code }}) dari katalog?')){ document.getElementById('delete-catalog-form').submit(); }" class="btn-press px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 text-xs font-bold border border-rose-200 transition-all inline-flex items-center space-x-1.5">
                    <i class="fa-solid fa-trash"></i>
                    <span>Hapus Katalog</span>
                </button>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('spare-parts.index', ['tab' => 'catalog']) }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Batal
                    </a>
                    <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold shadow-md shadow-orange-600/30 flex items-center space-x-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Katalog</span>
                    </button>
                </div>
            </div>
        </form>
        <form id="delete-catalog-form" method="POST" action="{{ route('spare-parts.destroy-catalog', $catalog->id) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>

</div>
@endsection
