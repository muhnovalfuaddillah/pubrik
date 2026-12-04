@extends('layouts.app')

@section('title', 'Perbaikan: ' . $repair->ticket_number)

@section('content')
<div class="space-y-4">

    <!-- Tombol Kembali -->
    <a href="{{ route('repairs.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 inline-block">
        &larr; Kembali ke Daftar Perbaikan
    </a>

    <!-- KARTU INFORMASI KERUSAKAN -->
    <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 space-y-3">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <span class="font-mono text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                    {{ $repair->ticket_number }}
                </span>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $repair->status_badge['bg'] }} ml-1">
                    {{ $repair->status_badge['label'] }}
                </span>
            </div>
            <span class="text-[11px] text-slate-400 font-bold">
                {{ $repair->reported_at->format('d M Y H:i') }}
            </span>
        </div>

        <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase">Mesin Yang Rusak:</span>
            <h1 class="text-lg font-black text-slate-900">
                <a href="{{ route('machines.show', $repair->machine_id) }}" class="text-blue-600 hover:underline">
                    {{ $repair->machine->name }} ({{ $repair->machine->location }})
                </a>
            </h1>
        </div>

        <!-- Masalah Kerusakan -->
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200">
            <span class="text-[10px] font-black text-rose-800 uppercase block mb-1">
                <i class="fa-solid fa-triangle-exclamation mr-1 text-rose-600"></i> Masalah Kerusakan:
            </span>
            <p class="text-xs font-bold text-rose-950 leading-relaxed">{{ $repair->problem_description }}</p>
        </div>

        <!-- Foto Bukti Sebelum & Sesudah (Fitur 9) -->
        <div class="pt-2 border-t border-slate-100">
            <span class="text-xs font-black text-slate-800 uppercase block mb-2">
                <i class="fa-solid fa-camera text-blue-600 mr-1"></i> Foto Bukti Perbaikan (Fitur 9):
            </span>

            <div class="grid grid-cols-2 gap-2 text-center text-xs">
                <!-- Foto Sebelum -->
                <div class="p-3 rounded-2xl border border-rose-200 bg-rose-50/40">
                    <span class="text-[10px] font-black text-rose-800 block mb-1">1. FOTO SEBELUM</span>
                    @if($repair->photo_before)
                        @php $rbUrl = route('media.show', ['path' => ltrim($repair->photo_before, '/')]); @endphp
                        <img src="{{ $rbUrl }}" alt="Foto Sebelum" class="w-full h-32 object-cover rounded-xl shadow-sm cursor-pointer" onclick="openImageModal(@js($rbUrl), @js('Foto Kerusakan SEBELUM'))">
                    @else
                        <div class="h-32 flex items-center justify-center text-slate-400 text-xs">
                            Tidak ada foto
                        </div>
                    @endif
                </div>

                <!-- Foto Sesudah -->
                <div class="p-3 rounded-2xl border border-emerald-200 bg-emerald-50/40">
                    <span class="text-[10px] font-black text-emerald-800 block mb-1">2. FOTO SESUDAH</span>
                    @if($repair->photo_after)
                        @php $raUrl = route('media.show', ['path' => ltrim($repair->photo_after, '/')]); @endphp
                        <img src="{{ $raUrl }}" alt="Foto Sesudah" class="w-full h-32 object-cover rounded-xl shadow-sm cursor-pointer" onclick="openImageModal(@js($raUrl), @js('Foto Selesai SESUDAH'))">
                    @else
                        <div class="h-32 flex items-center justify-center text-slate-400 text-xs font-bold text-amber-600">
                            Menunggu selesai
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- FORM PENYELESAIAN TIKET (TEKNISI TINGGAL ISI & KLIK SELESAI) -->
    <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 space-y-4">
        <h3 class="text-sm font-black text-slate-900 pb-2 border-b border-slate-100">
            <i class="fa-solid fa-user-gear text-blue-600 mr-1"></i> Update Status & Selesaikan Perbaikan
        </h3>

        <form method="POST" action="{{ route('repairs.progress', $repair->id) }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')

            <!-- Status Tiket -->
            <div>
                <label class="block text-xs font-black text-slate-800 uppercase mb-1">Status Perbaikan *</label>
                <select name="status" required class="w-full bg-slate-50 border-2 border-slate-300 rounded-2xl p-3 text-xs font-black text-slate-900 focus:border-emerald-600 focus:bg-white focus:outline-none">
                    <option value="in_progress" {{ $repair->status == 'in_progress' ? 'selected' : '' }}>🟡 Sedang Dikerjakan (In Progress)</option>
                    <option value="pending_parts" {{ $repair->status == 'pending_parts' ? 'selected' : '' }}>🟠 Menunggu Spare Part Datang</option>
                    <option value="completed" {{ $repair->status == 'completed' ? 'selected' : '' }}>🟢 SELESAI / MESIN RUNNING NORMAL (Completed)</option>
                </select>
            </div>

            <!-- Teknisi Yang Mengerjakan -->
            <div>
                <label class="block text-xs font-black text-slate-800 uppercase mb-1">Teknisi Pelaksana (PIC) *</label>
                <select name="engineer_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs font-bold">
                    @foreach($engineers as $eng)
                        <option value="{{ $eng->id }}" {{ $repair->engineer_id == $eng->id ? 'selected' : '' }}>
                            {{ $eng->name }} ({{ $eng->specialization }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tindakan Perbaikan -->
            <div>
                <label class="block text-xs font-black text-slate-800 uppercase mb-1">Tindakan Yang Dilakukan Teknisi</label>
                <textarea name="action_taken" rows="2" placeholder="Contoh: Mengganti bearing SKF 6205, menyetel belt, greasing..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs font-semibold">{{ old('action_taken', $repair->action_taken) }}</textarea>
            </div>

            <!-- Upload Foto Sesudah (Kamera HP) -->
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200">
                <label class="block text-xs font-black text-emerald-800 uppercase mb-1">
                    <i class="fa-solid fa-camera text-emerald-600 mr-1"></i> Ambil Foto SESUDAH Diperbaiki (Kamera HP)
                </label>
                <input type="file" name="photo_after" accept="image/*" capture="environment" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs">
                <span class="text-[10px] text-slate-500 mt-1 block">Foto fisik mesin yang sudah selesai diperbaiki dan siap beroperasi.</span>
            </div>

            <!-- Ganti Part Singkat (Opsional) -->
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                <span class="font-black text-slate-800 uppercase block">Part Yang Diganti (Jika Ada):</span>
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <input type="text" name="part_name" placeholder="Nama part (contoh: Bearing 6205)" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs">
                    </div>
                    <div>
                        <input type="number" name="part_qty" placeholder="Jumlah (1)" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs">
                    </div>
                </div>
            </div>

            <!-- TOMBOL SIMPAN BESAR -->
            <button type="submit" class="btn-press w-full py-4 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center space-x-2">
                <i class="fa-solid fa-check text-xl"></i>
                <span>SIMPAN & TUNTASKAN PERBAIKAN</span>
            </button>

        </form>
    </div>

</div>
@endsection
