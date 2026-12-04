@extends('layouts.app')

@section('title', 'Katalog Mesin Pabrik (86 Mesin)')

@section('content')
<div class="space-y-5">

    <!-- Header & Action -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">{{ __('Data Mesin') }} (100 {{ __('Mesin') }})</h1>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('Katalog 100 Mesin Pabrik') }} &bull; PT. CANADA GREEN GATE</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('machines.qr-print') }}" class="btn-touch px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <i class="fa-solid fa-print mr-1"></i> {{ __('Cetak Stiker QR') }}
                </a>
                <a href="{{ route('machines.create') }}" class="btn-touch px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-sm">
                    <i class="fa-solid fa-plus mr-1"></i> {{ __('+ TAMBAH MESIN BARU') }}
                </a>
            </div>
        </div>

        <!-- 1-Click Area & Location Pills -->
        <div class="space-y-3">
            <div>
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider block mb-1.5">{{ __('Area Produksi') }}:</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('machines.index', ['status' => request('status')]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ !request('area') || request('area') === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ __('Semua') }} ({{ $counts['all'] }})
                    </a>
                    <a href="{{ route('machines.index', ['area' => 'Saponification', 'status' => request('status')]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('area') === 'Saponification' ? 'bg-cyan-600 text-white shadow-sm' : 'bg-cyan-50 text-cyan-800 hover:bg-cyan-100 border border-cyan-200' }}">
                        Saponification ({{ $counts['saponification'] }})
                    </a>
                    <a href="{{ route('machines.index', ['area' => 'Packing Line', 'status' => request('status')]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('area') === 'Packing Line' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-indigo-50 text-indigo-800 hover:bg-indigo-100 border border-indigo-200' }}">
                        Packing Line ({{ $counts['packing'] }})
                    </a>
                    <a href="{{ route('machines.index', ['area' => 'Kalibrasi', 'status' => request('status')]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('area') === 'Kalibrasi' ? 'bg-amber-600 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200' }}">
                        Kalibrasi ({{ $counts['kalibrasi'] }})
                    </a>
                    <a href="{{ route('machines.index', ['area' => 'Tim Project', 'status' => request('status')]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('area') === 'Tim Project' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200' }}">
                        Tim Project ({{ $counts['project'] }})
                    </a>
                </div>
            </div>

            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Pilih Line / Lokasi:</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('machines.index', ['area' => request('area'), 'status' => request('status')]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ !request('location') ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua Line
                    </a>
                    @foreach($locations as $loc)
                        <a href="{{ route('machines.index', ['location' => $loc, 'area' => request('area'), 'status' => request('status')]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ request('location') == $loc ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $loc }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Search Bar & Status Filter Sederhana -->
        <form method="GET" action="{{ route('machines.index') }}" class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <input type="hidden" name="area" value="{{ request('area') }}">
            <input type="hidden" name="location" value="{{ request('location') }}">
            
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama mesin, motor, no seri..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 pl-9 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
            </div>

            <div class="flex space-x-1.5">
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kondisi</option>
                    <option value="running" {{ request('status') == 'running' ? 'selected' : '' }}>🟢 Normal</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>🟡 Maintenance</option>
                    <option value="breakdown" {{ request('status') == 'breakdown' ? 'selected' : '' }}>🔴 Rusak</option>
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs whitespace-nowrap shadow-sm">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Machine Cards Grid (Tampilan Kotak Bersih & Mudah Dilihat di HP) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
        @forelse($machines as $machine)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 hover:shadow-md transition-all flex flex-col justify-between">
                
                <div>
                    <!-- Code & Status Header -->
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-1.5">
                            <span class="font-mono text-xs font-extrabold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                                {{ $machine->code }}
                            </span>
                            <span class="text-[10px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                                {{ $machine->location }}
                            </span>
                        </div>

                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $machine->status_badge['bg'] }}">
                            @if($machine->status === 'running')
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span>
                            @elseif($machine->status === 'breakdown')
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1 animate-pulse"></span>
                            @else
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1"></span>
                            @endif
                            {{ $machine->status_badge['label'] }}
                        </span>
                    </div>

                    <!-- Machine Name -->
                    <a href="{{ route('machines.show', $machine->id) }}" class="font-bold text-sm text-slate-900 hover:text-blue-600 block leading-snug">
                        {{ $machine->name }}
                    </a>

                    @if($machine->machine_number)
                        <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">No Mesin: {{ $machine->machine_number }}</span>
                    @endif

                    <!-- Specs Short Snippet -->
                    <p class="text-[11px] text-slate-500 mt-2 line-clamp-2 leading-relaxed bg-slate-50 p-2 rounded-lg border border-slate-100 font-mono">
                        {{ $machine->identity_specs ?: 'Spesifikasi standar pabrik' }}
                    </p>
                </div>

                <!-- Action Buttons: Detail, Edit, QR, Ceklis, Lapor -->
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-1 text-center">
                    <div class="flex items-center space-x-1">
                        <a href="{{ route('machines.show', $machine->id) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-bold transition-all" title="Lihat Detail & History">
                            <i class="fa-solid fa-eye text-slate-500 mr-0.5"></i> Detail
                        </a>
                        <a href="{{ route('machines.edit', $machine->id) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold transition-all" title="Edit Data Mesin">
                            <i class="fa-solid fa-pen-to-square mr-0.5"></i> Edit
                        </a>
                        <a href="{{ route('machines.qr-print', ['id' => $machine->id]) }}" class="btn-press py-1.5 px-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition-all" title="Cetak Stiker QR Mesin">
                            <i class="fa-solid fa-qrcode"></i>
                        </a>
                    </div>
                    <div class="flex items-center space-x-1">
                        <a href="{{ route('checklists.create', ['machine_id' => $machine->id]) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold border border-emerald-200 transition-all" title="Isi Ceklis">
                            <i class="fa-solid fa-clipboard-check mr-0.5"></i> Ceklis
                        </a>
                        <a href="{{ route('corrective.create', ['machine_id' => $machine->id]) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold border border-rose-200 transition-all" title="Lapor Kerusakan">
                            <i class="fa-solid fa-wrench mr-0.5"></i> Lapor
                        </a>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-400">
                <i class="fa-solid fa-gears text-4xl mb-2 text-slate-300"></i>
                <p class="text-sm font-bold text-slate-600">Tidak ada mesin yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('machines.index') }}" class="inline-block mt-2 text-xs font-bold text-blue-600 hover:underline">
                    Reset Filter
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination Sederhana -->
    @if($machines->hasPages())
        <div class="p-3 bg-white rounded-xl border border-slate-200">
            {{ $machines->links() }}
        </div>
    @endif

</div>
@endsection
