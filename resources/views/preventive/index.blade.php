@extends('layouts.app')

@section('title', 'Jadwal Perawatan Preventif Mesin')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 mb-1">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>{{ __('Preventive Maintenance') }}</span>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ __('Jadwal Preventive Maintenance') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Perawatan terjadwal berkala untuk mencegah downtime tidak terduga pada 100 mesin produksi dan utility.
                </p>
            </div>
            <a href="{{ route('preventive.create') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold px-4 py-2.5 rounded-xl text-sm shadow-md shadow-sky-500/20 transition-all">
                <i class="fa-solid fa-plus"></i>
                <span>{{ __('+ JADWALKAN PREVENTIVE') }}</span>
            </a>
        </div>

        <!-- Quick Summary Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-4 border-t border-slate-100">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Total Agenda PM</span>
                <span class="block text-xl font-black text-slate-800">{{ $stats['total'] }}</span>
            </div>
            <div class="p-3 rounded-xl bg-sky-50 border border-sky-100">
                <span class="text-[10px] font-bold text-sky-600 uppercase">Mendatang (Scheduled)</span>
                <span class="block text-xl font-black text-sky-700">{{ $stats['scheduled'] }}</span>
            </div>
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-100">
                <span class="text-[10px] font-bold text-rose-600 uppercase">Terlewat (Overdue)</span>
                <span class="block text-xl font-black text-rose-700">{{ $stats['overdue'] }}</span>
            </div>
            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                <span class="text-[10px] font-bold text-emerald-600 uppercase">Selesai (Completed)</span>
                <span class="block text-xl font-black text-emerald-700">{{ $stats['completed'] }}</span>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('preventive.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-4 gap-3 pt-4 border-t border-slate-100">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Status</label>
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua Status</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Terjadwal (Scheduled)</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlewat (Overdue)</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Frekuensi Perawatan</label>
                <select name="frequency" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua Frekuensi</option>
                    <option value="daily" {{ request('frequency') == 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="weekly" {{ request('frequency') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ request('frequency') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="quarterly" {{ request('frequency') == 'quarterly' ? 'selected' : '' }}>3 Bulanan (Quarterly)</option>
                    <option value="yearly" {{ request('frequency') == 'yearly' ? 'selected' : '' }}>Tahunan (Overhaul)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilih Mesin</label>
                <select name="machine_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua Mesin</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" {{ request('machine_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-sky-600 hover:bg-sky-500 text-white font-semibold py-2 px-3 rounded-xl text-xs">
                    Filter
                </button>
                <a href="{{ route('preventive.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 px-3 rounded-xl text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Schedules Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900 text-white uppercase font-bold tracking-wider">
                        <th class="py-3 px-4">Jadwal Tanggal</th>
                        <th class="py-3 px-4">Mesin & Lokasi</th>
                        <th class="py-3 px-4">Aktivitas Preventif</th>
                        <th class="py-3 px-4">Frekuensi</th>
                        <th class="py-3 px-4">Teknisi PIC</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Foto Bukti</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schedules as $sc)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                <div>{{ $sc->scheduled_date->format('d M Y') }}</div>
                                @if($sc->completed_at)
                                    <div class="text-[10px] text-emerald-600 font-normal">Selesai: {{ $sc->completed_at->format('d M H:i') }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('machines.show', $sc->machine_id) }}" class="font-bold text-slate-900 hover:text-sky-600 block">
                                    {{ $sc->machine->name }}
                                </a>
                                <span class="font-mono text-[10px] text-indigo-600 font-bold">{{ $sc->machine->code }}</span>
                                <span class="text-[10px] text-slate-400 font-medium ml-1">({{ $sc->machine->location }})</span>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <span class="font-semibold text-slate-800 block">{{ $sc->title }}</span>
                                @if($sc->completion_notes)
                                    <p class="text-[11px] text-slate-500 italic mt-0.5">"{{ $sc->completion_notes }}"</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-700">
                                    {{ $sc->frequency_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <i class="fa-solid fa-user-gear text-indigo-500 mr-1"></i>
                                {{ $sc->engineer ? $sc->engineer->name : '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold border {{ $sc->status_badge['bg'] }}">
                                    {{ $sc->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($sc->photo_evidence)
                                    @php $scUrl = route('media.show', ['path' => ltrim($sc->photo_evidence, '/')]); @endphp
                                    <button type="button" onclick="openImageModal(@js($scUrl), @js('Bukti Preventif - ' . $sc->title))" class="inline-flex items-center space-x-1 px-2 py-1 rounded bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold border border-indigo-200">
                                        <i class="fa-solid fa-image"></i>
                                        <span>Foto Bukti</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($sc->status !== 'completed')
                                    <button onclick="openCompleteModal({{ $sc->id }}, '{{ addslashes($sc->title) }}', '{{ addslashes($sc->machine->name) }}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow transition-all">
                                        Selesaikan &rarr;
                                    </button>
                                @else
                                    <span class="text-emerald-600 font-bold">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Tuntas
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 font-medium">
                                Tidak ada jadwal preventif yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($schedules->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Selesaikan Preventif Maintenance -->
<div id="completeModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
            <div>
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block">Verifikasi Penyelesaian</span>
                <h3 class="text-base font-extrabold text-slate-900" id="modalScheduleTitle">Selesaikan Preventif</h3>
            </div>
            <button onclick="closeCompleteModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="completeForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Teknisi Pelaksana (PIC) *</label>
                <select name="engineer_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-sky-500">
                    @foreach($engineers as $eng)
                        <option value="{{ $eng->id }}">{{ $eng->name }} ({{ $eng->specialization }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Pengerjaan / Hasil Servis *</label>
                <textarea name="completion_notes" rows="3" required placeholder="Jelaskan tindakan servis yang dilakukan (contoh: oli diganti 10 liter, greasing bearing, baut dikencangkan)..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:ring-2 focus:ring-sky-500"></textarea>
            </div>

            <!-- Fitur 9: Foto Bukti Preventif -->
            <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200">
                <label class="block text-xs font-bold text-emerald-800 uppercase mb-1">
                    <i class="fa-solid fa-camera text-emerald-600 mr-1"></i> Unggah Foto Bukti Pengerjaan Preventif (Fitur 9)
                </label>
                <input type="file" name="photo_evidence" accept="image/*" class="w-full bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-2 focus:ring-sky-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-emerald-100 file:text-emerald-800">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow transition-all">
                    Konfirmasi Selesai
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCompleteModal(id, title, machineName) {
        document.getElementById('completeForm').action = "{{ url('/preventive') }}/" + id + "/complete";
        document.getElementById('modalScheduleTitle').textContent = title + ' (' + machineName + ')';
        document.getElementById('completeModal').classList.remove('hidden');
    }
    function closeCompleteModal() {
        document.getElementById('completeModal').classList.add('hidden');
    }
</script>
@endpush
@endsection
