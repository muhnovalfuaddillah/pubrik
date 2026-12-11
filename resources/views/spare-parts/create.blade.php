@extends('layouts.app')

@section('title', __('Catat Penggantian Spare Part Baru'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider block mb-0.5">{{ __('Log Komponen') }}</span>
                <h1 class="text-xl font-extrabold text-slate-900">{{ __('Catat Penggantian Part Komponen') }}</h1>
            </div>
            <a href="{{ $selectedMachine ? route('machines.show', $selectedMachine->id) : route('spare-parts.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                &larr; {{ __('Batal') }}
            </a>
        </div>

        <form method="POST" action="{{ route('spare-parts.store') }}" class="space-y-4">
            @csrf

            <!-- Baris 1: Mesin & Tiket Perbaikan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Pilih Mesin Yang Dipasang Part') }} *</label>
                    <select name="machine_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('Pilih Mesin Pabrik') }} --</option>
                        @foreach($machines as $m)
                            <option value="{{ $m->id }}" {{ (old('machine_id', $selectedMachine?->id) == $m->id) ? 'selected' : '' }}>
                                {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Terkait Tiket Perbaikan (Opsional)') }}</label>
                    <select name="repair_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('Tidak Terkait Tiket / Penggantian Mandiri') }} --</option>
                        @if(isset($repairs))
                            @foreach($repairs as $r)
                                <option value="{{ $r->id }}" {{ (old('repair_id', $repairId ?? request('repair_id')) == $r->id) ? 'selected' : '' }}>
                                    {{ $r->ticket_number }} - {{ $r->title }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <!-- Baris Tambahan: Pilih dari Katalog Stok Gudang (Opsional) -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase">{{ __('Ambil Dari Katalog Stok Spare Part (Opsional)') }}</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="catalogSearchBox" placeholder="Ketik nama atau kode part untuk filter pilihan katalog..." class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>
                <select id="catalog_selector" name="catalog_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500">
                    <option value="">-- {{ __('Input Manual / Tidak Mengurangi Stok Katalog') }} --</option>
                    @if(isset($catalogs))
                        @foreach($catalogs as $cat)
                            <option value="{{ $cat->id }}" 
                                    data-name="{{ $cat->name }}" 
                                    data-code="{{ $cat->code }}" 
                                    data-unit="{{ $cat->unit }}" 
                                    {{ old('catalog_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->code }} - {{ $cat->name }} ({{ __('Stok:') }} {{ $cat->stock }} {{ $cat->unit }})
                            </option>
                        @endforeach
                    @endif
                </select>
                <p class="text-[11px] text-slate-400 mt-1 italic">{{ __('Memilih katalog akan otomatis mengisi nama part, kode, satuan, dan mengurangi stok gudang saat disimpan.') }}</p>
            </div>

            <!-- Baris 2: Nama Part & Kode Part -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Nama Part / Komponen') }} *</label>
                    <input type="text" id="part_name" name="part_name" value="{{ old('part_name') }}" required placeholder="Contoh: Bearing SKF 6205-2RS, V-Belt B-52" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Kode / Nomor Part') }}</label>
                    <input type="text" id="part_code" name="part_code" value="{{ old('part_code') }}" placeholder="Contoh: BRG-6205, BLT-B52" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <!-- Baris 3: Quantity & Satuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Jumlah (Quantity)') }} *</label>
                    <input type="number" step="0.1" name="quantity" value="{{ old('quantity', 1) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm font-bold focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Satuan') }} *</label>
                    <select id="part_unit" name="unit" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                        <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>pcs</option>
                        <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>set</option>
                        <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>liter</option>
                        <option value="meter" {{ old('unit') == 'meter' ? 'selected' : '' }}>meter</option>
                        <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="roll" {{ old('unit') == 'roll' ? 'selected' : '' }}>roll</option>
                    </select>
                </div>
            </div>

            <!-- Baris 4: Tanggal Penggantian & Teknisi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Tanggal Penggantian') }} *</label>
                    <input type="date" name="replaced_date" value="{{ old('replaced_date', date('Y-m-d')) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Teknisi Pemasang') }}</label>
                    <select name="user_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ (old('user_id', auth()->id()) == $eng->id) ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->role }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Catatan Tambahan') }}</label>
                <textarea name="notes" rows="2" placeholder="{{ __('Keterangan kondisi part lama atau masa garansi...') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:ring-2 focus:ring-sky-500">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('spare-parts.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">{{ __('Batal') }}</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-md transition-all">
                    {{ __('Simpan Catatan Part') }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const catalogSelect = document.getElementById('catalog_selector');
    const partName = document.getElementById('part_name');
    const partCode = document.getElementById('part_code');
    const partUnit = document.getElementById('part_unit');
    const catalogSearch = document.getElementById('catalogSearchBox');

    if (catalogSearch && catalogSelect) {
        const allCatOpts = Array.from(catalogSelect.options).map(opt => ({
            value: opt.value,
            text: opt.textContent,
            name: opt.dataset.name || '',
            code: opt.dataset.code || '',
            unit: opt.dataset.unit || '',
        }));
        catalogSearch.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            const currentVal = catalogSelect.value;
            catalogSelect.innerHTML = '';
            allCatOpts.forEach(item => {
                if (!item.value || q === '' || item.text.toLowerCase().includes(q)) {
                    const o = document.createElement('option');
                    o.value = item.value;
                    o.textContent = item.text;
                    if (item.name) o.dataset.name = item.name;
                    if (item.code) o.dataset.code = item.code;
                    if (item.unit) o.dataset.unit = item.unit;
                    if (item.value === currentVal) o.selected = true;
                    catalogSelect.appendChild(o);
                }
            });
        });
    }

    if (catalogSelect) {
        catalogSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                if (opt.dataset.name) partName.value = opt.dataset.name;
                if (opt.dataset.code) partCode.value = opt.dataset.code;
                if (opt.dataset.unit) partUnit.value = opt.dataset.unit.toLowerCase();
            }
        });
    }
});
</script>
@endsection
