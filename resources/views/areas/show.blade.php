@extends('layouts.app')

@php
    $areaStyles = match($areaName) {
        'Saponification' => [
            'bg' => 'bg-cyan-600',
            'icon' => 'fa-soap',
            'label' => 'Area Saponification (Pengolahan Sabun)',
            'color' => 'cyan',
            'desc' => 'Silo bahan baku, double-sigma mixer, elevator, plodder, soap cutter, compressor, dan water chiller pengolahan sabun.'
        ],
        'Packing Line' => [
            'bg' => 'bg-indigo-600',
            'icon' => 'fa-boxes-packing',
            'label' => 'Area Packing Line (Pengemasan Produk)',
            'color' => 'indigo',
            'desc' => 'Mesin wrapping ACMA, automatic sticker labelling, bundler Resit/Unlu, cartoning KOSKY, carton sealer, dan metal detector.'
        ],
        'Kalibrasi' => [
            'bg' => 'bg-amber-600',
            'icon' => 'fa-scale-balanced',
            'label' => 'Divisi Kalibrasi & Instrumentasi',
            'color' => 'amber',
            'desc' => 'Kalibrasi dan verifikasi presisi timbangan lab & bulk sabun, temperature controller plodder, steam boiler pressure transmitter, dan alat ukur workshop.'
        ],
        'Tim Project' => [
            'bg' => 'bg-emerald-600',
            'icon' => 'fa-helmet-safety',
            'label' => 'Engineering Tim Project & Fabrikasi',
            'color' => 'emerald',
            'desc' => 'Khusus menangani renovasi & perbaikan gedung pabrik, pengelasan struktur baja/pipa, fabrikasi pintu gudang, tangga platform, dan instalasi fasilitas baru.'
        ],
        default => [
            'bg' => 'bg-blue-600',
            'icon' => 'fa-industry',
            'label' => 'Area ' . $areaName,
            'color' => 'blue',
            'desc' => 'Daftar mesin operasional, tiket perbaikan, checklist, dan work order aktif.'
        ],
    };
@endphp

@section('title', $areaStyles['label'] . ' - PT. CANADA GREEN GATE')
@section('page_title', $areaStyles['label'])

