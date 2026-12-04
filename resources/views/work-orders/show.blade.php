@extends('layouts.app')

@section('title', 'Work Order ' . $workOrder->wo_number . ' - Engineering System')
@section('page_title', 'Detail Work Order: ' . $workOrder->wo_number)

@section('content')
<div class="space-y-6">

    <!-- Header WO & Status Utama -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 font-bold mb-1">
                <a href="{{ route('work-orders.index') }}" class="hover:text-blue-600">Work Order Management</a>
                <span>&rsaquo;</span>
                <span class="text-slate-800">{{ $workOrder->wo_number }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $workOrder->title }}</h2>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $workOrder->type_badge['class'] }}">
                    {{ $workOrder->type_badge['label'] }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $workOrder->status_badge['class'] }}">
                    {{ $workOrder->status_badge['label'] }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Area: <strong>{{ $workOrder->production_area }}</strong>
                @if($workOrder->machine)
                    &bull; Mesin: {{ $workOrder->machine->name }} ({{ $workOrder->machine->code }})
                @endif
                &bull; Dibuat: {{ $workOrder->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('work-orders.index') }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                &larr; Semua WO
            </a>
            @if($workOrder->machine_id)
                <a href="{{ route('machines.show', $workOrder->machine_id) }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <i class="fa-solid fa-gears mr-1"></i> Data Mesin
                </a>
            @endif
        </div>
    </div>

    <!-- METRIK PROGRESS KERJA -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Teknisi Bertugas</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">{{ $workOrder->engineer?->name ?? 'Belum Ditugaskan' }}</span>
            <span class="text-[10px] text-slate-500 font-medium">{{ $workOrder->engineer?->position ?? 'Engineering' }}</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Target Selesai</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">
                {{ $workOrder->target_date ? $workOrder->target_date->format('d M Y') : 'Tanpa Deadline' }}
            </span>
            <span class="text-[10px] text-slate-500 font-medium">Batas Waktu Pengerjaan</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Mulai Pengerjaan</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">
                {{ $workOrder->started_at ? $workOrder->started_at->format('d M Y, H:i') : 'Menunggu Pengerjaan' }}
            </span>
            <span class="text-[10px] text-slate-500 font-medium">
                {{ $workOrder->closed_at ? 'Selesai: ' . $workOrder->closed_at->format('d M, H:i') : 'Masih Berlangsung' }}
            </span>
        </div>

        <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-200 shadow-xs">
            <span class="text-[10px] text-indigo-700 font-extrabold uppercase tracking-wider block">Progress Penyelesaian</span>
            <span class="text-2xl font-black text-indigo-900 mt-0.5 block">{{ $workOrder->progress_percentage }}%</span>
            <div class="w-full bg-indigo-200 rounded-full h-1.5 mt-1">
                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $workOrder->progress_percentage }}%"></div>
            </div>
        </div>
    </div>

    <!-- DETAIL SASARAN KERJA & DOKUMENTASI FOTO -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Sasaran & Deskripsi WO -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-file-lines text-indigo-600"></i>
                <span>Deskripsi & Ruang Lingkup Pekerjaan</span>
            </h3>

            <div class="text-xs space-y-3">
                <div>
                    <span class="font-extrabold text-slate-400 uppercase text-[10px] block">Deskripsi Tugas / Proyek:</span>
                    <p class="text-slate-800 font-semibold bg-slate-50 p-3.5 rounded-xl border border-slate-200 mt-1 leading-relaxed whitespace-pre-line">
                        {{ $workOrder->description }}
                    </p>
                </div>

                @if($workOrder->notes)
                    <div>
                        <span class="font-extrabold text-slate-400 uppercase text-[10px] block">Catatan Kemajuan Terbaru:</span>
                        <p class="text-slate-800 font-semibold bg-indigo-50/50 p-3.5 rounded-xl border border-indigo-100 mt-1 leading-relaxed">
                            {{ $workOrder->notes }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto Dokumentasi Pekerjaan -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-camera text-indigo-600"></i>
                <span>Dokumentasi Visual Pengerjaan</span>
            </h3>

            @if($workOrder->documentation_photo)
                @php $woPhotoUrl = route('media.show', ['path' => ltrim($workOrder->documentation_photo, '/')]); @endphp
                <div class="relative group cursor-pointer" onclick="openImageModal(@js($woPhotoUrl), @js('Dokumentasi WO: ' . $workOrder->title))">
                    <img src="{{ $woPhotoUrl }}" alt="Dokumentasi WO" class="w-full h-56 object-cover rounded-2xl border border-slate-200 shadow-xs group-hover:opacity-90 transition-all">
                    <span class="absolute bottom-3 right-3 bg-black/60 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                        <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Foto
                    </span>
                </div>
            @else
                <div class="w-full h-56 bg-slate-100 rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400 text-xs font-bold p-4">
                    <i class="fa-solid fa-camera text-3xl mb-2"></i>
                    <span>Belum ada foto dokumentasi diunggah.</span>
                    <span class="text-[10px] text-slate-400 mt-1">Upload foto saat memperbarui progress di bawah.</span>
                </div>
            @endif
        </div>

    </div>

    <!-- FORM UPDATE CHECKLIST PEKERJAAN & STATUS WO -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 mb-5 flex items-center space-x-2">
            <i class="fa-solid fa-list-check text-indigo-600"></i>
            <span>Checklist Pekerjaan & Form Pembaharuan Progress</span>
        </h3>

        <form method="POST" action="{{ route('work-orders.progress', $workOrder->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- CHECKLIST TUGAS (MILESTONES) -->
            <div class="space-y-3">
                <span class="text-xs font-extrabold text-slate-800 block">
                    Checklist Tugas (Centang item yang sudah diselesaikan):
                </span>

                @if(!empty($workOrder->checklist_tasks))
                    <div class="space-y-2 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        @foreach($workOrder->checklist_tasks as $index => $item)
                            <label class="flex items-start space-x-3 p-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100/50 cursor-pointer transition-all">
                                <input type="hidden" name="tasks[{{ $index }}][task]" value="{{ $item['task'] }}">
                                <input type="checkbox" name="tasks[{{ $index }}][done]" value="1" {{ !empty($item['done']) ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 mt-0.5">
                                <span class="text-xs font-semibold text-slate-800 {{ !empty($item['done']) ? 'line-through text-slate-400' : '' }}">
                                    {{ $item['task'] }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Tidak ada checklist rincian tugas untuk WO ini.</p>
                @endif
            </div>

            <!-- Baris 1: Status, Teknisi PIC & Persentase Progress -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Status Work Order:</label>
                    <select id="woStatusSelect" name="status" required class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="open" {{ $workOrder->status === 'open' ? 'selected' : '' }}>Open (Belum Dimulai)</option>
                        <option value="in_progress" {{ $workOrder->status === 'in_progress' ? 'selected' : '' }}>In Progress (Sedang Dikerjakan)</option>
                        <option value="closed" {{ $workOrder->status === 'closed' ? 'selected' : '' }}>Closed (Selesai 100%)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Teknisi Pelaksana (PIC):</label>
                    <select name="engineer_id" class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="">-- Pilih / Otomatis Akun Saya --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ old('engineer_id', $workOrder->engineer_id) == $eng->id ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->position ?? $eng->role_label }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Persentase Kemajuan Pekerjaan ({{ $workOrder->progress_percentage }}%):
                    </label>
                    <div class="flex items-center space-x-3 pt-1">
                        <input id="woProgressRange" type="range" name="progress_percentage" min="0" max="100" value="{{ old('progress_percentage', $workOrder->progress_percentage) }}" oninput="document.getElementById('progressOutput').textContent = this.value + '%'; if(this.value == 100) document.getElementById('woStatusSelect').value = 'closed';" class="w-full accent-indigo-600">
                        <span id="progressOutput" class="text-xs font-black text-indigo-700 w-12 text-right">
                            {{ old('progress_percentage', $workOrder->progress_percentage) }}%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Catatan Update Kemajuan & Upload Foto Dokumentasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Catatan Kemajuan Pekerjaan:</label>
                    <textarea name="notes" rows="3" placeholder="Tulis catatan pengerjaan hari ini, kendala, atau bagian yang telah tuntas..." class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">{{ old('notes', $workOrder->notes) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        <i class="fa-solid fa-camera mr-1 text-slate-400"></i> Update Foto Dokumentasi
                    </label>
                    <input type="file" name="documentation_photo" accept="image/*" capture="environment" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <span class="text-[10px] text-slate-400 block mt-1">Foto fisik mesin yang dikerjakan / progress proyek saat ini.</span>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-3 border-t border-slate-200 flex items-center justify-end space-x-3">
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-md shadow-indigo-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Simpan Perubahan & Progress WO</span>
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSel = document.getElementById('woStatusSelect');
    const rangeInput = document.getElementById('woProgressRange');
    const output = document.getElementById('progressOutput');
    if (statusSel && rangeInput && output) {
        statusSel.addEventListener('change', function() {
            if (this.value === 'closed') {
                rangeInput.value = 100;
                output.textContent = '100%';
            }
        });
    }
});
</script>
@endpush
@endsection
