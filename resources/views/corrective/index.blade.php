@extends('layouts.app')

@section('title', 'Corrective Maintenance - Engineering System')
@section('page_title', 'Corrective Maintenance (Kerusakan & Perbaikan)')

@section('content')
<div class="space-y-6">

    <!-- Header & Ringkasan -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-wrench text-rose-600"></i>
                <span>{{ __('Tiket Perbaikan & Kerusakan Mesin') }}</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Pencatatan gangguan mesin pabrik, durasi perbaikan otomatis, downtime, penggantian part, hingga verifikasi supervisor.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('corrective.create') }}" class="btn-press px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-md shadow-rose-600/30 flex items-center space-x-2">
                <i class="fa-solid fa-circle-plus"></i>
                <span>{{ __('+ BUAT LAPORAN KERUSAKAN') }}</span>
            </a>
        </div>
    </div>

    <!-- METRIK STATISTIK CORRECTIVE -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Total Tiket</span>
            <span class="text-2xl font-black text-slate-900 mt-0.5 block">{{ $stats['total'] }}</span>
            <span class="text-[10px] text-slate-500 font-medium">Sepanjang Operasional</span>
        </div>
        <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 shadow-xs">
            <span class="text-[10px] text-rose-600 font-extrabold uppercase tracking-wider block">Sedang Rusak / Open</span>
            <span class="text-2xl font-black text-rose-700 mt-0.5 block">{{ $stats['open'] }}</span>
            <span class="text-[10px] text-rose-600 font-medium">Perlu Penanganan Segera</span>
        </div>
        <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-xs">
            <span class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider block">Selesai Diperbaiki</span>
            <span class="text-2xl font-black text-emerald-700 mt-0.5 block">{{ $stats['completed'] }}</span>
            <span class="text-[10px] text-emerald-600 font-medium">Mesin Berjalan Normal</span>
        </div>
        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-xs">
            <span class="text-[10px] text-amber-700 font-extrabold uppercase tracking-wider block">Total Downtime</span>
            <span class="text-2xl font-black text-amber-800 mt-0.5 block">{{ $stats['total_downtime_hours'] }} <span class="text-xs font-bold">Jam</span></span>
            <span class="text-[10px] text-amber-700 font-medium">Hitung Durasi Otomatis</span>
        </div>
        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-xs col-span-2 lg:col-span-1">
            <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-wider block">Rata-rata Durasi (MTTR)</span>
            <span class="text-2xl font-black text-blue-800 mt-0.5 block">{{ $stats['avg_repair_hours'] }} <span class="text-xs font-bold">Jam</span></span>
            <span class="text-[10px] text-blue-600 font-medium">Kecepatan Teknisi</span>
        </div>
    </div>

    <!-- FILTER PENCARIAN -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('corrective.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <!-- Status -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Status Perbaikan:</label>
                <select name="status" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="reported" {{ request('status') === 'reported' ? 'selected' : '' }}>Dilaporkan (Baru)</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="pending_parts" {{ request('status') === 'pending_parts' ? 'selected' : '' }}>Menunggu Spare Part</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai Diperbaiki</option>
                </select>
            </div>

            <!-- Severity -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tingkat Kerusakan:</label>
                <select name="damage_severity" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Tingkat</option>
                    <option value="Ringan" {{ request('damage_severity') === 'Ringan' ? 'selected' : '' }}>Ringan</option>
                    <option value="Sedang" {{ request('damage_severity') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Berat" {{ request('damage_severity') === 'Berat' ? 'selected' : '' }}>Berat</option>
                </select>
            </div>

            <!-- Area -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Area Produksi:</label>
                <select name="area" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Area</option>
                    <option value="Saponification" {{ request('area') === 'Saponification' ? 'selected' : '' }}>Saponification</option>
                    <option value="Packing Line" {{ request('area') === 'Packing Line' ? 'selected' : '' }}>Packing Line</option>
                    <option value="Kalibrasi" {{ request('area') === 'Kalibrasi' ? 'selected' : '' }}>Kalibrasi</option>
                    <option value="Tim Project" {{ request('area') === 'Tim Project' ? 'selected' : '' }}>Tim Project</option>
                </select>
            </div>

            <!-- Mesin -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Pilih Mesin:</label>
                <select name="machine_id" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Mesin (86)</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" {{ request('machine_id') == $m->id ? 'selected' : '' }}>{{ $m->code }} - {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="btn-press flex-1 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold text-center">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                <a href="{{ route('corrective.index') }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- TABEL DATA KERUSAKAN & PERBAIKAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                Daftar Riwayat Corrective Maintenance ({{ $repairs->total() }})
            </span>
            <span class="text-[11px] text-slate-400 font-medium">Halaman {{ $repairs->currentPage() }} dari {{ $repairs->lastPage() }}</span>
        </div>

        @if($repairs->isEmpty())
            <div class="py-12 text-center text-xs text-slate-400 font-bold">
                <i class="fa-solid fa-clipboard-check text-emerald-500 text-3xl mb-2 block"></i>
                Tidak ada tiket kerusakan yang cocok dengan filter yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="py-3 px-4">No. Tiket & Tanggal</th>
                            <th class="py-3 px-4">Mesin & Area</th>
                            <th class="py-3 px-4">Keluhan & Tingkat</th>
                            <th class="py-3 px-4">Teknisi PIC</th>
                            <th class="py-3 px-4 text-center">Durasi / Downtime</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($repairs as $repair)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- No Tiket & Waktu -->
                                <td class="py-3.5 px-4">
                                    <span class="font-black text-blue-600 block">{{ $repair->ticket_number }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">
                                        {{ $repair->reported_at ? $repair->reported_at->format('d M Y, H:i') : '-' }}
                                    </span>
                                </td>

                                <!-- Mesin -->
                                <td class="py-3.5 px-4">
                                    <span class="font-extrabold text-slate-900 block leading-tight">{{ $repair->machine?->name }}</span>
                                    <div class="flex items-center space-x-1.5 mt-0.5">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-bold text-[9px]">{{ $repair->machine?->code }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $repair->machine?->production_area }}</span>
                                    </div>
                                </td>

                                <!-- Masalah & Tingkat -->
                                <td class="py-3.5 px-4 max-w-xs">
                                    <span class="font-bold text-slate-800 block truncate">{{ $repair->title }}</span>
                                    <div class="flex items-center space-x-1.5 mt-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black {{ $repair->severity_badge['class'] }}">
                                            {{ $repair->severity_badge['label'] }}
                                        </span>
                                        <span class="text-[10px] text-slate-500 font-semibold">{{ $repair->damage_type ?? 'Mekanis' }}</span>
                                    </div>
                                </td>

                                <!-- Teknisi -->
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $repair->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                                    @if($repair->verified_by_id)
                                        <span class="text-[9px] text-emerald-600 font-bold flex items-center mt-0.5">
                                            <i class="fa-solid fa-check-double mr-1"></i> Diverifikasi SPV
                                        </span>
                                    @endif
                                </td>

                                <!-- Durasi & Downtime Otomatis -->
                                <td class="py-3.5 px-4 text-center">
                                    @if($repair->duration_minutes)
                                        <span class="font-black text-slate-900 block">{{ $repair->duration_minutes }} Menit</span>
                                        <span class="text-[10px] text-amber-700 font-bold">({{ $repair->downtime_hours }} Jam)</span>
                                    @else
                                        <span class="text-[10px] text-slate-400 font-bold">Sedang Berjalan</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ $repair->status_badge['class'] }}">
                                        {{ $repair->status_badge['label'] }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('corrective.show', $repair->id) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold transition-all inline-block">
                                        Detail & Update
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $repairs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
