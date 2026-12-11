@extends('layouts.app')

@section('title', 'Dashboard Engineering - PT. CANADA GREEN GATE')
@section('page_title', 'Dashboard Engineering')

@section('content')
<div class="space-y-6">

    <!-- BANNER STATUS MESIN OPERASIONAL (NORMAL, RUSAK, SERVIS) -->
    <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">{{ __('Kondisi Operasional') }} {{ $totalMachines }} {{ __('Aset & Mesin Pabrik') }}</span>
            <div class="flex flex-wrap items-center gap-2 mt-1">
                <span class="inline-flex items-center text-xs font-black text-emerald-700 bg-emerald-50 px-3 py-1 rounded-xl border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    {{ $runningMachines }} {{ __('Normal (Beroperasi)') }}
                </span>
                @if($breakdownMachines > 0)
                    <span class="inline-flex items-center text-xs font-black text-rose-700 bg-rose-50 px-3 py-1 rounded-xl border border-rose-200">
                        <span class="w-2 h-2 rounded-full bg-rose-500 mr-2 animate-ping"></span>
                        {{ $breakdownMachines }} {{ __('Sedang Rusak (Breakdown)') }}
                    </span>
                @else
                    <span class="inline-flex items-center text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-xl border border-slate-200">
                        {{ __('0 Mesin Rusak') }}
                    </span>
                @endif
                @if($maintenanceMachines > 0)
                    <span class="inline-flex items-center text-xs font-black text-amber-700 bg-amber-50 px-3 py-1 rounded-xl border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                        {{ $maintenanceMachines }} {{ __('Sedang Diservis') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('machines.index') }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-gears"></i>
                <span>{{ __('Lihat Semua') }} {{ $totalMachines }} {{ __('Mesin &rarr;') }}</span>
            </a>
            <a href="{{ route('scan.index') }}" class="btn-press px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold shadow-md shadow-blue-600/30 flex items-center space-x-1.5">
                <i class="fa-solid fa-qrcode"></i>
                <span>{{ __('Scan QR HP') }}</span>
            </a>
        </div>
    </div>

    <!-- 5 TOMBOL CEPAT UTAMA (MUDAH DIGUNAKAN TEKNISI DARI HP) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <!-- 1. SCAN QR -->
        <a href="{{ route('scan.index') }}" class="btn-press p-5 rounded-3xl bg-blue-600 text-white shadow-lg shadow-blue-500/25 flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <span class="font-black text-sm tracking-tight block">{{ __('SCAN QR MESIN') }}</span>
            <span class="text-[10px] text-blue-100 font-semibold mt-0.5">{{ __('Kamera HP teknisi') }}</span>
        </a>

        <!-- 2. ISI CEKLIS -->
        <a href="{{ route('checklists.create') }}" class="btn-press p-5 rounded-3xl bg-emerald-600 text-white shadow-lg shadow-emerald-500/25 flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
            <span class="font-black text-sm tracking-tight block">{{ __('ISI CEKLIS') }}</span>
            <span class="text-[10px] text-emerald-100 font-semibold mt-0.5">{{ __('Harian / Plant') }}</span>
        </a>

        <!-- 3. LAPOR RUSAK -->
        <a href="{{ route('corrective.create') }}" class="btn-press p-5 rounded-3xl bg-rose-600 text-white shadow-lg shadow-rose-500/25 flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                <i class="fa-solid fa-wrench"></i>
            </div>
            <span class="font-black text-sm tracking-tight block">{{ __('LAPOR RUSAK') }}</span>
            <span class="text-[10px] text-rose-100 font-semibold mt-0.5">{{ __('Tiket trouble mesin') }}</span>
        </a>

        <!-- 4. WORK ORDER -->
        <a href="{{ route('work-orders.index') }}" class="btn-press p-5 rounded-3xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/25 flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <span class="font-black text-sm tracking-tight block">{{ __('WORK ORDER') }}</span>
            <span class="text-[10px] text-indigo-100 font-semibold mt-0.5">{{ __('PM & Project') }}</span>
        </a>

        <!-- 5. PR PENGADAAN -->
        <a href="{{ route('pr.index') }}" class="btn-press p-5 rounded-3xl bg-amber-600 text-white shadow-lg shadow-amber-500/25 flex flex-col items-center text-center col-span-2 sm:col-span-1">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-2.5 shadow-inner">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <span class="font-black text-sm tracking-tight block">{{ __('PR PENGADAAN') }}</span>
            <span class="text-[10px] text-amber-100 font-semibold mt-0.5">{{ __('5 Tahap: PR/Ajukan/Hold/PO/Close') }}</span>
        </a>
    </div>

    <!-- PR PENGADAAN (5 TAHAP) SUMMARY WIDGET -->
    <div class="bg-gradient-to-r from-amber-500/10 via-amber-50 to-orange-50/50 rounded-3xl p-5 sm:p-6 border border-amber-200/80 shadow-xs flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div class="flex items-center space-x-3.5 min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white font-black flex items-center justify-center text-xl shrink-0 shadow-md shadow-amber-500/20">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-black uppercase text-amber-900 tracking-wider">{{ __('Purchase Requisition (PR)') }}</span>
                    <span class="text-[9px] px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 font-extrabold">{{ __('5 Tahap') }}</span>
                </div>
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 truncate">
                    {{ __('Monitoring Alur Pengadaan Spare Part & Material') }}
                </h3>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-between lg:justify-end">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <div class="px-2.5 py-1.5 rounded-xl bg-white border border-amber-200 text-center">
                    <span class="block text-[9px] text-slate-400 font-bold uppercase">1. PR</span>
                    <span class="font-black text-amber-600 text-sm">{{ $prPendingCount }}</span>
                </div>
                <div class="px-2.5 py-1.5 rounded-xl bg-white border border-sky-200 text-center">
                    <span class="block text-[9px] text-slate-400 font-bold uppercase">2. Diajukan</span>
                    <span class="font-black text-sky-600 text-sm">{{ $prSubmittedCount }}</span>
                </div>
                <div class="px-2.5 py-1.5 rounded-xl bg-white border border-rose-200 text-center">
                    <span class="block text-[9px] text-slate-400 font-bold uppercase">3. Hold</span>
                    <span class="font-black text-rose-600 text-sm">{{ $prHoldCount }}</span>
                </div>
                <div class="px-2.5 py-1.5 rounded-xl bg-white border border-blue-200 text-center">
                    <span class="block text-[9px] text-slate-400 font-bold uppercase">4. PO</span>
                    <span class="font-black text-blue-600 text-sm">{{ $poActiveCount }}</span>
                </div>
                <div class="px-2.5 py-1.5 rounded-xl bg-white border border-emerald-200 text-center">
                    <span class="block text-[9px] text-slate-400 font-bold uppercase">5. Datang</span>
                    <span class="font-black text-emerald-600 text-sm">{{ $prClosedCount }}</span>
                </div>
            </div>

            <a href="{{ route('pr.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-black shadow-md shadow-amber-600/20 shrink-0 flex items-center gap-1.5">
                <span>{{ __('Buka PR') }}</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- 4 KARTU ALERT OPERASIONAL HARI INI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- Preventive Hari Ini -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">{{ __('Preventive Hari Ini') }}</span>
                <span class="text-2xl font-black text-blue-700 mt-0.5 block">{{ $todayPreventiveCount }}</span>
                <span class="text-[10px] text-slate-500 font-medium">{{ __('Overdue') }}: {{ $overduePreventiveCount }}</span>
            </div>
            <a href="{{ route('preventive.index') }}" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base hover:bg-blue-100 transition-all">
                <i class="fa-solid fa-calendar-day"></i>
            </a>
        </div>

        <!-- Checklist Belum Dikerjakan -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">{{ __('Ceklis Belum Selesai') }}</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $uncheckedMachinesCount }}</span>
                <span class="text-[10px] text-slate-500 font-medium">{{ __('Dari') }} {{ $totalMachines }} {{ __('Unit Aset Pabrik') }}</span>
            </div>
            <a href="{{ route('checklists.index') }}" class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base hover:bg-amber-100 transition-all">
                <i class="fa-solid fa-list-ol"></i>
            </a>
        </div>

        <!-- Work Orders Status -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">{{ __('Work Orders') }}</span>
                <div class="flex items-center space-x-1.5 mt-0.5">
                    <span class="text-sm font-black text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded">{{ $woOpenCount }} Open</span>
                    <span class="text-sm font-black text-sky-700 bg-sky-50 px-1.5 py-0.5 rounded">{{ $woInProgressCount }} In Prog</span>
                </div>
                <span class="text-[10px] text-emerald-600 font-bold block mt-1">{{ $woClosedCount }} Closed</span>
            </div>
            <a href="{{ route('work-orders.index') }}" class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base hover:bg-indigo-100 transition-all">
                <i class="fa-solid fa-clipboard-list"></i>
            </a>
        </div>

        <!-- Kinerja Engineering % -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">{{ __('% Pekerjaan Engineering') }}</span>
                <span class="text-2xl font-black text-emerald-700 mt-0.5 block">{{ $engineeringOverallRate }}%</span>
                <span class="text-[10px] text-slate-500 font-medium">{{ __('Penyelesaian Tiket & WO') }}</span>
            </div>
            <a href="{{ route('engineers.kpi') }}" class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base hover:bg-emerald-100 transition-all">
                <i class="fa-solid fa-trophy"></i>
            </a>
        </div>
    </div>

    <!-- 2 AREA PRODUKSI (SAPONIFICATION & PACKING LINE) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Area 1: Saponification -->
        <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-cyan-600 text-white flex items-center justify-center text-base shadow-sm">
                            <i class="fa-solid fa-soap"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-black text-cyan-600 uppercase tracking-wider">{{ __('Area Produksi') }}</span>
                            <h3 class="text-sm font-extrabold text-slate-900">{{ __('Saponification (Pengolahan)') }}</h3>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-black bg-cyan-50 text-cyan-800 border border-cyan-200">
                        {{ $areaStats['saponification']['total'] }} {{ __('Mesin') }}
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center py-2 bg-slate-50 rounded-xl mb-3">
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Normal') }}</span>
                        <span class="text-xs font-black text-emerald-600">{{ $areaStats['saponification']['running'] }}</span>
                    </div>
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Rusak') }}</span>
                        <span class="text-xs font-black text-rose-600">{{ $areaStats['saponification']['breakdown'] }}</span>
                    </div>
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Sedang Diservis') }}</span>
                        <span class="text-xs font-black text-amber-600">{{ $areaStats['saponification']['maintenance'] }}</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('areas.show', 'Saponification') }}" class="btn-press py-2 px-3 rounded-xl bg-cyan-50 hover:bg-cyan-600 hover:text-white text-cyan-700 text-xs font-bold text-center transition-all">
                {{ __('Lihat Area Saponification &rarr;') }}
            </a>
        </div>

        <!-- Area 2: Packing Line -->
        <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-base shadow-sm">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-black text-indigo-600 uppercase tracking-wider">{{ __('Area Produksi') }}</span>
                            <h3 class="text-sm font-extrabold text-slate-900">{{ __('Packing Line (Pengemasan)') }}</h3>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-black bg-indigo-50 text-indigo-800 border border-indigo-200">
                        {{ $areaStats['packing']['total'] }} {{ __('Mesin') }}
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center py-2 bg-slate-50 rounded-xl mb-3">
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Normal') }}</span>
                        <span class="text-xs font-black text-emerald-600">{{ $areaStats['packing']['running'] }}</span>
                    </div>
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Rusak') }}</span>
                        <span class="text-xs font-black text-rose-600">{{ $areaStats['packing']['breakdown'] }}</span>
                    </div>
                    <div>
                        <span class="text-[9px] text-slate-400 font-bold block">{{ __('Sedang Diservis') }}</span>
                        <span class="text-xs font-black text-amber-600">{{ $areaStats['packing']['maintenance'] }}</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('areas.show', 'Packing Line') }}" class="btn-press py-2 px-3 rounded-xl bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-700 text-xs font-bold text-center transition-all">
                {{ __('Lihat Area Packing Line &rarr;') }}
            </a>
        </div>
    </div>

    <!-- GRAFIK KEANDALAN (DOWNTIME, KERUSAKAN, MTBF & MTTR) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900">{{ __('Grafik Kerusakan & Total Downtime') }}</h3>
                    <span class="text-xs text-slate-400">{{ __('Monitoring 12 Bulan Terakhir') }}</span>
                </div>
                <a href="{{ route('reliability.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                    {{ __('Detail MTBF &rarr;') }}
                </a>
            </div>
            <div class="h-60 relative">
                <canvas id="dashboardDowntimeChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900">{{ __('Grafik MTBF vs MTTR') }}</h3>
                    <span class="text-xs text-slate-400">{{ __('Rata-rata Waktu Antar Rusak & Durasi Perbaikan (Jam)') }}</span>
                </div>
                <a href="{{ route('reliability.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                    {{ __('Detail MTTR &rarr;') }}
                </a>
            </div>
            <div class="h-60 relative">
                <canvas id="dashboardMtbfChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 2 KOLOM AKTIVITAS: PERBAIKAN BERJALAN & RANKING ENGINEERING -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Tiket Kerusakan Aktif -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                    <span>{{ __('Kerusakan Mesin Aktif (Perlu Ditangani)') }}</span>
                </h3>
                <a href="{{ route('corrective.index') }}" class="text-xs font-bold text-rose-600 hover:underline">
                    {{ __('Semua') }} ({{ $openRepairsCount }}) &rarr;
                </a>
            </div>

            @if($activeRepairs->isEmpty())
                <div class="py-10 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-3xl mb-2 block"></i>
                    {{ __('Semua mesin normal! Tidak ada laporan kerusakan aktif saat ini.') }}
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($activeRepairs as $ar)
                        <a href="{{ route('corrective.show', $ar->id) }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-all">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-black text-rose-600">{{ $ar->ticket_number }}</span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded {{ $ar->status_badge['class'] }}">
                                    {{ $ar->status_badge['label'] }}
                                </span>
                            </div>
                            <span class="font-extrabold text-xs text-slate-900 block truncate">{{ $ar->machine?->name }} - {{ $ar->title }}</span>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                <span>Area: {{ $ar->machine?->production_area }}</span>
                                <span>PIC: {{ $ar->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Ranking & Penilaian Engineering -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                    <i class="fa-solid fa-trophy text-amber-500"></i>
                    <span>{{ __('Ranking Penyelesaian Pekerjaan Engineering') }}</span>
                </h3>
                <a href="{{ route('engineers.kpi') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                    {{ __('Nilai KPI Lengkap &rarr;') }}
                </a>
            </div>

            <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                @foreach($engineerRanking as $index => $eng)
                    <div class="flex items-center justify-between p-3 rounded-2xl {{ auth()->id() == ($eng['id'] ?? null) ? 'bg-emerald-50 border-emerald-300 ring-1 ring-emerald-300' : 'bg-slate-50 border-slate-200' }} border">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-8 h-8 rounded-xl font-black text-xs flex items-center justify-center shrink-0 {{ $index === 0 ? 'bg-amber-400 text-slate-900' : ($index === 1 ? 'bg-slate-300 text-slate-900' : 'bg-slate-200 text-slate-700') }}">
                                #{{ $index + 1 }}
                            </div>
                            <div class="min-w-0">
                                <span class="font-extrabold text-xs text-slate-900 block truncate">
                                    {{ $eng['name'] }}
                                    @if(auth()->id() == ($eng['id'] ?? null))
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-600 text-white ml-1">Saya</span>
                                    @endif
                                </span>
                                <span class="text-[10px] text-slate-400 block truncate">{{ $eng['specialization'] ?? 'Engineering' }}</span>
                            </div>
                        </div>

                        <div class="text-right shrink-0 ml-2">
                            <span class="text-xs font-black text-emerald-600 block">{{ $eng['rate'] }}% {{ __('Selesai') }}</span>
                            <span class="text-[10px] text-slate-500">{{ $eng['completed'] }}/{{ $eng['assigned'] }} {{ __('Pekerjaan Selesai') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- SECTION BARANG & PEKERJAAN YANG SELESAI DIKERJAKAN (WORK DONE & RECENT COMPLETED LOG) -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 text-emerald-600 border border-emerald-500/30 flex items-center justify-center text-xl shadow-xs shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">{{ __('Riwayat Perbaikan Terakhir Selesai') }}</h2>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-black border border-emerald-300">
                            {{ $totalCompletedRepairs }} {{ __('Selesai Diperbaiki') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Log riwayat servis mesin, trouble teratasi, penggantian spare part, dan verifikasi supervisor.
                    </p>
                </div>
            </div>

            <div class="flex items-center space-x-2 shrink-0">
                <span class="text-xs text-slate-500 font-bold hidden sm:inline-block">
                    {{ __('Total Downtime Teratasi') }}: <span class="text-emerald-600 font-black">{{ $totalResolvedDowntimeHours }} {{ __('Jam') }}</span>
                </span>
                <a href="{{ route('history.index') }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                    <i class="fa-solid fa-clock-rotate-left text-slate-500"></i>
                    <span>{{ __('History Per Mesin') }} &rarr;</span>
                </a>
            </div>
        </div>

        @if($completedRepairs->isEmpty() && $completedWorkOrders->isEmpty())
            <div class="py-12 text-center text-xs text-slate-400 font-bold">
                <i class="fa-solid fa-clipboard-check text-slate-300 text-4xl mb-2 block"></i>
                Belum ada pekerjaan yang tercatat selesai pada periode ini.
            </div>
        @else
            <!-- TABEL / CARD LOG PEKERJAAN SELESAI -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($completedRepairs as $cr)
                    <div class="bg-slate-50/70 hover:bg-slate-50 rounded-2xl p-4 border border-slate-200/90 hover:border-emerald-400 hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <!-- Header Kartu: Tiket & Status Selesai -->
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-1.5">
                                    <span class="font-mono text-[10px] font-black text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">
                                        {{ $cr->ticket_number }}
                                    </span>
                                    <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                        <i class="fa-solid fa-check text-[8px]"></i> CLOSED
                                    </span>
                                </div>
                                <span class="text-[10px] text-slate-400 font-bold">
                                    {{ $cr->completed_at ? $cr->completed_at->diffForHumans() : 'Selesai' }}
                                </span>
                            </div>

                            <!-- Identitas Mesin -->
                            <div class="flex items-start space-x-2.5 mb-2">
                                <span class="font-mono text-xs font-black text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 shrink-0">
                                    {{ $cr->machine?->code }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('machines.show', $cr->machine_id) }}" class="font-extrabold text-xs text-slate-900 group-hover:text-emerald-700 block truncate" title="{{ $cr->machine?->name }}">
                                        {{ $cr->machine?->name }}
                                    </a>
                                    <span class="text-[10px] text-slate-500 font-medium block">
                                        {{ $cr->machine?->production_area }} &bull; {{ $cr->machine?->location }}
                                    </span>
                                </div>
                            </div>

                            <!-- Judul & Masalah -->
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200/80 mb-2.5 space-y-1">
                                <span class="font-extrabold text-xs text-slate-800 block line-clamp-1" title="{{ $cr->title }}">
                                    {{ $cr->title }}
                                </span>
                                @if($cr->action_taken)
                                    <p class="text-[11px] text-slate-600 font-medium line-clamp-2 leading-relaxed">
                                        <strong class="text-emerald-700 font-bold">Solusi:</strong> {{ $cr->action_taken }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Kartu: PIC Teknisi, Durasi & Verifikasi -->
                        <div class="pt-2.5 border-t border-slate-200 flex items-center justify-between text-[10px]">
                            <!-- Teknisi PIC -->
                            <div class="flex items-center space-x-1.5 min-w-0">
                                <div class="w-6 h-6 rounded-full bg-slate-800 text-white font-black text-[9px] flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($cr->engineer?->name ?? 'T', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-800 block truncate leading-tight">{{ $cr->engineer?->name ?? 'Teknisi' }}</span>
                                    <span class="text-[9px] text-slate-400 block">Durasi: {{ $cr->duration_minutes }} mnt</span>
                                </div>
                            </div>

                            <!-- Rating & Detail -->
                            <div class="flex items-center space-x-1.5 shrink-0">
                                @if($cr->verifiedBy)
                                    <span class="text-[9px] font-black text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200" title="Diverifikasi oleh {{ $cr->verifiedBy->name }}">
                                        <i class="fa-solid fa-shield-halved text-[8px]"></i> Verified
                                    </span>
                                @endif
                                <a href="{{ route('corrective.show', $cr->id) }}" class="btn-press px-2 py-1 rounded-lg bg-slate-200 hover:bg-emerald-600 hover:text-white text-slate-700 font-bold text-[10px] transition-all">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

                <!-- Tambahkan Work Order Project yang Selesai jika ada -->
                @foreach($completedWorkOrders as $cwo)
                    <div class="bg-slate-50/70 hover:bg-slate-50 rounded-2xl p-4 border border-slate-200/90 hover:border-indigo-400 hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <!-- Header Kartu: No WO & Tipe -->
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-1.5">
                                    <span class="font-mono text-[10px] font-black text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">
                                        {{ $cwo->wo_number }}
                                    </span>
                                    <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 border border-indigo-300">
                                        {{ strtoupper($cwo->wo_type) }} TUNTAS
                                    </span>
                                </div>
                                <span class="text-[10px] text-slate-400 font-bold">
                                    {{ $cwo->closed_at ? $cwo->closed_at->diffForHumans() : 'Selesai' }}
                                </span>
                            </div>

                            <!-- Identitas Mesin / Fasilitas -->
                            <div class="flex items-start space-x-2.5 mb-2">
                                <span class="font-mono text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200 shrink-0">
                                    {{ $cwo->machine?->code ?? 'PROJECT' }}
                                </span>
                                <div class="min-w-0">
                                    <span class="font-extrabold text-xs text-slate-900 group-hover:text-indigo-700 block truncate">
                                        {{ $cwo->machine?->name ?? $cwo->production_area }}
                                    </span>
                                    <span class="text-[10px] text-slate-500 font-medium block">
                                        Divisi {{ $cwo->production_area }}
                                    </span>
                                </div>
                            </div>

                            <!-- Judul & Deskripsi -->
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200/80 mb-2.5 space-y-1">
                                <span class="font-extrabold text-xs text-slate-800 block line-clamp-1">
                                    {{ $cwo->title }}
                                </span>
                                <p class="text-[11px] text-slate-600 font-medium line-clamp-2 leading-relaxed">
                                    {{ $cwo->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Footer Kartu -->
                        <div class="pt-2.5 border-t border-slate-200 flex items-center justify-between text-[10px]">
                            <div class="flex items-center space-x-1.5 min-w-0">
                                <div class="w-6 h-6 rounded-full bg-indigo-900 text-white font-black text-[9px] flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($cwo->engineer?->name ?? 'P', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-800 block truncate leading-tight">{{ $cwo->engineer?->name ?? 'Tim Project' }}</span>
                                    <span class="text-[9px] text-emerald-600 font-bold block">100% Selesai</span>
                                </div>
                            </div>

                            <a href="{{ route('work-orders.show', $cwo->id) }}" class="btn-press px-2 py-1 rounded-lg bg-slate-200 hover:bg-indigo-600 hover:text-white text-slate-700 font-bold text-[10px] transition-all">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const months = @json($chartTrends['months']);
        const breakdowns = @json($chartTrends['breakdowns']);
        const downtime = @json($chartTrends['downtime_hours']);
        const mttr = @json($chartTrends['mttr']);
        const mtbf = @json($chartTrends['mtbf']);

        // Chart 1
        const ctx1 = document.getElementById('dashboardDowntimeChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Downtime (Jam)',
                        data: downtime,
                        backgroundColor: 'rgba(245, 158, 11, 0.8)',
                        borderRadius: 6,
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
                    y: { beginAtZero: true, title: { display: true, text: 'Jam' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Kali' } }
                }
            }
        });

        // Chart 2
        const ctx2 = document.getElementById('dashboardMtbfChart').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'MTBF (Jam)',
                        data: mtbf,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                    },
                    {
                        label: 'MTTR (Jam)',
                        data: mttr,
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        tension: 0.3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Jam' } }
                }
            }
        });
    });
</script>
@endpush
@endsection
