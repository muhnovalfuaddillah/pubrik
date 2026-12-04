@extends('layouts.app')

@section('title', 'Riwayat Ceklis Mesin Per Plant - PT. CANADA GREEN GATE')

@section('content')
<div class="space-y-4">

    <!-- Tombol Tambah Ceklis Besar di Atas -->
    <a href="{{ route('checklists.create', ['plant' => $plantFilter !== 'all' ? $plantFilter : 'all']) }}" class="btn-press w-full py-4 px-4 rounded-3xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm shadow-lg shadow-emerald-600/25 flex items-center justify-center space-x-2 block text-center transition-all">
        <i class="fa-solid fa-plus-circle text-xl"></i>
        <span>{{ __('+ ISI CEKLIS MESIN BARU') }}</span>
    </a>

    <!-- FILTER UTAMA: PILIHAN PLANT PABRIK (PER PLANT) -->
    <div class="bg-white rounded-3xl p-4 shadow-sm border border-slate-200 space-y-2.5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                <i class="fa-solid fa-industry text-emerald-600"></i>
                <span>{{ __('Filter Ceklis Per Plant Pabrik:') }}</span>
            </span>
            <span class="text-[10px] font-bold text-slate-400">
                {{ $checklists->total() }} {{ __('Ceklis Ditampilkan') }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
            <!-- Semua Plant -->
            <a href="{{ route('checklists.index', ['plant' => 'all', 'period' => $periodType]) }}"
               class="p-2.5 rounded-2xl border-2 text-left transition-all {{ $plantFilter === 'all' ? 'border-blue-600 bg-blue-50/80 text-blue-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-white' }}">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-black">{{ __('Semua Plant') }}</span>
                    <i class="fa-solid fa-border-all text-[11px] {{ $plantFilter === 'all' ? 'text-blue-600' : 'text-slate-400' }}"></i>
                </div>
                <span class="text-[10px] font-extrabold block {{ $plantFilter === 'all' ? 'text-blue-700' : 'text-slate-500' }}">
                    {{ $plantCounts['all'] }} {{ __('Total Ceklis') }}
                </span>
            </a>

            <!-- Plant Saponification -->
            <a href="{{ route('checklists.index', ['plant' => 'Saponification', 'period' => $periodType]) }}"
               class="p-2.5 rounded-2xl border-2 text-left transition-all {{ $plantFilter === 'Saponification' ? 'border-cyan-600 bg-cyan-50/80 text-cyan-950 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-white' }}">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-black truncate">Saponification</span>
                    <i class="fa-solid fa-soap text-[11px] {{ $plantFilter === 'Saponification' ? 'text-cyan-600' : 'text-slate-400' }}"></i>
                </div>
                <span class="text-[10px] font-extrabold block {{ $plantFilter === 'Saponification' ? 'text-cyan-800' : 'text-slate-500' }}">
                    {{ $plantCounts['Saponification'] }} {{ __('Ceklis') }}
                </span>
            </a>

            <!-- Plant Packing Line -->
            <a href="{{ route('checklists.index', ['plant' => 'Packing Line', 'period' => $periodType]) }}"
               class="p-2.5 rounded-2xl border-2 text-left transition-all {{ $plantFilter === 'Packing Line' ? 'border-indigo-600 bg-indigo-50/80 text-indigo-950 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-white' }}">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-black truncate">Packing Line</span>
                    <i class="fa-solid fa-boxes-packing text-[11px] {{ $plantFilter === 'Packing Line' ? 'text-indigo-600' : 'text-slate-400' }}"></i>
                </div>
                <span class="text-[10px] font-extrabold block {{ $plantFilter === 'Packing Line' ? 'text-indigo-800' : 'text-slate-500' }}">
                    {{ $plantCounts['Packing Line'] }} {{ __('Ceklis') }}
                </span>
            </a>

            <!-- Divisi Kalibrasi -->
            <a href="{{ route('checklists.index', ['plant' => 'Kalibrasi', 'period' => $periodType]) }}"
               class="p-2.5 rounded-2xl border-2 text-left transition-all {{ $plantFilter === 'Kalibrasi' ? 'border-amber-600 bg-amber-50/80 text-amber-950 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-white' }}">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-black truncate">{{ __('Kalibrasi') }}</span>
                    <i class="fa-solid fa-scale-balanced text-[11px] {{ $plantFilter === 'Kalibrasi' ? 'text-amber-600' : 'text-slate-400' }}"></i>
                </div>
                <span class="text-[10px] font-extrabold block {{ $plantFilter === 'Kalibrasi' ? 'text-amber-800' : 'text-slate-500' }}">
                    {{ $plantCounts['Kalibrasi'] }} {{ __('Ceklis') }}
                </span>
            </a>

            <!-- Tim Project -->
            <a href="{{ route('checklists.index', ['plant' => 'Tim Project', 'period' => $periodType]) }}"
               class="p-2.5 rounded-2xl border-2 text-left transition-all {{ $plantFilter === 'Tim Project' ? 'border-emerald-600 bg-emerald-50/80 text-emerald-950 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-white' }}">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-black truncate">{{ __('Tim Project') }}</span>
                    <i class="fa-solid fa-helmet-safety text-[11px] {{ $plantFilter === 'Tim Project' ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                </div>
                <span class="text-[10px] font-extrabold block {{ $plantFilter === 'Tim Project' ? 'text-emerald-800' : 'text-slate-500' }}">
                    {{ $plantCounts['Tim Project'] }} {{ __('Ceklis') }}
                </span>
            </a>
        </div>
    </div>

    <!-- TAB PILIHAN PERIODE (HARIAN / BULANAN / TAHUNAN) -->
    <div class="bg-white rounded-2xl p-2 shadow-sm border border-slate-200 flex items-center justify-between text-xs font-black">
        <a href="{{ route('checklists.index', ['plant' => $plantFilter, 'period' => 'all']) }}"
           class="flex-1 py-2 text-center rounded-xl transition-all {{ $periodType === 'all' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ __('Semua Periode') }}
        </a>
        <a href="{{ route('checklists.index', ['plant' => $plantFilter, 'period' => 'daily']) }}"
           class="flex-1 py-2 text-center rounded-xl transition-all {{ $periodType === 'daily' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ __('Harian') }} ({{ $counts['daily'] }})
        </a>
        <a href="{{ route('checklists.index', ['plant' => $plantFilter, 'period' => 'monthly']) }}"
           class="flex-1 py-2 text-center rounded-xl transition-all {{ $periodType === 'monthly' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ __('Bulanan') }} ({{ $counts['monthly'] }})
        </a>
        <a href="{{ route('checklists.index', ['plant' => $plantFilter, 'period' => 'yearly']) }}"
           class="flex-1 py-2 text-center rounded-xl transition-all {{ $periodType === 'yearly' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ __('Tahunan') }} ({{ $counts['yearly'] }})
        </a>
    </div>

    <!-- DAFTAR KARTU CEKLIS BERBASIS PLANT -->
    <div class="space-y-3">
        @forelse($checklists as $chk)
            <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-start justify-between gap-3 hover:border-slate-300 transition-all">
                <div class="space-y-1.5 flex-1 min-w-0">
                    
                    <!-- Badges Baris Atas: Plant + Kode Mesin + Status + Periode -->
                    <div class="flex items-center space-x-1.5 flex-wrap gap-y-1">
                        <!-- Plant Badge -->
                        @if($chk->machine->production_area === 'Saponification')
                            <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-cyan-100 text-cyan-800 border border-cyan-200 inline-flex items-center space-x-1">
                                <i class="fa-solid fa-soap text-[9px]"></i>
                                <span>Plant Saponifikasi</span>
                            </span>
                        @elseif($chk->machine->production_area === 'Packing Line')
                            <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 border border-indigo-200 inline-flex items-center space-x-1">
                                <i class="fa-solid fa-boxes-packing text-[9px]"></i>
                                <span>Plant Packing</span>
                            </span>
                        @elseif($chk->machine->production_area === 'Kalibrasi')
                            <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200 inline-flex items-center space-x-1">
                                <i class="fa-solid fa-scale-balanced text-[9px]"></i>
                                <span>Divisi Kalibrasi</span>
                            </span>
                        @else
                            <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center space-x-1">
                                <i class="fa-solid fa-helmet-safety text-[9px]"></i>
                                <span>Tim Project</span>
                            </span>
                        @endif

                        <!-- Kode Mesin -->
                        <span class="font-mono text-[11px] font-black text-slate-900 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                            {{ $chk->machine->code }}
                        </span>

                        <!-- Status Kondisi Mesin -->
                        <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full {{ $chk->status_badge['bg'] }}">
                            {{ $chk->status_badge['label'] }}
                        </span>

                        <!-- Periode Label -->
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                            {{ $chk->period_label }}
                        </span>

                        @if($chk->shift)
                            <span class="text-[10px] font-semibold text-slate-400">
                                &bull; {{ $chk->shift }}
                            </span>
                        @endif
                    </div>

                    <!-- Nama Mesin & Lokasi -->
                    <a href="{{ route('machines.show', $chk->machine_id) }}" class="font-black text-sm sm:text-base text-slate-900 block hover:text-blue-600 transition-colors">
                        {{ $chk->machine->name }}
                    </a>

                    <div class="text-[11px] text-slate-500 flex items-center space-x-2">
                        <span><i class="fa-solid fa-location-dot text-[10px] text-slate-400 mr-1"></i> {{ $chk->machine->location }}</span>
                        <span>&bull;</span>
                        <span>{{ $chk->check_date->format('d M Y') }} ({{ $chk->check_time ? substr($chk->check_time, 0, 5) : '-' }})</span>
                        <span>&bull;</span>
                        <span>Diperiksa: <strong class="text-slate-700">{{ $chk->user ? $chk->user->name : '-' }}</strong></span>
                    </div>

                    <!-- Parameter Komponen Summary -->
                    @if(is_array($chk->items_summary) && count($chk->items_summary) > 0)
                        <div class="pt-1 flex flex-wrap gap-1 text-[10px]">
                            @foreach($chk->items_summary as $k => $itm)
                                @if(($itm['status'] ?? '') === 'NOK')
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold border border-rose-200">
                                        ❌ {{ $itm['label'] ?? $k }}
                                    </span>
                                @endif
                            @endforeach
                            @if($chk->overall_status === 'normal')
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                    ✅ Seluruh {{ count($chk->items_summary) }} Parameter Normal
                                </span>
                            @endif
                        </div>
                    @endif

                    @if($chk->notes)
                        <p class="text-[11px] text-slate-600 italic bg-slate-50 p-2.5 rounded-xl border border-slate-100 mt-1">
                            "{{ $chk->notes }}"
                        </p>
                    @endif
                </div>

                <!-- Tombol Aksi Cepat Sisi Kanan -->
                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                    <div class="flex items-center space-x-1.5">
                        @if($chk->photo_evidence)
                            @php $chkUrl = route('media.show', ['path' => ltrim($chk->photo_evidence, '/')]); @endphp
                            <button type="button" onclick="openImageModal(@js($chkUrl), @js('Bukti Ceklis ' . $chk->period_label . ' - ' . $chk->machine->name))"
                                    class="btn-press px-2.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-black border border-blue-200 flex items-center space-x-1">
                                <i class="fa-solid fa-camera"></i>
                                <span>Foto</span>
                            </button>
                        @endif
                        <a href="{{ route('checklists.show', $chk->id) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-black transition-all">
                            Rincian &rarr;
                        </a>
                        @if(auth()->user()->canViewAllData() || auth()->id() == $chk->user_id)
                            <form id="delete-chk-{{ $chk->id }}" method="POST" action="{{ route('checklists.destroy', $chk->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus lembar ceklis mesin {{ $chk->machine->code }} ini?')){ document.getElementById('delete-chk-{{ $chk->id }}').submit(); }" class="btn-press px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition-all" title="Hapus Ceklis">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                    <a href="{{ route('machines.show', ['machine' => $chk->machine_id, 'from_qr' => 1]) }}" class="text-[10px] text-emerald-700 hover:underline font-extrabold">
                        Buka Mesin &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center text-slate-400 text-xs space-y-2 border border-slate-200">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-300 flex items-center justify-center text-3xl mx-auto mb-2">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <p class="font-extrabold text-sm text-slate-700">Belum ada riwayat ceklis untuk filter ini.</p>
                <p class="text-[11px] text-slate-400">
                    {{ $plantFilter !== 'all' ? "Tidak ditemukan ceklis di Plant {$plantFilter}." : 'Belum ada ceklis yang tercatat dalam sistem.' }}
                </p>
                <a href="{{ route('checklists.create', ['plant' => $plantFilter !== 'all' ? $plantFilter : 'all']) }}" class="inline-block mt-3 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold shadow-sm">
                    + Isi Ceklis Sekarang
                </a>
            </div>
        @endforelse
    </div>

    @if($checklists->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs">
            {{ $checklists->links() }}
        </div>
    @endif

</div>
@endsection
