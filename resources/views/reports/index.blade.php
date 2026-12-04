@extends('layouts.app')

@section('title', 'Laporan Engineering - PT. CANADA GREEN GATE')
@section('page_title', 'Laporan & Ekspor Data Pabrik')

@push('styles')
<style>
@media print {
    @page {
        size: A4 landscape;
        margin: 8mm 8mm 10mm 8mm;
    }
    body {
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
        font-size: 9pt !important;
        line-height: 1.25 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    div.lg\:pl-72, main, .flex-1, .space-y-6 {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .no-print {
        display: none !important;
    }
    .print-only {
        display: block !important;
    }
    .print-container {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }
    .print-header-box {
        border-bottom: 2.5px solid #0f172a !important;
        padding-bottom: 8px !important;
        margin-bottom: 12px !important;
    }
    .overflow-x-auto {
        overflow: visible !important;
        display: block !important;
    }
    table.report-table {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: auto !important;
        margin-top: 6px !important;
        font-size: 8pt !important;
    }
    table.report-table th, table.report-table td {
        border: 1px solid #475569 !important;
        padding: 4px 6px !important;
        vertical-align: middle !important;
    }
    table.report-table th {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        text-align: center !important;
    }
    tr {
        page-break-inside: avoid !important;
    }
}
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- Header & Ekspor -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
        <div>
            <div class="flex items-center space-x-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-pink-100 text-pink-800 border border-pink-300">
                    Modul Laporan Pabrik
                </span>
                <span class="text-xs text-slate-400 font-bold">PT. CANADA GREEN GATE</span>
            </div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-file-invoice text-pink-600"></i>
                <span>{{ __('Laporan & Rekapitulasi Maintenance') }}</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Cetak laporan PDF presisi atau unduh Excel (CSV) dengan filter per area, per line produksi, dan periode tanggal.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <button onclick="window.print()" class="btn-press px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black shadow-md shadow-blue-600/30 transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>{{ __('Export PDF') }} (Landscape)</span>
            </button>
            <a href="{{ route('reports.export', ['type' => $reportType, 'area' => $area, 'line' => $line, 'year' => $year, 'month' => $month]) }}" class="btn-press px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-md shadow-emerald-600/30 flex items-center space-x-1.5">
                <i class="fa-solid fa-file-excel"></i>
                <span>{{ __('Export Excel') }}</span>
            </a>
        </div>
    </div>

    <!-- PANDUAN CETAK PDF RAPI (NO-PRINT) -->
    <div class="p-3.5 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 text-blue-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2 shadow-2xs no-print">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                <i class="fa-solid fa-lightbulb text-sm"></i>
            </div>
            <div>
                <span class="font-black text-blue-950 block">Tips Cetak PDF Sempurna & Tidak Terpotong:</span>
                <span class="text-blue-800 text-[11px]">Pada kotak dialog print browser, pastikan memilih: <strong>Destination &rarr; Save as PDF</strong> dan <strong>Layout &rarr; Landscape (Mendatar)</strong>.</span>
            </div>
        </div>
        <button onclick="window.print()" class="px-3 py-1.5 rounded-xl bg-blue-600 text-white font-extrabold text-[11px] hover:bg-blue-700 shrink-0">
            <i class="fa-solid fa-print mr-1"></i> Cetak Sekarang
        </button>
    </div>

    <!-- FILTER TIPE LAPORAN, AREA, LINE & PERIODE -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 no-print">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            
            <!-- Jenis Laporan -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Jenis Laporan:</label>
                <select name="type" class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="reliability" {{ $reportType === 'reliability' ? 'selected' : '' }}>MTBF, MTTR & Downtime</option>
                    <option value="corrective" {{ $reportType === 'corrective' ? 'selected' : '' }}>Kerusakan & Corrective</option>
                    <option value="checklist" {{ $reportType === 'checklist' ? 'selected' : '' }}>Checklist (Harian/Bulanan/Tahunan)</option>
                    <option value="preventive" {{ $reportType === 'preventive' ? 'selected' : '' }}>Preventive Maintenance</option>
                    <option value="wo" {{ $reportType === 'wo' ? 'selected' : '' }}>Work Order PM & Project</option>
                    <option value="spareparts" {{ $reportType === 'spareparts' ? 'selected' : '' }}>Spare Part & Komponen Diganti</option>
                </select>
            </div>

            <!-- Area Produksi -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Area Produksi:</label>
                <select name="area" onchange="this.form.submit()" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="all">Semua Area</option>
                    <option value="Saponification" {{ $area === 'Saponification' ? 'selected' : '' }}>Saponification</option>
                    <option value="Packing Line" {{ $area === 'Packing Line' ? 'selected' : '' }}>Packing Line</option>
                    <option value="Kalibrasi" {{ $area === 'Kalibrasi' ? 'selected' : '' }}>Kalibrasi</option>
                    <option value="Tim Project" {{ $area === 'Tim Project' ? 'selected' : '' }}>Tim Project</option>
                </select>
            </div>

            <!-- Filter Per Line / Lokasi (Sesuai Permintaan User) -->
            <div>
                <label class="block text-[11px] font-black text-blue-700 mb-1">
                    <i class="fa-solid fa-filter text-[10px] mr-1"></i> Filter Per Line:
                </label>
                <select name="line" class="w-full text-xs font-bold bg-blue-50/60 border border-blue-300 rounded-xl px-3 py-2 text-blue-900">
                    <option value="all">Semua Line / Lokasi</option>
                    @foreach($availableLines as $availLine)
                        <option value="{{ $availLine }}" {{ $line === $availLine ? 'selected' : '' }}>
                            {{ $availLine }}
                        </option>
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
                    <option value="">Semua Bulan (Setahun)</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- Tombol Aksi Filter -->
            <div class="flex items-center space-x-2">
                <button type="submit" class="btn-press flex-1 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-black text-center shadow-sm">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Filter
                </button>
                <a href="{{ route('reports.index') }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold" title="Reset Filter">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- DOKUMEN CETAK & PREVIEW RESMI (KOP SURAT + TABEL + TANDA TANGAN) -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 print-container">
        
        <!-- KOP SURAT RESMI PT. CANADA GREEN GATE -->
        <div class="print-header-box flex items-start justify-between border-b-2 border-slate-900 pb-3 mb-4">
            <div class="flex items-center space-x-3.5">
                <img src="{{ asset('images/logo.png') }}" alt="PT. CANADA GREEN GATE" class="w-14 h-14 object-contain bg-white rounded-xl p-0.5">
                <div>
                    <h2 class="text-base font-black text-slate-900 uppercase tracking-tight leading-tight">
                        PT. CANADA GREEN GATE
                    </h2>
                    <h3 class="text-xs font-black text-emerald-800 uppercase tracking-wider">
                        ENGINEERING & MAINTENANCE DEPARTMENT
                    </h3>
                    <p class="text-[10px] text-slate-500 leading-tight mt-0.5">
                        Plant Manufacturing Facility &bull; Sistem Monitoring, Perawatan & Keandalan Mesin Pabrik
                    </p>
                </div>
            </div>
            
            <div class="text-right text-[11px] space-y-0.5">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 border border-slate-300 inline-block mb-1">
                    Dokumen Rekapitulasi Resmi
                </span>
                <p class="text-slate-600"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
                <p class="text-slate-500"><strong>Dicetak Oleh:</strong> {{ Auth::user()?->name ?? 'Admin Engineering' }}</p>
            </div>
        </div>

        <!-- JUDUL & PARAMETER FILTER LAPORAN -->
        <div class="bg-slate-50/80 rounded-xl p-3 border border-slate-200/90 mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Judul Laporan:</span>
                <h4 class="font-black text-sm text-slate-900 uppercase">
                    @if($reportType === 'reliability') Rekapitulasi Keandalan Mesin (MTBF, MTTR & Downtime)
                    @elseif($reportType === 'corrective') Rekapitulasi Laporan Kerusakan Mesin (Corrective Maintenance)
                    @elseif($reportType === 'checklist') Rekapitulasi Pemeriksaan Kondisi Mesin (Checklist)
                    @elseif($reportType === 'preventive') Rekapitulasi Jadwal Perawatan Berkala (Preventive Maintenance)
                    @elseif($reportType === 'wo') Rekapitulasi Perintah Kerja (Work Order PM & Project)
                    @elseif($reportType === 'spareparts') Rekapitulasi Penggantian Spare Part & Komponen
                    @endif
                </h4>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-bold text-slate-700">
                    <span class="text-slate-400">Area:</span> {{ $area === 'all' ? 'Semua Area' : $area }}
                </span>
                <span class="px-2.5 py-1 rounded-lg bg-blue-100/80 border border-blue-300 font-black text-blue-900">
                    <span class="text-blue-600 font-bold">Line:</span> {{ $line === 'all' ? 'Semua Line / Lokasi' : $line }}
                </span>
                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-bold text-slate-700">
                    <span class="text-slate-400">Periode:</span> {{ $month ? \Carbon\Carbon::create(2026, $month, 1)->translatedFormat('F') : 'Semua Bulan' }} {{ $year }}
                </span>
            </div>
        </div>

        <!-- 1. TAMPILAN LAPORAN: RELIABILITY (MTBF, MTTR, DOWNTIME) -->
        @if($reportType === 'reliability')
            <div>
                <!-- Ringkasan Metrik -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-4">
                    <div class="bg-rose-50/70 p-3 rounded-xl border border-rose-200 text-center">
                        <span class="text-[10px] text-rose-700 font-extrabold uppercase block">Frekuensi Gangguan</span>
                        <span class="text-xl font-black text-rose-800">{{ $data['breakdown_count'] }} Kali</span>
                    </div>
                    <div class="bg-amber-50/70 p-3 rounded-xl border border-amber-200 text-center">
                        <span class="text-[10px] text-amber-700 font-extrabold uppercase block">Total Downtime</span>
                        <span class="text-xl font-black text-amber-800">{{ $data['total_downtime_hours'] }} Jam</span>
                    </div>
                    <div class="bg-blue-50/70 p-3 rounded-xl border border-blue-200 text-center">
                        <span class="text-[10px] text-blue-700 font-extrabold uppercase block">Rata2 Durasi (MTTR)</span>
                        <span class="text-xl font-black text-blue-800">{{ $data['mttr_hours'] }} Jam</span>
                    </div>
                    <div class="bg-emerald-50/70 p-3 rounded-xl border border-emerald-200 text-center">
                        <span class="text-[10px] text-emerald-700 font-extrabold uppercase block">Waktu Antar Rusak (MTBF)</span>
                        <span class="text-xl font-black text-emerald-800">{{ $data['mtbf_hours'] }} Jam</span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-center">
                        <span class="text-[10px] text-slate-500 font-extrabold uppercase block">Availability Rate</span>
                        <span class="text-xl font-black text-slate-800">{{ $data['availability_rate'] ?? 98 }}%</span>
                    </div>
                </div>

                <!-- Tabel Keandalan Mesin Per Line / Area -->
                <div class="overflow-x-auto">
                    <table class="report-table w-full text-left">
                        <thead>
                            <tr>
                                <th class="w-10">No</th>
                                <th class="w-24">Kode Mesin</th>
                                <th>Nama Mesin</th>
                                <th class="w-32">Area Produksi</th>
                                <th class="w-32">Line / Lokasi</th>
                                <th class="w-24">Kerusakan</th>
                                <th class="w-28">Downtime (Jam)</th>
                                <th class="w-24">MTTR (Jam)</th>
                                <th class="w-24">MTBF (Jam)</th>
                                <th class="w-24">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reliabilityMachines as $idx => $m)
                                @php
                                    $reps = $m->repairs;
                                    $count = $reps->count();
                                    $dtMinutes = $reps->sum('duration_minutes');
                                    $dtHours = round($dtMinutes / 60, 2);
                                    $mttr = $count > 0 ? round($dtHours / $count, 2) : 0;
                                    $mtbf = $count > 0 ? round(max(0, 720 - $dtHours) / $count, 1) : 720;
                                @endphp
                                <tr>
                                    <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                    <td class="font-black text-blue-700">{{ $m->code }}</td>
                                    <td class="font-extrabold text-slate-900">{{ $m->name }}</td>
                                    <td>{{ $m->production_area }}</td>
                                    <td class="font-bold text-slate-700">{{ $m->location }}</td>
                                    <td class="text-center font-black {{ $count > 0 ? 'text-rose-600' : 'text-slate-600' }}">{{ $count }}x</td>
                                    <td class="text-center font-bold">{{ $dtHours }}</td>
                                    <td class="text-center font-bold text-blue-700">{{ $mttr }}</td>
                                    <td class="text-center font-bold text-emerald-700">{{ $mtbf }}</td>
                                    <td class="text-center font-extrabold uppercase text-[10px]">
                                        {{ $m->status === 'running' ? 'Normal' : ($m->status === 'breakdown' ? 'Rusak' : 'Servis') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-6 text-slate-400">Tidak ada data mesin untuk filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- 2. TAMPILAN LAPORAN: CORRECTIVE MAINTENANCE (KERUSAKAN) -->
        @elseif($reportType === 'corrective')
            <div class="overflow-x-auto">
                <table class="report-table w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10">No</th>
                            <th class="w-24">No. Tiket</th>
                            <th class="w-24">Kode Mesin</th>
                            <th>Nama Mesin</th>
                            <th class="w-28">Area</th>
                            <th class="w-28">Line / Lokasi</th>
                            <th>Gejala / Keluhan</th>
                            <th>Tindakan Perbaikan</th>
                            <th class="w-28">Teknisi PIC</th>
                            <th class="w-20 text-center">Durasi</th>
                            <th class="w-20 text-center">Downtime</th>
                            <th class="w-20 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $idx => $r)
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td class="font-black text-blue-700">{{ $r->ticket_number }}</td>
                                <td class="font-bold">{{ $r->machine?->code }}</td>
                                <td class="font-extrabold text-slate-900">{{ $r->machine?->name }}</td>
                                <td>{{ $r->machine?->production_area }}</td>
                                <td class="font-bold text-slate-700">{{ $r->machine?->location }}</td>
                                <td>{{ $r->title }} <span class="text-[10px] text-slate-500">({{ $r->damage_severity }})</span></td>
                                <td class="text-slate-600">{{ $r->action_taken ?: '-' }}</td>
                                <td class="font-semibold">{{ $r->engineer?->name ?? 'Belum Ditugaskan' }}</td>
                                <td class="text-center font-bold">{{ $r->duration_minutes ? $r->duration_minutes . 'm' : '-' }}</td>
                                <td class="text-center font-black text-rose-600">{{ $r->downtime_hours ? $r->downtime_hours . ' Jam' : '-' }}</td>
                                <td class="text-center font-bold uppercase text-[10px]">{{ $r->status_badge['label'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-6 text-slate-400">Tidak ada catatan kerusakan untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- 3. TAMPILAN LAPORAN: CHECKLIST MAINTENANCE -->
        @elseif($reportType === 'checklist')
            <div class="overflow-x-auto">
                <table class="report-table w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10">No</th>
                            <th class="w-24">Tanggal</th>
                            <th class="w-16">Shift</th>
                            <th class="w-24">Kode Mesin</th>
                            <th>Nama Mesin</th>
                            <th class="w-28">Area</th>
                            <th class="w-28">Line / Lokasi</th>
                            <th class="w-24">Periode</th>
                            <th class="w-20 text-center">Selesai %</th>
                            <th class="w-24 text-center">Status Hasil</th>
                            <th class="w-32">Pemeriksa</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $idx => $c)
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td class="font-bold">{{ $c->check_date?->format('d/m/Y') }}</td>
                                <td class="text-center font-extrabold text-[9px]">{{ str_starts_with($c->shift ?? '', 'Shift') ? $c->shift : 'Shift ' . ($c->shift ?: '1') }}</td>
                                <td class="font-black text-blue-700">{{ $c->machine?->code }}</td>
                                <td class="font-extrabold text-slate-900">{{ $c->machine?->name }}</td>
                                <td>{{ $c->machine?->production_area }}</td>
                                <td class="font-bold text-slate-700">{{ $c->machine?->location }}</td>
                                <td class="uppercase text-[10px] font-extrabold">{{ $c->period_label }}</td>
                                <td class="text-center font-black">{{ $c->completion_percentage ?? 100 }}%</td>
                                <td class="text-center font-black {{ $c->report_status['text_class'] }}">
                                    {{ $c->report_status['label'] }}
                                </td>
                                <td class="font-semibold">{{ $c->user?->name ?? 'Teknisi' }}</td>
                                <td class="text-slate-500 text-[10px]">{{ $c->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-6 text-slate-400">Tidak ada catatan checklist untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- 4. TAMPILAN LAPORAN: PREVENTIVE MAINTENANCE -->
        @elseif($reportType === 'preventive')
            <div class="overflow-x-auto">
                <table class="report-table w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10">No</th>
                            <th class="w-24">Jadwal Tanggal</th>
                            <th>Judul Pemeliharaan Preventive</th>
                            <th class="w-24">Kode Mesin</th>
                            <th>Nama Mesin</th>
                            <th class="w-28">Area</th>
                            <th class="w-28">Line / Lokasi</th>
                            <th class="w-24">Frekuensi</th>
                            <th class="w-32">Teknisi PIC</th>
                            <th class="w-24 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $idx => $pm)
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td class="font-bold">{{ $pm->scheduled_date?->format('d/m/Y') }}</td>
                                <td class="font-extrabold text-slate-900">{{ $pm->title }}</td>
                                <td class="font-black text-blue-700">{{ $pm->machine?->code }}</td>
                                <td>{{ $pm->machine?->name }}</td>
                                <td>{{ $pm->machine?->production_area }}</td>
                                <td class="font-bold text-slate-700">{{ $pm->machine?->location }}</td>
                                <td class="uppercase text-[10px] font-bold">{{ $pm->frequency_label }}</td>
                                <td class="font-semibold">{{ $pm->engineer?->name ?? 'Belum Ditugaskan' }}</td>
                                <td class="text-center font-black uppercase text-[10px]">{{ $pm->status_badge['label'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-6 text-slate-400">Tidak ada jadwal preventive untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- 5. TAMPILAN LAPORAN: WORK ORDER (PM & PROJECT) -->
        @elseif($reportType === 'wo')
            <div class="overflow-x-auto">
                <table class="report-table w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10">No</th>
                            <th class="w-28">No. WO</th>
                            <th class="w-24">Tipe</th>
                            <th>Judul Perintah Kerja / Proyek</th>
                            <th class="w-28">Area</th>
                            <th class="w-28">Line / Lokasi</th>
                            <th>Mesin Terkait</th>
                            <th class="w-32">Teknisi PIC</th>
                            <th class="w-24">Target Selesai</th>
                            <th class="w-20 text-center">Progress</th>
                            <th class="w-24 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $idx => $wo)
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td class="font-black text-indigo-700">{{ $wo->wo_number }}</td>
                                <td class="text-center font-extrabold uppercase text-[10px] {{ $wo->wo_type === 'project' ? 'text-emerald-700' : 'text-blue-700' }}">
                                    {{ $wo->wo_type === 'project' ? 'WO Project' : 'WO PM' }}
                                </td>
                                <td class="font-extrabold text-slate-900">{{ $wo->title }}</td>
                                <td>{{ $wo->production_area }}</td>
                                <td class="font-bold text-slate-700">{{ $wo->machine?->location ?? '-' }}</td>
                                <td>{{ $wo->machine ? $wo->machine->code . ' - ' . $wo->machine->name : 'Seluruh Area' }}</td>
                                <td class="font-semibold">{{ $wo->engineer?->name ?? 'Tim Project' }}</td>
                                <td>{{ $wo->target_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="text-center font-black text-blue-700">{{ $wo->progress_percentage }}%</td>
                                <td class="text-center font-black uppercase text-[10px]">{{ $wo->status_badge['label'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-6 text-slate-400">Tidak ada work order untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- 6. TAMPILAN LAPORAN: SPARE PARTS -->
        @elseif($reportType === 'spareparts')
            <div class="overflow-x-auto">
                <table class="report-table w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10">No</th>
                            <th class="w-24">Tanggal Ganti</th>
                            <th class="w-24">Kode Mesin</th>
                            <th>Nama Mesin</th>
                            <th class="w-28">Area</th>
                            <th class="w-28">Line / Lokasi</th>
                            <th>Nama Komponen & Kode Part</th>
                            <th class="w-20 text-center">Jumlah</th>
                            <th class="w-28 text-right">Biaya Satuan</th>
                            <th class="w-32 text-right">Total Biaya (Rp)</th>
                            <th class="w-32">Teknisi PIC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalCostAll = 0; @endphp
                        @forelse($data as $idx => $sp)
                            @php $totalCostAll += $sp->cost; @endphp
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td class="font-bold">{{ $sp->replaced_date?->format('d/m/Y') }}</td>
                                <td class="font-black text-blue-700">{{ $sp->machine?->code }}</td>
                                <td class="font-extrabold text-slate-900">{{ $sp->machine?->name }}</td>
                                <td>{{ $sp->machine?->production_area }}</td>
                                <td class="font-bold text-slate-700">{{ $sp->machine?->location }}</td>
                                <td>{{ $sp->part_name }} <span class="text-[10px] text-slate-500">({{ $sp->part_code ?? '-' }})</span></td>
                                <td class="text-center font-black">{{ $sp->quantity }} {{ $sp->unit }}</td>
                                <td class="text-right text-slate-600">Rp {{ number_format($sp->cost / max(1, $sp->quantity), 0, ',', '.') }}</td>
                                <td class="text-right font-black text-slate-900">Rp {{ number_format($sp->cost, 0, ',', '.') }}</td>
                                <td class="font-semibold">{{ $sp->user?->name ?? 'Teknisi' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-6 text-slate-400">Tidak ada rekaman penggantian spare part untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($data->count() > 0)
                        <tfoot>
                            <tr class="bg-slate-100 font-black">
                                <td colspan="9" class="text-right uppercase py-2">Total Pengeluaran Spare Part:</td>
                                <td class="text-right font-black text-emerald-800 py-2">Rp {{ number_format($totalCostAll, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        @endif

        <!-- FOOTER DOKUMEN RINGKAS -->
        <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-[10px] text-slate-400">
            <span>PT. CANADA GREEN GATE &bull; Engineering & Maintenance Department</span>
            <span>Dokumen Sistem &bull; Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</span>
        </div>

    </div>

</div>
@endsection
