@extends('layouts.app')

@section('title', 'Work Order PM & Project - Engineering System')
@section('page_title', 'Work Order PM & Project')

@section('content')
<div class="space-y-6">

    <!-- Header Work Order -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-list-check text-indigo-600"></i>
                <span>{{ __('Work Order PM & Project') }}</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Manajemen penugasan teknisi untuk pemeliharaan preventif terjadwal (WO PM) dan proyek modifikasi / instalasi mesin (WO Project).
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('work-orders.create', ['type' => 'pm']) }}" class="btn-press px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold shadow-md shadow-blue-600/30 flex items-center space-x-1.5">
                <i class="fa-solid fa-calendar-check"></i>
                <span>+ {{ __('Work Order') }} PM</span>
            </a>
            <a href="{{ route('work-orders.create', ['type' => 'project']) }}" class="btn-press px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-md shadow-indigo-600/30 flex items-center space-x-1.5">
                <i class="fa-solid fa-diagram-project"></i>
                <span>+ {{ __('Work Order') }} Project</span>
            </a>
        </div>
    </div>

    <!-- STATISTIK KARTU WORK ORDER -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Total WO</span>
            <span class="text-2xl font-black text-slate-900 mt-0.5 block">{{ $stats['total'] }}</span>
            <span class="text-[10px] text-slate-500 font-medium">Semua Penugasan</span>
        </div>
        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-xs">
            <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-wider block">WO PM</span>
            <span class="text-2xl font-black text-blue-800 mt-0.5 block">{{ $stats['pm'] }}</span>
            <span class="text-[10px] text-blue-600 font-medium">Preventive Maint.</span>
        </div>
        <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-200 shadow-xs">
            <span class="text-[10px] text-indigo-600 font-extrabold uppercase tracking-wider block">WO Project</span>
            <span class="text-2xl font-black text-indigo-800 mt-0.5 block">{{ $stats['project'] }}</span>
            <span class="text-[10px] text-indigo-600 font-medium">Proyek & Modifikasi</span>
        </div>
        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-xs">
            <span class="text-[10px] text-amber-700 font-extrabold uppercase tracking-wider block">Status Open</span>
            <span class="text-2xl font-black text-amber-800 mt-0.5 block">{{ $stats['open'] }}</span>
            <span class="text-[10px] text-amber-700 font-medium">Belum Dikerjakan</span>
        </div>
        <div class="bg-sky-50 rounded-2xl p-4 border border-sky-200 shadow-xs">
            <span class="text-[10px] text-sky-700 font-extrabold uppercase tracking-wider block">In Progress</span>
            <span class="text-2xl font-black text-sky-800 mt-0.5 block">{{ $stats['in_progress'] }}</span>
            <span class="text-[10px] text-sky-700 font-medium">Sedang Berjalan</span>
        </div>
        <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-xs">
            <span class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider block">Closed</span>
            <span class="text-2xl font-black text-emerald-800 mt-0.5 block">{{ $stats['closed'] }}</span>
            <span class="text-[10px] text-emerald-600 font-medium">Selesai 100%</span>
        </div>
    </div>

    <!-- TABS PILIHAN JENIS & FILTER -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 space-y-3">
        <!-- Tab Bar -->
        <div class="flex items-center space-x-2 border-b border-slate-200 pb-3">
            <a href="{{ route('work-orders.index', ['type' => 'all']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('type', 'all') === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua WO ({{ $stats['total'] }})
            </a>
            <a href="{{ route('work-orders.index', ['type' => 'pm']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('type') === 'pm' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                WO Preventive Maintenance ({{ $stats['pm'] }})
            </a>
            <a href="{{ route('work-orders.index', ['type' => 'project']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('type') === 'project' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                WO Project & Improvement ({{ $stats['project'] }})
            </a>
        </div>

        <!-- Filter Sub -->
        <form method="GET" action="{{ route('work-orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end pt-1">
            <input type="hidden" name="type" value="{{ request('type', 'all') }}">

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Status Pengerjaan:</label>
                <select name="status" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open (Belum Dimulai)</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress (Dikerjakan)</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed (Selesai 100%)</option>
                </select>
            </div>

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

            <div class="sm:col-span-2 flex items-center space-x-2">
                <button type="submit" class="btn-press flex-1 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold">
                    <i class="fa-solid fa-filter mr-1"></i> Terapkan Filter
                </button>
                <a href="{{ route('work-orders.index') }}" class="btn-press py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- DAFTAR WORK ORDERS -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                Daftar Penugasan Work Order ({{ $workOrders->total() }})
            </span>
            <span class="text-[11px] text-slate-400 font-medium">Halaman {{ $workOrders->currentPage() }} dari {{ $workOrders->lastPage() }}</span>
        </div>

        @if($workOrders->isEmpty())
            <div class="py-12 text-center text-xs text-slate-400 font-bold">
                <i class="fa-solid fa-folder-open text-slate-300 text-3xl mb-2 block"></i>
                Tidak ada data Work Order yang sesuai kriteria pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="py-3 px-4">No. WO & Jenis</th>
                            <th class="py-3 px-4">Judul Pekerjaan</th>
                            <th class="py-3 px-4">Mesin / Area</th>
                            <th class="py-3 px-4">Teknisi PIC</th>
                            <th class="py-3 px-4">Target Waktu</th>
                            <th class="py-3 px-4" style="width: 140px;">Progress</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($workOrders as $wo)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- No WO & Type -->
                                <td class="py-3.5 px-4">
                                    <span class="font-black text-slate-900 block">{{ $wo->wo_number }}</span>
                                    <span class="text-[9px] font-black px-2 py-0.5 rounded {{ $wo->type_badge['class'] }} inline-block mt-0.5">
                                        {{ $wo->type_badge['label'] }}
                                    </span>
                                </td>

                                <!-- Title -->
                                <td class="py-3.5 px-4 max-w-xs">
                                    <span class="font-extrabold text-slate-900 block truncate">{{ $wo->title }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium block truncate mt-0.5">{{ $wo->description }}</span>
                                </td>

                                <!-- Mesin & Area -->
                                <td class="py-3.5 px-4">
                                    @if($wo->machine)
                                        <span class="font-bold text-slate-800 block">{{ $wo->machine->name }}</span>
                                        <span class="text-[10px] text-slate-400">[{{ $wo->machine->code }}] &bull; {{ $wo->production_area }}</span>
                                    @else
                                        <span class="font-bold text-slate-700 block">Area Produksi</span>
                                        <span class="text-[10px] text-slate-400">{{ $wo->production_area }}</span>
                                    @endif
                                </td>

                                <!-- PIC -->
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $wo->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $wo->engineer?->specialization ?? 'Engineering' }}</span>
                                </td>

                                <!-- Target -->
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">
                                        {{ $wo->target_date ? $wo->target_date->format('d M Y') : '-' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">Dibuat: {{ $wo->created_at->format('d M') }}</span>
                                </td>

                                <!-- Progress -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-between text-[10px] font-extrabold text-slate-700 mb-1">
                                        <span>{{ $wo->progress_percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $wo->progress_percentage }}%"></div>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ $wo->status_badge['class'] }}">
                                        {{ $wo->status_badge['label'] }}
                                    </span>
                                </td>

                                <!-- Action -->
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('work-orders.show', $wo->id) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold transition-all inline-block">
                                        Detail & Checklist
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $workOrders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
