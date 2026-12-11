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

        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs px-3 py-1 rounded-full font-black {{ $pr->stage_badge_class }}">
                {{ app()->getLocale() == 'en' ? $pr->stage_en : $pr->stage_label }}
            </span>

            <a href="{{ route('pr.edit', $pr->id) }}" class="btn-press px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Semua Tahap / Data</span>
            </a>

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
                <div class="flex flex-wrap items-center gap-2 mb-1">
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

        <!-- 5-STAGE PROGRESS PIPELINE -->
        <div class="mt-8 pt-6 border-t border-slate-100">
            <div class="flex items-center justify-between text-xs font-black uppercase text-slate-500 mb-2">
                <span>Alur 5 Tahap Pengadaan</span>
                <span class="text-amber-600">{{ $pr->progress_percent }}% {{ app()->getLocale() == 'en' ? 'Complete' : 'Tahap' }}</span>
            </div>

            @php
                $barClass = match($pr->stage) {
                    'closed' => 'bg-emerald-500',
                    'po' => 'bg-blue-500',
                    'hold' => 'bg-rose-500',
                    'submitted' => 'bg-sky-500',
                    default => 'bg-amber-500',
                };
            @endphp
            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500 {{ $barClass }}" style="width: {{ $pr->progress_percent }}%"></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mt-3 text-center text-xs">
                <div class="p-2.5 rounded-xl {{ in_array($pr->stage, ['pr','submitted','hold','po','closed']) ? 'bg-amber-50 border border-amber-200 text-amber-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>1. PR</span>
                </div>
                <div class="p-2.5 rounded-xl {{ in_array($pr->stage, ['submitted','hold','po','closed']) || $pr->submitted_date ? 'bg-sky-50 border border-sky-200 text-sky-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>2. Diajukan</span>
                </div>
                <div class="p-2.5 rounded-xl {{ $pr->stage == 'hold' || $pr->hold_date ? 'bg-rose-50 border border-rose-200 text-rose-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>3. Hold</span>
                </div>
                <div class="p-2.5 rounded-xl {{ in_array($pr->stage, ['po','closed']) || $pr->po_photo ? 'bg-blue-50 border border-blue-200 text-blue-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>4. PO</span>
                </div>
                <div class="p-2.5 rounded-xl col-span-2 sm:col-span-1 {{ $pr->stage == 'closed' ? 'bg-emerald-50 border border-emerald-200 text-emerald-900 font-extrabold' : 'bg-slate-50 text-slate-400 font-bold' }}">
                    <span>5. Close Order / Barang Datang</span>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTION CARDS BASED ON CURRENT STAGE -->
    @if($pr->stage == 'pr')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- ADVANCE TO STAGE 2: DIAJUKAN -->
            <div class="bg-sky-50/60 rounded-3xl p-6 border-2 border-sky-200 shadow-xs">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-sky-600 text-white font-black flex items-center justify-center text-sm">2</div>
                    <div>
                        <h3 class="font-black text-base text-sky-950">Tahap 2: Tandai Diajukan</h3>
                        <p class="text-xs text-sky-800">Catat pengajuan PR ke Purchasing / Approval.</p>
                    </div>
                </div>
                <form action="{{ route('pr.update-submitted', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">Diajukan Oleh</label>
                            <input type="text" name="submitted_by" value="{{ old('submitted_by', $pr->submitted_by ?? auth()->user()->name) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">Tanggal Diajukan</label>
                            <input type="date" name="submitted_date" value="{{ old('submitted_date', date('Y-m-d')) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs font-bold">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Foto Bukti Diajukan (Opsional)</label>
                        <input type="file" name="submitted_photo" accept="image/*" class="w-full text-xs bg-white rounded-xl p-2 border border-sky-200">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Catatan Pengajuan</label>
                        <textarea name="submitted_notes" rows="2" placeholder="Catatan pengajuan..." class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs">{{ old('submitted_notes', $pr->submitted_notes) }}</textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-press px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-black text-xs shadow">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Simpan Tahap Diajukan
                        </button>
                    </div>
                </form>
            </div>

            <!-- OR MOVE TO STAGE 3: HOLD -->
            <div class="bg-rose-50/60 rounded-3xl p-6 border-2 border-rose-200 shadow-xs">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-rose-600 text-white font-black flex items-center justify-center text-sm">3</div>
                    <div>
                        <h3 class="font-black text-base text-rose-950">Tahap 3: Hold Pengajuan</h3>
                        <p class="text-xs text-rose-800">Jika pengajuan ditunda sementara / butuh review ulang.</p>
                    </div>
                </div>
                <form action="{{ route('pr.update-hold', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Tanggal Hold</label>
                        <input type="date" name="hold_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Alasan Hold <span class="text-rose-500">*</span></label>
                        <textarea name="hold_reason" rows="2" required placeholder="Alasan ditunda..." class="w-full px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs">{{ old('hold_reason', $pr->hold_reason) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Foto Pendukung Hold (Opsional)</label>
                        <input type="file" name="hold_photo" accept="image/*" class="w-full text-xs bg-white rounded-xl p-2 border border-rose-200">
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn-press px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow">
                            <i class="fa-solid fa-pause mr-1"></i> Simpan Status Hold
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @elseif($pr->stage == 'submitted' || $pr->stage == 'hold')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- ADVANCE FORM TO STAGE 4: PO -->
            <div class="lg:col-span-2 bg-blue-50/60 rounded-3xl p-6 sm:p-8 border-2 border-blue-200 shadow-xs">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-sm shadow-sm">4</div>
                    <div>
                        <h3 class="font-black text-base text-blue-950">Tahap 4: {{ __('Tingkatkan ke Tahap PO') }}</h3>
                        <p class="text-xs text-blue-800">Unggah dokumen Purchase Order resmi dari Purchasing untuk vendor supplier.</p>
                    </div>
                </div>

                <form action="{{ route('pr.update-po', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Nomor PO') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="po_number" value="{{ old('po_number', $pr->po_number) }}" required placeholder="Contoh: PO-CGG-2026-088" 
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs font-bold text-slate-900">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Vendor / Supplier') }}</label>
                            <input type="text" name="vendor_name" value="{{ old('vendor_name', $pr->vendor_name) }}" placeholder="Nama PT / CV / Toko Vendor" 
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Biaya Aktual') }} (Rp)</label>
                            <input type="number" name="actual_cost" value="{{ old('actual_cost', $pr->actual_cost) }}" step="0.01" min="0" placeholder="0" 
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs font-bold text-slate-900">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Tanggal PO') }}</label>
                            <input type="date" name="po_date" value="{{ old('po_date', $pr->po_date ? $pr->po_date->format('Y-m-d') : date('Y-m-d')) }}" 
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-blue-950 uppercase mb-1">
                            {{ __('Foto Dokumen PO') }} {!! $pr->po_photo ? '<span class="text-emerald-600">(Sudah ada foto, opsional ganti)</span>' : '<span class="text-rose-500">* (Wajib)</span>' !!}
                        </label>
                        <div class="border-2 border-dashed border-blue-300 rounded-2xl p-5 text-center bg-white hover:bg-blue-50/50 transition-colors cursor-pointer" onclick="document.getElementById('poDetailPhotoInput').click()">
                            <i class="fa-solid fa-cloud-arrow-up text-blue-500 text-2xl mb-1 block"></i>
                            <span class="text-xs font-bold text-slate-800 block">{{ app()->getLocale() == 'en' ? 'Click to select / take PO photo' : 'Klik untuk pilih / foto lembar dokumen PO' }}</span>
                            <input type="file" id="poDetailPhotoInput" name="po_photo" accept="image/*" {{ $pr->po_photo ? '' : 'required' }} class="hidden" onchange="previewFile(this, 'poDetailPreview')">
                        </div>
                        <div id="poDetailPreview" class="mt-2 hidden">
                            <p class="text-xs text-blue-700 font-bold flex items-center gap-1"><i class="fa-solid fa-circle-check"></i> <span>Foto dipilih</span></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} PO</label>
                        <textarea name="po_notes" rows="2" placeholder="Informasi termin pembayaran, estimasi tiba..." class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-blue-200 text-xs">{{ old('po_notes', $pr->po_notes) }}</textarea>
                    </div>

                    <div class="text-right pt-2">
                        <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md">
                            <i class="fa-solid fa-arrow-right mr-1"></i> Simpan &amp; Maju ke Tahap 4 (PO)
                        </button>
                    </div>
                </form>
            </div>

            <!-- SIDE ACTION: HOLD OR RESUME SUBMITTED -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                @if($pr->stage == 'submitted')
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-xl bg-rose-600 text-white font-black flex items-center justify-center text-xs">3</div>
                        <h3 class="font-black text-sm text-rose-950">Atau Pindah ke Tahap Hold</h3>
                    </div>
                    <form action="{{ route('pr.update-hold', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Hold</label>
                            <input type="date" name="hold_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Hold *</label>
                            <textarea name="hold_reason" rows="3" required placeholder="Alasan pengajuan di-hold..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">{{ old('hold_reason', $pr->hold_reason) }}</textarea>
                        </div>
                        <button type="submit" class="w-full btn-press px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs">
                            <i class="fa-solid fa-pause mr-1"></i> Pindah ke Hold
                        </button>
                    </form>
                @else
                    <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-xs">
                        <span class="font-black text-rose-900 block mb-1"><i class="fa-solid fa-pause-circle mr-1"></i>Sedang Hold</span>
                        <p class="text-rose-800">{{ $pr->hold_reason ?: 'Tidak ada catatan.' }}</p>
                    </div>
                    <form action="{{ route('pr.update-submitted', $pr->id) }}" method="POST" class="space-y-3 pt-2 border-t border-slate-100">
                        @csrf
                        <h4 class="font-black text-xs text-sky-900">Ajukan Kembali (Tahap 2)</h4>
                        <input type="hidden" name="submitted_date" value="{{ date('Y-m-d') }}">
                        <input type="text" name="submitted_notes" placeholder="Catatan pengajuan ulang..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <button type="submit" class="w-full btn-press px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-black text-xs">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Kembalikan ke Diajukan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @elseif($pr->stage == 'po')
        <!-- ADVANCE FORM TO STAGE 5: CLOSE ORDER / BARANG DATANG -->
        <div class="bg-emerald-50/60 rounded-3xl p-6 sm:p-8 border-2 border-emerald-200 shadow-xs">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-sm shadow-sm">5</div>
                <div>
                    <h3 class="font-black text-base text-emerald-950">Tahap 5: Close Order / Barang Datang</h3>
                    <p class="text-xs text-emerald-800">Barang telah fisik sampai di pabrik. Unggah foto fisik barang / surat jalan &amp; verifikasi penerima.</p>
                </div>
            </div>

            <form action="{{ route('pr.update-close', $pr->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Penerima Barang') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="received_by" required value="{{ old('received_by', $pr->received_by ?? (auth()->user()->name ?? '')) }}" placeholder="Nama teknisi / staf penerima barang" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs font-bold text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Tanggal Selesai') }}</label>
                        <input type="date" name="closed_date" value="{{ old('closed_date', $pr->closed_date ? $pr->closed_date->format('Y-m-d') : date('Y-m-d')) }}" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs text-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-emerald-950 uppercase mb-1">
                        {{ __('Foto Fisik Barang Datang') }} {!! $pr->close_photo ? '<span class="text-emerald-600">(Sudah ada foto, opsional ganti)</span>' : '<span class="text-rose-500">* (Wajib)</span>' !!}
                    </label>
                    <div class="border-2 border-dashed border-emerald-300 rounded-2xl p-5 text-center bg-white hover:bg-emerald-50/50 transition-colors cursor-pointer" onclick="document.getElementById('closeDetailPhotoInput').click()">
                        <i class="fa-solid fa-camera text-emerald-500 text-2xl mb-1 block"></i>
                        <span class="text-xs font-bold text-slate-800 block">{{ app()->getLocale() == 'en' ? 'Click to take photo of physical received goods' : 'Klik untuk ambil foto fisik spare part yang datang / surat jalan' }}</span>
                        <input type="file" id="closeDetailPhotoInput" name="close_photo" accept="image/*" {{ $pr->close_photo ? '' : 'required' }} class="hidden" onchange="previewFile(this, 'closeDetailPreview')">
                    </div>
                    <div id="closeDetailPreview" class="mt-2 hidden">
                        <p class="text-xs text-emerald-700 font-bold flex items-center gap-1"><i class="fa-solid fa-circle-check"></i> <span>Foto dipilih</span></p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Catatan') }} Penerimaan</label>
                    <textarea name="close_notes" rows="2" placeholder="Kondisi kemasan, nomor serial barang, hasil tes fisik..." class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs">{{ old('close_notes', $pr->close_notes) }}</textarea>
                </div>

                <div class="text-right pt-2">
                    <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md">
                        <i class="fa-solid fa-check-double mr-1"></i> Close Order / Barang Datang
                    </button>
                </div>
            </form>
        </div>
    @else
        <!-- STAGE 5 COMPLETE -->
        <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h3 class="font-black text-base text-emerald-950">Tahap 5 Selesai: Close Order / Barang Datang</h3>
                    <p class="text-xs text-emerald-800">
                        Barang fisik diterima oleh {{ $pr->received_by ?? 'Engineering' }} pada {{ $pr->closed_date ? $pr->closed_date->format('d M Y') : '-' }}.
                    </p>
                </div>
            </div>
            <a href="{{ route('pr.edit', $pr->id) }}" class="btn-press px-4 py-2 rounded-xl bg-white border border-emerald-300 text-emerald-800 font-black text-xs shrink-0">
                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Data
            </a>
        </div>
    @endif

    <!-- DETAIL 5 TAHAP CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- CARD 1: 1. PR -->
        <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-amber-500/10 border-b border-amber-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-amber-500 text-white font-black flex items-center justify-center text-xs">1</span>
                    <h4 class="font-extrabold text-xs text-amber-950 uppercase">1. PR ({{ __('Foto Dokumen PR') }})</h4>
                </div>
                <a href="{{ route('pr.edit', $pr->id) }}" class="text-[10px] font-black text-amber-800 hover:underline">Edit</a>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->pr_photo)
                        <img src="{{ $pr->pr_photo_url }}" alt="Dokumen PR" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->pr_photo_url), @js('1. PR: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->pr_photo_url), @js('1. PR: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <span class="text-xs text-slate-400">{{ __('Belum ada foto') }}</span>
                    @endif
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Nomor PR') }}</span><span class="font-bold">{{ $pr->pr_number }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Tanggal PR') }}</span><span class="font-bold">{{ $pr->pr_date ? $pr->pr_date->format('d/m/Y') : '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Pembuat PR</span><span class="font-bold">{{ $pr->user->name ?? 'Teknisi' }}</span></div>
                    @if($pr->pr_notes)<p class="text-[11px] text-slate-600 italic">{{ $pr->pr_notes }}</p>@endif
                </div>
            </div>
        </div>

        <!-- CARD 2: 2. DIAJUKAN -->
        <div class="bg-white rounded-3xl border {{ $pr->submitted_date || $pr->stage === 'submitted' ? 'border-sky-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-sky-500/10 border-b border-sky-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-sky-600 text-white font-black flex items-center justify-center text-xs">2</span>
                    <h4 class="font-extrabold text-xs text-sky-950 uppercase">2. Diajukan</h4>
                </div>
                <a href="{{ route('pr.edit', $pr->id) }}" class="text-[10px] font-black text-sky-800 hover:underline">Edit</a>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->submitted_photo)
                        <img src="{{ $pr->submitted_photo_url }}" alt="Dokumen Diajukan" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->submitted_photo_url), @js('2. Diajukan: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->submitted_photo_url), @js('2. Diajukan: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-paper-plane text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">{{ $pr->submitted_date ? 'Tidak ada foto tambahan' : 'Belum masuk tahap Diajukan' }}</span>
                        </div>
                    @endif
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Tanggal Diajukan</span><span class="font-bold">{{ $pr->submitted_date ? $pr->submitted_date->format('d/m/Y') : '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Diajukan Oleh</span><span class="font-bold">{{ $pr->submitted_by ?? ($pr->submittedUser->name ?? '-') }}</span></div>
                    @if($pr->submitted_notes)<p class="text-[11px] text-slate-600 italic">{{ $pr->submitted_notes }}</p>@endif
                </div>
            </div>
        </div>

        <!-- CARD 3: 3. HOLD -->
        <div class="bg-white rounded-3xl border {{ $pr->stage === 'hold' || $pr->hold_date ? 'border-rose-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-rose-500/10 border-b border-rose-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-rose-600 text-white font-black flex items-center justify-center text-xs">3</span>
                    <h4 class="font-extrabold text-xs text-rose-950 uppercase">3. Hold</h4>
                </div>
                <a href="{{ route('pr.edit', $pr->id) }}" class="text-[10px] font-black text-rose-800 hover:underline">Edit</a>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->hold_photo)
                        <img src="{{ $pr->hold_photo_url }}" alt="Dokumen Hold" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->hold_photo_url), @js('3. Hold: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->hold_photo_url), @js('3. Hold: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-pause-circle text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">{{ $pr->hold_date ? 'Tidak ada foto Hold' : 'Tidak ada riwayat Hold' }}</span>
                        </div>
                    @endif
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Tanggal Hold</span><span class="font-bold">{{ $pr->hold_date ? $pr->hold_date->format('d/m/Y') : '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">PIC Hold</span><span class="font-bold">{{ $pr->holdUser->name ?? '-' }}</span></div>
                    @if($pr->hold_reason)<p class="text-[11px] text-rose-700 font-semibold italic">Alasan: {{ $pr->hold_reason }}</p>@endif
                </div>
            </div>
        </div>

        <!-- CARD 4: 4. PO -->
        <div class="bg-white rounded-3xl border {{ $pr->po_photo ? 'border-blue-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-blue-500/10 border-b border-blue-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-blue-600 text-white font-black flex items-center justify-center text-xs">4</span>
                    <h4 class="font-extrabold text-xs text-blue-950 uppercase">4. PO ({{ __('Foto Dokumen PO') }})</h4>
                </div>
                <a href="{{ route('pr.edit', $pr->id) }}" class="text-[10px] font-black text-blue-800 hover:underline">Edit</a>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->po_photo)
                        <img src="{{ $pr->po_photo_url }}" alt="Dokumen PO" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->po_photo_url), @js('4. PO: ' . ($pr->po_number ?? $pr->pr_number)))">
                        <button type="button" onclick="openImageModal(@js($pr->po_photo_url), @js('4. PO: ' . ($pr->po_number ?? $pr->pr_number)))" class="absolute bottom-2 right-2 bg-black/70 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-file-invoice-dollar text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">Menunggu upload dokumen PO</span>
                        </div>
                    @endif
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Nomor PO') }}</span><span class="font-bold">{{ $pr->po_number ?? '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Vendor / Supplier') }}</span><span class="font-bold text-blue-600">{{ $pr->vendor_name ?? '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Tanggal PO') }}</span><span class="font-bold">{{ $pr->po_date ? $pr->po_date->format('d/m/Y') : '-' }}</span></div>
                    @if($pr->po_notes)<p class="text-[11px] text-slate-600 italic">{{ $pr->po_notes }}</p>@endif
                </div>
            </div>
        </div>

        <!-- CARD 5: 5. CLOSE ORDER / BARANG DATANG -->
        <div class="bg-white rounded-3xl border {{ $pr->close_photo ? 'border-emerald-200/80' : 'border-dashed border-slate-300' }} shadow-xs overflow-hidden flex flex-col justify-between">
            <div class="p-5 bg-emerald-500/10 border-b border-emerald-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-6 h-6 rounded-md bg-emerald-600 text-white font-black flex items-center justify-center text-xs">5</span>
                    <h4 class="font-extrabold text-xs text-emerald-950 uppercase">5. Close Order / Barang Datang</h4>
                </div>
                <a href="{{ route('pr.edit', $pr->id) }}" class="text-[10px] font-black text-emerald-800 hover:underline">Edit</a>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group aspect-video sm:aspect-square flex items-center justify-center">
                    @if($pr->close_photo)
                        <img src="{{ $pr->close_photo_url }}" alt="Fisik Barang Diterima" class="w-full h-full object-cover cursor-pointer" onclick="openImageModal(@js($pr->close_photo_url), @js('5. Close Order / Barang Datang: ' . $pr->pr_number))">
                        <button type="button" onclick="openImageModal(@js($pr->close_photo_url), @js('5. Close Order / Barang Datang: ' . $pr->pr_number))" class="absolute bottom-2 right-2 bg-black/70 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i>{{ __('Lihat Foto Penuh') }}
                        </button>
                    @else
                        <div class="text-center p-4">
                            <i class="fa-solid fa-box-open text-slate-300 text-3xl mb-1"></i>
                            <span class="text-xs text-slate-400 block">Menunggu kedatangan fisik barang</span>
                        </div>
                    @endif
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Tanggal Selesai') }}</span><span class="font-bold">{{ $pr->closed_date ? $pr->closed_date->format('d/m/Y') : '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">{{ __('Penerima Barang') }}</span><span class="font-bold text-emerald-700">{{ $pr->received_by ?? '-' }}</span></div>
                    <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">PIC Penutup</span><span class="font-bold">{{ $pr->closedUser->name ?? '-' }}</span></div>
                    @if($pr->close_notes)<p class="text-[11px] text-slate-600 italic">{{ $pr->close_notes }}</p>@endif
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
