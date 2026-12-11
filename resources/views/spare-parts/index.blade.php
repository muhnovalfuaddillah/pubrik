@extends('layouts.app')

@section('title', 'Spare Part & Komponen - Engineering System')
@section('page_title', 'Spare Part & Komponen Mesin')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-boxes-stacked text-orange-600"></i>
                <span>Inventaris & Penggantian Spare Part</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Katalog komponen kritis (bearing, belt, seal, valve, kontaktor, sensor), kontrol stok gudang, dan rekap penggantian per mesin.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('spare-parts.create-catalog') }}" class="btn-press px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold shadow-md shadow-orange-600/30 flex items-center space-x-1.5">
                <i class="fa-solid fa-plus-circle"></i>
                <span>+ Tambah Katalog Part</span>
            </a>
            <a href="{{ route('spare-parts.create') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold shadow-md flex items-center space-x-1.5">
                <i class="fa-solid fa-wrench"></i>
                <span>Catat Penggantian</span>
            </a>
        </div>
    </div>

    <!-- STATISTIK SPARE PART -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Katalog Item</span>
            <span class="text-2xl font-black text-slate-900 mt-0.5 block">{{ $stats['total_catalog'] }} Jenis</span>
            <span class="text-[10px] text-slate-500 font-medium">Komponen Mesin Terdaftar</span>
        </div>
        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-xs">
            <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-wider block">Total Stok Fisik</span>
            <span class="text-2xl font-black text-blue-800 mt-0.5 block">{{ number_format($stats['total_stock']) }} Pcs</span>
            <span class="text-[10px] text-blue-600 font-medium">Tersedia di Gudang Maintenance</span>
        </div>
        <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 shadow-xs">
            <span class="text-[10px] text-rose-600 font-extrabold uppercase tracking-wider block">Stok Menipis (Warning)</span>
            <span class="text-2xl font-black text-rose-700 mt-0.5 block">{{ $stats['low_stock'] }} Item</span>
            <span class="text-[10px] text-rose-600 font-medium">&le; Batas Minimum Stok</span>
        </div>
        <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-xs">
            <span class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider block">Total Penggantian Part</span>
            <span class="text-2xl font-black text-emerald-800 mt-0.5 block">{{ number_format($stats['total_usages']) }} Kali</span>
            <span class="text-[10px] text-emerald-600 font-medium">Riwayat Part Terpasang di Mesin</span>
        </div>
    </div>

    <!-- TABS: KATALOG STOK VS RIWAYAT PENGGANTIAN PER MESIN -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <!-- Tab Switcher -->
        <div class="flex flex-wrap items-center justify-between border-b border-slate-200 bg-slate-50/70 px-4 pt-3 gap-2">
            <div class="flex items-center gap-2">
                <a href="{{ route('spare-parts.index', ['tab' => 'catalog', 'search' => $search ?? '', 'category' => $category ?? 'all']) }}" class="px-5 py-2.5 rounded-t-xl text-xs font-black transition-all {{ $tab === 'catalog' ? 'border-b-2 border-orange-600 text-orange-600 bg-white shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Katalog &amp; Stok Gudang ({{ $catalogs->count() }})
                </a>
                <a href="{{ route('spare-parts.index', ['tab' => 'usage', 'search' => $search ?? '']) }}" class="px-5 py-2.5 rounded-t-xl text-xs font-black transition-all {{ $tab === 'usage' ? 'border-b-2 border-orange-600 text-orange-600 bg-white shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Riwayat Penggantian Per Mesin ({{ $usages->total() }})
                </a>
            </div>
        </div>

        <!-- BAR PENCARIAN & FILTER CEPAT -->
        <div class="p-4 sm:px-6 sm:pt-5 sm:pb-2 border-b border-slate-100 bg-white">
            <form method="GET" action="{{ route('spare-parts.index') }}" class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text"
                           id="sparePartLiveSearch"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="{{ $tab === 'catalog' ? 'Cari cepat kode part, nama komponen, kategori, atau lokasi rak...' : 'Cari nama part, kode part, nama mesin, teknisi, atau nomor tiket...' }}"
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                </div>

                @if($tab === 'catalog')
                    <select name="category" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:bg-white focus:outline-none focus:border-orange-500">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ ($category ?? 'all') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>

                    <label class="inline-flex items-center space-x-2 px-3 py-2 rounded-xl border {{ !empty($lowStockOnly) ? 'bg-rose-50 border-rose-300 text-rose-800' : 'bg-slate-50 border-slate-200 text-slate-600' }} text-xs font-bold cursor-pointer shrink-0">
                        <input type="checkbox" name="low_stock" value="1" {{ !empty($lowStockOnly) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-rose-600 focus:ring-rose-500">
                        <span>Stok Menipis</span>
                    </label>
                @endif

                <button type="submit" class="btn-press px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold shrink-0 flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Cari</span>
                </button>

                @if(!empty($search) || ($category ?? 'all') !== 'all' || !empty($lowStockOnly))
                    <a href="{{ route('spare-parts.index', ['tab' => $tab]) }}" class="btn-press px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold shrink-0 text-center">
                        Reset
                    </a>
                @endif
            </form>
            <div class="flex items-center justify-between mt-1.5 text-[11px] text-slate-400">
                <span>Ketik untuk menyaring otomatis di halaman ini, atau tekan Enter / tombol Cari untuk pencarian menyeluruh.</span>
                <span id="liveMatchCount" class="font-bold text-orange-600"></span>
            </div>
        </div>

        <!-- TAB 1: KATALOG STOK SPARE PART -->
        @if($tab === 'catalog')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="py-3 px-4">Kode Part</th>
                                <th class="py-3 px-4">Nama Komponen</th>
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4">Lokasi Rak (Bin)</th>
                                <th class="py-3 px-4 text-center">Stok Gudang</th>
                                <th class="py-3 px-4 text-center">Tambah Stok</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sparePartTableBody" class="divide-y divide-slate-100">
                            @forelse($catalogs as $c)
                                <tr class="sp-row hover:bg-slate-50/80 transition-colors {{ $c->stock <= $c->minimum_stock ? 'bg-rose-50/30' : '' }}" data-search="{{ strtolower($c->code . ' ' . $c->name . ' ' . $c->category . ' ' . ($c->location_bin ?? '')) }}">
                                    <!-- Kode -->
                                    <td class="py-3.5 px-4 font-black text-orange-700 whitespace-nowrap">
                                        {{ $c->code }}
                                    </td>

                                    <!-- Nama -->
                                    <td class="py-3.5 px-4">
                                        <span class="font-extrabold text-slate-900 block leading-tight">{{ $c->name }}</span>
                                        @if($c->stock <= $c->minimum_stock)
                                            <span class="text-[9px] font-bold text-rose-600 flex items-center mt-0.5">
                                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> Stok kritis! Min: {{ $c->minimum_stock }} {{ $c->unit }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Kategori -->
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                            {{ $c->category }}
                                        </span>
                                    </td>

                                    <!-- Lokasi Rak -->
                                    <td class="py-3.5 px-4 font-semibold text-slate-600">
                                        {{ $c->location_bin ?? 'Gudang Utama' }}
                                    </td>

                                    <!-- Stok -->
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="text-sm font-black {{ $c->stock <= $c->minimum_stock ? 'text-rose-600' : 'text-slate-900' }}">
                                            {{ $c->stock }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-bold block">{{ $c->unit }}</span>
                                    </td>

                                    <!-- Form Cepat Tambah Stok -->
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <form method="POST" action="{{ route('spare-parts.update-stock', $c->id) }}" class="inline-flex items-center space-x-1">
                                            @csrf
                                            <input type="number" name="add_stock" value="5" min="1" class="w-14 text-center text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg py-1 px-1">
                                            <button type="submit" class="btn-press px-2 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-extrabold" title="Tambah Stok">
                                                + Tambah
                                            </button>
                                        </form>
                                    </td>

                                    <!-- Aksi Edit / Hapus -->
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center space-x-1.5">
                                            <a href="{{ route('spare-parts.edit-catalog', $c->id) }}" class="btn-press px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-700 text-xs font-bold transition-all inline-flex items-center space-x-1">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('spare-parts.destroy-catalog', $c->id) }}" onsubmit="return confirm('Hapus komponen {{ $c->name }} ({{ $c->code }}) dari katalog?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-press px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 text-xs font-bold transition-all inline-flex items-center space-x-1" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400 font-bold">
                                        Belum ada item di katalog spare part.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- TAB 2: RIWAYAT PENGGANTIAN PER MESIN -->
        @else
            <div class="p-4 sm:p-6 space-y-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="py-3 px-4">Tanggal Ganti</th>
                                <th class="py-3 px-4">Mesin & Area</th>
                                <th class="py-3 px-4">Nama Komponen & Kode</th>
                                <th class="py-3 px-4 text-center">Jumlah (Qty)</th>
                                <th class="py-3 px-4">Teknisi Pemasang</th>
                                <th class="py-3 px-4">Tiket Kerusakan</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sparePartTableBody" class="divide-y divide-slate-100">
                            @forelse($usages as $sp)
                                <tr class="sp-row hover:bg-slate-50/80 transition-colors" data-search="{{ strtolower(($sp->part_name ?? '') . ' ' . ($sp->part_code ?? '') . ' ' . ($sp->machine?->name ?? '') . ' ' . ($sp->machine?->code ?? '') . ' ' . ($sp->user?->name ?? '') . ' ' . ($sp->repair?->ticket_number ?? '')) }}">
                                    <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap">
                                        {{ $sp->replaced_date ? $sp->replaced_date->format('d M Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-extrabold text-slate-900 block leading-tight">{{ $sp->machine?->name }}</span>
                                        <span class="text-[10px] text-slate-400">[{{ $sp->machine?->code }}] &bull; {{ $sp->machine?->production_area }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-extrabold text-slate-900 block">{{ $sp->part_name }}</span>
                                        <span class="text-[10px] font-mono text-orange-600 font-bold">{{ $sp->part_code ?: 'Custom' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-black text-slate-800 whitespace-nowrap">
                                        {{ $sp->quantity }} {{ $sp->unit }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-700">
                                        {{ $sp->user?->name ?? 'Teknisi' }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($sp->repair)
                                            <a href="{{ route('corrective.show', $sp->repair_id) }}" class="text-blue-600 font-bold hover:underline">
                                                {{ $sp->repair->ticket_number }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">Preventif / Rutin</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center space-x-1.5">
                                            <a href="{{ route('spare-parts.edit', $sp->id) }}" class="btn-press px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 text-xs font-bold transition-all inline-flex items-center space-x-1">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('spare-parts.destroy', $sp->id) }}" onsubmit="return confirm('Hapus catatan penggantian {{ $sp->part_name }}?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-press px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 text-xs font-bold transition-all inline-flex items-center space-x-1" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400 font-bold">
                                        Belum ada riwayat penggantian spare part.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Usages -->
                <div class="pt-3 border-t border-slate-100">
                    {{ $usages->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('sparePartLiveSearch');
    const rows = document.querySelectorAll('#sparePartTableBody .sp-row');
    const matchInfo = document.getElementById('liveMatchCount');

    if (input && rows.length > 0) {
        input.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach(row => {
                const hay = (row.dataset.search || row.textContent || '').toLowerCase();
                const show = q === '' || hay.includes(q);
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (matchInfo) {
                matchInfo.textContent = q === '' ? '' : (visible + ' part ditemukan di halaman ini');
            }
        });
    }
});
</script>
@endsection