@section('content')
<div class="space-y-6">

    <!-- Header Area & Navigasi Cepat -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 font-bold mb-1">
                <a href="{{ route('areas.index') }}" class="hover:text-blue-600">Area & Divisi Kerja</a>
                <span>&rsaquo;</span>
                <span class="text-slate-800">{{ $areaName }}</span>
            </div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2.5">
                <span class="w-10 h-10 rounded-2xl {{ $areaStyles['bg'] }} text-white flex items-center justify-center text-lg shadow-sm">
                    <i class="fa-solid {{ $areaStyles['icon'] }}"></i>
                </span>
                <span>{{ $areaStyles['label'] }}</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl">
                @if($areaName === 'Tim Project')
                    {{ $areaStyles['desc'] }} (Total: {{ $workOrders->count() }} Laporan Proyek).
                @else
                    {{ $areaStyles['desc'] }} (Total: {{ $stats['total'] }} Aset/Peralatan terdaftar).
                @endif
            </p>
        </div>

        <!-- Kartu Metrik Ringkas -->
        @if($areaName === 'Tim Project')
            <div class="flex items-center gap-2">
                <span class="px-3.5 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1"></span>
                    <span>{{ $workOrders->where('status', 'in_progress')->count() }} Dikerjakan</span>
                </span>
                <span class="px-3.5 py-2 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-extrabold flex items-center space-x-1.5">
                    <i class="fa-solid fa-check text-blue-600 mr-1"></i>
                    <span>{{ $workOrders->where('status', 'closed')->count() }} Selesai</span>
                </span>
                @if($workOrders->where('status', 'open')->count() > 0)
                    <span class="px-3.5 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-extrabold">
                        {{ $workOrders->where('status', 'open')->count() }} Antrian
                    </span>
                @endif
            </div>
        @else
            <div class="flex items-center gap-2">
                <span class="px-3.5 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1"></span>
                    <span>{{ $stats['running'] }} Normal</span>
                </span>
                @if($stats['breakdown'] > 0)
                    <span class="px-3.5 py-2 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-extrabold flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping mr-1"></span>
                        <span>{{ $stats['breakdown'] }} Rusak</span>
                    </span>
                @endif
                @if($stats['maintenance'] > 0)
                    <span class="px-3.5 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-extrabold">
                        {{ $stats['maintenance'] }} Servis/Proyek
                    </span>
                @endif
            </div>
        @endif
    </div>

    <!-- Khusus Tim Project: Banner Penjelasan Karakteristik Kerja -->
    @if($areaName === 'Tim Project')
        <div class="p-4 rounded-3xl bg-emerald-50 border-2 border-emerald-300 text-emerald-950 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-start space-x-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 text-sm">
                    <i class="fa-solid fa-wrench"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-emerald-900 text-sm">Fokus Divisi Engineering Tim Project</h4>
                    <p class="text-emerald-800 mt-0.5 leading-relaxed">
                        Tim Project beroperasi terpisah dari teknisi perawatan mesin rutin. Tim ini bertugas menangani perbaikan fisik bangunan pabrik (lantai, dinding, talang, atap silo), pekerjaan mengelas struktur rangka baja, pembuatan/fabrikasi pintu gudang, serta instalasi perpipaan dan utilitas baru.
                    </p>
                </div>
            </div>
            <a href="{{ route('work-orders.create', ['type' => 'project', 'area' => 'Tim Project']) }}" class="btn-press px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-black shrink-0 shadow-sm">
                <i class="fa-solid fa-plus mr-1"></i> Buat WO Project
            </a>
        </div>
    @endif

    <!-- Khusus Kalibrasi: Banner Penjelasan Kalibrasi -->
    @if($areaName === 'Kalibrasi')
        <div class="p-4 rounded-3xl bg-amber-50 border-2 border-amber-300 text-amber-950 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-start space-x-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center shrink-0 text-sm">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-amber-900 text-sm">Fokus Divisi Kalibrasi & Instrumentasi</h4>
                    <p class="text-amber-800 mt-0.5 leading-relaxed">
                        Menjamin akurasi penimbangan sabun, sensor suhu plodder, pemancar tekanan boiler, dan flowmeter. Lakukan inspeksi berkala, verifikasi zero-drift, pengujian anak timbang standar, dan pencatatan masa berlaku sertifikat.
                    </p>
                </div>
            </div>
            <a href="{{ route('work-orders.create', ['type' => 'pm', 'area' => 'Kalibrasi']) }}" class="btn-press px-4 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-black shrink-0 shadow-sm">
                <i class="fa-solid fa-plus mr-1"></i> Buat WO Kalibrasi
            </a>
        </div>
    @endif

    @if($areaName === 'Tim Project')
        <!-- PUSAT LAPORAN PEKERJAAN TIM PROJECT -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-emerald-200 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-200 pb-4 gap-3">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                            Khusus Laporan Pekerjaan Fisik
                        </span>
                        <span class="text-xs text-slate-400 font-bold">PT. CANADA GREEN GATE</span>
                    </div>
                    <h3 class="font-black text-lg text-slate-900 tracking-tight mt-1 flex items-center space-x-2">
                        <i class="fa-solid fa-file-signature text-emerald-600"></i>
                        <span>Pusat Laporan Pekerjaan Tim Project ({{ $workOrders->count() }} Laporan)</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Laporan perbaikan fisik gedung/fasilitas: renovasi bangunan pabrik, pengelasan konstruksi, pembuatan pintu gudang, dan instalasi utilitas.
                    </p>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <a href="{{ route('work-orders.create', ['type' => 'project', 'area' => 'Tim Project']) }}" class="btn-press px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-md shadow-emerald-600/30 flex items-center space-x-1.5">
                        <i class="fa-solid fa-circle-plus"></i>
                        <span>+ Buat Laporan Proyek Baru</span>
                    </a>
                </div>
            </div>

            @if($workOrders->isEmpty())
                <div class="py-12 text-center text-slate-400">
                    <i class="fa-solid fa-clipboard-list text-4xl mb-3 text-slate-300"></i>
                    <p class="text-sm font-bold text-slate-600">Belum ada laporan proyek untuk Tim Project.</p>
                    <p class="text-xs text-slate-400 mt-1 mb-4">Mulai dengan mencatat laporan pekerjaan renovasi bangunan, pengelasan, atau pembuatan pintu.</p>
                    <a href="{{ route('work-orders.create', ['type' => 'project', 'area' => 'Tim Project']) }}" class="btn-press inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-black">
                        <i class="fa-solid fa-plus"></i>
                        <span>Buat Laporan Proyek Pertama</span>
                    </a>
                </div>
            @else
                <!-- Grid Kartu Laporan Proyek -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($workOrders as $wo)
                        <div class="bg-gradient-to-b from-slate-50 to-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-400 hover:shadow-lg transition-all flex flex-col justify-between group">
                            <div>
                                <!-- Header Laporan: Nomor WO, Status & Kategori -->
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-black text-xs tracking-wider">
                                            <i class="fa-solid fa-file-lines mr-1"></i> {{ $wo->wo_number }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">WO Project</span>
                                    </div>
                                    <span class="text-[11px] font-black px-2.5 py-1 rounded-full {{ $wo->status_badge['class'] }}">
                                        {{ $wo->status_badge['label'] }}
                                    </span>
                                </div>

                                <!-- Judul Proyek -->
                                <h4 class="font-black text-base text-slate-900 leading-snug mb-2 group-hover:text-emerald-700 transition-colors">
                                    <a href="{{ route('work-orders.show', $wo->id) }}">
                                        {{ $wo->title }}
                                    </a>
                                </h4>

                                <!-- Deskripsi Proyek -->
                                <p class="text-xs text-slate-600 leading-relaxed mb-4 line-clamp-3">
                                    {{ $wo->description }}
                                </p>

                                <!-- Progress Bar -->
                                <div class="p-3 bg-white rounded-xl border border-slate-200/90 mb-4">
                                    <div class="flex items-center justify-between text-xs font-extrabold mb-1.5">
                                        <span class="text-slate-600">Progress Pengerjaan Fisik</span>
                                        <span class="{{ $wo->progress_percentage == 100 ? 'text-emerald-600 font-black' : 'text-blue-600 font-black' }}">{{ $wo->progress_percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                        <div class="h-2.5 rounded-full {{ $wo->progress_percentage == 100 ? 'bg-emerald-500' : 'bg-gradient-to-r from-blue-500 to-emerald-500' }} transition-all" style="width: {{ $wo->progress_percentage }}%"></div>
                                    </div>
                                </div>

                                <!-- Tahapan Checklist Pekerjaan (Milestones) -->
                                @if(is_array($wo->checklist_tasks) && count($wo->checklist_tasks) > 0)
                                    <div class="space-y-1.5 mb-4 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1">
                                            Tahapan Pengerjaan ({{ count(array_filter($wo->checklist_tasks, fn($t) => !empty($t['done']))) }}/{{ count($wo->checklist_tasks) }} Selesai):
                                        </span>
                                        @foreach(array_slice($wo->checklist_tasks, 0, 4) as $task)
                                            <div class="flex items-center space-x-2 text-xs">
                                                @if(!empty($task['done']))
                                                    <i class="fa-solid fa-circle-check text-emerald-500 text-xs shrink-0"></i>
                                                    <span class="text-slate-500 line-through truncate text-[11px]">{{ $task['task'] ?? '' }}</span>
                                                @else
                                                    <i class="fa-regular fa-circle text-slate-300 text-xs shrink-0"></i>
                                                    <span class="text-slate-700 font-semibold truncate text-[11px]">{{ $task['task'] ?? '' }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                        @if(count($wo->checklist_tasks) > 4)
                                            <span class="text-[10px] text-slate-400 font-bold block pl-5">+{{ count($wo->checklist_tasks) - 4 }} tahapan lainnya...</span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Meta Info: Target & PIC -->
                                <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-500 py-2 border-t border-slate-100 mb-2">
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">Target Deadline:</span>
                                        <span class="font-extrabold text-slate-700">
                                            {{ $wo->target_date ? \Carbon\Carbon::parse($wo->target_date)->format('d M Y') : 'Sesuai Rencana' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-bold">Petugas Pelaksana:</span>
                                        <span class="font-extrabold text-emerald-700">
                                            {{ $wo->engineer?->name ?? 'Tim Project' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Laporan -->
                            <div class="flex items-center space-x-2 pt-3 border-t border-slate-100">
                                <a href="{{ route('work-orders.show', $wo->id) }}" class="btn-press flex-1 py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black text-center shadow-xs">
                                    Buka Detail & Update Progres Laporan &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- DAFTAR PERALATAN & FASILITAS PENDUKUNG TIM PROJECT (SEKUNDER) -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-800 flex items-center space-x-2">
                        <i class="fa-solid fa-toolbox text-slate-500"></i>
                        <span>Peralatan Fabrikasi & Alat Kerja Tim Project ({{ $machines->count() }} Peralatan)</span>
                    </h3>
                    <span class="text-xs text-slate-400">Inventaris mesin las, mesin cutting, bender pipa, dan generator yang digunakan Tim Project saat mengerjakan proyek.</span>
                </div>
                <a href="{{ route('machines.qr-print', ['area' => 'Tim Project']) }}" class="btn-press px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <i class="fa-solid fa-print mr-1"></i> Cetak QR Peralatan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($machines as $machine)
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">{{ $machine->code }}</span>
                                <span class="text-[9px] font-black px-1.5 py-0.5 rounded {{ $machine->status_badge['class'] }}">{{ $machine->status_badge['label'] }}</span>
                            </div>
                            <h5 class="font-extrabold text-xs text-slate-800 line-clamp-1 mt-1">{{ $machine->name }}</h5>
                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ $machine->brand_type ?? $machine->location }}</span>
                        </div>
                        <div class="flex items-center space-x-1 mt-2.5 pt-2 border-t border-slate-200/80">
                            <a href="{{ route('machines.show', $machine->id) }}" class="btn-press flex-1 py-1 px-2 rounded-lg bg-white hover:bg-slate-200 text-slate-700 text-[10px] font-bold text-center border border-slate-200">
                                Lihat Alat &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- TAB TAMPILAN: DAFTAR MESIN/ALAT/ASET (AREA LAINNYA) -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
            
            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-6">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900 tracking-tight">
                        <i class="fa-solid fa-gears text-blue-600 mr-1.5"></i> Daftar Mesin & Peralatan di {{ $areaName }} ({{ $machines->count() }} Unit)
                    </h3>
                    <span class="text-xs text-slate-500">Klik pada unit untuk melihat history lengkap, QR Code, atau input checklist.</span>
                </div>
                <a href="{{ route('machines.qr-print', ['area' => $areaName]) }}" class="btn-press px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <i class="fa-solid fa-print mr-1"></i> Cetak QR Divisi Ini
                </a>
            </div>

            <!-- Grid Mesin Area -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($machines as $machine)
                    <div class="bg-slate-50 hover:bg-slate-100/80 rounded-2xl p-4 border border-slate-200 transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-extrabold text-[10px] tracking-wider">{{ $machine->code }}</span>
                                    <h4 class="font-extrabold text-sm text-slate-900 mt-1 leading-tight">{{ $machine->name }}</h4>
                                </div>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-black {{ $machine->status_badge['class'] }}">
                                    {{ $machine->status_badge['label'] }}
                                </span>
                            </div>

                            <div class="text-xs text-slate-500 space-y-1 mb-3">
                                <div class="flex items-center space-x-1.5">
                                    <i class="fa-solid fa-location-dot text-slate-400 w-4 text-center"></i>
                                    <span>{{ $machine->location }}</span>
                                </div>
                                @if($machine->brand_type)
                                    <div class="flex items-center space-x-1.5">
                                        <i class="fa-solid fa-tag text-slate-400 w-4 text-center"></i>
                                        <span>{{ $machine->brand_type }}</span>
                                    </div>
                                @endif
                                @if($machine->operating_hours > 0)
                                    <div class="flex items-center space-x-1.5">
                                        <i class="fa-solid fa-stopwatch text-slate-400 w-4 text-center"></i>
                                        <span>{{ number_format($machine->operating_hours) }} Jam Operasi</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Cepat Mesin -->
                        <div class="flex items-center space-x-2 pt-2 border-t border-slate-200/80">
                            <a href="{{ route('machines.show', $machine->id) }}" class="btn-press flex-1 py-1.5 px-3 rounded-xl bg-white hover:bg-blue-600 hover:text-white border border-slate-200 text-slate-700 text-xs font-bold text-center transition-all">
                                Detail & QR &rarr;
                            </a>
                            <a href="{{ route('checklists.create', ['machine_id' => $machine->id]) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-600 hover:text-white text-xs font-bold" title="Isi Ceklis">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </a>
                            <a href="{{ route('corrective.create', ['machine_id' => $machine->id]) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white text-xs font-bold" title="Lapor Kerusakan">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- BAGIAN BAWAH: TIKET REPARASI, CEKLIS & WORK ORDER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Perbaikan Terkini di Area Ini -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                        <i class="fa-solid fa-wrench text-rose-600"></i>
                        <span>Corrective Maintenance</span>
                    </h3>
                    <a href="{{ route('corrective.index', ['area' => $areaName]) }}" class="text-xs font-bold text-blue-600 hover:underline">
                        Semua &rarr;
                    </a>
                </div>

                @if($repairs->isEmpty())
                    <div class="py-8 text-center text-xs text-slate-400 font-bold">
                        <i class="fa-solid fa-check-circle text-emerald-500 text-2xl mb-1 block"></i>
                        Semua mesin beroperasi normal, tidak ada tiket aktif.
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($repairs->take(5) as $repair)
                            <a href="{{ route('corrective.show', $repair->id) }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-all">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-extrabold text-xs text-slate-900 truncate">{{ $repair->machine?->code }}</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $repair->status_badge['class'] }}">{{ $repair->status_badge['label'] }}</span>
                                </div>
                                <span class="text-xs text-slate-600 block line-clamp-1">{{ $repair->problem_description }}</span>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                    <span>{{ $repair->reported_at?->diffForHumans() }}</span>
                                    <span>Teknisi: {{ $repair->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Checklist Terkini di Area Ini -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                        <i class="fa-solid fa-clipboard-check text-emerald-600"></i>
                        <span>Riwayat Checklist</span>
                    </h3>
                    <a href="{{ route('checklists.index', ['area' => $areaName]) }}" class="text-xs font-bold text-blue-600 hover:underline">
                        Semua &rarr;
                    </a>
                </div>

                @if($checklists->isEmpty())
                    <div class="py-8 text-center text-xs text-slate-400 font-bold">
                        <i class="fa-solid fa-clipboard text-slate-300 text-2xl mb-1 block"></i>
                        Belum ada rekaman checklist untuk area ini.
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($checklists->take(5) as $ck)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-extrabold text-xs text-slate-900">{{ $ck->machine?->code }}</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $ck->status_badge['class'] }}">
                                        {{ $ck->status_badge['label'] }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-[10px] text-slate-500">
                                    <span>Periode: {{ $ck->period_label }} ({{ $ck->completion_percentage }}%)</span>
                                    <span>Oleh: {{ $ck->user?->name }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Work Orders Aktif di Area Ini -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                        <i class="fa-solid fa-list-check text-indigo-600"></i>
                        <span>Work Order (WO PM & Project)</span>
                    </h3>
                    <a href="{{ route('work-orders.index', ['area' => $areaName]) }}" class="text-xs font-bold text-blue-600 hover:underline">
                        Semua WO &rarr;
                    </a>
                </div>

                @if($workOrders->isEmpty())
                    <div class="py-8 text-center text-xs text-slate-400 font-bold">
                        <i class="fa-solid fa-folder-open text-slate-300 text-2xl mb-1 block"></i>
                        Tidak ada work order yang tercatat untuk area ini.
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($workOrders->take(5) as $wo)
                            <a href="{{ route('work-orders.show', $wo->id) }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-all">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="text-[10px] font-black {{ $wo->type_badge['class'] }} px-2 py-0.5 rounded">{{ $wo->type_badge['label'] }}</span>
                                        <span class="text-[10px] font-bold text-slate-600">{{ $wo->wo_number }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $wo->status_badge['class'] }}">{{ $wo->status_badge['label'] }}</span>
                                </div>
                                <span class="font-bold text-xs text-slate-900 block truncate">{{ $wo->title }}</span>
                                <!-- Progress Bar -->
                                <div class="w-full bg-slate-200 rounded-full h-1.5 mt-2">
                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $wo->progress_percentage }}%"></div>
                                </div>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                    <span>Progress: {{ $wo->progress_percentage }}%</span>
                                    <span>PIC: {{ $wo->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    @endif

</div>
@endsection
