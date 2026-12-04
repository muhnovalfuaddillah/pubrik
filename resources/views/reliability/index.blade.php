@extends('layouts.app')

@section('title', 'MTBF, MTTR & Downtime - Engineering System')
@section('page_title', 'Monitoring Keandalan Mesin (MTBF, MTTR & Downtime)')

@section('content')
<div class="space-y-6">

    <!-- Header & Deskripsi Formula -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-chart-line text-emerald-600"></i>
                <span>Monitoring Keandalan Pabrik (Reliability Engineering)</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Semua metrik dihitung otomatis dari log aktivitas perbaikan. Tidak ada penginputan manual angka MTBF atau MTTR.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('reports.index', ['type' => 'reliability']) }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-file-export"></i>
                <span>Export Laporan</span>
            </a>
        </div>
    </div>

    <!-- FILTER PARAMETER (AREA, MESIN, TAHUN, BULAN) -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('reliability.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <!-- Area -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Area Produksi:</label>
                <select name="area" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="all">Semua Area</option>
                    <option value="Saponification" {{ $area === 'Saponification' ? 'selected' : '' }}>Saponification</option>
                    <option value="Packing Line" {{ $area === 'Packing Line' ? 'selected' : '' }}>Packing Line</option>
                    <option value="Kalibrasi" {{ $area === 'Kalibrasi' ? 'selected' : '' }}>Kalibrasi</option>
                    <option value="Tim Project" {{ $area === 'Tim Project' ? 'selected' : '' }}>Tim Project</option>
                </select>
            </div>

            <!-- Mesin -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Pilih Mesin:</label>
                <select name="machine_id" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Mesin (86)</option>
                    @foreach($allMachines as $m)
                        <option value="{{ $m->id }}" {{ $machineId == $m->id ? 'selected' : '' }}>{{ $m->code }} - {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tahun -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun:</label>
                <select name="year" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    @for($y = date('Y'); $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <!-- Bulan -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Bulan:</label>
                <select name="month" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Bulan (Setahun Penuh)</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex items-center space-x-2">
                <button type="submit" class="btn-press flex-1 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold text-center">
                    <i class="fa-solid fa-chart-simple mr-1"></i> Hitung Metrik
                </button>
                <a href="{{ route('reliability.index') }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- 4 KARTU METRIK UTAMA KEANDALAN (SESUAI SPESIFIKASI USER) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- 1. MTBF -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-emerald-700 uppercase tracking-wider">MTBF</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-clock"></i>
                </span>
            </div>
            <div>
                <span class="text-3xl font-black text-slate-900 block tracking-tight">{{ $metrics['mtbf_hours'] }} <span class="text-xs font-bold text-slate-400">Jam</span></span>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Rata-rata waktu antar kerusakan</span>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400">
                Formula: (Jam Operasi - Downtime) / Frekuensi
            </div>
        </div>

        <!-- 2. MTTR -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-blue-700 uppercase tracking-wider">MTTR</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-stopwatch"></i>
                </span>
            </div>
            <div>
                <span class="text-3xl font-black text-slate-900 block tracking-tight">{{ $metrics['mttr_hours'] }} <span class="text-xs font-bold text-slate-400">Jam</span></span>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Rata-rata durasi perbaikan ({{ $metrics['mttr_minutes'] }} Menit)</span>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400">
                Formula: Total Downtime / Frekuensi Rusak
            </div>
        </div>

        <!-- 3. Downtime -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-amber-700 uppercase tracking-wider">DOWNTIME</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-power-off"></i>
                </span>
            </div>
            <div>
                <span class="text-3xl font-black text-slate-900 block tracking-tight">{{ $metrics['total_downtime_hours'] }} <span class="text-xs font-bold text-slate-400">Jam</span></span>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Total waktu mesin berhenti operasi</span>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400">
                Ketersediaan: <strong>{{ $metrics['availability_rate'] }}%</strong>
            </div>
        </div>

        <!-- 4. Kerusakan (Frekuensi) -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider">KERUSAKAN</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </span>
            </div>
            <div>
                <span class="text-3xl font-black text-slate-900 block tracking-tight">{{ $metrics['breakdown_count'] }} <span class="text-xs font-bold text-slate-400">Kali</span></span>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Frekuensi gangguan mesin terjadi</span>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400">
                Penyelesaian Tiket: 100% Tercatat
            </div>
        </div>

    </div>

    <!-- 2 GRAFIK TREN KEANDALAN BULANAN (CHART.JS) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Grafik 1: Downtime & Frekuensi Kerusakan -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900">Grafik Downtime (Jam) & Frekuensi Kerusakan</h3>
                    <span class="text-xs text-slate-400 font-medium">Tren 12 Bulan Tahun {{ $year }}</span>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="downtimeChart"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Tren MTBF & MTTR -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900">Grafik Keandalan MTBF vs MTTR</h3>
                    <span class="text-xs text-slate-400 font-medium">Perbandingan Waktu Antar Rusak & Kecepatan Perbaikan</span>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="mtbfChart"></canvas>
            </div>
        </div>

    </div>

    <!-- TABEL TOP BAD ACTOR MESIN (DOWNTIME TERTINGGI) -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-sm text-slate-900">Peringkat Downtime & Keandalan Mesin (Top Bad Actors)</h3>
                <span class="text-xs text-slate-400">Urutan mesin dengan total waktu berhenti tertinggi untuk prioritas preventive overhaul.</span>
            </div>
            <span class="text-xs font-bold text-slate-500">{{ $machines->count() }} Mesin Dianalisis</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Peringkat</th>
                        <th class="py-3 px-4">Kode & Nama Mesin</th>
                        <th class="py-3 px-4">Area & Lokasi</th>
                        <th class="py-3 px-4 text-center">Frekuensi Kerusakan</th>
                        <th class="py-3 px-4 text-center">Total Downtime</th>
                        <th class="py-3 px-4 text-center">MTTR (Perbaikan)</th>
                        <th class="py-3 px-4 text-center">MTBF (Keandalan)</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($machines->take(15) as $index => $m)
                        <tr class="hover:bg-slate-50/80 transition-colors {{ $m['breakdown_count'] > 0 ? 'bg-rose-50/20' : '' }}">
                            <td class="py-3.5 px-4 font-black {{ $index < 3 ? 'text-rose-600' : 'text-slate-500' }}">
                                #{{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-black text-blue-600 block">{{ $m['code'] }}</span>
                                <span class="font-extrabold text-slate-900 block leading-tight">{{ $m['name'] }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $m['area'] }}</span>
                                <span class="text-[10px] text-slate-400">{{ $m['location'] }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($m['breakdown_count'] > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-black text-xs">
                                        {{ $m['breakdown_count'] }}x Rusak
                                    </span>
                                @else
                                    <span class="text-slate-400 font-bold">0</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-black {{ $m['downtime_hours'] > 0 ? 'text-amber-800' : 'text-slate-400' }}">
                                {{ $m['downtime_hours'] }} Jam
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-blue-700">
                                {{ $m['mttr_hours'] }} Jam
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-emerald-700">
                                {{ $m['mtbf_hours'] }} Jam
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('history.show', $m['id']) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all inline-block">
                                    History Mesin &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const months = @json($trends['months']);
        const breakdowns = @json($trends['breakdowns']);
        const downtime = @json($trends['downtime_hours']);
        const mttr = @json($trends['mttr']);
        const mtbf = @json($trends['mtbf']);

        // 1. Chart Downtime & Kerusakan
        const ctx1 = document.getElementById('downtimeChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Downtime (Jam)',
                        data: downtime,
                        backgroundColor: 'rgba(245, 158, 11, 0.8)',
                        borderRadius: 8,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Kerusakan (Kali)',
                        data: breakdowns,
                        type: 'line',
                        borderColor: '#e11d48',
                        backgroundColor: '#e11d48',
                        borderWidth: 2,
                        tension: 0.3,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jam Downtime' }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Kali Rusak' }
                    }
                }
            }
        });

        // 2. Chart MTBF & MTTR
        const ctx2 = document.getElementById('mtbfChart').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'MTBF (Jam Antar Rusak)',
                        data: mtbf,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.3,
                    },
                    {
                        label: 'MTTR (Durasi Perbaikan Jam)',
                        data: mttr,
                        borderColor: '#3b82f6',
                        backgroundColor: 'transparent',
                        borderWidth: 2.5,
                        tension: 0.3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jam' }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
