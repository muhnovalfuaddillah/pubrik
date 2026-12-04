@extends('layouts.app')

@section('title', 'Daftar Perbaikan Mesin')

@section('content')
<div class="space-y-4">

    <!-- Tombol Lapor Rusak Besar -->
    <a href="{{ route('repairs.create') }}" class="btn-press w-full py-4 px-4 rounded-3xl bg-rose-600 text-white font-black text-sm shadow-lg shadow-rose-600/25 flex items-center justify-center space-x-2 block text-center">
        <i class="fa-solid fa-triangle-exclamation text-xl"></i>
        <span>+ LAPOR KERUSAKAN MESIN BARU</span>
    </a>

    <!-- Tab Filter Sederhana -->
    <div class="bg-white rounded-2xl p-2 shadow-sm border border-slate-200 flex items-center justify-between text-xs font-black">
        <a href="{{ route('repairs.index') }}" class="flex-1 py-2 text-center rounded-xl transition-all {{ !request('status') ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            Semua ({{ $stats['total'] }})
        </a>
        <a href="{{ route('repairs.index', ['status' => 'in_progress']) }}" class="flex-1 py-2 text-center rounded-xl transition-all {{ request('status') == 'in_progress' ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            Dikerjakan ({{ $stats['open'] }})
        </a>
        <a href="{{ route('repairs.index', ['status' => 'completed']) }}" class="flex-1 py-2 text-center rounded-xl transition-all {{ request('status') == 'completed' ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            Selesai ({{ $stats['completed'] }})
        </a>
    </div>

    <!-- Daftar Kartu Perbaikan (Sederhana & Jelas) -->
    <div class="space-y-3">
        @forelse($repairs as $rep)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-1.5">
                        <span class="font-mono text-[10px] font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                            {{ $rep->ticket_number }}
                        </span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $rep->status_badge['bg'] }}">
                            {{ $rep->status_badge['label'] }}
                        </span>
                    </div>
                    <span class="text-[11px] text-slate-400 font-bold">
                        {{ $rep->reported_at->format('d M H:i') }}
                    </span>
                </div>

                <a href="{{ route('repairs.show', $rep->id) }}" class="font-black text-sm text-slate-900 block hover:text-rose-600">
                    {{ $rep->machine->name }} ({{ $rep->machine->location }})
                </a>

                <p class="text-xs text-rose-700 font-bold bg-rose-50 p-2.5 rounded-xl border border-rose-200">
                    <i class="fa-solid fa-wrench mr-1"></i> Masalah: {{ $rep->title }}
                </p>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span class="text-slate-600 font-bold">
                        Teknisi: <strong>{{ $rep->engineer ? $rep->engineer->name : 'Belum Ada' }}</strong>
                    </span>

                    <div class="flex items-center space-x-1.5">
                        @if($rep->photo_before)
                            @php $repUrl = route('media.show', ['path' => ltrim($rep->photo_before, '/')]); @endphp
                            <button type="button" onclick="openImageModal(@js($repUrl), @js('Foto Kerusakan - ' . $rep->ticket_number))" class="px-2 py-1 rounded-lg bg-rose-50 text-rose-700 text-[11px] font-bold border border-rose-200">
                                📷 Foto
                            </button>
                        @endif
                        <a href="{{ route('repairs.show', $rep->id) }}" class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-black hover:bg-slate-800">
                            Proses &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-8 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-circle-check text-emerald-500 text-3xl mb-2"></i>
                <p class="font-bold">Tidak ada mesin rusak saat ini.</p>
            </div>
        @endforelse
    </div>

    @if($repairs->hasPages())
        <div class="p-3 bg-white rounded-xl border border-slate-200">
            {{ $repairs->links() }}
        </div>
    @endif

</div>
@endsection
