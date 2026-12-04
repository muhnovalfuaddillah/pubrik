@extends('layouts.app')

@section('title', 'History Per Mesin - Engineering System')
@section('page_title', 'History Per Mesin (Buku Log)')

@section('content')
<div class="space-y-6">

    <!-- Header & Keterangan -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-clock-rotate-left text-violet-600"></i>
                <span>Riwayat & Buku Log Per Mesin Pabrik</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Pilih mesin untuk menelusuri rekam jejak lengkap: riwayat inspeksi checklist harian/bulanan/tahunan, tiket kerusakan, jadwal preventive, penggantian part komponen, serta perhitungan otomatis MTBF & MTTR.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('scan.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-extrabold shadow-md shadow-violet-600/30 flex items-center space-x-2">
                <i class="fa-solid fa-qrcode"></i>
                <span>Scan QR Langsung Buka History</span>
            </a>
        </div>
    </div>

    <!-- FILTER PENCARIAN MESIN -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('history.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Cari Nama / Kode / Lokasi:</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mesin, misal: Plodder, ACMA, Kosky..." class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Area Produksi:</label>
                <select name="area" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="all">Semua Area (86 Mesin)</option>
                    <option value="Saponification" {{ request('area') === 'Saponification' ? 'selected' : '' }}>Saponification</option>
                    <option value="Packing Line" {{ request('area') === 'Packing Line' ? 'selected' : '' }}>Packing Line</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="btn-press flex-1 py-2 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold text-center">
                    <i class="fa-solid fa-search mr-1"></i> Cari Mesin
                </button>
                <a href="{{ route('history.index') }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- GRID MESIN DENGAN INDIKATOR AKTIVITAS LENGKAP -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($machines as $machine)
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <!-- Header Kartu Mesin -->
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <span class="px-2 py-0.5 rounded bg-violet-50 text-violet-700 font-extrabold text-[10px] tracking-wider border border-violet-200">{{ $machine->code }}</span>
                            <h3 class="font-extrabold text-sm text-slate-900 mt-1 leading-snug">{{ $machine->name }}</h3>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-black {{ $machine->status_badge['class'] }}">
                            {{ $machine->status_badge['label'] }}
                        </span>
                    </div>

                    <div class="text-xs text-slate-500 space-y-1 mb-4">
                        <div class="flex items-center space-x-1.5">
                            <i class="fa-solid fa-industry text-slate-400 w-4 text-center"></i>
                            <span>{{ $machine->production_area }}</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <i class="fa-solid fa-location-dot text-slate-400 w-4 text-center"></i>
                            <span>{{ $machine->location }}</span>
                        </div>
                    </div>

                    <!-- Mini Statistik Log Aktivitas -->
                    <div class="grid grid-cols-4 gap-1.5 py-2.5 px-3 bg-slate-50 rounded-2xl border border-slate-200/70 text-center mb-4">
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold block">Ceklis</span>
                            <span class="text-xs font-extrabold text-emerald-600">{{ $machine->checklists_count }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold block">Rusak</span>
                            <span class="text-xs font-extrabold text-rose-600">{{ $machine->repairs_count }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold block">Part</span>
                            <span class="text-xs font-extrabold text-amber-600">{{ $machine->spare_parts_count }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold block">PM</span>
                            <span class="text-xs font-extrabold text-blue-600">{{ $machine->preventive_schedules_count }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Buka Buku Log Lengkap -->
                <div class="pt-2 border-t border-slate-100 flex items-center space-x-2">
                    <a href="{{ route('history.show', $machine->id) }}" class="btn-press flex-1 py-2 px-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-extrabold text-center shadow-sm">
                        Buka Riwayat Lengkap &rarr;
                    </a>
                    <a href="{{ route('machines.show', $machine->id) }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold" title="Detail Master Data Mesin">
                        <i class="fa-solid fa-gears"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-xs text-slate-400 font-bold bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-magnifying-glass text-slate-300 text-3xl mb-2 block"></i>
                Tidak ditemukan mesin yang cocok dengan kueri pencarian Anda.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="px-2">
        {{ $machines->links() }}
    </div>

</div>
@endsection
