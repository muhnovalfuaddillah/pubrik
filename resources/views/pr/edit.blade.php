@extends('layouts.app')

@section('page_title', 'Edit PR - ' . $pr->pr_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('pr.show', $pr->id) }}" class="inline-flex items-center space-x-2 text-xs font-bold text-slate-500 hover:text-slate-900">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Detail PR</span>
        </a>
        <span class="text-xs px-3 py-1 rounded-full font-black {{ $pr->stage_badge_class }}">
            {{ $pr->stage_label }}
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-amber-600 to-amber-700 text-white">
            <span class="text-[10px] font-black uppercase tracking-widest text-amber-200 block mb-1">EDIT LENGKAP 5 TAHAP PENGADAAN</span>
            <h1 class="text-xl font-black">Edit Purchase Requisition: {{ $pr->pr_number }}</h1>
            <p class="text-xs text-amber-100 mt-1">Ubah status tahap (1. PR, 2. Diajukan, 3. Hold, 4. PO, 5. Close Order / Barang Datang) maupun seluruh detail &amp; foto tiap tahap.</p>
        </div>

        <form action="{{ route('pr.update', $pr->id) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            <!-- INFORMASI UTAMA & STATUS TAHAP -->
            <div class="space-y-4">
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">Informasi Utama &amp; Status Tahap</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Nomor PR') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="pr_number" value="{{ old('pr_number', $pr->pr_number) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-black text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">Tahap Saat Ini <span class="text-rose-500">*</span></label>
                        <select name="stage" required class="w-full px-3.5 py-2.5 rounded-xl bg-amber-50 border-2 border-amber-300 text-xs font-black text-amber-950">
                            @foreach($stages as $key => $label)
                                <option value="{{ $key }}" {{ old('stage', $pr->stage) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Plant / Divisi') }} <span class="text-rose-500">*</span></label>
                        <select name="plant" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                            @foreach($plants as $plant)
                                <option value="{{ $plant }}" {{ old('plant', $pr->plant) === $plant ? 'selected' : '' }}>{{ $plant }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Nama Barang / Kebutuhan') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $pr->title) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase mb-1">{{ __('Mesin Terkait') }}</label>
                        <select name="machine_id" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium">
                            <option value="">-- Umum / Tidak spesifik unit mesin --</option>
                            @foreach($machines as $m)
                                <option value="{{ $m->id }}" {{ old('machine_id', $pr->machine_id) == $m->id ? 'selected' : '' }}>
                                    [{{ $m->production_area }}] {{ $m->code }} - {{ $m->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- TAHAP 1: PR -->
            <div class="p-5 rounded-2xl bg-amber-50/50 border border-amber-200 space-y-4">
                <h3 class="text-xs font-black text-amber-950 uppercase flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-amber-500 text-white flex items-center justify-center">1</span>
                    <span>Tahap 1: Data PR</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Tanggal PR') }}</label>
                        <input type="date" name="pr_date" value="{{ old('pr_date', $pr->pr_date ? $pr->pr_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-amber-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Estimasi Biaya') }} (Rp)</label>
                        <input type="number" step="0.01" min="0" name="estimated_cost" value="{{ old('estimated_cost', $pr->estimated_cost) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-amber-200 text-xs font-bold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto PR (Opsional)</label>
                    <input type="file" name="pr_photo" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-amber-200">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan PR</label>
                    <textarea name="pr_notes" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-amber-200 text-xs">{{ old('pr_notes', $pr->pr_notes) }}</textarea>
                </div>
            </div>

            <!-- TAHAP 2: DIAJUKAN -->
            <div class="p-5 rounded-2xl bg-sky-50/50 border border-sky-200 space-y-4">
                <h3 class="text-xs font-black text-sky-950 uppercase flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-sky-600 text-white flex items-center justify-center">2</span>
                    <span>Tahap 2: Diajukan</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Diajukan</label>
                        <input type="date" name="submitted_date" value="{{ old('submitted_date', $pr->submitted_date ? $pr->submitted_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Diajukan Oleh</label>
                        <input type="text" name="submitted_by" value="{{ old('submitted_by', $pr->submitted_by) }}" placeholder="Nama pengaju" class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs font-bold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Bukti Diajukan (Opsional)</label>
                    <input type="file" name="submitted_photo" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-sky-200">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Pengajuan</label>
                    <textarea name="submitted_notes" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-sky-200 text-xs">{{ old('submitted_notes', $pr->submitted_notes) }}</textarea>
                </div>
            </div>

            <!-- TAHAP 3: HOLD -->
            <div class="p-5 rounded-2xl bg-rose-50/50 border border-rose-200 space-y-4">
                <h3 class="text-xs font-black text-rose-950 uppercase flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-rose-600 text-white flex items-center justify-center">3</span>
                    <span>Tahap 3: Hold</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Hold</label>
                        <input type="date" name="hold_date" value="{{ old('hold_date', $pr->hold_date ? $pr->hold_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto Pendukung Hold (Opsional)</label>
                        <input type="file" name="hold_photo" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-rose-200">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan / Keterangan Hold</label>
                    <textarea name="hold_reason" rows="2" placeholder="Contoh: Menunggu konfirmasi vendor / revisi spesifikasi..." class="w-full px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs">{{ old('hold_reason', $pr->hold_reason) }}</textarea>
                </div>
            </div>

            <!-- TAHAP 4: PO -->
            <div class="p-5 rounded-2xl bg-blue-50/50 border border-blue-200 space-y-4">
                <h3 class="text-xs font-black text-blue-950 uppercase flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-blue-600 text-white flex items-center justify-center">4</span>
                    <span>Tahap 4: PO (Purchase Order)</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Nomor PO') }}</label>
                        <input type="text" name="po_number" value="{{ old('po_number', $pr->po_number) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Vendor / Supplier') }}</label>
                        <input type="text" name="vendor_name" value="{{ old('vendor_name', $pr->vendor_name) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs font-bold">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Tanggal PO') }}</label>
                        <input type="date" name="po_date" value="{{ old('po_date', $pr->po_date ? $pr->po_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Biaya Aktual') }} (Rp)</label>
                        <input type="number" step="0.01" min="0" name="actual_cost" value="{{ old('actual_cost', $pr->actual_cost) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs font-bold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti / Upload Foto PO (Opsional)</label>
                    <input type="file" name="po_photo" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-blue-200">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan PO</label>
                    <textarea name="po_notes" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-blue-200 text-xs">{{ old('po_notes', $pr->po_notes) }}</textarea>
                </div>
            </div>

            <!-- TAHAP 5: CLOSE ORDER / BARANG DATANG -->
            <div class="p-5 rounded-2xl bg-emerald-50/50 border border-emerald-200 space-y-4">
                <h3 class="text-xs font-black text-emerald-950 uppercase flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-emerald-600 text-white flex items-center justify-center">5</span>
                    <span>Tahap 5: Close Order / Barang Datang</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Penerima Barang') }}</label>
                        <input type="text" name="received_by" value="{{ old('received_by', $pr->received_by) }}" class="w-full px-3 py-2 rounded-xl bg-white border border-emerald-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Tanggal Selesai') }}</label>
                        <input type="date" name="closed_date" value="{{ old('closed_date', $pr->closed_date ? $pr->closed_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 rounded-xl bg-white border border-emerald-200 text-xs font-bold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti / Upload Foto Barang Datang (Opsional)</label>
                    <input type="file" name="close_photo" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-emerald-200">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Penerimaan / Barang Datang</label>
                    <textarea name="close_notes" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-emerald-200 text-xs">{{ old('close_notes', $pr->close_notes) }}</textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('pr.show', $pr->id) }}" class="btn-press px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('Batal') }}
                </a>
                <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-black text-xs shadow-lg flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Semua Perubahan PR</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
