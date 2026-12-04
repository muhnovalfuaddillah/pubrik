@extends('layouts.app')

@section('title', 'Buat Work Order Baru - Engineering System')
@section('page_title', 'Formulir Work Order (WO PM & Project)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl {{ request('area') === 'Tim Project' ? 'bg-emerald-600 shadow-emerald-500/30' : 'bg-indigo-600 shadow-indigo-500/30' }} text-white flex items-center justify-center text-xl shadow-md">
                <i class="fa-solid {{ request('area') === 'Tim Project' ? 'fa-file-signature' : 'fa-file-circle-plus' }}"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">
                    {{ request('area') === 'Tim Project' ? 'Formulir Laporan Pekerjaan Proyek (Tim Project)' : 'Buat Perintah Kerja (Work Order)' }}
                </h2>
                <span class="text-xs text-slate-500">
                    {{ request('area') === 'Tim Project' ? 'Input laporan perbaikan bangunan fisik pabrik, pekerjaan mengelas rangka, pembuatan pintu gudang & fasilitas.' : 'Tugaskan teknisi untuk pemeliharaan preventif (WO PM) atau proyek modifikasi mesin (WO Project).' }}
                </span>
            </div>
        </div>
        <a href="{{ request('area') === 'Tim Project' ? route('areas.show', 'Tim Project') : route('work-orders.index') }}" class="btn-press px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <!-- FORM INPUT -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('work-orders.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Baris 1: Nomor WO & Jenis WO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Nomor Work Order <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="wo_number" value="{{ old('wo_number', $suggestedNumber) }}" required class="w-full text-xs font-black bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-indigo-700">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Kategori Work Order <span class="text-rose-500">*</span>
                    </label>
                    <select name="wo_type" required class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="pm" {{ request('type') === 'pm' || old('wo_type') === 'pm' ? 'selected' : '' }}>WO PM (Perintah Kerja Preventive Maintenance)</option>
                        <option value="project" {{ request('type') === 'project' || old('wo_type') === 'project' ? 'selected' : '' }}>WO Project (Proyek Modifikasi & Improvement)</option>
                    </select>
                </div>
            </div>

            <!-- Baris 2: Judul Pekerjaan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    Judul Pekerjaan / Nama Proyek <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Overhaul Plodder Tahunan / Pemasangan Safety Sensor Kosky" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
            </div>

            <!-- Baris 3: Deskripsi / Sasaran Pekerjaan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    Deskripsi Rinci & Target Pengerjaan <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" rows="3" placeholder="Tuliskan spesifikasi teknis, tujuan perawatan/proyek, dan standar keberhasilan." required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">{{ old('description') }}</textarea>
            </div>

            <!-- Baris 4: Area Produksi & Mesin Target -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Area Produksi <span class="text-rose-500">*</span>
                    </label>
                    <select name="production_area" required class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="Saponification" {{ old('production_area', request('area')) === 'Saponification' ? 'selected' : '' }}>Saponification (Pengolahan Sabun)</option>
                        <option value="Packing Line" {{ old('production_area', request('area')) === 'Packing Line' ? 'selected' : '' }}>Packing Line (Pengemasan & Karton)</option>
                        <option value="Kalibrasi" {{ old('production_area', request('area')) === 'Kalibrasi' ? 'selected' : '' }}>Kalibrasi (Alat Ukur, Sensor & Timbangan)</option>
                        <option value="Tim Project" {{ old('production_area', request('area')) === 'Tim Project' ? 'selected' : '' }}>Tim Project (Bangunan, Mengelas, Pintu & Sipil)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Mesin Spesifik (Opsional)
                    </label>
                    <select name="machine_id" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="">-- Meliputi Seluruh Area / Mesin Belum Ditentukan --</option>
                        @foreach($machines as $m)
                            <option value="{{ $m->id }}" {{ old('machine_id') == $m->id ? 'selected' : '' }}>
                                [{{ $m->code }}] {{ $m->name }} ({{ $m->location }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 5: PIC Teknisi & Target Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Teknisi Penanggung Jawab (PIC)
                    </label>
                    <select name="engineer_id" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="">-- Tugaskan Nanti --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ (old('engineer_id') == $eng->id || (!old('engineer_id') && request('area') === 'Tim Project' && $eng->username === 'project')) ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->specialization ?? $eng->position }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        Target Selesai (Deadline)
                    </label>
                    <input type="date" name="target_date" value="{{ old('target_date', date('Y-m-d', strtotime('+3 days'))) }}" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 6: Checklist Item Pekerjaan (Daftar Tugas / Milestones) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold text-slate-800 flex items-center space-x-1.5">
                        <i class="fa-solid fa-list-check text-indigo-600"></i>
                        <span>Checklist Tugas Pekerjaan (Milestones)</span>
                    </span>
                    <button type="button" onclick="addTaskItem()" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                        + Tambah Baris Tugas
                    </button>
                </div>

                <div id="tasksContainer" class="space-y-2">
                    @if(request('area') === 'Tim Project')
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[0][task]" value="Pengukuran lapangan, persiapan material & safety briefing (K3)" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[1][task]" value="Pekerjaan fisik utama (pemotongan, pengelasan / renovasi struktur)" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[2][task]" value="Pengecatan anti-karat, finishing & pembersihan area kerja (Housekeeping)" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[3][task]" value="Inspeksi akhir hasil pekerjaan & serah terima fasilitas" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                    @else
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[0][task]" value="Inspeksi awal dan pengamanan jalur listrik (LOTO)" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[1][task]" value="Pembersihan, pelumasan & penggantian part aus" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                        <div class="flex items-center space-x-2 task-row">
                            <input type="text" name="tasks[2][task]" value="Uji coba mesin beban penuh dan serah terima produksi" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Baris 7: Status & Upload Foto Dokumentasi Awal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Status Awal:</label>
                    <select name="status" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="open" selected>Open (Menunggu Dikerjakan)</option>
                        <option value="in_progress">In Progress (Langsung Dimulai)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">
                        <i class="fa-solid fa-camera mr-1 text-slate-400"></i> Foto Dokumentasi Awal / Gambar Desain
                    </label>
                    <input type="file" name="documentation_photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('work-orders.index') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Batal
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-md shadow-indigo-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Terbitkan Work Order</span>
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    let taskIndex = 3;
    function addTaskItem() {
        const container = document.getElementById('tasksContainer');
        const div = document.createElement('div');
        div.className = 'flex items-center space-x-2 task-row';
        div.innerHTML = `
            <input type="text" name="tasks[${taskIndex}][task]" placeholder="Uraian item tugas..." class="flex-1 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-2 text-xs">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        container.appendChild(div);
        taskIndex++;
    }
</script>
@endpush
@endsection
