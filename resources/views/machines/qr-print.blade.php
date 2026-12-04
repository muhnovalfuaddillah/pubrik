@extends('layouts.app')

@section('title', 'Cetak Stiker QR Mesin & Asset Tag - PT. CANADA GREEN GATE')

@push('styles')
<style>
    /* Mode Print A4 Khusus Stiker Label */
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 8mm 8mm 8mm;
        }
        body, html {
            background: #ffffff !important;
            color: #000000 !important;
            font-size: 10px !important;
        }
        .no-print, header, aside, nav, #mobileDrawerBackdrop, .btn-press, .control-panel {
            display: none !important;
        }
        .print-container {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .asset-tag-card {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            box-shadow: none !important;
            border: 2px solid #000000 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        /* Grid print options */
        .grid-print-2 {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 6mm !important;
        }
        .grid-print-3 {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 4mm !important;
        }
        .grid-print-4 {
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 3mm !important;
        }
    }

    /* Crosshair registration marks on corners */
    .crosshair-corner {
        position: relative;
    }
    .crosshair-corner::before,
    .crosshair-corner::after {
        content: '';
        position: absolute;
        width: 8px;
        height: 8px;
        border-color: #059669;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- CONTROL PANEL (NO-PRINT) -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-200 no-print space-y-4">
        
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-black shrink-0 border border-emerald-200 shadow-sm">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Format Cetak Stiker QR & Asset Tag</h1>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold border border-emerald-200">
                            {{ $machines->count() }} Mesin Siap Cetak
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Desain stiker industri beresolusi tinggi dengan identitas PT. CANADA GREEN GATE untuk ditempel pada bodi mesin pabrik.
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi Cetak & Panduan -->
            <div class="flex flex-wrap items-center gap-2.5">
                <button onclick="window.print()" class="btn-press inline-flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold px-5 py-2.5 rounded-2xl text-xs sm:text-sm shadow-lg shadow-emerald-600/25 transition-all">
                    <i class="fa-solid fa-print text-base"></i>
                    <span>Cetak Sekarang (Print / PDF)</span>
                </button>
            </div>
        </div>

        <!-- FILTER & OPSI TAMPILAN LABEL -->
        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-3">
            
            <!-- Filter Form -->
            <form method="GET" action="{{ route('machines.qr-print') }}" class="md:col-span-7 flex flex-wrap items-center gap-2">
                <!-- Filter Area/Divisi -->
                <div class="flex-1 min-w-[140px]">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-1">Filter Divisi:</label>
                    <select name="area" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option value="">Semua Divisi Pabrik</option>
                        @foreach($areas as $a)
                            <option value="{{ $a }}" {{ request('area') == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Lokasi/Line -->
                <div class="flex-1 min-w-[140px]">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-1">Filter Line / Lokasi:</label>
                    <select name="location" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option value="">Semua Lokasi & Line</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                @if(request('area') || request('location') || request('id'))
                    <div class="pt-5">
                        <a href="{{ route('machines.qr-print') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all block">
                            Reset
                        </a>
                    </div>
                @endif
            </form>

            <!-- Pilihan Tema & Ukuran Tampilan Stiker (Real-time Preview via JS) -->
            <div class="md:col-span-5 flex flex-wrap items-center justify-end gap-2">
                <!-- Tema Desain -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-1">Tema Desain:</label>
                    <select id="themeSelector" onchange="changeTheme(this.value)" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option value="emerald">🟢 Emerald Green (Industrial)</option>
                        <option value="mono">⚫ Hitam-Putih (Thermal Printer)</option>
                        <option value="slate">🔵 Dark Slate & Steel</option>
                    </select>
                </div>

                <!-- Ukuran Grid -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-1">Ukuran / Kolom:</label>
                    <select id="sizeSelector" onchange="changeGridSize(this.value)" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option value="3">Standar (3 Kolom A4)</option>
                        <option value="2">Besar / Panel Box (2 Kolom A4)</option>
                        <option value="4">Kompak / Mini (4 Kolom A4)</option>
                    </select>
                </div>
            </div>

        </div>

    </div>

    <!-- PETUNJUK TEKNISI (HANYA LAYAR) -->
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-xs font-semibold text-blue-900 flex items-center justify-between no-print">
        <div class="flex items-center space-x-2.5">
            <i class="fa-solid fa-circle-info text-blue-600 text-base shrink-0"></i>
            <span>
                <strong>Tips Cetak:</strong> Gunakan kertas stiker tahan air (Vinyl / Yupo / Silver Foil) dengan printer laser atau thermal agar tahan terhadap cipratan minyak, uap, dan air di area pabrik.
            </span>
        </div>
        <span class="text-[11px] font-bold text-blue-700 shrink-0 ml-3">Kualitas QR: Level H (High Error Correction)</span>
    </div>

    <!-- PRINTABLE GRID OF INDUSTRIAL ASSET TAG STICKERS -->
    <div id="labelsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 print-container grid-print-3">
        @foreach($machines as $m)
            <div id="card-{{ $m->id }}" class="asset-tag-card bg-white rounded-2xl p-4 border-2 border-emerald-800/80 shadow-md relative flex flex-col justify-between overflow-hidden transition-all print:border-black print:rounded-lg print:p-3.5 print:shadow-none">
                
                <!-- TOP HEADER BRANDING BANNER -->
                <div class="tag-header bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white -mx-4 -mt-4 px-3.5 py-2 mb-3 border-b-2 border-emerald-500 flex items-center justify-between print:bg-black print:text-white print:-mx-3.5 print:-mt-3.5 print:border-black">
                    <div class="flex items-center space-x-2 min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-white p-0.5 flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-black tracking-wide block uppercase truncate leading-tight">PT. CANADA GREEN GATE</span>
                            <span class="text-[8px] font-extrabold text-emerald-400 block uppercase tracking-widest leading-none">ENGINEERING DEPT</span>
                        </div>
                    </div>
                    <span class="tag-badge text-[8px] font-black uppercase px-2 py-0.5 rounded bg-emerald-600 text-white tracking-widest shrink-0 print:border print:border-white">
                        ASSET TAG
                    </span>
                </div>

                <!-- MACHINE IDENTITY -->
                <div class="text-center mb-2">
                    <!-- Machine Code & Division Badges -->
                    <div class="flex items-center justify-center gap-1.5 mb-1 flex-wrap">
                        <span class="font-mono text-sm sm:text-base font-black text-slate-900 bg-slate-100 px-3 py-0.5 rounded-lg border-2 border-slate-300 print:border-black print:text-black">
                            {{ $m->code }}
                        </span>
                        <span class="text-[10px] font-black text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-300 print:text-black print:border-black">
                            {{ $m->production_area ?? 'Produksi' }}
                        </span>
                    </div>

                    <!-- Machine Name -->
                    <h3 class="font-extrabold text-xs sm:text-sm text-slate-900 leading-snug line-clamp-2 px-1" title="{{ $m->name }}">
                        {{ $m->name }}
                    </h3>

                    <!-- Location info -->
                    <div class="text-[10px] font-bold text-slate-600 mt-0.5 flex items-center justify-center space-x-1">
                        <i class="fa-solid fa-location-dot text-slate-400 text-[9px]"></i>
                        <span>{{ $m->location }}</span>
                        @if($m->machine_number)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-500 font-mono">No: {{ $m->machine_number }}</span>
                        @endif
                    </div>
                </div>

                <!-- HIGH-RESOLUTION QR CODE WITH REGISTRATION TARGET FRAME -->
                <div class="my-2 flex flex-col items-center justify-center">
                    <div class="p-2.5 bg-white rounded-xl border-2 border-dashed border-slate-300 relative flex items-center justify-center print:border-solid print:border-black">
                        <!-- Corner Crosshairs -->
                        <div class="absolute -top-1.5 -left-1.5 w-3 h-3 border-t-2 border-l-2 border-emerald-600 print:border-black"></div>
                        <div class="absolute -top-1.5 -right-1.5 w-3 h-3 border-t-2 border-r-2 border-emerald-600 print:border-black"></div>
                        <div class="absolute -bottom-1.5 -left-1.5 w-3 h-3 border-b-2 border-l-2 border-emerald-600 print:border-black"></div>
                        <div class="absolute -bottom-1.5 -right-1.5 w-3 h-3 border-b-2 border-r-2 border-emerald-600 print:border-black"></div>

                        <!-- Render target -->
                        <div id="qr-box-{{ $m->id }}" class="flex items-center justify-center" data-token="{{ $m->qr_token }}"></div>
                    </div>

                    <span class="text-[9px] font-extrabold text-emerald-800 tracking-wider uppercase mt-1.5 flex items-center space-x-1 print:text-black">
                        <i class="fa-solid fa-mobile-screen-button text-[9px]"></i>
                        <span>SCAN UNTUK CEKLIS & PERBAIKAN</span>
                    </span>
                </div>

                <!-- CARD FOOTER SPECIFICATIONS & TOKEN -->
                <div class="tag-footer w-full border-t border-slate-200 pt-2 mt-1 text-[9px] text-slate-500 font-mono flex items-center justify-between print:border-black print:text-black">
                    <div class="text-left">
                        <span class="block font-bold text-slate-800 print:text-black">{{ $m->brand_type ?: 'CMMS MESIN' }}</span>
                        <span class="text-[8px] text-slate-400">{{ $m->qr_token }}</span>
                    </div>
                    <div class="text-right">
                        <span class="block font-black text-emerald-700 uppercase print:text-black">CGG PLANT</span>
                        <span class="text-[8px] text-slate-400">STATUS: AKTIF</span>
                    </div>
                </div>

                <!-- NO-PRINT HOVER DOWNLOAD BUTTON -->
                <div class="no-print mt-3 pt-2 border-t border-slate-100 flex items-center justify-between gap-1 text-center">
                    <button onclick="downloadTagImage('card-{{ $m->id }}', '{{ $m->code }}')" class="btn-press flex-1 py-1.5 px-2 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[10px] font-bold transition-all flex items-center justify-center space-x-1" title="Download Gambar Label">
                        <i class="fa-solid fa-download"></i>
                        <span>Simpan PNG</span>
                    </button>
                    <a href="{{ route('machines.show', $m->id) }}" class="btn-press py-1.5 px-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition-all" title="Buka Detail Mesin">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

            </div>
        @endforeach
    </div>

</div>

@push('scripts')
<!-- Library html2canvas untuk download stiker per mesin -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($machines as $m)
            (function() {
                var qrUrl = "{{ url('/scan/' . $m->qr_token) }}";
                var container = document.getElementById("qr-box-{{ $m->id }}");
                if (container && typeof QRCode !== 'undefined') {
                    container.innerHTML = '';
                    new QRCode(container, {
                        text: qrUrl,
                        width: 130,
                        height: 130,
                        colorDark: "#000000",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.H
                    });
                }
            })();
        @endforeach
    });

    // Theme Switcher
    function changeTheme(theme) {
        const cards = document.querySelectorAll('.asset-tag-card');
        const headers = document.querySelectorAll('.tag-header');

        cards.forEach(card => {
            if (theme === 'mono') {
                card.className = 'asset-tag-card bg-white rounded-2xl p-4 border-2 border-black shadow-none relative flex flex-col justify-between overflow-hidden';
            } else if (theme === 'slate') {
                card.className = 'asset-tag-card bg-white rounded-2xl p-4 border-2 border-slate-800 shadow-md relative flex flex-col justify-between overflow-hidden';
            } else {
                card.className = 'asset-tag-card bg-white rounded-2xl p-4 border-2 border-emerald-800/80 shadow-md relative flex flex-col justify-between overflow-hidden';
            }
        });

        headers.forEach(header => {
            if (theme === 'mono') {
                header.className = 'tag-header bg-black text-white -mx-4 -mt-4 px-3.5 py-2 mb-3 border-b-2 border-black flex items-center justify-between';
            } else if (theme === 'slate') {
                header.className = 'tag-header bg-slate-900 text-white -mx-4 -mt-4 px-3.5 py-2 mb-3 border-b-2 border-blue-500 flex items-center justify-between';
            } else {
                header.className = 'tag-header bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white -mx-4 -mt-4 px-3.5 py-2 mb-3 border-b-2 border-emerald-500 flex items-center justify-between';
            }
        });
    }

    // Grid Size Switcher
    function changeGridSize(cols) {
        const grid = document.getElementById('labelsGrid');
        grid.className = `grid grid-cols-1 sm:grid-cols-2 md:grid-cols-${cols} gap-5 print-container grid-print-${cols}`;
    }

    // Download Single Label as PNG Image
    function downloadTagImage(elementId, machineCode) {
        const element = document.getElementById(elementId);
        if (!element || typeof html2canvas === 'undefined') {
            alert('Fitur download gambar memerlukan pustaka html2canvas.');
            return;
        }

        // Hide no-print buttons during capture
        const noPrintItems = element.querySelectorAll('.no-print');
        noPrintItems.forEach(el => el.style.display = 'none');

        html2canvas(element, {
            scale: 3, // High DPI for crisp print quality
            useCORS: true,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            noPrintItems.forEach(el => el.style.display = '');
            const link = document.createElement('a');
            link.download = `STIKER_QR_${machineCode}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        }).catch(err => {
            noPrintItems.forEach(el => el.style.display = '');
            console.error('Gagal membuat gambar label:', err);
        });
    }
</script>
@endpush
@endsection
