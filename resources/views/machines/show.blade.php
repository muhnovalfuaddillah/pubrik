@extends('layouts.app')

@section('title', $machine->name . ' (' . $machine->code . ')')

@section('content')
<div class="space-y-5">

    <!-- Header Navigasi & Tombol Aksi Cepat Mesin -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
        <a href="{{ route('machines.index') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-slate-600 hover:text-slate-900">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Katalog Mesin</span>
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('machines.edit', $machine->id) }}" class="btn-press inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold shadow-sm shadow-blue-600/30">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Mesin</span>
            </a>
            <button onclick="if(confirm('Apakah Anda yakin ingin menghapus mesin {{ $machine->name }} ({{ $machine->code }})? Seluruh data riwayat akan dihapus.')){ document.getElementById('delete-machine-form-show').submit(); }" class="btn-press inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold">
                <i class="fa-solid fa-trash"></i>
                <span>Hapus Mesin</span>
            </button>
            <form id="delete-machine-form-show" method="POST" action="{{ route('machines.destroy', $machine->id) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    @if(request('from_qr') || session('from_qr_scan'))
        <!-- BANNER HASIL SCAN QR TERVERIFIKASI -->
        <div class="bg-gradient-to-r from-emerald-900 via-slate-900 to-emerald-950 text-white p-4 sm:p-5 rounded-3xl border-2 border-emerald-500/60 shadow-xl space-y-3 animate-fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs font-black text-emerald-400 uppercase tracking-widest">QR CODE TERVERIFIKASI</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        </div>
                        <h3 class="text-sm font-extrabold text-white">Mesin {{ $machine->code }} &bull; {{ $machine->name }}</h3>
                    </div>
                </div>
                <span class="text-[10px] text-slate-300 bg-slate-800/80 px-2.5 py-1 rounded-full border border-slate-700 hidden sm:inline-block">
                    Siap Catat Aktivitas
                </span>
            </div>

            <!-- Tombol Aksi Cepat Pasca Scan -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1">
                <a href="{{ route('checklists.create', ['machine_id' => $machine->id]) }}" class="btn-press p-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs text-center flex flex-col items-center justify-center gap-1 shadow-md">
                    <i class="fa-solid fa-clipboard-check text-base"></i>
                    <span>+ Isi Ceklis</span>
                </a>
                <a href="{{ route('corrective.create', ['machine_id' => $machine->id]) }}" class="btn-press p-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-black text-xs text-center flex flex-col items-center justify-center gap-1 shadow-md">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    <span>+ Lapor Kerusakan</span>
                </a>
                <a href="{{ route('preventive.create', ['machine_id' => $machine->id]) }}" class="btn-press p-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-black text-xs text-center flex flex-col items-center justify-center gap-1 shadow-md">
                    <i class="fa-solid fa-calendar-check text-base"></i>
                    <span>+ Servis PM</span>
                </a>
                <a href="{{ route('work-orders.create', ['machine_id' => $machine->id]) }}" class="btn-press p-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-black text-xs text-center flex flex-col items-center justify-center gap-1 shadow-md">
                    <i class="fa-solid fa-file-lines text-base"></i>
                    <span>+ Work Order</span>
                </a>
            </div>
        </div>
    @endif

    <!-- KARTU UTAMA IDENTITAS MESIN -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <div class="flex items-start space-x-3.5">
                <!-- Ikon Mesin -->
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl font-black shrink-0 border border-blue-200">
                    <i class="fa-solid fa-gears"></i>
                </div>
                
                <div>
                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                        <span class="font-mono text-xs font-black text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded border border-blue-200">
                            {{ $machine->code }}
                        </span>
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded">
                            <i class="fa-solid fa-industry text-slate-400 mr-1"></i> {{ $machine->production_area ?? 'Produksi' }}
                        </span>
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded">
                            <i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $machine->location }}
                        </span>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $machine->status_badge['bg'] }}">
                            {{ $machine->status_badge['label'] }}
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 leading-tight">{{ $machine->name }}</h1>
                    @if($machine->machine_number)
                        <span class="text-xs text-slate-500 font-semibold block mt-0.5">Nomor Mesin: {{ $machine->machine_number }}</span>
                    @endif
                </div>
            </div>

            <!-- QR Code Mini Asset Tag & Print Actions -->
            <div class="bg-gradient-to-br from-slate-900 to-emerald-950 text-white p-3.5 rounded-2xl border-2 border-emerald-500/50 shadow-md shrink-0 flex items-center space-x-3.5">
                <div class="p-1.5 bg-white rounded-xl shadow-inner relative flex items-center justify-center">
                    <div id="qrcode-{{ $machine->id }}" class="flex items-center justify-center"></div>
                </div>
                <div class="text-left text-xs min-w-[130px]">
                    <div class="flex items-center space-x-1.5 mb-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[9px] font-black text-emerald-400 uppercase tracking-widest">ASSET TAG</span>
                    </div>
                    <span class="font-mono font-black text-sm text-white block">{{ $machine->code }}</span>
                    <span class="text-[10px] text-slate-300 block truncate">{{ $machine->qr_token }}</span>
                    <div class="flex items-center space-x-2 mt-2">
                        <a href="{{ route('machines.qr-print', ['id' => $machine->id]) }}" class="btn-press px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-bold inline-flex items-center space-x-1">
                            <i class="fa-solid fa-print"></i>
                            <span>Cetak</span>
                        </a>
                        <button onclick="openQrModal()" class="btn-press px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[10px] font-bold inline-flex items-center space-x-1">
                            <i class="fa-solid fa-expand"></i>
                            <span>Perbesar</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Spesifikasi Sederhana -->
        @if($machine->identity_specs)
            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Identitas Spesifikasi & Motor:</span>
                <p class="text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-200/80 font-mono leading-relaxed">
                    {{ $machine->identity_specs }}
                </p>
            </div>
        @endif

        <!-- 3 TOMBOL AKSI CEPAT UTAMA (BESAR & JELAS) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-5 pt-4 border-t border-slate-100">
            <a href="{{ route('checklists.create', ['machine_id' => $machine->id]) }}" class="btn-touch py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center space-x-2 shadow-sm">
                <i class="fa-solid fa-clipboard-check text-base"></i>
                <span>+ ISI CEKLIS MESIN</span>
            </a>
            
            <a href="{{ route('repairs.create', ['machine_id' => $machine->id]) }}" class="btn-touch py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center space-x-2 shadow-sm">
                <i class="fa-solid fa-wrench text-base"></i>
                <span>+ LAPOR KERUSAKAN</span>
            </a>

            <a href="{{ route('spare-parts.create', ['machine_id' => $machine->id]) }}" class="btn-touch py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm flex items-center justify-center space-x-2 shadow-sm">
                <i class="fa-solid fa-box-open text-base"></i>
                <span>+ GANTI KOMPONEN</span>
            </a>
        </div>
    </div>

    <!-- 4 TAB RIWAYAT MESIN (SEDERHANA & NYAMAN DI HP) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        <!-- Tab Navigation -->
        <div class="flex border-b border-slate-200 bg-slate-50 overflow-x-auto text-xs sm:text-sm font-bold">
            <button onclick="switchTab('checklists')" id="btn-checklists" class="tab-btn py-3 px-4 sm:px-6 border-b-2 border-blue-600 text-blue-600 whitespace-nowrap">
                <i class="fa-solid fa-clipboard-check mr-1.5"></i> Ceklis ({{ $machine->checklists->count() }})
            </button>
            <button onclick="switchTab('repairs')" id="btn-repairs" class="tab-btn py-3 px-4 sm:px-6 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">
                <i class="fa-solid fa-wrench mr-1.5"></i> Perbaikan ({{ $machine->repairs->count() }})
            </button>
            <button onclick="switchTab('parts')" id="btn-parts" class="tab-btn py-3 px-4 sm:px-6 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">
                <i class="fa-solid fa-box-open mr-1.5"></i> Part Diganti ({{ $machine->spareParts->count() }})
            </button>
            <button onclick="switchTab('preventive')" id="btn-preventive" class="tab-btn py-3 px-4 sm:px-6 border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap">
                <i class="fa-regular fa-calendar-check mr-1.5"></i> Preventif ({{ $machine->preventiveSchedules->count() }})
            </button>
        </div>

        <!-- 1. Tab Ceklis Rutin (Harian, Bulanan, Tahunan) -->
        <div id="content-checklists" class="tab-content p-4 sm:p-5 space-y-3">
            @forelse($machine->checklists as $chk)
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="font-bold text-xs text-slate-900">
                                Ceklis {{ $chk->period_label }}
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $chk->status_badge['bg'] }}">
                                {{ $chk->status_badge['label'] }}
                            </span>
                            <span class="text-[11px] text-slate-500 font-medium">
                                {{ $chk->check_date->format('d M Y') }} ({{ $chk->shift ?: 'Shift 1' }})
                            </span>
                        </div>
                        <p class="text-xs text-slate-600">
                            Diperiksa oleh: <strong>{{ $chk->user ? $chk->user->name : '-' }}</strong>
                            @if($chk->notes) • <em>"{{ $chk->notes }}"</em> @endif
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        @if($chk->photo_evidence)
                            @php $chkUrl = route('media.show', ['path' => ltrim($chk->photo_evidence, '/')]); @endphp
                            <button type="button" onclick="openImageModal(@js($chkUrl), @js('Bukti Ceklis - ' . $machine->name))" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200 hover:bg-blue-100">
                                <i class="fa-solid fa-image mr-1"></i> Foto Bukti
                            </button>
                        @endif
                        <a href="{{ route('checklists.show', $chk->id) }}" class="px-3 py-1.5 rounded-lg bg-white text-slate-700 text-xs font-bold border border-slate-200 hover:bg-slate-100">
                            Rincian &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    <p>Belum ada riwayat ceklis untuk mesin ini.</p>
                </div>
            @endforelse
        </div>

        <!-- 2. Tab Perbaikan & Kerusakan (Foto Sebelum & Sesudah) -->
        <div id="content-repairs" class="tab-content p-4 sm:p-5 space-y-3.5 hidden">
            @forelse($machine->repairs as $repair)
                <div class="p-4 rounded-xl border border-slate-200 bg-white shadow-sm space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center space-x-2">
                            <span class="font-mono text-xs font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                                {{ $repair->ticket_number }}
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $repair->priority_badge['bg'] }}">
                                {{ $repair->priority_badge['label'] }}
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $repair->status_badge['bg'] }}">
                                {{ $repair->status_badge['label'] }}
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-500 font-medium">
                            <i class="fa-regular fa-clock mr-1"></i> {{ $repair->reported_at->format('d M Y H:i') }}
                        </span>
                    </div>

                    <h4 class="text-sm font-bold text-slate-900">{{ $repair->title }}</h4>
                    <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                        <strong>Masalah:</strong> {{ $repair->problem_description }}
                    </p>

                    @if($repair->action_taken)
                        <p class="text-xs text-emerald-800 bg-emerald-50/70 p-2.5 rounded-lg border border-emerald-100">
                            <strong>Tindakan Teknisi:</strong> {{ $repair->action_taken }}
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                        <span class="text-slate-600">
                            Teknisi: <strong>{{ $repair->engineer ? $repair->engineer->name : '-' }}</strong>
                            @if($repair->duration_minutes) • Durasi: <strong>{{ $repair->duration_minutes }} menit</strong> @endif
                        </span>

                        <!-- Foto Sebelum & Sesudah -->
                        <div class="flex items-center space-x-2">
                            @if($repair->photo_before)
                                @php $bUrl = route('media.show', ['path' => ltrim($repair->photo_before, '/')]); @endphp
                                <button type="button" onclick="openImageModal(@js($bUrl), @js('Foto SEBELUM - ' . $repair->ticket_number))" class="px-2 py-1 rounded bg-rose-50 text-rose-700 font-bold border border-rose-200 text-[11px]">
                                    📷 Foto Sebelum
                                </button>
                            @endif
                            @if($repair->photo_after)
                                @php $aUrl = route('media.show', ['path' => ltrim($repair->photo_after, '/')]); @endphp
                                <button type="button" onclick="openImageModal(@js($aUrl), @js('Foto SESUDAH - ' . $repair->ticket_number))" class="px-2 py-1 rounded bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 text-[11px]">
                                    ✅ Foto Sesudah
                                </button>
                            @endif
                            <a href="{{ route('repairs.show', $repair->id) }}" class="px-3 py-1 rounded bg-blue-50 text-blue-700 font-bold border border-blue-200 text-xs">
                                Kelola Tiket &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    <p>Tidak ada riwayat perbaikan kerusakan pada mesin ini.</p>
                </div>
            @endforelse
        </div>

        <!-- 3. Tab Komponen Yang Diganti -->
        <div id="content-parts" class="tab-content p-4 sm:p-5 space-y-2.5 hidden">
            @forelse($machine->spareParts as $part)
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/50 flex items-center justify-between text-xs">
                    <div>
                        <span class="font-bold text-slate-900 block text-sm">{{ $part->part_name }}</span>
                        <span class="text-slate-500 text-[11px]">
                            Kode: {{ $part->part_code ?: '-' }} • Dipasang: {{ $part->replaced_date->format('d M Y') }} oleh <strong>{{ $part->user ? $part->user->name : '-' }}</strong>
                        </span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="font-bold text-slate-800 block text-sm">{{ $part->quantity }} {{ $part->unit }}</span>
                        <a href="{{ route('spare-parts.edit', $part->id) }}" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-600 hover:text-white text-slate-600 border border-slate-200 text-[11px] font-bold transition-all">
                            Edit
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    <p>Belum ada komponen spare part yang diganti pada mesin ini.</p>
                </div>
            @endforelse
        </div>

        <!-- 4. Tab Jadwal Preventif -->
        <div id="content-preventive" class="tab-content p-4 sm:p-5 space-y-2.5 hidden">
            @forelse($machine->preventiveSchedules as $pm)
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="font-bold text-slate-900">{{ $pm->title }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded font-bold {{ $pm->status_badge['bg'] }}">
                                {{ $pm->status_badge['label'] }}
                            </span>
                        </div>
                        <span class="text-slate-500 text-[11px]">
                            Jadwal: {{ $pm->scheduled_date->format('d M Y') }} ({{ $pm->frequency_label }}) • PIC: <strong>{{ $pm->engineer ? $pm->engineer->name : '-' }}</strong>
                        </span>
                    </div>

                    @if($pm->photo_evidence)
                        @php $pmUrl = route('media.show', ['path' => ltrim($pm->photo_evidence, '/')]); @endphp
                        <button type="button" onclick="openImageModal(@js($pmUrl), @js('Bukti Preventif - ' . $pm->title))" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 font-bold border border-blue-200 shrink-0">
                            📷 Foto Bukti Servis
                        </button>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    <p>Belum ada jadwal preventif untuk mesin ini.</p>
                </div>
            @endforelse
        </div>

    </div>

    <!-- MODAL PREVIEW QR CODE & DOWNLOAD PNG -->
    <div id="qrModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4" onclick="closeQrModal()">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 relative space-y-4" onclick="event.stopPropagation()">
            
            <button onclick="closeQrModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1 rounded-xl text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- Modal Header -->
            <div class="text-center">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2 text-xl border border-emerald-200">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <h3 class="font-black text-slate-900 text-base">{{ $machine->name }}</h3>
                <span class="font-mono text-xs font-black text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200 inline-block mt-1">
                    {{ $machine->code }} &bull; {{ $machine->location }}
                </span>
            </div>

            <!-- Big High-Res QR Container -->
            <div class="p-4 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center">
                <div id="modal-qrcode-container" class="bg-white p-3 rounded-xl shadow-md border border-slate-200"></div>
                <span class="text-[10px] font-mono text-slate-400 mt-2 block">{{ $machine->qr_token }}</span>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2 pt-2">
                <button onclick="downloadModalQrPng()" class="btn-press w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/30 flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-download"></i>
                    <span>Download Gambar QR (PNG)</span>
                </button>
                <a href="{{ route('machines.qr-print', ['id' => $machine->id]) }}" class="btn-press w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Buka Format Cetak Stiker A4</span>
                </a>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
    function switchTab(name) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-600', 'text-blue-600');
            btn.classList.add('border-transparent', 'text-slate-500');
        });
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));

        document.getElementById('btn-' + name).classList.remove('border-transparent', 'text-slate-500');
        document.getElementById('btn-' + name).classList.add('border-blue-600', 'text-blue-600');
        document.getElementById('content-' + name).classList.remove('hidden');
    }

    let modalQrInstance = null;

    function openQrModal() {
        const modal = document.getElementById('qrModal');
        modal.classList.remove('hidden');

        const container = document.getElementById('modal-qrcode-container');
        if (container && !modalQrInstance && typeof QRCode !== 'undefined') {
            container.innerHTML = '';
            modalQrInstance = new QRCode(container, {
                text: "{{ url('/scan/' . $machine->qr_token) }}",
                width: 200,
                height: 200,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        }
    }

    function closeQrModal() {
        document.getElementById('qrModal').classList.add('hidden');
    }

    function downloadModalQrPng() {
        const container = document.getElementById('modal-qrcode-container');
        const img = container ? container.querySelector('img') : null;
        const canvas = container ? container.querySelector('canvas') : null;

        let dataUrl = null;
        if (img && img.src && img.src.startsWith('data:image/png')) {
            dataUrl = img.src;
        } else if (canvas) {
            dataUrl = canvas.toDataURL('image/png');
        }

        if (dataUrl) {
            const link = document.createElement('a');
            link.download = "QR_{{ $machine->code }}.png";
            link.href = dataUrl;
            link.click();
        } else {
            alert('Gambar QR belum siap diunduh.');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var qrUrl = "{{ url('/scan/' . $machine->qr_token) }}";
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById("qrcode-{{ $machine->id }}"), {
                text: qrUrl,
                width: 80,
                height: 80,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    });
</script>
@endpush
@endsection
