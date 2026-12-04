@extends('layouts.app')

@section('page_title', __('Buat Pengajuan PR'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Navigation / Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('pr.index') }}" class="inline-flex items-center space-x-2 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>{{ __('Kembali ke Daftar PR') }}</span>
        </a>
        <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-200">
            {{ app()->getLocale() == 'en' ? 'STAGE 1: PURCHASE REQUISITION' : 'TAHAP 1: FORM PENGAJUAN PR' }}
        </span>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <!-- Header banner -->
        <div class="p-6 sm:p-8 bg-gradient-to-r from-amber-600 to-amber-700 text-white relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="relative z-10">
                <span class="text-[10px] font-black uppercase tracking-widest text-amber-200 block mb-1">
                    {{ app()->getLocale() == 'en' ? 'PHOTO PROCUREMENT SYSTEM' : 'SISTEM PENGADAAN BERBASIS FOTO' }}
                </span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                    {{ __('Tambah Pengajuan PR') }}
                </h1>
                <p class="text-xs text-amber-100 mt-1">
                    {{ app()->getLocale() == 'en'
                        ? 'Upload photo of the signed requisition form, specification sheet, or damaged machine part.'
                        : 'Unggah foto lembar form PR yang sudah ditandatangani, spesifikasi barang, atau foto fisik part rusak.' }}
                </p>
            </div>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="m-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                <div class="font-bold mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Terdapat kesalahan pengisian data:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pr.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Baris 1: Nomor PR & Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Nomor PR') }} <span class="text-rose-500">*</span> <span class="text-slate-400 font-normal">({{ __('Input Manual') }})</span>
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-hashtag absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="pr_number" value="{{ old('pr_number') }}" required
                               placeholder="Contoh: PR-2026-0005 / No. Form PR"
                               class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-black text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Tanggal PR') }}
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-calendar-day absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="date" name="pr_date" value="{{ date('Y-m-d') }}" required
                               class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- Baris 2: Plant & Mesin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Plant / Divisi') }} <span class="text-rose-500">*</span>
                    </label>
                    <select name="plant" id="plantSelect" required onchange="filterMachinesByPlant()"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        @foreach($plants as $plant)
                            <option value="{{ $plant }}" {{ old('plant') == $plant ? 'selected' : '' }}>{{ $plant }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Mesin Terkait') }} <span class="text-slate-400 font-normal">({{ app()->getLocale() == 'en' ? 'Optional' : 'Opsional' }})</span>
                    </label>
                    <select name="machine_id" id="machineSelect"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="">-- {{ app()->getLocale() == 'en' ? 'General / Not Machine-specific' : 'Umum / Tidak spesifik unit mesin' }} --</option>
                        @foreach($machines as $m)
                            <option value="{{ $m->id }}" data-plant="{{ $m->production_area }}" {{ old('machine_id') == $m->id ? 'selected' : '' }}>
                                [{{ $m->production_area }}] {{ $m->code }} - {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Baris 3: Nama Barang & Estimasi Biaya -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Nama Barang / Kebutuhan') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required 
                           placeholder="Contoh: Mechanical Seal Pump Grundfos CRN 32-4 atau Solenoid Valve SMC"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                        {{ __('Estimasi Biaya') }} (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs font-bold">Rp</span>
                        <input type="number" name="estimated_cost" value="{{ old('estimated_cost') }}" step="0.01" min="0" placeholder="0"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- UPLOAD FOTO TAHAP 1 (PR DOCUMENT PHOTO) - SANGAT MENONJOL -->
            <div class="p-5 rounded-2xl bg-amber-50/50 border-2 border-dashed border-amber-300">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-black text-amber-900 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-camera text-amber-600"></i>
                        <span>{{ __('Foto Dokumen PR') }} <span class="text-rose-500">* ({{ app()->getLocale() == 'en' ? 'Mandatory' : 'Wajib' }})</span></span>
                    </label>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-extrabold">TAHAP 1</span>
                </div>
                
                <p class="text-xs text-amber-700 mb-3">
                    {{ app()->getLocale() == 'en'
                        ? 'Take a photo or upload scan of requisition form / damaged part / spec sheet.'
                        : 'Ambil foto langsung melalui kamera atau upload file gambar form pengajuan PR / foto fisik part rusak / katalog spesifikasi.' }}
                </p>

                <div class="flex flex-col items-center justify-center p-6 bg-white rounded-xl border border-amber-200 hover:border-amber-400 transition-colors cursor-pointer text-center"
                     onclick="document.getElementById('prPhotoInput').click()">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-2 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <span class="text-xs font-black text-slate-800">{{ app()->getLocale() == 'en' ? 'Click to select / capture photo' : 'Klik untuk ambil foto / pilih file gambar' }}</span>
                    <span class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, WEBP &bull; Ukuran maksimal 10 MB</span>
                    
                    <input type="file" id="prPhotoInput" name="pr_photo" accept="image/*" required class="hidden" onchange="previewPrImage(this)">
                </div>

                <!-- Preview container -->
                <div id="prImagePreviewContainer" class="mt-4 hidden">
                    <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-amber-200">
                        <img id="prImagePreview" src="" alt="Preview Foto PR" class="w-16 h-16 object-cover rounded-lg border border-slate-200">
                        <div class="min-w-0 flex-1">
                            <span class="text-xs font-black text-slate-800 block truncate" id="prImageName">Foto terpilih</span>
                            <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ app()->getLocale() == 'en' ? 'Ready to upload' : 'Foto siap diupload' }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keterangan & Catatan -->
            <div>
                <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Catatan') }} / Deskripsi Kebutuhan
                </label>
                <textarea name="pr_notes" rows="3" placeholder="Jelaskan alasan kebutuhan, nomor part, urgensi penggantian mesin..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('pr_notes') }}</textarea>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('pr.index') }}" class="btn-press px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('Batal') }}
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-black text-xs shadow-lg shadow-amber-600/25 flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>{{ __('Simpan Pengajuan') }} (Tahap 1)</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewPrImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('prImagePreview').src = e.target.result;
                document.getElementById('prImageName').innerText = input.files[0].name;
                document.getElementById('prImagePreviewContainer').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function filterMachinesByPlant() {
        const plant = document.getElementById('plantSelect').value;
        const machineSelect = document.getElementById('machineSelect');
        const options = machineSelect.querySelectorAll('option');

        options.forEach(opt => {
            if (!opt.value) return; // General option
            if (opt.getAttribute('data-plant') === plant || !plant) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', filterMachinesByPlant);
</script>
@endsection
