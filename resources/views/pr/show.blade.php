@extends('layouts.app')

@section('page_title', __('Detail Pengajuan PR') . ' - ' . $pr->pr_number)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Top Navigation & Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('pr.index') }}" class="inline-flex items-center space-x-2 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>{{ __('Kembali ke Daftar PR') }}</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs px-3 py-1 rounded-full font-black {{ $pr->stage_badge_class }}">
                {{ app()->getLocale() == 'en' ? $pr->stage_en : $pr->stage_label }}
            </span>

            @if(auth()->check() && auth()->user()->canDeleteData())
                <form method="POST" action="{{ route('pr.destroy', $pr->id) }}" onsubmit="return confirm('{{ __('Apakah Anda yakin ingin menghapus data PR ini?') }}');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-press px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200" title="{{ __('Hapus PR') }}">
                        <i class="fa-solid fa-trash-can mr-1"></i>
                        <span>{{ __('Hapus PR') }}</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- MAIN SUMMARY CARD -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-black px-2.5 py-0.5 rounded-md bg-slate-900 text-white tracking-wider">
                        {{ $pr->pr_number }}
                    </span>
                    <span class="text-xs px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-900 font-bold border border-amber-200">
                        <i class="fa-solid fa-industry text-[10px] mr-1"></i>{{ $pr->plant }}
                    </span>
                    <span class="text-xs text-slate-400 font-medium">
                        &bull; {{ $pr->pr_date ? $pr->pr_date->format('d F Y') : $pr->created_at->format('d F Y') }}
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">
                    {{ $pr->title }}
                </h1>
                @if($pr->machine)
                    <p class="text-xs text-slate-600 font-bold mt-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-gears text-amber-500"></i>
                        <span>Mesin: {{ $pr->machine->name }} ({{ $pr->machine->code }}) - {{ $pr->machine->model_number ?? 'No Model' }}</span>
                    </p>
                @endif
            </div>

            <!-- Financial Comparison -->
            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 shrink-0">
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">{{ __('Estimasi Biaya') }}</span>
                    <span class="text-sm font-extrabold text-slate-800">
                        {{ $pr->estimated_cost ? 'Rp ' . number_format($pr->estimated_cost, 0, ',', '.') : '-' }}
                    </span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">{{ __('Biaya Aktual') }} (PO)</span>
                    <span class="text-sm font-extrabold {{ $pr->actual_cost ? 'text-blue-600' : 'text-slate-400' }}">
                        {{ $pr->actual_cost ? 'Rp ' . number_format($pr->actual_cost, 0, ',', '.') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- 3-STAGE PROGRESS PIPELINE -->
        <div class="mt-8 pt-6 border-t border-slate-100">
            <div class="flex items-center justify-between text-xs font-black uppercase text-slate-500 mb-2">
                <span>{{ __('Alur 3 Tahap Pengadaan') }}</span>
                <span class="text-amber-600">{{ $pr->progress_percent }}% {{ app()->getLocale() == 'en' ? 'Complete' : 'Selesai' }}</span>
            </div>

            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500 {{ $pr->stage == 'closed' ? 'bg-emerald-500' : ($pr->stage == 'po' ? 'bg-blue-500' : 'bg-amber-500') }}"
                     style="width: {{ $pr->progress_percent }}%"></div>
            </div>

            <div class="grid grid-cols-3 gap-2 mt-3 text-center text-xs">
                <div class="p-2 rounded-xl {{ $pr->stage != 'pr' || $pr->pr_photo ? 'bg-amber-50 border border-amber-200 text-amber-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>1. PR (Pengajuan)</span>
                </div>
                <div class="p-2 rounded-xl {{ $pr->stage == 'po' || $pr->stage == 'closed' ? 'bg-blue-50 border border-blue-200 text-blue-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>2. PO (Terbit Vendor)</span>
                </div>
                <div class="p-2 rounded-xl {{ $pr->stage == 'closed' ? 'bg-emerald-50 border border-emerald-200 text-emerald-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>3. Close Order (Diterima)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION CARDS TO ADVANCE STAGE -->
    @if($pr->stage == 'pr')
        <!-- ADVANCE FORM TO STAGE 2: PO -->
        <div class="bg-blue-50/60 rounded-3xl p-6 sm:p-8 border-2 border-blue-200 shadow-xs">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-sm shadow-sm">
                    2
                </div>
                <div>
                    <h3 class="font-black text-base text-blue-950">{{ __('Tingkatkan ke Tahap PO') }}</h3>
                    <p class="text-xs text-blue-800">
                        {{ app()->getLocale() == 'en' 
                            ? 'Upload official Purchase Order (PO) document issued to vendor.' 
                            : 'Unggah dokumen Purchase Order resmi dari Purchasing untuk vendor supplier.' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('pr.update-po', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Nomor PO') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="po_number" required placeholder="Contoh: PO-CGG-2026-088" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Vendor / Supplier') }}</label>
                        <input type="text" name="vendor_name" placeholder="Nama PT / CV / Toko Vendor" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-900 focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Biaya Aktual') }} (Rp)</label>
                        <input type="number" name="actual_cost" step="0.01" min="0" placeholder="0" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Tanggal PO') }}</label>
                        <input type="date" name="po_date" value="{{ date('Y-m-d') }}" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-900 focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <!-- Foto Dokumen PO -->
                <div>
                    <label class="block text-xs font-black text-blue-950 uppercase mb-1">
                        {{ __('Foto Dokumen PO') }} <span class="text-rose-500">* (Wajib)</span>
                    </label>
                    <div class="border-2 border-dashed border-blue-300 rounded-2xl p-5 text-center bg-white hover:bg-blue-50/50 transition-colors cursor-pointer" onclick="document.getElementById('poDetailPhotoInput').click()">
                        <i class="fa-solid fa-cloud-arrow-up text-blue-500 text-2xl mb-1 block"></i>
                        <span class="text-xs font-bold text-slate-800 block">{{ app()->getLocale() == 'en' ? 'Click to select / take PO photo' : 'Klik untuk pilih / foto lembar dokumen PO' }}</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">JPG, PNG, WEBP (Maks 10MB)</span>
                        <input type="file" id="poDetailPhotoInput" name="po_photo" accept="image/*" required class="hidden" onchange="previewFile(this, 'poDetailPreview')">
                    </div>
                    <div id="poDetailPreview" class="mt-2 hidden">
                        <p class="text-xs text-blue-700 font-bold flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> <span>Foto dipilih</span>
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} PO</label>
                    <textarea name="po_notes" rows="2" placeholder="Informasi termin pembayaran, estimasi tiba..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-900 focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div class="text-right pt-2">
                    <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md shadow-blue-600/20">
                        <i class="fa-solid fa-arrow-right mr-1"></i> {{ __('Simpan & Maju ke Tahap PO') }}
                    </button>
                </div>
            </form>
        </div>
    @elseif($pr->stage == 'po')
        <!-- ADVANCE FORM TO STAGE 3: CLOSE ORDER -->
        <div class="bg-emerald-50/60 rounded-3xl p-6 sm:p-8 border-2 border-emerald-200 shadow-xs">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-sm shadow-sm">
                    3
                </div>
                <div>
                    <h3 class="font-black text-base text-emerald-950">{{ __('Selesaikan Order (Close Order)') }}</h3>
                    <p class="text-xs text-emerald-800">
                        {{ app()->getLocale() == 'en' 
                            ? 'Goods have physically arrived at the factory. Upload physical photo & sign receipt.' 
                            : 'Barang telah fisik sampai di pabrik. Unggah foto fisik barang / surat jalan & verifikasi penerima.' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('pr.update-close', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Penerima Barang') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="received_by" required value="{{ auth()->user()->name ?? '' }}" placeholder="Nama teknisi / staf penerima barang" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Tanggal Selesai') }}</label>
                        <input type="date" name="closed_date" value="{{ date('Y-m-d') }}" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs text-slate-900 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <!-- Foto Fisik Barang Datang -->
                <div>
                    <label class="block text-xs font-black text-emerald-950 uppercase mb-1">
                        {{ __('Foto Fisik Barang Datang') }} <span class="text-rose-500">* (Wajib)</span>
                    </label>
                    <div class="border-2 border-dashed border-emerald-300 rounded-2xl p-5 text-center bg-white hover:bg-emerald-50/50 transition-colors cursor-pointer" onclick="document.getElementById('closeDetailPhotoInput').click()">
                        <i class="fa-solid fa-camera text-emerald-500 text-2xl mb-1 block"></i>
                        <span class="text-xs font-bold text-slate-800 block">{{ app()->getLocale() == 'en' ? 'Click to take photo of physical received goods' : 'Klik untuk ambil foto fisik spare part yang datang / surat jalan' }}</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">Sebagai bukti barang lengkap & siap digunakan operasional</span>
                        <input type="file" id="closeDetailPhotoInput" name="close_photo" accept="image/*" required class="hidden" onchange="previewFile(this, 'closeDetailPreview')">
                    </div>
                    <div id="closeDetailPreview" class="mt-2 hidden">
                        <p class="text-xs text-emerald-700 font-bold flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> <span>Foto dipilih</span>
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} Penerimaan</label>
                    <textarea name="close_notes" rows="2" placeholder="Kondisi kemasan, nomor serial barang, hasil tes fisik..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs text-slate-900 focus:outline-none focus:border-emerald-500"></textarea>
                </div>

                <div class="text-right pt-2">
                    <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md shadow-emerald-600/20">
                        <i class="fa-solid fa-check-double mr-1"></i> {{ __('Tutup Order & Konfirmasi Selesai') }}
                    </button>
                </div>
            </form>
        </div>
    @else
        <!-- STAGE 3 COMPLETE CELEBRATION -->
        <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-200 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <h3 class="font-black text-base text-emerald-950">{{ app()->getLocale() == 'en' ? 'Order Fully Closed & Completed' : 'Order Pengadaan Telah Selesai (Closed)' }}</h3>
                <p class="text-xs text-emerald-800">
                    {{ app()->getLocale() == 'en' 
                        ? 'All 3 stages completed. Goods verified and received by ' . ($pr->received_by ?? 'Engineering') . ' on ' . ($pr->closed_date ? $pr->closed_date->format('d M Y') : '-') . '.' 
                        : 'Seluruh 3 tahap telah terpenuhi. Fisik barang telah diterima oleh ' . ($pr->received_by ?? 'Engineering') . ' pada ' . ($pr->closed_date ? $pr->closed_date->format('d M Y') : '-') . '.' }}
                </p>
            </div>
        </div>
    @endif

    <!-- SIDE-BY-SIDE 3-STAGE PHOTO CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- CARD 1: FOTO PR -->
        <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-amber-500/10 border-b border-amber-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-amber-500 text-white font-black flex items-center justify-center text-xs">1</span>
                    <h4 class="font-extrabold text-xs text-amber-950 uppercase">{{ __('Foto Dokumen PR') }}</h4>
                </div>
                <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold">
                    <i class="fa-solid fa-circle-check text-[8px] mr-1"></i>VERIFIED
                </span>
            </div>

            <div class="p-5 space-y-4 flex-1">
                <!-- Large Image Preview -->
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->pr_photo)
                        <img src="{{ $pr->pr_photo_url }}" alt="Dokumen PR" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->pr_photo_url), @js('Foto Dokumen PR: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->pr_photo_url), @js('Foto Dokumen PR: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 hover:bg-black/90 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold shadow cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-image text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">{{ __('Belum ada foto') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Meta Details -->
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Nomor PR') }}</span>
                        <span class="font-bold text-slate-800">{{ $pr->pr_number }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Tanggal PR') }}</span>
                        <span class="font-bold text-slate-800">{{ $pr->pr_date ? $pr->pr_date->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">Pembuat PR (PIC)</span>
                        <span class="font-bold text-slate-800">{{ $pr->user->name ?? 'Teknisi' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Estimasi Biaya') }}</span>
                        <span class="font-extrabold text-amber-700">{{ $pr->estimated_cost ? 'Rp ' . number_format($pr->estimated_cost, 0, ',', '.') : '-' }}</span>
                    </div>
                    @if($pr->pr_notes)
                        <div class="pt-1">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">{{ __('Catatan') }}:</span>
                            <p class="text-[11px] text-slate-600 italic mt-0.5">{{ $pr->pr_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- CARD 2: FOTO PO -->
        <div class="bg-white rounded-3xl border {{ $pr->po_photo ? 'border-blue-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 {{ $pr->po_photo ? 'bg-blue-500/10 border-b border-blue-100' : 'bg-slate-50 border-b border-slate-100' }} flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md {{ $pr->po_photo ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-600' }} font-black flex items-center justify-center text-xs">2</span>
                    <h4 class="font-extrabold text-xs {{ $pr->po_photo ? 'text-blue-950' : 'text-slate-500' }} uppercase">{{ __('Foto Dokumen PO') }}</h4>
                </div>
                @if($pr->po_photo)
                    <span class="text-[9px] px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-extrabold">
                        <i class="fa-solid fa-circle-check text-[8px] mr-1"></i>PO ISSUED
                    </span>
                @else
                    <span class="text-[9px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold">
                        PENDING
                    </span>
                @endif
            </div>

            <div class="p-5 space-y-4 flex-1">
                <!-- Large Image Preview -->
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->po_photo)
                        <img src="{{ $pr->po_photo_url }}" alt="Dokumen PO" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->po_photo_url), @js('Foto Dokumen PO: ' . ($pr->po_number ?? $pr->pr_number)))">
                        <button type="button" onclick="openImageModal(@js($pr->po_photo_url), @js('Foto Dokumen PO: ' . ($pr->po_number ?? $pr->pr_number)))" class="absolute bottom-2 right-2 bg-black/70 hover:bg-black/90 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold shadow cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-file-invoice-dollar text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">{{ app()->getLocale() == 'en' ? 'Awaiting PO document upload' : 'Menunggu upload dokumen PO' }}</span>
                        </div>
                    @endif
                </div>

                <!-- Meta Details -->
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Nomor PO') }}</span>
                        <span class="font-bold text-slate-800">{{ $pr->po_number ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Vendor / Supplier') }}</span>
                        <span class="font-bold text-blue-600">{{ $pr->vendor_name ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Tanggal PO') }}</span>
                        <span class="font-bold text-slate-800">{{ $pr->po_date ? $pr->po_date->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Biaya Aktual') }}</span>
                        <span class="font-extrabold text-blue-700">{{ $pr->actual_cost ? 'Rp ' . number_format($pr->actual_cost, 0, ',', '.') : '-' }}</span>
                    </div>
                    @if($pr->po_notes)
                        <div class="pt-1">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">{{ __('Catatan') }} PO:</span>
                            <p class="text-[11px] text-slate-600 italic mt-0.5">{{ $pr->po_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- CARD 3: FOTO CLOSE ORDER -->
        <div class="bg-white rounded-3xl border {{ $pr->close_photo ? 'border-emerald-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 {{ $pr->close_photo ? 'bg-emerald-500/10 border-b border-emerald-100' : 'bg-slate-50 border-b border-slate-100' }} flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md {{ $pr->close_photo ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-600' }} font-black flex items-center justify-center text-xs">3</span>
                    <h4 class="font-extrabold text-xs {{ $pr->close_photo ? 'text-emerald-950' : 'text-slate-500' }} uppercase">{{ __('Foto Fisik Barang Datang') }}</h4>
                </div>
                @if($pr->close_photo)
                    <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold">
                        <i class="fa-solid fa-check-double text-[8px] mr-1"></i>CLOSED
                    </span>
                @else
                    <span class="text-[9px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold">
                        PENDING
                    </span>
                @endif
            </div>

            <div class="p-5 space-y-4 flex-1">
                <!-- Large Image Preview -->
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->close_photo)
                        <img src="{{ $pr->close_photo_url }}" alt="Fisik Barang Diterima" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->close_photo_url), @js('Foto Fisik Barang Datang: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->close_photo_url), @js('Foto Fisik Barang Datang: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 hover:bg-black/90 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold shadow cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-box-open text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">{{ app()->getLocale() == 'en' ? 'Awaiting goods arrival photo' : 'Menunggu kedatangan fisik barang' }}</span>
                        </div>
                    @endif
                </div>

                <!-- Meta Details -->
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Tanggal Selesai') }}</span>
                        <span class="font-bold text-slate-800">{{ $pr->closed_date ? $pr->closed_date->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Penerima Barang') }}</span>
                        <span class="font-bold text-emerald-700">{{ $pr->received_by ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500">PIC Penutup</span>
                        <span class="font-bold text-slate-800">{{ $pr->closedUser->name ?? '-' }}</span>
                    </div>
                    @if($pr->close_notes)
                        <div class="pt-1">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">{{ __('Catatan') }} Penerimaan:</span>
                            <p class="text-[11px] text-slate-600 italic mt-0.5">{{ $pr->close_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function previewFile(input, previewId) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const container = document.getElementById(previewId);
            container.classList.remove('hidden');
            const span = container.querySelector('span');
            if (span) span.innerText = fileName;
        }
    }
</script>
@endsection
