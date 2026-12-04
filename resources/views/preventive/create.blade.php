@extends('layouts.app')

@section('title', 'Jadwalkan Perawatan Preventif Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-sky-600 uppercase tracking-wider block mb-0.5">Penjadwalan PM</span>
                <h1 class="text-xl font-extrabold text-slate-900">Tambah Jadwal Perawatan Preventif</h1>
            </div>
            <a href="{{ $selectedMachine ? route('machines.show', $selectedMachine->id) : route('preventive.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                &larr; Batal
            </a>
        </div>

        <form method="POST" action="{{ route('preventive.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pilih Mesin Target *</label>
                    <select name="machine_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Mesin Pabrik --</option>
                        @foreach($machines as $m)
                            <option value="{{ $m->id }}" {{ (old('machine_id', $selectedMachine?->id) == $m->id) ? 'selected' : '' }}>
                                {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Teknisi PIC Yang Bertanggung Jawab</label>
                    <select name="engineer_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ old('engineer_id') == $eng->id ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->specialization }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Kegiatan Preventif *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Penggantian Oli Gearbox Rossi & Greasing Bearing Motor" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Frekuensi Perawatan *</label>
                    <select name="frequency" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-sky-500">
                        <option value="daily">Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly" selected>Bulanan</option>
                        <option value="quarterly">3 Bulanan (Quarterly)</option>
                        <option value="semi_annual">6 Bulanan</option>
                        <option value="yearly">Tahunan (Overhaul)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Jadwal Pelaksanaan *</label>
                    <input type="date" name="scheduled_date" value="{{ old('scheduled_date', date('Y-m-d', strtotime('+3 days'))) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Awal</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold focus:ring-2 focus:ring-sky-500">
                        <option value="scheduled" selected>Terjadwal (Scheduled)</option>
                        <option value="in_progress">Sedang Dikerjakan</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('preventive.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm shadow-md transition-all">
                    Simpan Jadwal Preventif
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
