@extends('layouts.app')

@section('title', 'Edit Catatan Penggantian Spare Part')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider block mb-0.5">{{ __('Log Komponen') }}</span>
                <h1 class="text-xl font-extrabold text-slate-900">Edit Catatan Penggantian Spare Part</h1>
            </div>
            <a href="{{ route('spare-parts.index', ['tab' => 'usage']) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                &larr; {{ __('Batal') }}
            </a>
        </div>

        <form method="POST" action="{{ route('spare-parts.update', $part->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Baris 1: Mesin & Tiket Perbaikan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Pilih Mesin Yang Dipasang Part') }} *</label>
                    <select name="machine_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                        @foreach($machines as $m)
                            <option value="{{ $m->id }}" {{ old('machine_id', $part->machine_id) == $m->id ? 'selected' : '' }}>
                                {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Terkait Tiket Perbaikan (Opsional)') }}</label>
                    <select name="repair_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('Tidak Terkait Tiket / Penggantian Mandiri') }} --</option>
                        @foreach($repairs as $r)
                            <option value="{{ $r->id }}" {{ old('repair_id', $part->repair_id) == $r->id ? 'selected' : '' }}>
                                {{ $r->ticket_number }} - {{ $r->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 2: Nama Part & Kode Part -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Nama Part / Komponen') }} *</label>
                    <input type="text" name="part_name" value="{{ old('part_name', $part->part_name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Kode / Nomor Part') }}</label>
                    <input type="text" name="part_code" value="{{ old('part_code', $part->part_code) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <!-- Baris 3: Quantity & Satuan -->
            @php
                $units = ['pcs', 'set', 'liter', 'meter', 'kg', 'roll', 'box'];
                $currentUnit = old('unit', $part->unit);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Jumlah (Quantity)') }} *</label>
                    <input type="number" step="0.1" name="quantity" value="{{ old('quantity', $part->quantity) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm font-bold focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Satuan') }} *</label>
                    <select name="unit" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                        @if(!collect($units)->contains(fn($u) => strcasecmp($u, $currentUnit) === 0))
                            <option value="{{ $currentUnit }}" selected>{{ $currentUnit }}</option>
                        @endif
                        @foreach($units as $u)
                            <option value="{{ $u }}" {{ strcasecmp($currentUnit, $u) === 0 ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 4: Tanggal Penggantian & Teknisi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Tanggal Penggantian') }} *</label>
                    <input type="date" name="replaced_date" value="{{ old('replaced_date', $part->replaced_date ? $part->replaced_date->format('Y-m-d') : date('Y-m-d')) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Teknisi Pemasang') }}</label>
                    <select name="user_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ old('user_id', $part->user_id) == $eng->id ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->role }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Catatan Tambahan') }}</label>
                <textarea name="notes" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:ring-2 focus:ring-sky-500">{{ old('notes', $part->notes) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <button type="button" onclick="if(confirm('Hapus catatan penggantian {{ $part->part_name }}?')){ document.getElementById('delete-part-form').submit(); }" class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-bold text-sm border border-rose-200 transition-all inline-flex items-center space-x-1.5">
                    <i class="fa-solid fa-trash"></i>
                    <span>Hapus</span>
                </button>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('spare-parts.index', ['tab' => 'usage']) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">{{ __('Batal') }}</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-md transition-all">
                        Simpan Perubahan Part
                    </button>
                </div>
            </div>
        </form>
        <form id="delete-part-form" method="POST" action="{{ route('spare-parts.destroy', $part->id) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
