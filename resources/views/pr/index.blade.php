@extends('layouts.app')

@section('page_title', __('Purchase Requisition (PR)'))

@section('content')
<div class="space-y-6">

    <!-- HEADER & ACTION -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                        {{ app()->getLocale() == 'en' ? '5-STAGE PROCUREMENT WORKFLOW' : 'ALUR PENGADAAN 5 TAHAP' }}
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">&bull; PT. CANADA GREEN GATE</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    {{ __('Dasbor Purchase Requisition') }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    {{ app()->getLocale() == 'en' 
                        ? 'Track engineering procurement in 5 editable stages: 1. PR ➔ 2. Submitted ➔ 3. Hold ➔ 4. PO ➔ 5. Close Order / Goods Arrived' 
                        : 'Pantau pengadaan spare part & material dalam 5 tahap (semua bisa diedit): 1. PR ➔ 2. Diajukan ➔ 3. Hold ➔ 4. PO ➔ 5. Close Order / Barang Datang' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pr.create') }}" class="btn-press inline-flex items-center space-x-2 px-5 py-3 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs shadow-lg shadow-amber-600/25 transition-all">
                    <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
                    <span>{{ __('Buat Pengajuan PR') }} (Tahap 1)</span>
                </a>
            </div>
        </div>

        <!-- 5-STAGE WORKFLOW PIPELINE EXPLAINER BANNER -->
        <div class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            <div class="p-3 rounded-2xl bg-amber-50/70 border border-amber-200/60 flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">1</div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-amber-900 leading-tight">1. PR</h4>
                    <p class="text-[10px] text-amber-700 truncate">{{ app()->getLocale() == 'en' ? 'PR form & photo' : 'Buat form PR & foto' }}</p>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-sky-50/70 border border-sky-200/60 flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-sky-600 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">2</div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-sky-900 leading-tight">2. {{ app()->getLocale() == 'en' ? 'Submitted' : 'Diajukan' }}</h4>
                    <p class="text-[10px] text-sky-700 truncate">{{ app()->getLocale() == 'en' ? 'Submitted for approval' : 'Diajukan ke Purchasing' }}</p>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-rose-50/70 border border-rose-200/60 flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-rose-600 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">3</div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-rose-900 leading-tight">3. Hold</h4>
                    <p class="text-[10px] text-rose-700 truncate">{{ app()->getLocale() == 'en' ? 'On hold / review' : 'Ditunda / review ulang' }}</p>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-blue-50/70 border border-blue-200/60 flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">4</div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-blue-900 leading-tight">4. PO</h4>
                    <p class="text-[10px] text-blue-700 truncate">{{ app()->getLocale() == 'en' ? 'Vendor PO issued' : 'PO vendor terbit' }}</p>
                </div>
            </div>

            <div class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200/60 flex items-center space-x-2.5 sm:col-span-2 lg:col-span-1">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">5</div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-emerald-900 leading-tight truncate">5. Close / Barang Datang</h4>
                    <p class="text-[10px] text-emerald-700 truncate">{{ app()->getLocale() == 'en' ? 'Goods physically arrived' : 'Fisik barang datang' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- METRIC CARDS (ALL + 5 TAHAP) -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
        <!-- Total -->
        <a href="{{ route('pr.index', ['stage' => 'all', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-slate-300 shadow-xs transition-all {{ $currentStage == 'all' ? 'ring-2 ring-slate-900' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Semua') }}</span>
                <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center text-xs font-black">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-slate-900">{{ $totalCount }}</span>
                <span class="text-[10px] font-extrabold text-slate-500">{{ __('Semua Tahap') }}</span>
            </div>
        </a>

        <!-- Stage 1: PR -->
        <a href="{{ route('pr.index', ['stage' => 'pr', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-amber-300 shadow-xs transition-all {{ $currentStage == 'pr' ? 'ring-2 ring-amber-500 bg-amber-50/20' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">1. PR</span>
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-black">1</span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-amber-600">{{ $prCount }}</span>
                <span class="text-[10px] font-extrabold text-amber-700">Draft PR</span>
            </div>
        </a>

        <!-- Stage 2: Diajukan -->
        <a href="{{ route('pr.index', ['stage' => 'submitted', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-sky-300 shadow-xs transition-all {{ $currentStage == 'submitted' ? 'ring-2 ring-sky-500 bg-sky-50/20' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-sky-700 uppercase tracking-wider">2. Diajukan</span>
                <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-black">2</span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-sky-600">{{ $submittedCount }}</span>
                <span class="text-[10px] font-extrabold text-sky-700">Diajukan</span>
            </div>
        </a>

        <!-- Stage 3: Hold -->
        <a href="{{ route('pr.index', ['stage' => 'hold', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-rose-300 shadow-xs transition-all {{ $currentStage == 'hold' ? 'ring-2 ring-rose-500 bg-rose-50/20' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">3. Hold</span>
                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-black">3</span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-rose-600">{{ $holdCount }}</span>
                <span class="text-[10px] font-extrabold text-rose-700">Hold</span>
            </div>
        </a>

        <!-- Stage 4: PO -->
        <a href="{{ route('pr.index', ['stage' => 'po', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-blue-300 shadow-xs transition-all {{ $currentStage == 'po' ? 'ring-2 ring-blue-500 bg-blue-50/20' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">4. PO</span>
                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-black">4</span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-blue-600">{{ $poCount }}</span>
                <span class="text-[10px] font-extrabold text-blue-700">{{ __('PO Terbit') }}</span>
            </div>
        </a>

        <!-- Stage 5: Close Order / Barang Datang -->
        <a href="{{ route('pr.index', ['stage' => 'closed', 'plant' => $currentPlant]) }}" 
           class="p-4 rounded-2xl bg-white border border-slate-200/80 hover:border-emerald-300 shadow-xs transition-all {{ $currentStage == 'closed' ? 'ring-2 ring-emerald-500 bg-emerald-50/20' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider truncate">5. Close / Datang</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-black">5</span>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between">
                <span class="text-2xl font-black text-emerald-600">{{ $closedCount }}</span>
                <span class="text-[10px] font-extrabold text-emerald-700">Barang Datang</span>
            </div>
        </a>
    </div>

    <!-- FILTER PER PLANT & SEARCH -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
            <span class="font-bold text-slate-500 shrink-0 mr-1 flex items-center gap-1">
                <i class="fa-solid fa-industry text-xs"></i>
                <span>{{ __('Plant / Divisi') }}:</span>
            </span>

            <a href="{{ route('pr.index', ['stage' => $currentStage, 'plant' => 'all']) }}" 
               class="px-3.5 py-1.5 rounded-xl font-bold whitespace-nowrap transition-all {{ $currentPlant == 'all' ? 'bg-slate-900 text-white font-extrabold shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ app()->getLocale() == 'en' ? 'All Plants' : 'Semua Plant' }} ({{ $totalCount }})
            </a>

            @foreach($plants as $plant)
                @php $pCount = $plantCounts[$plant] ?? 0; @endphp
                <a href="{{ route('pr.index', ['stage' => $currentStage, 'plant' => $plant]) }}" 
                   class="px-3 py-1.5 rounded-xl font-bold whitespace-nowrap border transition-all {{ $currentPlant == $plant ? 'bg-amber-600 text-white border-amber-600 font-extrabold shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-amber-400' }}">
                    {{ $plant }} ({{ $pCount }})
                </a>
            @endforeach
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('pr.index') }}" class="flex flex-col sm:flex-row gap-2">
            <input type="hidden" name="stage" value="{{ $currentStage }}">
            <input type="hidden" name="plant" value="{{ $currentPlant }}">
            
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ app()->getLocale() == 'en' ? 'Search by PR / PO number, item name, vendor, hold reason...' : 'Cari nomor PR / PO, nama barang, vendor, alasan hold...' }}"
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <button type="submit" class="btn-press px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shrink-0 flex items-center justify-center gap-2">
                <i class="fa-solid fa-filter"></i>
                <span>{{ app()->getLocale() == 'en' ? 'Filter' : 'Cari' }}</span>
            </button>

            @if(request('search'))
                <a href="{{ route('pr.index', ['stage' => $currentStage, 'plant' => $currentPlant]) }}" 
                   class="btn-press px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs shrink-0 flex items-center justify-center gap-1">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>
    </div>

    <!-- PR ITEMS GRID -->
    @if($requisitions->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($requisitions as $item)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all flex flex-col justify-between overflow-hidden">
                    
                    <!-- Card Top -->
                    <div class="p-5">
                        <!-- Header Card: Number + Plant + Stage -->
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <span class="font-black text-sm text-slate-900 block tracking-tight">{{ $item->pr_number }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">
                                    {{ $item->pr_date ? $item->pr_date->format('d M Y') : $item->created_at->format('d M Y') }}
                                </span>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-[10px] px-2.5 py-0.5 rounded-full font-black {{ $item->stage_badge_class }}">
                                    {{ app()->getLocale() == 'en' ? $item->stage_en : $item->stage_label }}
                                </span>
                                <span class="text-[9px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold border border-slate-200">
                                    <i class="fa-solid fa-industry text-[8px] mr-1"></i>{{ $item->plant }}
                                </span>
                            </div>
                        </div>

                        <!-- Item Title -->
                        <h3 class="font-extrabold text-sm text-slate-900 line-clamp-2 mb-2" title="{{ $item->title }}">
                            {{ $item->title }}
                        </h3>

                        <!-- Machine & Requester info -->
                        <div class="text-[11px] text-slate-500 space-y-1 mb-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                            @if($item->machine)
                                <div class="flex items-center gap-1.5 truncate">
                                    <i class="fa-solid fa-gears text-amber-500 w-3.5"></i>
                                    <span class="font-bold text-slate-700 truncate">{{ $item->machine->name }}</span>
                                    <span class="text-[9px] text-slate-400">({{ $item->machine->code }})</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="text-slate-500 flex items-center gap-1">
                                    <i class="fa-solid fa-user-pen text-slate-400"></i>
                                    <span>PIC: {{ $item->user->name ?? 'Teknisi' }}</span>
                                </span>
                                @if($item->vendor_name)
                                    <span class="text-slate-700 font-bold truncate max-w-[130px]">
                                        <i class="fa-solid fa-building text-blue-500 mr-0.5"></i>{{ $item->vendor_name }}
                                    </span>
                                @endif
                            </div>
                            @if($item->stage === 'hold' && $item->hold_reason)
                                <div class="text-[10px] text-rose-700 font-bold pt-1 border-t border-rose-100">
                                    <i class="fa-solid fa-pause-circle mr-1"></i>Hold: {{ Str::limit($item->hold_reason, 70) }}
                                </div>
                            @endif
                        </div>

                        <!-- 5-STAGE PROGRESS BAR -->
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center justify-between text-[10px] font-black uppercase text-slate-400">
                                <span>{{ app()->getLocale() == 'en' ? '5-Stage Pipeline' : 'Alur 5 Tahap' }}</span>
                                <span class="text-amber-600 font-extrabold">{{ $item->progress_percent }}%</span>
                            </div>

                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                @php
                                    $barColor = match($item->stage) {
                                        'closed' => 'bg-emerald-500',
                                        'po' => 'bg-blue-500',
                                        'hold' => 'bg-rose-500',
                                        'submitted' => 'bg-sky-500',
                                        default => 'bg-amber-500',
                                    };
                                @endphp
                                <div class="h-full rounded-full transition-all duration-500 {{ $barColor }}" style="width: {{ $item->progress_percent }}%"></div>
                            </div>

                            <!-- 5 Mini Stage Indicators -->
                            <div class="grid grid-cols-5 gap-1 text-center text-[9px] font-extrabold pt-0.5">
                                <span class="py-1 rounded-md {{ in_array($item->stage, ['pr','submitted','hold','po','closed']) ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-400' }}">1. PR</span>
                                <span class="py-1 rounded-md {{ in_array($item->stage, ['submitted','hold','po','closed']) || $item->submitted_date ? 'bg-sky-100 text-sky-900' : 'bg-slate-100 text-slate-400' }}">2. Ajukan</span>
                                <span class="py-1 rounded-md {{ $item->stage === 'hold' || $item->hold_date ? 'bg-rose-100 text-rose-900' : 'bg-slate-100 text-slate-400' }}">3. Hold</span>
                                <span class="py-1 rounded-md {{ in_array($item->stage, ['po','closed']) || $item->po_photo ? 'bg-blue-100 text-blue-900' : 'bg-slate-100 text-slate-400' }}">4. PO</span>
                                <span class="py-1 rounded-md {{ $item->stage === 'closed' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-400' }}">5. Close</span>
                            </div>

                            <!-- 3 Photo Thumbnails -->
                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <!-- Stage 1 Photo Thumbnail -->
                                <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-1.5 text-center relative group {{ $item->pr_photo ? 'cursor-pointer hover:ring-2 hover:ring-amber-400' : '' }}"
                                     @if($item->pr_photo) onclick="openImageModal(@js($item->pr_photo_url), @js('1. PR: ' . $item->pr_number . ' - ' . $item->title))" @endif>
                                    <div class="w-full h-14 rounded-lg bg-amber-100 overflow-hidden flex items-center justify-center mb-1">
                                        @if($item->pr_photo)
                                            <img src="{{ $item->pr_photo_url }}" alt="PR Photo" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-file-image text-amber-400 text-lg"></i>
                                        @endif
                                    </div>
                                    <span class="block text-[9px] font-black text-amber-800 leading-tight">1. PR</span>
                                    <span class="block text-[8px] text-emerald-600 font-bold"><i class="fa-solid fa-circle-check"></i> Foto OK</span>
                                </div>

                                <!-- Stage 4 Photo Thumbnail (PO) -->
                                <div class="rounded-xl border {{ $item->po_photo ? 'border-blue-200 bg-blue-50/50 cursor-pointer hover:ring-2 hover:ring-blue-400' : 'border-dashed border-slate-200 bg-slate-50' }} p-1.5 text-center relative group"
                                     @if($item->po_photo) onclick="openImageModal(@js($item->po_photo_url), @js('4. PO: ' . ($item->po_number ?? $item->pr_number)))" @endif>
                                    <div class="w-full h-14 rounded-lg {{ $item->po_photo ? 'bg-blue-100' : 'bg-slate-100' }} overflow-hidden flex items-center justify-center mb-1">
                                        @if($item->po_photo)
                                            <img src="{{ $item->po_photo_url }}" alt="PO Photo" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-file-invoice text-slate-300 text-lg"></i>
                                        @endif
                                    </div>
                                    <span class="block text-[9px] font-black {{ $item->po_photo ? 'text-blue-800' : 'text-slate-400' }} leading-tight">4. PO</span>
                                    @if($item->po_photo)
                                        <span class="block text-[8px] text-emerald-600 font-bold"><i class="fa-solid fa-circle-check"></i> Foto OK</span>
                                    @else
                                        <span class="block text-[8px] text-slate-400 font-medium">{{ __('Menunggu PO') }}</span>
                                    @endif
                                </div>

                                <!-- Stage 5 Photo Thumbnail (Close Order / Barang Datang) -->
                                <div class="rounded-xl border {{ $item->close_photo ? 'border-emerald-200 bg-emerald-50/50 cursor-pointer hover:ring-2 hover:ring-emerald-400' : 'border-dashed border-slate-200 bg-slate-50' }} p-1.5 text-center relative group"
                                     @if($item->close_photo) onclick="openImageModal(@js($item->close_photo_url), @js('5. Close Order / Barang Datang: ' . $item->pr_number))" @endif>
                                    <div class="w-full h-14 rounded-lg {{ $item->close_photo ? 'bg-emerald-100' : 'bg-slate-100' }} overflow-hidden flex items-center justify-center mb-1">
                                        @if($item->close_photo)
                                            <img src="{{ $item->close_photo_url }}" alt="Close Photo" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-box-open text-slate-300 text-lg"></i>
                                        @endif
                                    </div>
                                    <span class="block text-[9px] font-black {{ $item->close_photo ? 'text-emerald-800' : 'text-slate-400' }} leading-tight">5. Datang</span>
                                    @if($item->close_photo)
                                        <span class="block text-[8px] text-emerald-600 font-bold"><i class="fa-solid fa-circle-check"></i> Fisik OK</span>
                                    @else
                                        <span class="block text-[8px] text-slate-400 font-medium">Pending Fisik</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Cost Summary -->
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                            <div>
                                <span class="text-[9px] text-slate-400 uppercase font-bold block">{{ __('Estimasi Biaya') }}</span>
                                <span class="font-extrabold text-slate-700">
                                    {{ $item->estimated_cost ? 'Rp ' . number_format($item->estimated_cost, 0, ',', '.') : '-' }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-[9px] text-slate-400 uppercase font-bold block">{{ __('Biaya Aktual') }}</span>
                                <span class="font-extrabold {{ $item->actual_cost ? 'text-blue-600' : 'text-slate-400' }}">
                                    {{ $item->actual_cost ? 'Rp ' . number_format($item->actual_cost, 0, ',', '.') : '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center justify-between gap-1.5">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('pr.show', $item->id) }}" class="btn-press inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 shadow-xs">
                                <i class="fa-solid fa-eye text-slate-400 text-[11px]"></i>
                                <span>{{ __('Detail') }}</span>
                            </a>
                            <a href="{{ route('pr.edit', $item->id) }}" class="btn-press inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs border border-amber-200 shadow-xs" title="Edit Semua Data & Tahap">
                                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                                <span>{{ __('Edit') }}</span>
                            </a>
                        </div>

                        <div class="flex items-center gap-1.5">
                            @if($item->stage == 'pr')
                                <button type="button" onclick="openSubmitModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2.5 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-black text-[11px] shadow-xs flex items-center gap-1">
                                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                    <span>Diajukan</span>
                                </button>
                                <button type="button" onclick="openHoldModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 font-black text-[11px]" title="Hold PR">
                                    Hold
                                </button>
                            @elseif($item->stage == 'submitted')
                                <button type="button" onclick="openPoModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-[11px] shadow-xs flex items-center gap-1">
                                    <i class="fa-solid fa-upload text-[10px]"></i>
                                    <span>{{ __('Upload PO') }}</span>
                                </button>
                                <button type="button" onclick="openHoldModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 font-black text-[11px]">
                                    Hold
                                </button>
                            @elseif($item->stage == 'hold')
                                <button type="button" onclick="openSubmitModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2.5 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-black text-[11px] shadow-xs">
                                    Ajukan Lagi
                                </button>
                                <button type="button" onclick="openPoModal('{{ $item->id }}', @js($item->pr_number), @js($item->title))"
                                        class="btn-press px-2.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-[11px] shadow-xs">
                                    PO
                                </button>
                            @elseif($item->stage == 'po')
                                <button type="button" onclick="openCloseModal('{{ $item->id }}', @js($item->pr_number), @js($item->title), @js($item->po_number))" 
                                        class="btn-press px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-[11px] shadow-xs flex items-center gap-1">
                                    <i class="fa-solid fa-camera text-[10px]"></i>
                                    <span>Barang Datang</span>
                                </button>
                            @else
                                <span class="text-[10px] font-black text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">
                                    <i class="fa-solid fa-check-double mr-1"></i>{{ app()->getLocale() == 'en' ? 'Completed' : 'Barang Datang' }}
                                </span>
                            @endif

                            @if(auth()->check() && auth()->user()->canDeleteData())
                                <form method="POST" action="{{ route('pr.destroy', $item->id) }}" onsubmit="return confirm('{{ __('Apakah Anda yakin ingin menghapus data PR ini?') }}');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors text-xs" title="{{ __('Hapus PR') }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $requisitions->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mx-auto mb-4 border border-amber-200">
                <i class="fa-solid fa-file-circle-question"></i>
            </div>
            <h3 class="text-base font-black text-slate-900 mb-1">
                {{ app()->getLocale() == 'en' ? 'No Purchase Requisitions Found' : 'Belum Ada Data Purchase Requisition' }}
            </h3>
            <p class="text-xs text-slate-500 mb-6">
                {{ app()->getLocale() == 'en' 
                    ? 'Start by submitting a new PR with a photo of the requisition document or spare part needed.' 
                    : 'Mulai dengan mengajukan PR baru dilengkapi foto form permohonan atau spare part yang dibutuhkan.' }}
            </p>
            <a href="{{ route('pr.create') }}" class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs shadow-md shadow-amber-600/20">
                <i class="fa-solid fa-plus"></i>
                <span>{{ __('Buat Pengajuan PR') }}</span>
            </a>
        </div>
    @endif
</div>

<!-- ==================== MODAL TAHAP 2: DIAJUKAN ==================== -->
<div id="submitModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-sky-600 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-xs font-black">2</div>
                <div>
                    <h3 class="font-extrabold text-sm">Tahap 2: Diajukan</h3>
                    <p class="text-[11px] text-sky-100" id="submitModalSubtitle">Pengajuan ke Purchasing / Approval</p>
                </div>
            </div>
            <button onclick="closeSubmitModal()" class="text-white/80 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="submitForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">Diajukan Oleh</label>
                    <input type="text" name="submitted_by" value="{{ auth()->user()->name ?? '' }}" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">Tanggal Diajukan</label>
                    <input type="date" name="submitted_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">Foto Bukti Pengajuan (Opsional)</label>
                <input type="file" name="submitted_photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700">
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">Catatan Pengajuan</label>
                <textarea name="submitted_notes" rows="2" placeholder="Catatan pengajuan ke Purchasing / Management..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeSubmitModal()" class="btn-press px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">{{ __('Batal') }}</button>
                <button type="submit" class="btn-press px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs">Simpan Status Diajukan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL TAHAP 3: HOLD ==================== -->
<div id="holdModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-xs font-black">3</div>
                <div>
                    <h3 class="font-extrabold text-sm">Tahap 3: Hold Pengajuan</h3>
                    <p class="text-[11px] text-rose-100" id="holdModalSubtitle">Tandai pengajuan sebagai Hold</p>
                </div>
            </div>
            <button onclick="closeHoldModal()" class="text-white/80 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="holdForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">Tanggal Hold</label>
                <input type="date" name="hold_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">Alasan Hold <span class="text-rose-500">*</span></label>
                <textarea name="hold_reason" rows="3" required placeholder="Contoh: Menunggu revisi harga / cek stok gudang / approval ulang..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs"></textarea>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">Foto Pendukung Hold (Opsional)</label>
                <input type="file" name="hold_photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeHoldModal()" class="btn-press px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">{{ __('Batal') }}</button>
                <button type="submit" class="btn-press px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs">Simpan Status Hold</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL TAHAP 4: UPLOAD DOKUMEN PO ==================== -->
<div id="poModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-blue-600 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-xs font-black">4</div>
                <div>
                    <h3 class="font-extrabold text-sm">Tahap 4: {{ __('Tingkatkan ke Tahap PO') }}</h3>
                    <p class="text-[11px] text-blue-100" id="poModalSubtitle">Upload Dokumen PO Vendor</p>
                </div>
            </div>
            <button onclick="closePoModal()" class="text-white/80 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="poForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Nomor PO') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="po_number" required placeholder="Contoh: PO-CGG-2026-088" 
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Vendor / Supplier') }}</label>
                    <input type="text" name="vendor_name" placeholder="Nama PT / Toko Vendor" 
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Biaya Aktual') }} (Rp)</label>
                    <input type="number" name="actual_cost" step="0.01" placeholder="0" 
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">
                    {{ __('Foto Dokumen PO') }} <span class="text-rose-500">*</span>
                </label>
                <div class="border-2 border-dashed border-blue-300 rounded-2xl p-4 text-center bg-blue-50/30 hover:bg-blue-50/60 transition-colors cursor-pointer" onclick="document.getElementById('poPhotoInput').click()">
                    <i class="fa-solid fa-cloud-arrow-up text-blue-500 text-2xl mb-1 block"></i>
                    <span class="text-xs font-bold text-slate-700 block">{{ app()->getLocale() == 'en' ? 'Click or tap to upload PO photo' : 'Klik / sentuh untuk pilih foto dokumen PO' }}</span>
                    <span class="text-[10px] text-slate-400 block mt-0.5">JPG, PNG, WEBP (Maks 10MB)</span>
                    <input type="file" id="poPhotoInput" name="po_photo" accept="image/*" required class="hidden" onchange="previewFile(this, 'poPhotoPreview')">
                </div>
                <div id="poPhotoPreview" class="mt-2 hidden">
                    <p class="text-[11px] text-blue-700 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> <span id="poPhotoName">Foto dipilih</span>
                    </p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} PO</label>
                <textarea name="po_notes" rows="2" placeholder="Catatan termin pembayaran / estimasi pengiriman..."
                          class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-blue-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closePoModal()" class="btn-press px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('Batal') }}
                </button>
                <button type="submit" class="btn-press px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-600/20">
                    <i class="fa-solid fa-check mr-1"></i> {{ __('Simpan Perubahan') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL TAHAP 5: CLOSE ORDER / BARANG DATANG ==================== -->
<div id="closeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-emerald-600 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-xs font-black">5</div>
                <div>
                    <h3 class="font-extrabold text-sm">Tahap 5: Close Order / Barang Datang</h3>
                    <p class="text-[11px] text-emerald-100" id="closeModalSubtitle">Upload Foto Fisik Barang Datang</p>
                </div>
            </div>
            <button onclick="closeCloseModal()" class="text-white/80 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="closeForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Penerima Barang') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="received_by" required value="{{ auth()->user()->name ?? '' }}" placeholder="Nama personil penerima barang fisik" 
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">
                    {{ __('Foto Fisik Barang Datang') }} <span class="text-rose-500">*</span>
                </label>
                <div class="border-2 border-dashed border-emerald-300 rounded-2xl p-4 text-center bg-emerald-50/30 hover:bg-emerald-50/60 transition-colors cursor-pointer" onclick="document.getElementById('closePhotoInput').click()">
                    <i class="fa-solid fa-camera text-emerald-500 text-2xl mb-1 block"></i>
                    <span class="text-xs font-bold text-slate-700 block">{{ app()->getLocale() == 'en' ? 'Click to take / upload photo of received goods' : 'Klik / sentuh untuk foto fisik barang atau surat jalan' }}</span>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Buktikan barang telah sampai di pabrik & sesuai spek</span>
                    <input type="file" id="closePhotoInput" name="close_photo" accept="image/*" required class="hidden" onchange="previewFile(this, 'closePhotoPreview')">
                </div>
                <div id="closePhotoPreview" class="mt-2 hidden">
                    <p class="text-[11px] text-emerald-700 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> <span id="closePhotoName">Foto dipilih</span>
                    </p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} Serah Terima</label>
                <textarea name="close_notes" rows="2" placeholder="Kondisi barang, kelengkapan, nomor surat jalan..."
                          class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeCloseModal()" class="btn-press px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('Batal') }}
                </button>
                <button type="submit" class="btn-press px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20">
                    <i class="fa-solid fa-check-double mr-1"></i> Close Order / Barang Datang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSubmitModal(id, prNumber, title) {
        document.getElementById('submitForm').action = "{{ url('/pr') }}/" + id + '/submit';
        document.getElementById('submitModalSubtitle').innerText = prNumber + ' - ' + title;
        document.getElementById('submitModal').classList.remove('hidden');
    }
    function closeSubmitModal() {
        document.getElementById('submitModal').classList.add('hidden');
    }

    function openHoldModal(id, prNumber, title) {
        document.getElementById('holdForm').action = "{{ url('/pr') }}/" + id + '/hold';
        document.getElementById('holdModalSubtitle').innerText = prNumber + ' - ' + title;
        document.getElementById('holdModal').classList.remove('hidden');
    }
    function closeHoldModal() {
        document.getElementById('holdModal').classList.add('hidden');
    }

    function openPoModal(id, prNumber, title) {
        document.getElementById('poForm').action = "{{ url('/pr') }}/" + id + '/po';
        document.getElementById('poModalSubtitle').innerText = prNumber + ' - ' + title;
        document.getElementById('poModal').classList.remove('hidden');
    }
    function closePoModal() {
        document.getElementById('poModal').classList.add('hidden');
    }

    function openCloseModal(id, prNumber, title, poNumber) {
        document.getElementById('closeForm').action = "{{ url('/pr') }}/" + id + '/close';
        document.getElementById('closeModalSubtitle').innerText = prNumber + (poNumber ? ' (' + poNumber + ')' : '') + ' - ' + title;
        document.getElementById('closeModal').classList.remove('hidden');
    }
    function closeCloseModal() {
        document.getElementById('closeModal').classList.add('hidden');
    }

    function previewFile(input, previewId) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const container = document.getElementById(previewId);
            container.classList.remove('hidden');
            const span = container.querySelector('span');
            if (span) span.innerText = fileName;
        }
    }
</script>
@endsection
