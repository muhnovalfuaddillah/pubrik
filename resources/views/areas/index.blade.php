@extends('layouts.app')

@section('title', 'Area & Divisi Kerja - PT. CANADA GREEN GATE')
@section('page_title', 'Area & Divisi Engineering Pabrik')

@section('content')
<div class="space-y-6">

    <!-- Header & Keterangan 4 Area -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                    4 Divisi & Area Kerja
                </span>
                <span class="text-xs text-slate-400 font-bold">PT. CANADA GREEN GATE</span>
            </div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-industry text-blue-600"></i>
                <span>Area Produksi, Kalibrasi & Tim Project</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1 max-w-3xl leading-relaxed">
                Pemantauan terpadu untuk 4 area operasional: <strong>Saponification</strong> (Pengolahan Sabun), <strong>Packing Line</strong> (Pengemasan Produk), <strong>Kalibrasi</strong> (Alat Ukur & Instrumentasi), dan <strong>Engineering Tim Project</strong> (Renovasi Bangunan, Pengelasan, Fabrikasi Pintu & Utility).
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('machines.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-gears"></i>
                <span>Semua 100 Aset/Mesin</span>
            </a>
            <a href="{{ route('work-orders.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Work Orders</span>
            </a>
        </div>
    </div>

    <!-- 4 KARTU AREA UTAMA (2x2 GRID) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($areas as $key => $area)
            <div class="bg-white rounded-3xl p-6 shadow-sm border {{ $area['theme']['card_border'] }} hover:shadow-lg transition-all flex flex-col justify-between relative overflow-hidden group">
                
                <!-- Background Accent Glow -->
                <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full opacity-5 pointer-events-none {{ $area['theme']['icon_bg'] }}"></div>

                <div>
                    <!-- Badge & Icon Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-3.5">
                            <div class="w-13 h-13 rounded-2xl {{ $area['theme']['icon_bg'] }} text-white flex items-center justify-center text-2xl shadow-md">
                                <i class="fa-solid {{ $area['icon'] }}"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider block {{ $area['theme']['category_color'] }}">
                                    {{ $area['category'] }}
                                </span>
                                <h3 class="text-base font-black text-slate-900 group-hover:text-blue-600 transition-colors">
                                    {{ $area['full_name'] }}
                                </h3>
                            </div>
                        </div>
                        @if($key === 'Tim Project')
                            <span class="px-3 py-1 rounded-full text-xs font-black {{ $area['theme']['badge'] }} border shadow-2xs">
                                {{ $area['total_reports'] }} Laporan Proyek
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-black {{ $area['theme']['badge'] }} border shadow-2xs">
                                {{ $area['total_machines'] }} Unit
                            </span>
                        @endif
                    </div>

                    <!-- Deskripsi Spesifik Tiap Area -->
                    <p class="text-xs text-slate-600 leading-relaxed mb-5">
                        {{ $area['description'] }}
                    </p>

                    <!-- Khusus Tim Project: Banner Penjelasan Pembeda -->
                    @if($key === 'Tim Project')
                        <div class="mb-4 p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-emerald-900 text-[11px] leading-relaxed">
                            <div class="flex items-center space-x-1.5 font-extrabold mb-0.5 text-emerald-800">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>Khusus Tim Project (Hanya Laporan Pekerjaan):</span>
                            </div>
                            Beda dengan teknisi mesin. Tim Project tidak memiliki checklist per mesin / MTBF kerusakan, melainkan khusus membuat & mengelola <strong>Laporan Pekerjaan Fisik</strong>: perbaikan bangunan pabrik, pekerjaan mengelas struktur baja/pipa, fabrikasi pintu gudang, dan renovasi fasilitas pabrik.
                        </div>
                    @endif

                    <!-- Khusus Kalibrasi: Banner Penjelasan Pembeda -->
                    @if($key === 'Kalibrasi')
                        <div class="mb-4 p-3 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                            <div class="flex items-center space-x-1.5 font-extrabold mb-0.5 text-amber-800">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>Fokus Kalibrasi:</span>
                            </div>
                            Menjaga akurasi alat ukur, timbangan lab & produksi, validasi sensor suhu plodder, kalibrasi pressure gauge steam boiler, dan kepatuhan sertifikasi standar KAN/Metrologi.
                        </div>
                    @endif

                    <!-- Statistik Mesin di Area vs Laporan Proyek -->
                    @if($key === 'Tim Project')
                        <div class="grid grid-cols-4 gap-2 py-3 px-3 bg-emerald-50/60 rounded-2xl border border-emerald-200 mb-5 text-center">
                            <div>
                                <span class="text-[10px] text-slate-500 font-bold block">Total Laporan</span>
                                <span class="text-sm font-black text-slate-800">{{ $area['total_reports'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-emerald-600 font-bold block">Dikerjakan</span>
                                <span class="text-sm font-black text-emerald-700">{{ $area['in_progress_reports'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-blue-600 font-bold block">Selesai</span>
                                <span class="text-sm font-black text-blue-700">{{ $area['closed_reports'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-amber-600 font-bold block">Antrian</span>
                                <span class="text-sm font-black text-amber-700">{{ $area['open_reports'] }}</span>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-4 gap-2 py-3 px-3 bg-slate-50 rounded-2xl border border-slate-200/80 mb-5 text-center">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold block">Normal</span>
                                <span class="text-sm font-black text-emerald-600">{{ $area['running_machines'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold block">Rusak</span>
                                <span class="text-sm font-black text-rose-600">{{ $area['breakdown_machines'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold block">Servis</span>
                                <span class="text-sm font-black text-amber-600">{{ $area['maintenance_machines'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold block">WO Aktif</span>
                                <span class="text-sm font-black text-indigo-600">{{ $area['active_wo'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Tombol Aksi Masuk Area / Laporan Proyek -->
                <div class="flex items-center space-x-2 pt-3 border-t border-slate-100">
                    @if($key === 'Tim Project')
                        <a href="{{ route('areas.show', $area['slug']) }}" class="btn-press flex-1 py-2.5 px-4 rounded-xl {{ $area['theme']['btn'] }} text-white text-xs font-extrabold text-center shadow-md">
                            Buka Pusat Laporan Proyek &rarr;
                        </a>
                        <a href="{{ route('work-orders.create', ['type' => 'project', 'area' => 'Tim Project']) }}" class="btn-press py-2.5 px-4 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-black flex items-center space-x-1" title="Buat Laporan Proyek Baru">
                            <i class="fa-solid fa-plus"></i>
                            <span>Buat Laporan</span>
                        </a>
                    @else
                        <a href="{{ route('areas.show', $area['slug']) }}" class="btn-press flex-1 py-2.5 px-4 rounded-xl {{ $area['theme']['btn'] }} text-white text-xs font-extrabold text-center shadow-md">
                            Buka Monitoring {{ $area['name'] }} &rarr;
                        </a>
                        <a href="{{ route('machines.index', ['area' => $area['slug']]) }}" class="btn-press py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold" title="Lihat Daftar Aset/Mesin">
                            <i class="fa-solid fa-list mr-1"></i>
                            <span>Aset</span>
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Integrasi Alur Kerja 4 Divisi Pabrik -->
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 text-white rounded-3xl p-6 shadow-md">
        <h3 class="text-sm font-extrabold tracking-wide uppercase text-blue-400 mb-2 flex items-center space-x-2">
            <i class="fa-solid fa-diagram-project"></i>
            <span>Sinergi Empat Divisi Operasional Pabrik</span>
        </h3>
        <p class="text-xs text-slate-300 leading-relaxed mb-4 max-w-4xl">
            Sistem menghubungkan teknisi mesin lapangan, instrumentasi kalibrasi, serta tim project fabrikasi & renovasi bangunan. Semua pekerjaan tercatat transparan dengan riwayat lengkap, foto bukti sebelum & sesudah, penugasan Work Order (PM & Project), serta pemantauan stiker QR pada setiap fisik alat/bangunan.
        </p>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 bg-slate-800/80 rounded-2xl border border-slate-700">
                <span class="text-cyan-400 font-bold block text-[11px]">1. Saponification</span>
                <span class="text-[10px] text-slate-400">Pengolahan & pembentukan sabun</span>
            </div>
            <div class="p-3 bg-slate-800/80 rounded-2xl border border-slate-700">
                <span class="text-indigo-400 font-bold block text-[11px]">2. Packing Line</span>
                <span class="text-[10px] text-slate-400">Pengemasan, wrapping & karton</span>
            </div>
            <div class="p-3 bg-slate-800/80 rounded-2xl border border-slate-700">
                <span class="text-amber-400 font-bold block text-[11px]">3. Buat Kalibrasi</span>
                <span class="text-[10px] text-slate-400">Presisi timbangan & sensor</span>
            </div>
            <div class="p-3 bg-slate-800/80 rounded-2xl border border-slate-700">
                <span class="text-emerald-400 font-bold block text-[11px]">4. Engineering Tim Project</span>
                <span class="text-[10px] text-slate-400">Bangunan, mengelas, pintu & utilitas</span>
            </div>
        </div>
    </div>

</div>
@endsection
