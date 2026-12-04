@extends('layouts.app')

@section('title', 'Isi Ceklis Mesin Per Plant - PT. CANADA GREEN GATE')

@section('content')
<div class="space-y-4">
    
    <!-- Tombol Batal Sederhana -->
    <a href="{{ $selectedMachine ? route('machines.show', $selectedMachine->id) : route('checklists.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 inline-block">
        &larr; Batal / Kembali ke Riwayat Ceklis
    </a>

    <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-200">
        
        <div class="border-b border-slate-100 pb-3 mb-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-wider block">Inspeksi Mesin Pabrik</span>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">Form Ceklis Mesin Per Plant</h1>
            </div>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                PT. CANADA GREEN GATE
            </span>
        </div>

        <form method="POST" action="{{ route('checklists.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- 1. PILIH PLANT OPERASIONAL PABRIK -->
            <div>
                <label class="block text-xs font-black text-slate-800 uppercase mb-2 flex items-center justify-between">
                    <span>1. Pilih Plant Pabrik:</span>
                    <span id="selectedPlantLabel" class="text-[11px] font-bold text-emerald-600">
                        {{ $selectedPlant !== 'all' ? 'Plant: ' . $selectedPlant : 'Semua Plant Pabrik' }}
                    </span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="button" onclick="selectPlant('all')"
                        class="plant-btn p-3 rounded-2xl border-2 text-left transition-all {{ $selectedPlant === 'all' ? 'border-blue-600 bg-blue-50/70 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                        data-plant="all">
                        <div class="flex items-center space-x-2 mb-1">
                            <i class="fa-solid fa-industry text-sm text-blue-600"></i>
                            <span class="text-xs font-black block">Semua Plant</span>
                        </div>
                        <span class="text-[10px] text-slate-500 block">{{ $machines->count() }} Total Unit</span>
                    </button>

                    @foreach($plants as $key => $p)
                        <button type="button" onclick="selectPlant('{{ $key }}')"
                            class="plant-btn p-3 rounded-2xl border-2 text-left transition-all {{ $selectedPlant === $key ? 'border-emerald-600 bg-emerald-50/70 text-emerald-950 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                            data-plant="{{ $key }}">
                            <div class="flex items-center space-x-2 mb-1">
                                <i class="fa-solid {{ $p['icon'] }} text-sm text-emerald-600"></i>
                                <span class="text-xs font-black block truncate">{{ $p['short'] }}</span>
                            </div>
                            <span class="text-[10px] text-slate-500 block truncate">{{ $p['count'] }} Mesin</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 2. PILIH NAMA MESIN DARI DROPDOWN TERFILTER -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-black text-slate-800 uppercase">
                        2. Pilih Nama Mesin *
                    </label>
                    <span id="machineCountLabel" class="text-[10px] text-slate-400 font-bold">
                        Menampilkan {{ $machines->count() }} mesin
                    </span>
                </div>
                <select name="machine_id" id="machineSelect" required onchange="onMachineChange(this)"
                    class="w-full bg-slate-50 border-2 border-slate-300 rounded-2xl p-3.5 text-xs sm:text-sm font-black text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    <option value="">-- Sentuh Di Sini Untuk Memilih Mesin --</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}"
                            data-plant="{{ $m->production_area }}"
                            data-location="{{ $m->location }}"
                            {{ (old('machine_id', $selectedMachine?->id) == $m->id) ? 'selected' : '' }}>
                            [{{ $m->production_area }}] {{ $m->code }} - {{ $m->name }} ({{ $m->location }})
                        </option>
                    @endforeach
                </select>

                <!-- Info Mesin Terpilih Preview -->
                <div id="selectedMachineInfo" class="{{ $selectedMachine ? '' : 'hidden' }} mt-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span id="infoCode" class="font-mono font-black text-emerald-700 bg-white px-2 py-0.5 rounded border border-emerald-300">
                            {{ $selectedMachine?->code }}
                        </span>
                        <span id="infoName" class="font-bold text-slate-800">
                            {{ $selectedMachine?->name }}
                        </span>
                    </div>
                    <span id="infoLoc" class="text-[11px] font-semibold text-slate-500">
                        {{ $selectedMachine?->location }} ({{ $selectedMachine?->production_area }})
                    </span>
                </div>
            </div>

            <!-- 3. PILIH PERIODE CEKLIS -->
            <div>
                <label class="block text-xs font-black text-slate-800 uppercase mb-1.5">
                    3. Periode Ceklis *
                </label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="period-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-emerald-600 bg-emerald-50 text-emerald-800 font-black text-xs">
                        <input type="radio" name="period_type" value="daily" checked class="hidden" onchange="pickPeriod(this)">
                        <i class="fa-solid fa-calendar-day block text-xl mb-1 text-emerald-600"></i>
                        <span>HARIAN</span>
                    </label>

                    <label class="period-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50">
                        <input type="radio" name="period_type" value="monthly" class="hidden" onchange="pickPeriod(this)">
                        <i class="fa-solid fa-calendar-days block text-xl mb-1 text-slate-400"></i>
                        <span>BULANAN</span>
                    </label>

                    <label class="period-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50">
                        <input type="radio" name="period_type" value="yearly" class="hidden" onchange="pickPeriod(this)">
                        <i class="fa-solid fa-calendar block text-xl mb-1 text-slate-400"></i>
                        <span>TAHUNAN</span>
                    </label>
                </div>
            </div>

            <!-- 4. Tanggal & Shift Kerja -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Ceklis</label>
                    <input type="date" name="check_date" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs font-bold text-slate-800">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1 flex items-center justify-between">
                        <span>Jadwal Shift Kerja</span>
                        <span class="text-[10px] text-emerald-600 font-extrabold">Otomatis Terdeteksi</span>
                    </label>
                    @php $currentAutoShift = \App\Models\Checklist::getCurrentShift(); @endphp
                    <select name="shift" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                        <option value="Shift 1 (06.00 - 14.00)" {{ old('shift', $currentAutoShift) === 'Shift 1 (06.00 - 14.00)' ? 'selected' : '' }}>
                            Shift 1 &bull; 06.00 - 14.00 (Pagi)
                        </option>
                        <option value="Shift 2 (14.00 - 22.00)" {{ old('shift', $currentAutoShift) === 'Shift 2 (14.00 - 22.00)' ? 'selected' : '' }}>
                            Shift 2 &bull; 14.00 - 22.00 (Siang / Sore)
                        </option>
                        <option value="Shift 3 (22.00 - 06.00)" {{ old('shift', $currentAutoShift) === 'Shift 3 (22.00 - 06.00)' ? 'selected' : '' }}>
                            Shift 3 &bull; 22.00 - 06.00 (Malam)
                        </option>
                    </select>
                </div>
            </div>

            <!-- Petugas Tersembunyi Otomatis / Default -->
            <input type="hidden" name="user_id" value="{{ $engineers->first()->id ?? auth()->id() }}">

            <!-- 5. DAFTAR CHECKPOINTS PARAMETER MESIN -->
            <div class="pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-black text-slate-800 uppercase">
                        4. Kondisi Komponen Mesin:
                    </span>
                    <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded">
                        Default: Semua Normal
                    </span>
                </div>
                
                <div id="checkpoints-box" class="space-y-2">
                    <!-- Checkpoints list via JS -->
                </div>
            </div>

            <!-- 6. KESIMPULAN AKHIR KONDISI MESIN -->
            <div class="pt-2 border-t border-slate-100">
                <label class="block text-xs font-black text-slate-800 uppercase mb-2">
                    5. Kesimpulan Kondisi Mesin *
                </label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-emerald-500 bg-emerald-50 text-emerald-900 font-black text-xs">
                        <input type="radio" name="overall_status" value="normal" checked class="hidden" onchange="pickStatus(this)">
                        <i class="fa-solid fa-circle-check block text-xl mb-0.5 text-emerald-600"></i>
                        <span>NORMAL</span>
                        <span class="block text-[9px] text-emerald-600 font-medium">Bisa Jalan</span>
                    </label>

                    <label class="stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50">
                        <input type="radio" name="overall_status" value="warning" class="hidden" onchange="pickStatus(this)">
                        <i class="fa-solid fa-triangle-exclamation block text-xl mb-0.5 text-amber-500"></i>
                        <span>WARNING</span>
                        <span class="block text-[9px] text-slate-400 font-medium">Perlu Pantau</span>
                    </label>

                    <label class="stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50">
                        <input type="radio" name="overall_status" value="critical" class="hidden" onchange="pickStatus(this)">
                        <i class="fa-solid fa-circle-xmark block text-xl mb-0.5 text-rose-500"></i>
                        <span>RUSAK</span>
                        <span class="block text-[9px] text-slate-400 font-medium">Stop Mesin</span>
                    </label>
                </div>
            </div>

            <!-- 7. FOTO BUKTI CEKLIS (KAMERA HP) -->
            <div class="pt-2 border-t border-slate-100">
                <label class="block text-xs font-black text-slate-800 uppercase mb-1">
                    <i class="fa-solid fa-camera text-blue-600 mr-1"></i> Foto Bukti Mesin (Kamera HP / Upload)
                </label>
                <input type="file" name="photo_evidence" accept="image/*" capture="environment" class="w-full bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl p-3 text-xs">
            </div>

            <!-- 8. Catatan Tambahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                <input type="text" name="notes" placeholder="Contoh: Suara motor halus, pelumasan aman, siap jalan..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs font-semibold">
            </div>

            <!-- TOMBOL SIMPAN BESAR -->
            <button type="submit" class="btn-press w-full py-4 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center space-x-2">
                <i class="fa-solid fa-check text-xl"></i>
                <span>SIMPAN HASIL CEKLIS MESIN</span>
            </button>

        </form>
    </div>
