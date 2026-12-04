@extends('layouts.app')

@section('title', 'Scan QR Code Mesin - PT. CANADA GREEN GATE')

@push('styles')
<style>
    /* Animasi Laser Pemindai QR */
    @keyframes scannerLaser {
        0% { top: 6%; opacity: 0.8; }
        50% { top: 90%; opacity: 1; }
        100% { top: 6%; opacity: 0.8; }
    }
    .scanner-laser-line {
        position: absolute;
        left: 5%;
        right: 5%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #10b981, #34d399, #10b981, transparent);
        box-shadow: 0 0 16px #10b981, 0 0 6px #34d399;
        animation: scannerLaser 2.2s infinite ease-in-out;
        pointer-events: none;
        z-index: 20;
    }

    /* Reticle Corner Brackets */
    .viewfinder-bracket {
        position: absolute;
        width: 32px;
        height: 32px;
        border-color: #10b981;
        z-index: 20;
        pointer-events: none;
        box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
    }
    .bracket-tl { top: 18px; left: 18px; border-top: 4px solid #10b981; border-left: 4px solid #10b981; border-top-left-radius: 8px; }
    .bracket-tr { top: 18px; right: 18px; border-top: 4px solid #10b981; border-right: 4px solid #10b981; border-top-right-radius: 8px; }
    .bracket-bl { bottom: 18px; left: 18px; border-bottom: 4px solid #10b981; border-left: 4px solid #10b981; border-bottom-left-radius: 8px; }
    .bracket-br { bottom: 18px; right: 18px; border-bottom: 4px solid #10b981; border-right: 4px solid #10b981; border-bottom-right-radius: 8px; }

    #reader video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 1rem !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-xl mx-auto space-y-4">

    <!-- HEADER SCANNER DENGAN BRANDING -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-850 to-slate-900 text-white p-4 sm:p-5 rounded-3xl border border-slate-800 shadow-lg flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-11 h-11 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center text-xl shadow-inner shrink-0">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-black tracking-tight text-white flex items-center space-x-2">
                    <span>QR Scanner & Barcode Mesin</span>
                </h1>
                <span class="text-[11px] text-emerald-400 font-extrabold uppercase tracking-wider block">PT. CANADA GREEN GATE &bull; ENGINEERING</span>
            </div>
        </div>
        <div class="flex items-center space-x-1.5 bg-emerald-500/10 border border-emerald-500/30 px-2.5 py-1 rounded-full text-emerald-400 text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping mr-1"></span>
            <span class="text-[10px] uppercase font-black">SCANNER READY</span>
        </div>
    </div>

    <!-- JENDELA KAMERA SCANNER DENGAN HUD RETICLE -->
    <div class="bg-slate-900 rounded-3xl p-3 sm:p-4 shadow-2xl border-2 border-slate-800 relative overflow-hidden">
        
        <!-- Viewfinder Container -->
        <div class="relative bg-black rounded-2xl overflow-hidden aspect-square sm:aspect-4/3 flex items-center justify-center border border-slate-800 shadow-inner">
            
            <!-- Video feed dari library -->
            <div id="reader" class="w-full h-full"></div>

            <!-- Viewfinder Corner Brackets & Laser Overlay -->
            <div id="viewfinderOverlay" class="absolute inset-0 pointer-events-none">
                <div class="viewfinder-bracket bracket-tl"></div>
                <div class="viewfinder-bracket bracket-tr"></div>
                <div class="viewfinder-bracket bracket-bl"></div>
                <div class="viewfinder-bracket bracket-br"></div>
                <div class="scanner-laser-line"></div>

                <!-- Center Crosshairs -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-8 h-8 rounded-full border border-emerald-500/40 flex items-center justify-center">
                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                    </div>
                </div>

                <!-- Bottom Hint in Camera View -->
                <div class="absolute bottom-4 inset-x-0 text-center pointer-events-none">
                    <span class="inline-block bg-slate-900/80 backdrop-blur-sm text-emerald-300 text-[11px] font-bold px-3 py-1 rounded-full border border-emerald-500/30 shadow-md">
                        Arahkan Kamera ke Stiker QR Mesin
                    </span>
                </div>
            </div>

            <!-- Loading & Error Placeholder -->
            <div id="scannerLoading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/90 text-center p-6 text-slate-300 z-30">
                <div class="w-14 h-14 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-2xl mb-3 shadow-lg animate-pulse">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <p id="loadingTitle" class="text-sm font-black text-white">Menyiapkan Kamera...</p>
                <p id="loadingSubtitle" class="text-xs text-slate-400 mt-1 max-w-xs">
                    Jika kamera tidak aktif, Anda dapat menggunakan Scanner Gun, upload foto, atau ketik kode di bawah.
                </p>
                <button onclick="initCamera()" class="mt-4 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 flex items-center space-x-1.5">
                    <i class="fa-solid fa-rotate-right"></i>
                    <span>Coba Sambungkan Kamera</span>
                </button>
            </div>
        </div>

        <!-- FLOATING ACTION CONTROLS (GANTI KAMERA, SENTER, UPLOAD FOTO) -->
        <div class="grid grid-cols-3 gap-2 mt-3">
            <!-- Ganti Kamera -->
            <button onclick="toggleCamera()" class="btn-press py-2.5 px-2 rounded-2xl bg-slate-800 hover:bg-slate-750 text-slate-200 border border-slate-700 text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all">
                <i class="fa-solid fa-camera-rotate text-emerald-400 text-sm"></i>
                <span class="text-[11px]">Ganti Kamera</span>
            </button>

            <!-- Tombol Senter / Torch -->
            <button id="torchBtn" onclick="toggleTorch()" class="btn-press py-2.5 px-2 rounded-2xl bg-slate-800 hover:bg-slate-750 text-slate-200 border border-slate-700 text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all">
                <i id="torchIcon" class="fa-solid fa-bolt text-amber-400 text-sm"></i>
                <span id="torchLabel" class="text-[11px]">Senter: Off</span>
            </button>

            <!-- Scan dari Foto Galeri -->
            <label class="btn-press py-2.5 px-2 rounded-2xl bg-slate-800 hover:bg-slate-750 text-slate-200 border border-slate-700 text-xs font-bold flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all cursor-pointer">
                <i class="fa-solid fa-image text-cyan-400 text-sm"></i>
                <span class="text-[11px]">Pilih Foto QR</span>
                <input type="file" id="qrFileInput" accept="image/*" class="hidden" onchange="scanImageFile(this)">
            </label>
        </div>

        <!-- INDIKATOR DETEKSI BERHASIL -->
        <div id="scanResult" class="hidden mt-3 p-3.5 rounded-2xl bg-emerald-500 text-white font-extrabold text-xs text-center shadow-lg shadow-emerald-500/30 flex items-center justify-center space-x-2">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <span id="scanResultText">QR Code Terdeteksi! Membuka data mesin...</span>
        </div>
    </div>

    <!-- SCANNER GUN & INPUT MANUAL KODE MESIN (FITUR ANDALAN PABRIK) -->
    <div class="bg-white rounded-3xl p-5 shadow-sm border-2 border-emerald-500/30 space-y-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-black">
                    <i class="fa-solid fa-barcode"></i>
                </div>
                <div>
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-wider">Input Barcode Scanner Gun / Kode Manual</h2>
                    <p class="text-[10px] text-slate-500">Scan dengan alat barcode scanner atau ketik kode mesin langsung.</p>
                </div>
            </div>
            <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-extrabold border border-emerald-200 uppercase">
                Auto-Enter
            </span>
        </div>

        <form method="POST" action="{{ route('scan.resolve-manual') }}" class="flex gap-2">
            @csrf
            <div class="relative flex-1">
                <input type="text" name="token" id="scannerGunInput" required autofocus
                    placeholder="Scan Barcode Gun atau ketik (misal: P-001, MC-L1-001, CGG-...)"
                    class="w-full bg-slate-50 border-2 border-slate-300 rounded-2xl px-4 py-3 pl-10 text-xs font-black text-slate-900 focus:outline-none focus:border-emerald-600 focus:bg-white uppercase tracking-wider">
                <i class="fa-solid fa-barcode absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
            </div>
            <button type="submit" class="btn-press px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-wider shadow-md shadow-emerald-600/25 flex items-center space-x-1.5 shrink-0">
                <i class="fa-solid fa-arrow-right"></i>
                <span>Buka Mesin</span>
            </button>
        </form>
    </div>

    <!-- PENCARIAN & PEMILIHAN CEPAT MESIN PER PLANT -->
    <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-200 space-y-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                <i class="fa-solid fa-magnifying-glass text-blue-600"></i>
                <span>Cari & Pilih Mesin Pabrik</span>
            </span>
            <span class="text-[10px] font-bold text-slate-400">{{ $machines->count() }} Mesin Terdaftar</span>
        </div>

        <!-- Filter Chips Per Plant -->
        <div class="flex flex-wrap gap-1.5 pt-1">
            <button type="button" onclick="filterByPlant('all')" class="plant-chip px-3 py-1 rounded-xl text-[11px] font-extrabold bg-blue-600 text-white shadow-xs">
                Semua Plant ({{ $machines->count() }})
            </button>
            <button type="button" onclick="filterByPlant('Saponification')" class="plant-chip px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">
                Plant Saponification
            </button>
            <button type="button" onclick="filterByPlant('Packing Line')" class="plant-chip px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">
                Plant Packing Line
            </button>
            <button type="button" onclick="filterByPlant('Kalibrasi')" class="plant-chip px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">
                Kalibrasi
            </button>
            <button type="button" onclick="filterByPlant('Tim Project')" class="plant-chip px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">
                Tim Project
            </button>
        </div>

        <!-- Input Live Search -->
        <div class="relative">
            <input type="text" id="machineSearchInput" onkeyup="filterMachineList()" placeholder="Ketik kode (P-001) atau nama mesin..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-2.5 pl-10 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <i class="fa-solid fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
            <button onclick="document.getElementById('machineSearchInput').value=''; filterMachineList();" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Dropdown & List Preview -->
        <div id="machineQuickList" class="max-h-60 overflow-y-auto sidebar-scroll divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-slate-50/50">
            @foreach($machines as $m)
                <a href="{{ route('machines.show', ['machine' => $m->id, 'from_qr' => 1]) }}"
                   class="machine-item flex items-center justify-between p-3 hover:bg-emerald-50 text-xs transition-colors group"
                   data-plant="{{ $m->production_area }}"
                   data-code="{{ strtolower($m->code) }}"
                   data-name="{{ strtolower($m->name) }}"
                   data-loc="{{ strtolower($m->location) }}">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <span class="font-mono text-xs font-black text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200 group-hover:border-emerald-400 shrink-0">
                            {{ $m->code }}
                        </span>
                        <div class="min-w-0">
                            <span class="font-bold text-slate-800 block truncate group-hover:text-emerald-800">{{ $m->name }}</span>
                            <span class="text-[10px] text-slate-400 flex items-center space-x-1">
                                <span class="font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded">{{ $m->production_area }}</span>
                                <span>&bull;</span>
                                <i class="fa-solid fa-location-dot text-[9px]"></i>
                                <span>{{ $m->location }}</span>
                            </span>
                        </div>
                    </div>
                    <span class="btn-press px-2.5 py-1 rounded-xl bg-white group-hover:bg-emerald-600 group-hover:text-white text-slate-700 font-extrabold text-[10px] border border-slate-200 shrink-0 transition-all">
                        Buka &rarr;
                    </span>
                </a>
            @endforeach
        </div>
    </div>

</div>

@push('scripts')
<script>
    let scanner = null;
    let cameras = [];
    let activeCamIdx = 0;
    let isTorchOn = false;
    let selectedPlantFilter = 'all';

    // Suara Beep Feedback
    function playBeepSound() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, audioCtx.currentTime);
            gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.15);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.16);
        } catch (e) {}
    }

    function triggerVibration() {
        if ('vibrate' in navigator) {
            navigator.vibrate([100, 50, 100]);
        }
    }

    // Callback Sukses Deteksi QR
    function onScanSuccess(text) {
        playBeepSound();
        triggerVibration();

        const resultBox = document.getElementById('scanResult');
        const resultText = document.getElementById('scanResultText');
        if (resultBox) {
            resultBox.classList.remove('hidden');
            resultText.textContent = 'QR Terdeteksi: ' + text + '... Mengalihkan!';
        }

        if (scanner) {
            try { scanner.stop(); } catch(e) {}
        }

        // Ekstraksi token atau URL cerdas
        let clean = text.trim();
        let targetUrl = '';
        if (clean.includes('/scan/')) {
            const parts = clean.split('/scan/');
            const last = parts[parts.length - 1].split('?')[0].split('#')[0];
            targetUrl = "{{ url('/scan') }}/" + encodeURIComponent(last);
        } else if (clean.startsWith('http://') || clean.startsWith('https://')) {
            // Jika URL mengarah ke aplikasi yang sama atau rute lain
            targetUrl = clean;
        } else {
            targetUrl = "{{ url('/scan') }}/" + encodeURIComponent(clean);
        }

        setTimeout(function() {
            window.location.href = targetUrl;
        }, 300);
    }

    // Inisialisasi Kamera dengan Fallback
    function initCamera() {
        const loadingBox = document.getElementById('scannerLoading');
        if (loadingBox) loadingBox.style.display = 'flex';

        if (typeof Html5Qrcode === 'undefined') {
            if (loadingBox) {
                loadingBox.innerHTML = `
                    <div class="text-amber-400 text-3xl mb-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <p class="text-sm font-bold text-white">Modul Scanner Offline</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs">Gunakan kotak Scanner Gun atau ketik kode mesin di bawah untuk membuka data mesin.</p>
                `;
            }
            return;
        }

        if (!scanner) {
            scanner = new Html5Qrcode("reader");
        }

        // Coba minta kamera belakang (environment) terlebih dahulu
        const config = {
            fps: 15,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        Html5Qrcode.getCameras().then(devs => {
            cameras = devs;
            if (devs && devs.length) {
                let targetCam = devs[0].id;
                for (let i = 0; i < devs.length; i++) {
                    const lbl = (devs[i].label || '').toLowerCase();
                    if (lbl.includes('back') || lbl.includes('rear') || lbl.includes('environment')) {
                        targetCam = devs[i].id;
                        activeCamIdx = i;
                        break;
                    }
                }
                startScannerWithCam(targetCam, config);
            } else {
                // Coba langsung dengan facingMode environment
                startScannerWithConstraints({ facingMode: "environment" }, config);
            }
        }).catch(err => {
            // Jika getCameras diblokir, coba start dengan facingMode langsung
            startScannerWithConstraints({ facingMode: "environment" }, config);
        });
    }

    function startScannerWithCam(camId, config) {
        scanner.start(
            camId,
            config,
            onScanSuccess,
            function(err) {}
        ).then(() => {
            const loadingBox = document.getElementById('scannerLoading');
            if (loadingBox) loadingBox.style.display = 'none';
        }).catch(err => {
            showCameraFallback(err);
        });
    }

    function startScannerWithConstraints(constraints, config) {
        scanner.start(
            constraints,
            config,
            onScanSuccess,
            function(err) {}
        ).then(() => {
            const loadingBox = document.getElementById('scannerLoading');
            if (loadingBox) loadingBox.style.display = 'none';
        }).catch(err => {
            showCameraFallback(err);
        });
    }

    function showCameraFallback(err) {
        console.warn('Camera start error:', err);
        const loadingBox = document.getElementById('scannerLoading');
        if (loadingBox) {
            loadingBox.style.display = 'flex';
            loadingBox.innerHTML = `
                <div class="text-emerald-400 text-3xl mb-2"><i class="fa-solid fa-barcode"></i></div>
                <p class="text-sm font-bold text-white">Scanner Kamera Siap Digunakan</p>
                <p class="text-xs text-slate-300 mt-1 max-w-xs">
                    Jika kamera tidak aktif (kebijakan browser/HTTP), silakan gunakan Scanner Gun atau ketik kode di kolom bawah.
                </p>
                <button onclick="document.getElementById('scannerGunInput').focus();" class="mt-3 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold">
                    Ketik Kode Mesin
                </button>
            `;
        }
    }

    function toggleCamera() {
        if (!cameras || cameras.length <= 1) {
            alert('Hanya 1 perangkat kamera yang terdeteksi.');
            return;
        }
        activeCamIdx = (activeCamIdx + 1) % cameras.length;
        if (scanner) {
            scanner.stop().then(() => {
                startScannerWithCam(cameras[activeCamIdx].id, { fps: 15, qrbox: { width: 250, height: 250 } });
            }).catch(() => {
                startScannerWithCam(cameras[activeCamIdx].id, { fps: 15, qrbox: { width: 250, height: 250 } });
            });
        }
    }

    function toggleTorch() {
        if (!scanner) {
            alert('Kamera belum aktif.');
            return;
        }
        try {
            const capabilities = scanner.getRunningTrackCapabilities();
            if (capabilities && capabilities.torch) {
                isTorchOn = !isTorchOn;
                scanner.applyVideoConstraints({ advanced: [{ torch: isTorchOn }] }).then(() => {
                    const label = document.getElementById('torchLabel');
                    if (label) label.textContent = isTorchOn ? 'Senter: ON' : 'Senter: Off';
                }).catch(() => alert('Senter tidak didukung pada perangkat ini.'));
            } else {
                alert('Fitur senter tidak didukung browser ini.');
            }
        } catch(e) {
            alert('Fitur senter tidak didukung perangkat ini.');
        }
    }

    function scanImageFile(input) {
        if (!input.files || input.files.length === 0) return;
        const file = input.files[0];
        const html5QrCode = new Html5Qrcode("reader");
        html5QrCode.scanFile(file, true)
            .then(decodedText => onScanSuccess(decodedText))
            .catch(err => {
                alert('QR Code tidak terdeteksi pada gambar. Pastikan foto jelas dan terang.');
            });
    }

    // Filter Chips Per Plant
    function filterByPlant(plant) {
        selectedPlantFilter = plant;
        document.querySelectorAll('.plant-chip').forEach(btn => {
            btn.className = 'plant-chip px-3 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-slate-200';
        });
        if (event && event.target) {
            event.target.className = 'plant-chip px-3 py-1 rounded-xl text-[11px] font-extrabold bg-blue-600 text-white shadow-xs';
        }
        filterMachineList();
    }

    function filterMachineList() {
        const query = (document.getElementById('machineSearchInput').value || '').toLowerCase().trim();
        const items = document.querySelectorAll('.machine-item');

        items.forEach(item => {
            const plant = item.getAttribute('data-plant') || '';
            const code = item.getAttribute('data-code') || '';
            const name = item.getAttribute('data-name') || '';
            const loc = item.getAttribute('data-loc') || '';

            const matchPlant = (selectedPlantFilter === 'all' || plant.toLowerCase() === selectedPlantFilter.toLowerCase());
            const matchSearch = (!query || code.includes(query) || name.includes(query) || loc.includes(query) || plant.toLowerCase().includes(query));

            if (matchPlant && matchSearch) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initCamera();
        // Fokuskan ke scanner gun input agar langsung siap dipakai saat halaman dibuka
        const gunInput = document.getElementById('scannerGunInput');
        if (gunInput && window.innerWidth >= 768) {
            gunInput.focus();
        }
    });
</script>
@endpush
@endsection
