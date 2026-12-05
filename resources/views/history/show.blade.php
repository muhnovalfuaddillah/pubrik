@extends('layouts.app')

@section('title', 'Riwayat ' . $machine->name . ' (' . $machine->code . ') - Engineering System')
@section('page_title', 'Riwayat Mesin: ' . $machine->name)

@section('content')
<div class="space-y-6">

    <!-- Header Mesin & Keandalan Ringkas -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 font-bold mb-1">
                <a href="{{ route('history.index') }}" class="hover:text-blue-600">History Per Mesin</a>
                <span>&rsaquo;</span>
                <span class="text-violet-700 font-extrabold">{{ $machine->code }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $machine->name }}</h2>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $machine->status_badge['class'] }}">
                    {{ $machine->status_badge['label'] }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-black bg-slate-100 text-slate-700">
                    {{ $machine->production_area }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Lokasi: <strong>{{ $machine->location }}</strong>
                @if($machine->brand_type) &bull; Merek: {{ $machine->brand_type }} @endif
                @if($machine->serial_number) &bull; No. Seri: {{ $machine->serial_number }} @endif
            </p>
        </div>

        <!-- Tombol Aksi Langsung ke Mesin Ini -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('checklists.create', ['machine_id' => $machine->id]) }}" class="btn-press px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm flex items-center space-x-1">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Isi Ceklis</span>
            </a>
            <a href="{{ route('corrective.create', ['machine_id' => $machine->id]) }}" class="btn-press px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm flex items-center space-x-1">
                <i class="fa-solid fa-wrench"></i>
                <span>Lapor Rusak</span>
            </a>
            <a href="{{ route('machines.show', $machine->id) }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1">
                <i class="fa-solid fa-qrcode"></i>
                <span>QR Mesin</span>
            </a>
        </div>
    </div>

    <!-- METRIK PERHITUNGAN OTOMATIS: MTBF, MTTR, DOWNTIME, KERUSAKAN -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Frekuensi Kerusakan</span>
            <span class="text-2xl font-black text-rose-600 mt-0.5 block">{{ $metrics['breakdown_count'] }} <span class="text-xs font-bold">Kali</span></span>
            <span class="text-[10px] text-slate-500 font-medium">Berdasarkan Tiket Selesai</span>
        </div>

        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-xs">
            <span class="text-[10px] text-amber-700 font-extrabold uppercase tracking-wider block">Total Downtime Mesin</span>
            <span class="text-2xl font-black text-amber-900 mt-0.5 block">{{ $metrics['total_downtime_hours'] }} <span class="text-xs font-bold">Jam</span></span>
            <span class="text-[10px] text-amber-700 font-medium">Hitung Durasi Otomatis</span>
        </div>

        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-xs">
            <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-wider block">MTTR (Rata2 Perbaikan)</span>
            <span class="text-2xl font-black text-blue-800 mt-0.5 block">{{ $metrics['mttr_hours'] }} <span class="text-xs font-bold">Jam</span></span>
            <span class="text-[10px] text-blue-600 font-medium">{{ $metrics['mttr_minutes'] }} Menit / Gangguan</span>
        </div>

        <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-xs">
            <span class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider block">MTBF (Waktu Antar Rusak)</span>
            <span class="text-2xl font-black text-emerald-800 mt-0.5 block">{{ $metrics['mtbf_hours'] }} <span class="text-xs font-bold">Jam</span></span>
            <span class="text-[10px] text-emerald-600 font-medium">Keandalan Operasional</span>
        </div>

        <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-200 shadow-xs col-span-2 lg:col-span-1">
            <span class="text-[10px] text-indigo-600 font-extrabold uppercase tracking-wider block">Availability Rate</span>
            <span class="text-2xl font-black text-indigo-800 mt-0.5 block">{{ $metrics['availability_rate'] }}%</span>
            <span class="text-[10px] text-indigo-600 font-medium">Waktu Mesin Siap Pakai</span>
        </div>
    </div>

    <!-- 5 TABS BUKU LOG LENGKAP -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <!-- Tab Headers -->
        <div class="flex items-center overflow-x-auto border-b border-slate-200 bg-slate-50/70 px-4 pt-3 gap-2">
            <button onclick="switchTab('tab-corrective')" id="btn-tab-corrective" class="tab-btn active px-4 py-2.5 rounded-t-xl text-xs font-black border-b-2 border-rose-600 text-rose-600 bg-white">
                <i class="fa-solid fa-wrench mr-1.5"></i> Corrective / Rusak ({{ $machine->repairs->count() }})
            </button>
            <button onclick="switchTab('tab-checklist')" id="btn-tab-checklist" class="tab-btn px-4 py-2.5 rounded-t-xl text-xs font-bold text-slate-500 hover:text-slate-800">
                <i class="fa-solid fa-clipboard-check mr-1.5"></i> Checklist ({{ $machine->checklists->count() }})
            </button>
            <button onclick="switchTab('tab-preventive')" id="btn-tab-preventive" class="tab-btn px-4 py-2.5 rounded-t-xl text-xs font-bold text-slate-500 hover:text-slate-800">
                <i class="fa-solid fa-calendar-check mr-1.5"></i> Preventive PM ({{ $machine->preventiveSchedules->count() }})
            </button>
            <button onclick="switchTab('tab-parts')" id="btn-tab-parts" class="tab-btn px-4 py-2.5 rounded-t-xl text-xs font-bold text-slate-500 hover:text-slate-800">
                <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Part Diganti ({{ $machine->spareParts->count() }})
            </button>
            <button onclick="switchTab('tab-wo')" id="btn-tab-wo" class="tab-btn px-4 py-2.5 rounded-t-xl text-xs font-bold text-slate-500 hover:text-slate-800">
                <i class="fa-solid fa-list-check mr-1.5"></i> Work Order ({{ $machine->workOrders->count() }})
            </button>
        </div>

        <!-- TAB CONTENT 1: CORRECTIVE MAINTENANCE (KERUSAKAN) -->
        <div id="tab-corrective" class="tab-pane p-6 space-y-4">
            @if($machine->repairs->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-3xl mb-2 block"></i>
                    Belum ada riwayat kerusakan pada mesin ini. Kondisi terawat dengan baik!
                </div>
            @else
                <div class="space-y-4">
                    @foreach($machine->repairs as $r)
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200/80 pb-2.5">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-black text-blue-600">{{ $r->ticket_number }}</span>
                                    <span class="text-[10px] font-black px-2 py-0.5 rounded {{ $r->severity_badge['class'] }}">
                                        {{ $r->severity_badge['label'] }}
                                    </span>
                                    <span class="text-[10px] font-black px-2 py-0.5 rounded {{ $r->status_badge['class'] }}">
                                        {{ $r->status_badge['label'] }}
                                    </span>
                                </div>
                                <span class="text-xs text-slate-500 font-bold">
                                    {{ $r->reported_at ? $r->reported_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="font-extrabold text-slate-800 block text-sm">{{ $r->title }}</span>
                                    <p class="text-slate-600 mt-1 leading-relaxed">{{ $r->problem_description }}</p>
                                    @if($r->root_cause)
                                        <div class="mt-2 text-slate-500">
                                            <strong>Penyebab (Root Cause):</strong> {{ $r->root_cause }}
                                        </div>
                                    @endif
                                    @if($r->action_taken)
                                        <div class="mt-1 text-slate-500">
                                            <strong>Tindakan Perbaikan:</strong> {{ $r->action_taken }}
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-1.5 bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Teknisi PIC:</span>
                                        <span class="font-extrabold text-slate-900">{{ $r->engineer?->name ?? 'Belum Ditugaskan' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Durasi Pengerjaan:</span>
                                        <span class="font-black text-amber-800">{{ $r->duration_minutes ? $r->duration_minutes . ' Menit' : '-' }} ({{ $r->downtime_hours }} Jam)</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Diverifikasi Oleh:</span>
                                        <span class="font-bold text-emerald-700">
                                            {{ $r->verifiedBy?->name ?? 'Belum' }}
                                            @if($r->rating_score) ({{ $r->rating_score }} ★) @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Foto Bukti Sebelum & Sesudah -->
                            @if($r->photo_before || $r->photo_after)
                                <div class="flex items-center space-x-3 pt-2">
                                    @if($r->photo_before)
                                        @php $bUrl = route('media.show', ['path' => ltrim($r->photo_before, '/')]); @endphp
                                        <div class="cursor-pointer" onclick="openImageModal(@js($bUrl), @js('Foto Kerusakan: ' . $r->title))">
                                            <span class="text-[9px] font-bold text-slate-500 block mb-1">Foto Rusak:</span>
                                            <img src="{{ $bUrl }}" class="w-16 h-16 rounded-xl object-cover border border-slate-300">
                                        </div>
                                    @endif
                                    @if($r->photo_after)
                                        @php $aUrl = route('media.show', ['path' => ltrim($r->photo_after, '/')]); @endphp
                                        <div class="cursor-pointer" onclick="openImageModal(@js($aUrl), @js('Foto Selesai: ' . $r->title))">
                                            <span class="text-[9px] font-bold text-slate-500 block mb-1">Foto Selesai:</span>
                                            <img src="{{ $aUrl }}" class="w-16 h-16 rounded-xl object-cover border border-slate-300">
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="text-right pt-1">
                                <a href="{{ route('corrective.show', $r->id) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                    Buka Tiket Lengkap &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB CONTENT 2: CHECKLIST MAINTENANCE -->
        <div id="tab-checklist" class="tab-pane p-6 space-y-4 hidden">
            @if($machine->checklists->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-clipboard-check text-slate-300 text-3xl mb-2 block"></i>
                    Belum ada data checklist untuk mesin ini.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($machine->checklists as $c)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black {{ $c->period_badge['class'] }}">
                                        {{ $c->period_badge['label'] }}
                                    </span>
                                    <span class="text-xs font-black text-slate-900">
                                        {{ $c->check_date ? $c->check_date->format('d M Y') : '-' }} {{ $c->check_time ? '('.$c->check_time.')' : '' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black {{ $c->status_badge['class'] }}">
                                        {{ $c->status_badge['label'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    Teknisi: <strong>{{ $c->user?->name ?? 'Teknisi' }}</strong> &bull; Kelengkapan: {{ $c->completion_percentage ?? 100 }}%
                                    @if($c->notes) &bull; Catatan: "{{ $c->notes }}" @endif
                                </p>
                            </div>

                            <div class="flex items-center space-x-2 shrink-0">
                                @if($c->photo_evidence)
                                    @php $cUrl = route('media.show', ['path' => ltrim($c->photo_evidence, '/')]); @endphp
                                    <button type="button" onclick="openImageModal(@js($cUrl), @js('Bukti Ceklis: ' . $machine->name))" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                                        <i class="fa-solid fa-image mr-1"></i> Foto Bukti
                                    </button>
                                @endif
                                <a href="{{ route('checklists.show', $c->id) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold transition-all">
                                    Detail Ceklis
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB CONTENT 3: PREVENTIVE MAINTENANCE -->
        <div id="tab-preventive" class="tab-pane p-6 space-y-4 hidden">
            @if($machine->preventiveSchedules->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-calendar-xmark text-slate-300 text-3xl mb-2 block"></i>
                    Belum ada jadwal preventive terdaftar untuk mesin ini.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($machine->preventiveSchedules as $pm)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-black text-slate-900">{{ $pm->title }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black {{ $pm->status_badge['class'] }}">
                                        {{ $pm->status_badge['label'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    Jadwal: <strong>{{ $pm->scheduled_date ? $pm->scheduled_date->format('d M Y') : '-' }}</strong> &bull;
                                    Teknisi: {{ $pm->engineer?->name ?? 'Belum Ditugaskan' }} &bull;
                                    Periode: {{ ucfirst($pm->period_type) }}
                                </p>
                            </div>

                            @if($pm->photo_evidence || $pm->photo_after)
                                @php $pmImg = $pm->photo_after ?: $pm->photo_evidence; $pmUrl = route('media.show', ['path' => ltrim($pmImg, '/')]); @endphp
                                <button type="button" onclick="openImageModal(@js($pmUrl), @js('Bukti PM: ' . $pm->title))" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold shrink-0">
                                    <i class="fa-solid fa-image mr-1"></i> Foto Bukti
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB CONTENT 4: PART KOMPONEN YANG DIGANTI -->
        <div id="tab-parts" class="tab-pane p-6 space-y-4 hidden">
            @if($machine->spareParts->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-boxes-stacked text-slate-300 text-3xl mb-2 block"></i>
                    Belum ada riwayat penggantian spare part untuk mesin ini.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($machine->spareParts as $sp)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-extrabold text-slate-900 block">{{ $sp->part_name }}</span>
                                <span class="text-[10px] text-slate-400">
                                    Kode: {{ $sp->part_code ?? '-' }} &bull; Diganti: {{ $sp->replaced_date ? $sp->replaced_date->format('d M Y') : '-' }} &bull; Teknisi: {{ $sp->user?->name ?? 'Engineering' }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-slate-900 block">{{ $sp->quantity }} {{ $sp->unit ?? 'Unit' }}</span>
                                <a href="{{ route('spare-parts.edit', $sp->id) }}" class="text-[10px] text-indigo-600 font-bold hover:underline">Edit</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB CONTENT 5: WORK ORDERS -->
        <div id="tab-wo" class="tab-pane p-6 space-y-4 hidden">
            @if($machine->workOrders->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400 font-bold">
                    <i class="fa-solid fa-list-check text-slate-300 text-3xl mb-2 block"></i>
                    Belum ada Work Order yang tertaut langsung dengan mesin ini.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($machine->workOrders as $wo)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-[9px] font-black px-2 py-0.5 rounded {{ $wo->type_badge['class'] }}">{{ $wo->type_badge['label'] }}</span>
                                    <span class="text-xs font-black text-slate-900">{{ $wo->wo_number }} - {{ $wo->title }}</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    Status: <strong class="{{ $wo->status_badge['class'] }} px-1.5 py-0.5 rounded text-[10px]">{{ $wo->status_badge['label'] }}</strong> &bull;
                                    PIC: {{ $wo->engineer?->name ?? '-' }} &bull;
                                    Progress: {{ $wo->progress_percentage }}%
                                </p>
                            </div>

                            <a href="{{ route('work-orders.show', $wo->id) }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 text-xs font-bold transition-all shrink-0">
                                Buka WO
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>

@push('scripts')
<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('active', 'border-b-2', 'border-rose-600', 'text-rose-600', 'bg-white');
            el.classList.add('text-slate-500');
        });

        const activePane = document.getElementById(tabId);
        if (activePane) activePane.classList.remove('hidden');

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.add('active', 'border-b-2', 'border-rose-600', 'text-rose-600', 'bg-white');
            activeBtn.classList.remove('text-slate-500');
        }
    }
</script>
@endpush
@endsection