</div>

@push('scripts')
<script>
    let currentPlant = "{{ $selectedPlant ?? 'all' }}";

    const cpData = {
        daily: [
            { key: 'vibration', label: 'Vibrasi / Getaran Motor & Gearbox' },
            { key: 'temperature', label: 'Suhu Panas Motor (Normal < 70°C)' },
            { key: 'lubrication', label: 'Level Oli Gearbox Cukup' },
            { key: 'leakage', label: 'Bebas Kebocoran Oli / Angin' },
            { key: 'emergency_safety', label: 'Tombol Emergency Stop Berfungsi' },
            { key: 'cleanliness', label: 'Kebersihan Body Mesin' },
        ],
        monthly: [
            { key: 'vibration', label: 'Vibrasi / Getaran Motor & Gearbox' },
            { key: 'belt_tension', label: 'Ketegangan V-Belt / Rantai' },
            { key: 'bolts_tightening', label: 'Kekencangan Baut Pondasi' },
            { key: 'electrical_terminal', label: 'Sambungan Kabel & Kontaktor Listrik' },
            { key: 'leakage', label: 'Bebas Kebocoran Oli / Angin' },
        ],
        yearly: [
            { key: 'vibration', label: 'Vibrasi & Getaran Motor/Gearbox' },
            { key: 'insulation_test', label: 'Uji Megger Insulasi Motor Listrik' },
            { key: 'bearing_clearance', label: 'Clearance Bearing & Alignment' },
            { key: 'oil_change', label: 'Penggantian Total Oli Gearbox' },
        ]
    };

    function renderBox(period) {
        const list = cpData[period] || cpData.daily;
        const box = document.getElementById('checkpoints-box');
        box.innerHTML = '';

        list.forEach(item => {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs';
            row.innerHTML = `
                <span class="font-bold text-slate-800">${item.label}</span>
                <input type="hidden" name="items[${item.key}][label]" value="${item.label}">
                <div class="flex items-center space-x-1.5 shrink-0">
                    <label class="tag-btn px-3 py-1.5 rounded-xl border font-black text-xs cursor-pointer transition-all bg-emerald-500 text-white border-emerald-600 shadow-sm">
                        <input type="radio" name="items[${item.key}][status]" value="OK" checked class="hidden" onchange="toggleTag(this)">
                        ✅ NORMAL
                    </label>
                    <label class="tag-btn px-3 py-1.5 rounded-xl border font-bold text-xs cursor-pointer transition-all bg-white text-slate-600 border-slate-200">
                        <input type="radio" name="items[${item.key}][status]" value="NOK" class="hidden" onchange="toggleTag(this)">
                        ❌ RUSAK
                    </label>
                </div>
            `;
            box.appendChild(row);
        });
    }

    function toggleTag(radio) {
        const parent = radio.closest('.flex');
        parent.querySelectorAll('.tag-btn').forEach(b => {
            b.className = 'tag-btn px-3 py-1.5 rounded-xl border font-bold text-xs cursor-pointer transition-all bg-white text-slate-600 border-slate-200';
        });
        if (radio.value === 'OK') {
            radio.parentElement.className = 'tag-btn px-3 py-1.5 rounded-xl border font-black text-xs cursor-pointer transition-all bg-emerald-500 text-white border-emerald-600 shadow-sm';
        } else {
            radio.parentElement.className = 'tag-btn px-3 py-1.5 rounded-xl border font-black text-xs cursor-pointer transition-all bg-rose-500 text-white border-rose-600 shadow-sm';
        }
    }

    function pickPeriod(radio) {
        document.querySelectorAll('.period-opt').forEach(opt => {
            opt.className = 'period-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50';
            opt.querySelector('i').className = opt.querySelector('i').className.replace('text-emerald-600', 'text-slate-400');
        });
        radio.parentElement.className = 'period-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-emerald-600 bg-emerald-50 text-emerald-800 font-black text-xs';
        radio.parentElement.querySelector('i').className = radio.parentElement.querySelector('i').className.replace('text-slate-400', 'text-emerald-600');
        renderBox(radio.value);
    }

    function pickStatus(radio) {
        document.querySelectorAll('.stat-opt').forEach(opt => {
            opt.className = 'stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-slate-200 bg-white text-slate-600 font-bold text-xs hover:bg-slate-50';
        });
        if (radio.value === 'normal') {
            radio.parentElement.className = 'stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-emerald-500 bg-emerald-50 text-emerald-900 font-black text-xs';
        } else if (radio.value === 'warning') {
            radio.parentElement.className = 'stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-amber-500 bg-amber-50 text-amber-900 font-black text-xs';
        } else {
            radio.parentElement.className = 'stat-opt border-2 rounded-2xl p-3 text-center cursor-pointer transition-all border-rose-500 bg-rose-50 text-rose-900 font-black text-xs';
        }
    }

    // PILIH PLANT: Filter otomatis opsi mesin pada dropdown
    function selectPlant(plant) {
        currentPlant = plant;

        // Update styling tombol plant
        document.querySelectorAll('.plant-btn').forEach(btn => {
            const p = btn.getAttribute('data-plant');
            if (p === plant) {
                btn.className = (plant === 'all')
                    ? 'plant-btn p-3 rounded-2xl border-2 text-left transition-all border-blue-600 bg-blue-50/70 text-blue-900 shadow-sm'
                    : 'plant-btn p-3 rounded-2xl border-2 text-left transition-all border-emerald-600 bg-emerald-50/70 text-emerald-950 shadow-sm';
            } else {
                btn.className = 'plant-btn p-3 rounded-2xl border-2 text-left transition-all border-slate-200 bg-white text-slate-700 hover:bg-slate-50';
            }
        });

        // Update label plant terpilih
        const plantLabel = document.getElementById('selectedPlantLabel');
        if (plantLabel) {
            plantLabel.textContent = (plant === 'all') ? 'Semua Plant Pabrik' : 'Plant: ' + plant;
        }

        // Filter opsi pada dropdown mesin
        const select = document.getElementById('machineSelect');
        const options = select.querySelectorAll('option');
        let count = 0;
        let firstVisible = '';

        options.forEach(opt => {
            if (!opt.value) return;
            const p = opt.getAttribute('data-plant') || '';
            if (plant === 'all' || p === plant) {
                opt.style.display = '';
                count++;
                if (!firstVisible) firstVisible = opt.value;
            } else {
                opt.style.display = 'none';
            }
        });

        const countLabel = document.getElementById('machineCountLabel');
        if (countLabel) {
            countLabel.textContent = `Menampilkan ${count} mesin`;
        }

        // Jika opsi yang sedang dipilih tersembunyi, ubah ke mesin pertama yang cocok
        const currentSelectedOpt = select.options[select.selectedIndex];
        if (currentSelectedOpt && currentSelectedOpt.style.display === 'none') {
            select.value = firstVisible;
            onMachineChange(select);
        }
    }

    function onMachineChange(select) {
        const opt = select.options[select.selectedIndex];
        const infoBox = document.getElementById('selectedMachineInfo');
        if (!opt || !opt.value) {
            if (infoBox) infoBox.classList.add('hidden');
            return;
        }

        const plant = opt.getAttribute('data-plant') || '';
        const loc = opt.getAttribute('data-location') || '';
        const text = opt.textContent.trim();

        if (infoBox) {
            infoBox.classList.remove('hidden');
            document.getElementById('infoName').textContent = text;
            document.getElementById('infoLoc').textContent = `${loc} (${plant})`;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderBox('daily');
        if (currentPlant !== 'all') {
            selectPlant(currentPlant);
        }
    });
</script>
@endpush
@endsection
