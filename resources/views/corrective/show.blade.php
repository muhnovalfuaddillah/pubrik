@extends('layouts.app')

@section('title', 'Tiket ' . $repair->ticket_number . ' - Engineering System')
@section('page_title', 'Detail Tiket Corrective: ' . $repair->ticket_number)

@section('content')
<div class="space-y-6">

    <!-- Header Tiket & Status Utama -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-500 font-bold mb-1">
                <a href="{{ route('corrective.index') }}" class="hover:text-blue-600">Corrective Maintenance</a>
                <span>&rsaquo;</span>
                <span class="text-blue-600">{{ $repair->ticket_number }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $repair->title }}</h2>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $repair->status_badge['class'] }}">
                    {{ $repair->status_badge['label'] }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $repair->severity_badge['class'] }}">
                    Tingkat: {{ $repair->severity_badge['label'] }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Mesin: <strong>{{ $repair->machine?->name }} ({{ $repair->machine?->code }})</strong> &bull; Area: {{ $repair->machine?->production_area }} &bull; Lokasi: {{ $repair->machine?->location }}
            </p>
        </div>

        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('machines.show', $repair->machine_id) }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                <i class="fa-solid fa-gears mr-1"></i> Data Mesin
            </a>
            <a href="{{ route('history.show', $repair->machine_id) }}" class="btn-press px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat Mesin
            </a>
            @if(auth()->user()->isAdmin())
                <form id="delete-repair-form" method="POST" action="{{ route('corrective.destroy', $repair->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus tiket perbaikan {{ $repair->ticket_number }}?')){ document.getElementById('delete-repair-form').submit(); }" class="btn-press px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200 transition-all">
                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- METRIK DURASI & DOWNTIME PERBAIKAN -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Waktu Lapor</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">
                {{ $repair->reported_at ? $repair->reported_at->format('d M Y, H:i') : '-' }}
            </span>
            <span class="text-[10px] text-slate-500 font-medium">Pelapor: {{ $repair->reportedBy?->name ?? 'Operator' }}</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Mulai Pengerjaan</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">
                {{ $repair->started_at ? $repair->started_at->format('d M Y, H:i') : 'Belum Dimulai' }}
            </span>
            <span class="text-[10px] text-slate-500 font-medium">Teknisi: {{ $repair->engineer?->name ?? 'Belum Ditugaskan' }}</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Selesai Perbaikan</span>
            <span class="text-xs font-black text-slate-800 mt-1 block">
                {{ $repair->completed_at ? $repair->completed_at->format('d M Y, H:i') : 'Sedang Berjalan' }}
            </span>
            <span class="text-[10px] text-slate-500 font-medium">
                @if($repair->verified_by_id)
                    SPV: {{ $repair->verifiedBy?->name }} ({{ $repair->rating_score }} ★)
                @else
                    Belum Diverifikasi
                @endif
            </span>
        </div>

        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-xs">
            <span class="text-[10px] text-amber-700 font-extrabold uppercase tracking-wider block">Durasi & Downtime</span>
            @if($repair->duration_minutes)
                <span class="text-lg font-black text-amber-900 mt-0.5 block">
                    {{ $repair->duration_minutes }} <span class="text-xs font-bold">Menit</span> ({{ $repair->downtime_hours }} Jam)
                </span>
                <span class="text-[10px] text-amber-700 font-bold block">Otomatis Terhitung</span>
            @else
                <span class="text-xs font-bold text-amber-800 mt-1 block">Dihitung otomatis saat selesai</span>
            @endif
        </div>
    </div>

    <!-- DETAIL LAPORAN & FOTO DOKUMENTASI (SEBELUM & SESUDAH) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Informasi Masalah & Tindakan -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-file-lines text-blue-600"></i>
                <span>Informasi Masalah & Tindakan Perbaikan</span>
            </h3>

            <div class="text-xs space-y-3">
                <div>
                    <span class="font-extrabold text-slate-400 uppercase text-[10px] block">Gejala & Deskripsi Kerusakan:</span>
                    <p class="text-slate-800 font-semibold bg-slate-50 p-3 rounded-xl border border-slate-200 mt-1 leading-relaxed">
                        {{ $repair->problem_description }}
                    </p>
                </div>

                <div>
                    <span class="font-extrabold text-slate-400 uppercase text-[10px] block">Penyebab Utama (Root Cause):</span>
                    <p class="text-slate-800 font-semibold bg-slate-50 p-3 rounded-xl border border-slate-200 mt-1 leading-relaxed">
                        {{ $repair->root_cause ?: 'Belum dianalisis lebih lanjut oleh teknisi.' }}
                    </p>
                </div>

                <div>
                    <span class="font-extrabold text-slate-400 uppercase text-[10px] block">Tindakan Perbaikan yang Dilakukan:</span>
                    <p class="text-slate-800 font-semibold bg-slate-50 p-3 rounded-xl border border-slate-200 mt-1 leading-relaxed">
                        {{ $repair->action_taken ?: 'Pengerjaan belum selesai / belum diinput tindakan perbaikan.' }}
                    </p>
                </div>

                @if($repair->verification_notes)
                    <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-xl">
                        <span class="font-extrabold text-emerald-800 uppercase text-[10px] block">
                            Catatan Verifikasi Supervisor ({{ $repair->verifiedBy?->name }}):
                        </span>
                        <p class="text-emerald-950 font-semibold mt-1">
                            {{ $repair->verification_notes }}
                        </p>
                        @if($repair->rating_score)
                            <div class="flex items-center space-x-1 text-amber-500 text-xs mt-2 font-bold">
                                <span>Rating Pekerjaan:</span>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $repair->rating_score ? 'text-amber-500' : 'text-slate-300' }}"></i>
                                @endfor
                                <span class="text-slate-700 ml-1">({{ $repair->rating_score }}/5)</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto Bukti Sebelum & Sesudah -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-camera text-blue-600"></i>
                <span>Dokumentasi Foto Bukti (Sebelum & Sesudah)</span>
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <!-- Foto Sebelum -->
                <div class="text-center">
                    <span class="block text-[11px] font-extrabold text-slate-500 uppercase mb-2">Foto Saat Rusak (Sebelum)</span>
                    @if($repair->photo_before)
                        @php $beforeUrl = route('media.show', ['path' => ltrim($repair->photo_before, '/')]); @endphp
                        <div class="relative group cursor-pointer" onclick="openImageModal(@js($beforeUrl), @js('Foto Kerusakan: ' . $repair->title))">
                            <img src="{{ $beforeUrl }}" alt="Foto Kerusakan" class="w-full h-44 object-cover rounded-2xl border border-slate-200 shadow-xs group-hover:opacity-90 transition-all">
                            <span class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded-lg font-bold">
                                <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar
                            </span>
                        </div>
                    @else
                        <div class="w-full h-44 bg-slate-100 rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400 text-xs font-bold p-3">
                            <i class="fa-solid fa-image text-2xl mb-1"></i>
                            <span>Tidak ada foto sebelum</span>
                        </div>
                    @endif
                </div>

                <!-- Foto Sesudah -->
                <div class="text-center">
                    <span class="block text-[11px] font-extrabold text-slate-500 uppercase mb-2">Foto Setelah Diperbaiki</span>
                    @if($repair->photo_after)
                        @php $afterUrl = route('media.show', ['path' => ltrim($repair->photo_after, '/')]); @endphp
                        <div class="relative group cursor-pointer" onclick="openImageModal(@js($afterUrl), @js('Foto Selesai Diperbaiki: ' . $repair->title))">
                            <img src="{{ $afterUrl }}" alt="Foto Selesai" class="w-full h-44 object-cover rounded-2xl border border-slate-200 shadow-xs group-hover:opacity-90 transition-all">
                            <span class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded-lg font-bold">
                                <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar
                            </span>
                        </div>
                    @else
                        <div class="w-full h-44 bg-slate-100 rounded-2xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400 text-xs font-bold p-3">
                            <i class="fa-solid fa-camera text-2xl mb-1"></i>
                            <span>Upload saat update selesai</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Komponen Part Yang Diganti -->
            <div class="pt-2 border-t border-slate-100">
                <span class="text-[11px] font-extrabold text-slate-600 block mb-2">Part Komponen yang Diganti:</span>
                @if($repair->spareParts->isEmpty())
                    <span class="text-xs text-slate-400 italic">Belum ada komponen yang dicatat diganti untuk perbaikan ini.</span>
                @else
                    <div class="space-y-1.5">
                        @foreach($repair->spareParts as $sp)
                            <div class="flex items-center justify-between text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                <div>
                                    <span class="font-extrabold text-slate-900 block">{{ $sp->part_name }}</span>
                                    <span class="text-[10px] text-slate-400 font-semibold">{{ $sp->part_code ?? 'Non-katalog' }}</span>
                                </div>
                                <span class="text-xs font-black text-slate-700">{{ $sp->quantity }} {{ $sp->unit }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>

    <!-- FORM UPDATE PROGRESS & VERIFIKASI PERBAIKAN -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
        <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 mb-5 flex items-center space-x-2">
            <i class="fa-solid fa-pen-to-square text-blue-600"></i>
            <span>Update Status Perbaikan, Penggantian Part & Verifikasi SPV</span>
        </h3>

        <form method="POST" action="{{ route('corrective.progress', $repair->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Baris 1: Status & Teknisi PIC -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Status Perbaikan:</label>
                    <select name="status" required class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="reported" {{ $repair->status === 'reported' ? 'selected' : '' }}>Dilaporkan (Antrean)</option>
                        <option value="in_progress" {{ $repair->status === 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="pending_parts" {{ $repair->status === 'pending_parts' ? 'selected' : '' }}>Menunggu Part / Komponen</option>
                        <option value="completed" {{ $repair->status === 'completed' ? 'selected' : '' }}>Selesai Diperbaiki (Mesin Running)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Teknisi PIC Bertugas:</label>
                    <select name="engineer_id" class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($engineers as $eng)
                            <option value="{{ $eng->id }}" {{ (old('engineer_id', $repair->engineer_id) == $eng->id) ? 'selected' : '' }}>
                                {{ $eng->name }} ({{ $eng->specialization ?? $eng->position }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 2: Waktu Mulai & Waktu Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Waktu Mulai Perbaikan:</label>
                    <input type="datetime-local" id="startedAtInput" name="started_at" value="{{ old('started_at', $repair->started_at ? $repair->started_at->format('Y-m-d\TH:i') : ($repair->reported_at ? $repair->reported_at->format('Y-m-d\TH:i') : '')) }}" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                    <span class="text-[10px] text-slate-400 block mt-1">Otomatis memakai waktu lapor / jam sekarang jika kosong.</span>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Waktu Selesai Perbaikan:</label>
                    <input type="datetime-local" id="completedAtInput" name="completed_at" value="{{ old('completed_at', $repair->completed_at ? $repair->completed_at->format('Y-m-d\TH:i') : '') }}" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                    <span id="liveDurationPreview" class="text-[10px] text-amber-700 font-bold block mt-1">Durasi menit dan downtime jam otomatis dihitung akurat saat status 'Selesai'.</span>
                </div>
            </div>

            <!-- Baris 3: Root Cause & Tindakan Perbaikan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Penyebab Kerusakan (Root Cause):</label>
                    <input type="text" name="root_cause" value="{{ old('root_cause', $repair->root_cause) }}" placeholder="Contoh: Baut kendor menyebabkan rantai selip" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Tindakan Perbaikan (Action Taken):</label>
                    <input type="text" name="action_taken" value="{{ old('action_taken', $repair->action_taken) }}" placeholder="Contoh: Mengganti bearing 6205 dan setel ulang alignment" class="w-full text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            <!-- Baris 4: Penggantian Spare Part (Pilih Katalog ATAU Input Manual) -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-extrabold text-slate-800 flex items-center space-x-1.5">
                        <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                        <span>Tambah Catatan Penggantian Spare Part (Katalog atau Input Manual)</span>
                    </span>
                    <span class="text-[10px] font-bold text-slate-500 bg-white px-2 py-0.5 rounded border border-slate-200">Opsional</span>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-slate-600">Pilih dari Katalog Gudang (Opsional - Otomatis Potong Stok):</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[11px]"></i>
                        <input type="text" id="repairCatalogSearch" placeholder="Ketik nama/kode part untuk mencari cepat..." class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:outline-none focus:border-blue-500">
                    </div>
                    <select id="repairCatalogSelect" name="catalog_part_id" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                        <option value="">-- Input Manual Part (Tidak Mengurangi Stok Katalog) --</option>
                        @foreach($catalogs as $c)
                            <option value="{{ $c->id }}"
                                    data-name="{{ $c->name }}"
                                    data-code="{{ $c->code }}"
                                    data-unit="{{ $c->unit }}">
                                [{{ $c->code }}] {{ $c->name }} (Stok: {{ $c->stock }} {{ $c->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Input Manual Part -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Part / Komponen (Manual):</label>
                        <input type="text" id="repairPartName" name="part_name" value="{{ old('part_name') }}" placeholder="Contoh: Bearing SKF 6205 / V-Belt B52" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kode Part (Opsional):</label>
                        <input type="text" id="repairPartCode" name="part_code" value="{{ old('part_code') }}" placeholder="Contoh: BRG-6205" class="w-full text-xs font-mono bg-white border border-slate-200 rounded-xl px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Jumlah Diganti (Qty):</label>
                        <input type="number" step="0.1" id="repairPartQty" name="part_qty" value="{{ old('part_qty', 1) }}" min="0.1" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Satuan:</label>
                        <select id="repairPartUnit" name="part_unit" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                            <option value="pcs" selected>pcs</option>
                            <option value="set">set</option>
                            <option value="liter">liter</option>
                            <option value="meter">meter</option>
                            <option value="kg">kg</option>
                            <option value="roll">roll</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Baris 5: Upload Foto Sesudah Perbaikan -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">
                    <i class="fa-solid fa-camera mr-1 text-slate-400"></i> Foto Bukti Setelah Diperbaiki (Sesudah)
                </label>
                <input type="file" name="photo_after" accept="image/*" capture="environment" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <span class="text-[10px] text-slate-400 block mt-1">Upload bukti visual mesin telah diperbaiki dan siap beroperasi.</span>
            </div>

            <!-- Baris 6: Verifikasi Supervisor & Penilaian Rating -->
            <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-200 space-y-3">
                <span class="text-xs font-extrabold text-emerald-900 flex items-center space-x-1.5">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Verifikasi Hasil Perbaikan & Penilaian (Khusus Supervisor / Lead)</span>
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Supervisor Verifikator:</label>
                        <select name="verified_by_id" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                            <option value="">-- Belum Diverifikasi --</option>
                            @foreach($engineers as $spv)
                                <option value="{{ $spv->id }}" {{ (old('verified_by_id', $repair->verified_by_id) == $spv->id) ? 'selected' : '' }}>
                                    {{ $spv->name }} ({{ $spv->position }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Rating Hasil Perbaikan (1-5 ★):</label>
                        <select name="rating_score" class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                            <option value="">-- Pilih Nilai --</option>
                            <option value="5" {{ (old('rating_score', $repair->rating_score) == 5) ? 'selected' : '' }}>★★★★★ (5 - Sangat Baik & Bersih)</option>
                            <option value="4" {{ (old('rating_score', $repair->rating_score) == 4) ? 'selected' : '' }}>★★★★☆ (4 - Baik & Sesuai Standar)</option>
                            <option value="3" {{ (old('rating_score', $repair->rating_score) == 3) ? 'selected' : '' }}>★★★☆☆ (3 - Cukup / Berfungsi)</option>
                            <option value="2" {{ (old('rating_score', $repair->rating_score) == 2) ? 'selected' : '' }}>★★☆☆☆ (2 - Perlu Pengawasan Lanjutan)</option>
                            <option value="1" {{ (old('rating_score', $repair->rating_score) == 1) ? 'selected' : '' }}>★☆☆☆☆ (1 - Kurang Memuaskan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan Verifikasi:</label>
                        <input type="text" name="verification_notes" value="{{ old('verification_notes', $repair->verification_notes) }}" placeholder="Hasil uji coba mesin normal..." class="w-full text-xs font-semibold bg-white border border-slate-200 rounded-xl px-3 py-2">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-3 border-t border-slate-200 flex items-center justify-end space-x-3">
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold shadow-md shadow-blue-600/30 flex items-center space-x-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan & Update Status</span>
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const catSel = document.getElementById('repairCatalogSelect');
    const partName = document.getElementById('repairPartName');
    const partCode = document.getElementById('repairPartCode');
    const partUnit = document.getElementById('repairPartUnit');
    const repairCatSearch = document.getElementById('repairCatalogSearch');

    if (repairCatSearch && catSel) {
        const allRepairCatOpts = Array.from(catSel.options).map(opt => ({
            value: opt.value,
            text: opt.textContent,
            name: opt.dataset.name || '',
            code: opt.dataset.code || '',
            unit: opt.dataset.unit || '',
        }));
        repairCatSearch.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            const currentVal = catSel.value;
            catSel.innerHTML = '';
            allRepairCatOpts.forEach(item => {
                if (!item.value || q === '' || item.text.toLowerCase().includes(q)) {
                    const o = document.createElement('option');
                    o.value = item.value;
                    o.textContent = item.text;
                    if (item.name) o.dataset.name = item.name;
                    if (item.code) o.dataset.code = item.code;
                    if (item.unit) o.dataset.unit = item.unit;
                    if (item.value === currentVal) o.selected = true;
                    catSel.appendChild(o);
                }
            });
        });
    }

    if (catSel) {
        catSel.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                partName.value = opt.dataset.name || '';
                partCode.value = opt.dataset.code || '';
                if (opt.dataset.unit) partUnit.value = opt.dataset.unit.toLowerCase();
            } else {
                partName.value = '';
                partCode.value = '';
            }
        });
    }

    const startInput = document.getElementById('startedAtInput');
    const endInput = document.getElementById('completedAtInput');
    const preview = document.getElementById('liveDurationPreview');
    function updateDurationPreview() {
        if (!startInput || !endInput || !preview) return;
        if (startInput.value && endInput.value) {
            const s = new Date(startInput.value);
            const e = new Date(endInput.value);
            const diffMin = Math.round((e - s) / 60000);
            if (!isNaN(diffMin) && diffMin >= 0) {
                const hrs = (Math.max(1, diffMin) / 60).toFixed(2);
                preview.textContent = 'Estimasi terhitung: ' + Math.max(1, diffMin) + ' Menit (' + hrs + ' Jam)';
            } else if (diffMin < 0) {
                preview.textContent = 'Perhatian: Waktu selesai lebih awal dari waktu mulai.';
            }
        }
    }
    if (startInput && endInput) {
        startInput.addEventListener('change', updateDurationPreview);
        endInput.addEventListener('change', updateDurationPreview);
        updateDurationPreview();
    }
});
</script>
@endpush
@endsection
