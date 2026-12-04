@extends('layouts.app')

@section('title', 'Lapor Kerusakan Mesin')

@section('content')
<div class="max-w-xl mx-auto space-y-5">
    
    <a href="{{ $selectedMachine ? route('machines.show', $selectedMachine->id) : route('repairs.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 inline-block">
        &larr; Batal / Kembali
    </a>

    <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-200">
        
        <div class="border-b border-slate-100 pb-3 mb-5">
            <span class="text-[11px] font-bold text-rose-600 uppercase tracking-wider block">Laporan Gangguan / Breakdown</span>
            <h1 class="text-xl font-black text-slate-900">Lapor Kerusakan Mesin</h1>
        </div>

        <form method="POST" action="{{ route('repairs.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- 1. Pilihan Mesin -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase mb-1">Mesin Yang Bermasalah *</label>
                <select name="machine_id" required class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl p-3 text-sm font-bold text-slate-900 focus:border-rose-500 focus:bg-white focus:outline-none">
                    <option value="">-- Sentuh Di Sini Untuk Pilih Mesin --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}" {{ (old('machine_id', $selectedMachine?->id) == $m->id) ? 'selected' : '' }}>
                            {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 2. Ringkasan Kerusakan -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase mb-1">Apa Kerusakannya? *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Bearing Aus Suara Kasar / V-Belt Putus / Motor Trip" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs font-bold focus:ring-2 focus:ring-rose-500">
            </div>

            <!-- 3. Apakah Mesin Mogok? (Prioritas) -->
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kondisi Mesin</label>
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs font-bold">
                        <option value="breakdown" selected>🔴 Stop / Mogok (Breakdown)</option>
                        <option value="corrective">🟡 Jalan Tapi Abnormal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Urgensi</label>
                    <select name="priority" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs font-bold">
                        <option value="urgent">🔴 Mendesak (Urgent)</option>
                        <option value="high" selected>🟠 Tinggi (High)</option>
                        <option value="medium">🟡 Sedang</option>
                    </select>
                </div>
            </div>

            <!-- Hidden Defaults -->
            <input type="hidden" name="ticket_number" value="{{ $suggestedTicket }}">
            <input type="hidden" name="status" value="reported">
            <input type="hidden" name="reported_at" value="{{ date('Y-m-d H:i:s') }}">
            <input type="hidden" name="reported_by_id" value="{{ $users->first()->id ?? 1 }}">

            <!-- 4. Penugasan Teknisi (Opsional) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tugaskan ke Teknisi (Opsional)</label>
                <select name="engineer_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs font-semibold">
                    <option value="">-- Bebas (Bisa Ditugaskan Nanti) --</option>
                    @foreach($engineers as $eng)
                        <option value="{{ $eng->id }}">{{ $eng->name }} ({{ $eng->specialization }})</option>
                    @endforeach
                </select>
            </div>

            <!-- 5. Keterangan Gejala -->
            <div>
                <label class="block text-xs font-bold text-slate-800 uppercase mb-1">Keterangan Gejala Kerusakan *</label>
                <textarea name="problem_description" rows="3" required placeholder="Jelaskan suara, panas berlebih, baut longgar, atau pesan error di mesin..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs focus:ring-2 focus:ring-rose-500">{{ old('problem_description') }}</textarea>
            </div>

            <!-- 6. Foto Bukti Kerusakan SEBELUM (Kamera HP) -->
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200">
                <label class="block text-xs font-bold text-rose-800 uppercase mb-1">
                    <i class="fa-solid fa-camera text-rose-600 mr-1"></i> Foto Bukti Kerusakan (Kamera HP)
                </label>
                <input type="file" name="photo_before" accept="image/*" capture="environment" class="w-full bg-white border border-slate-200 rounded-xl p-2 text-xs">
                <span class="text-[10px] text-slate-500 mt-1 block">Langsung ambil foto bagian yang patah, bocor, aus, atau terbakar.</span>
            </div>

            <!-- Tombol Kirim Besar -->
            <button type="submit" class="btn-touch w-full py-3.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-sm shadow-md shadow-rose-600/30 transition-all flex items-center justify-center space-x-2">
                <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                <span>KIRIM LAPORAN KERUSAKAN</span>
            </button>

        </form>
    </div>
</div>
@endsection
