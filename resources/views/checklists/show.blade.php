@extends('layouts.app')

@section('title', 'Detail Lembar Ceklis: ' . $checklist->machine->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('machines.show', $checklist->machine_id) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Riwayat Mesin
        </a>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('checklists.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">
                Semua Log Ceklis
            </a>
            @if(auth()->user()->canViewAllData() || auth()->id() == $checklist->user_id)
                <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus lembar ceklis ini?')){ document.getElementById('delete-chk-show-form').submit(); }" class="btn-press px-2.5 py-1 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold border border-rose-200">
                    <i class="fa-solid fa-trash mr-1"></i> Hapus Ceklis
                </button>
                <form id="delete-chk-show-form" method="POST" action="{{ route('checklists.destroy', $checklist->id) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>
    </div>

    <!-- Sheet Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        
        <!-- Sheet Header -->
        <div class="border-b border-slate-200 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold text-sky-600 uppercase tracking-wider block mb-1">
                    LEMBAR INSPEKSI RESMI PABRIK
                </span>
                <h1 class="text-2xl font-black text-slate-900">Ceklis {{ $checklist->period_label }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    <span class="font-extrabold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 mr-1.5">
                        <i class="fa-solid fa-industry text-[10px] mr-0.5"></i> Plant {{ $checklist->machine->production_area }}
                    </span>
                    {{ $checklist->machine->name }} • {{ $checklist->machine->location }} ({{ $checklist->machine->code }})
                </p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $checklist->status_badge['bg'] }}">
                    {{ $checklist->status_badge['label'] }}
                </span>
                <div class="text-xs text-slate-500 mt-1.5 font-semibold">
                    Tanggal: {{ $checklist->check_date->format('d M Y') }}
                </div>
            </div>
        </div>

        <!-- Meta Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs mb-6">
            <div>
                <span class="text-slate-400 block font-bold uppercase text-[10px]">Plant Pabrik</span>
                <span class="font-extrabold text-emerald-800">{{ $checklist->machine->production_area }}</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase text-[10px]">Shift Kerja</span>
                <span class="font-bold text-slate-800">{{ $checklist->shift ?: 'Shift 1' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase text-[10px]">Petugas Inspeksi</span>
                <span class="font-bold text-slate-800">{{ $checklist->user ? $checklist->user->name : '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase text-[10px]">Waktu Input</span>
                <span class="font-bold text-slate-800">{{ $checklist->created_at->format('H:i:s') }} WIB</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase text-[10px]">Lokasi Mesin</span>
                <span class="font-bold text-slate-800">{{ $checklist->machine->location }}</span>
            </div>
        </div>

        <!-- Checkpoints List -->
        <div class="space-y-3">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Parameter Pengecekan Fisik:</h3>
            @if($checklist->items_summary && is_array($checklist->items_summary))
                @foreach($checklist->items_summary as $item)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/60 text-xs">
                        <span class="font-semibold text-slate-800">{{ $item['label'] ?? 'Parameter' }}</span>
                        @if(($item['status'] ?? 'OK') === 'OK')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                <i class="fa-solid fa-check mr-1"></i> OK / Normal
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                <i class="fa-solid fa-xmark mr-1"></i> NOK (Abnormal)
                            </span>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="text-xs text-slate-400 italic">Data rincian checkpoint default.</p>
            @endif
        </div>

        <!-- Notes -->
        @if($checklist->notes)
            <div class="mt-6 p-4 rounded-xl bg-amber-50/60 border border-amber-200/80">
                <span class="text-xs font-bold text-amber-800 uppercase block mb-1">Catatan Tambahan Petugas:</span>
                <p class="text-xs text-slate-700">{{ $checklist->notes }}</p>
            </div>
        @endif

        <!-- Photo Evidence (Fitur 9) -->
        <div class="mt-6 pt-5 border-t border-slate-100">
            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider block mb-2">
                <i class="fa-solid fa-camera text-sky-500 mr-1"></i> Foto Bukti Hasil Inspeksi (Fitur 9):
            </span>
            @if($checklist->photo_evidence)
                @php $chkUrl = route('media.show', ['path' => ltrim($checklist->photo_evidence, '/')]); @endphp
                <div class="mt-2">
                    <img src="{{ $chkUrl }}" alt="Foto Bukti Ceklis" class="max-h-80 rounded-xl border border-slate-300 shadow-sm cursor-pointer hover:opacity-95" onclick="openImageModal(@js($chkUrl), @js('Bukti Ceklis ' . $checklist->period_label . ' - ' . $checklist->machine->name))">
                    <span class="text-[11px] text-slate-400 mt-1 block">Klik foto untuk memperbesar tampilan</span>
                </div>
            @else
                <div class="p-6 rounded-xl border border-dashed border-slate-300 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-image text-2xl mb-1 text-slate-300"></i>
                    <p>Tidak ada foto bukti yang diunggah untuk ceklis ini.</p>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
