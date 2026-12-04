@extends('layouts.app')

@section('title', 'Pengaturan Sistem - PT. CANADA GREEN GATE')
@section('page_title', 'Pengaturan Sistem Engineering')

@section('content')
<div class="space-y-6">

    <!-- Header Pengaturan -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <img src="{{ asset('images/logo.png') }}" alt="PT. CANADA GREEN GATE" class="w-14 h-14 object-contain bg-slate-50 rounded-2xl p-1.5 border border-slate-200 shadow-xs">
            <div>
                <span class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-widest block">PT. CANADA GREEN GATE &bull; ENGINEERING DEPT</span>
                <h2 class="text-base font-extrabold text-slate-900 tracking-tight">{{ __('Pengaturan Sistem') }}</h2>
                <span class="text-xs text-slate-500">Informasi database, pembagian shift pabrik, dan status konektivitas perangkat.</span>
            </div>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('machines.qr-print') }}" class="btn-press px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>{{ __('Cetak Stiker QR') }}</span>
            </a>
        </div>
    </div>

    <!-- STATISTIK SISTEM -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Mesin Terdaftar</span>
            <span class="text-2xl font-black text-slate-900 mt-0.5 block">{{ $totalMachines }} Unit</span>
            <span class="text-[10px] text-slate-500 font-medium">86 Mesin (Identitas Lengkap)</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Akun Personel</span>
            <span class="text-2xl font-black text-sky-700 mt-0.5 block">{{ $totalUsers }} Akun</span>
            <span class="text-[10px] text-slate-500 font-medium">Supervisor, Teknisi, Operator</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Riwayat Kerusakan</span>
            <span class="text-2xl font-black text-rose-700 mt-0.5 block">{{ $totalRepairs }} Tiket</span>
            <span class="text-[10px] text-slate-500 font-medium">Tercatat di Database</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Audit Trail Logs</span>
            <span class="text-2xl font-black text-emerald-700 mt-0.5 block">{{ $totalLogs }} Catatan</span>
            <span class="text-[10px] text-slate-500 font-medium">Aktivitas Real-Time</span>
        </div>
    </div>

    <!-- PARAMETER OPERASIONAL PABRIK -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Parameter Shift & Area -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-200 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-clock text-blue-600"></i>
                <span>Jadwal Shift & Wilayah Produksi</span>
            </h3>

            <div class="space-y-3 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-black text-slate-900 block mb-1">Empat Divisi & Area Kerja Utama:</span>
                    <ul class="list-disc list-inside space-y-1 text-slate-600 font-semibold">
                        <li><strong>1. Saponification:</strong> Pengolahan, Silo bahan, Mixer, Plodder, Chiller, Kompresor.</li>
                        <li><strong>2. Packing Line:</strong> Wrapping ACMA, Devider, Bundler, Cartoning Kosky, Sealer.</li>
                        <li><strong>3. Kalibrasi:</strong> Timbangan digital lab & produksi, temperature controller plodder, steam boiler pressure.</li>
                        <li><strong>4. Engineering Tim Project:</strong> Khusus renovasi bangunan, mengelas rangka/konstruksi, pintu gudang, sipil & utility.</li>
                    </ul>
                </div>

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-black text-slate-900 block text-xs">Jadwal Shift Kerja Operasional Pabrik:</span>
                        @php $activeShiftNow = \App\Models\Checklist::getCurrentShift(); @endphp
                        <span class="text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-300">
                            Aktif Sekarang: {{ $activeShiftNow }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-2 text-center">
                        <div class="p-2.5 rounded-xl border {{ str_contains($activeShiftNow, 'Shift 1') ? 'bg-amber-50 border-amber-400 text-amber-950 font-black shadow-xs' : 'bg-white border-slate-200' }}">
                            <span class="font-black block text-xs">Shift 1 (Pagi)</span>
                            <span class="text-xs font-mono font-black {{ str_contains($activeShiftNow, 'Shift 1') ? 'text-amber-800' : 'text-slate-600' }}">06.00 - 14.00 WIB</span>
                        </div>
                        <div class="p-2.5 rounded-xl border {{ str_contains($activeShiftNow, 'Shift 2') ? 'bg-blue-50 border-blue-400 text-blue-950 font-black shadow-xs' : 'bg-white border-slate-200' }}">
                            <span class="font-black block text-xs">Shift 2 (Siang / Sore)</span>
                            <span class="text-xs font-mono font-black {{ str_contains($activeShiftNow, 'Shift 2') ? 'text-blue-800' : 'text-slate-600' }}">14.00 - 22.00 WIB</span>
                        </div>
                        <div class="p-2.5 rounded-xl border {{ str_contains($activeShiftNow, 'Shift 3') ? 'bg-indigo-50 border-indigo-400 text-indigo-950 font-black shadow-xs' : 'bg-white border-slate-200' }}">
                            <span class="font-black block text-xs">Shift 3 (Malam)</span>
                            <span class="text-xs font-mono font-black {{ str_contains($activeShiftNow, 'Shift 3') ? 'text-indigo-800' : 'text-slate-600' }}">22.00 - 06.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tiga Prinsip Utama Rekomendasi -->
        <div class="bg-gradient-to-tr from-slate-900 to-indigo-950 text-white rounded-3xl p-6 shadow-md space-y-4">
            <h3 class="font-extrabold text-sm text-blue-400 border-b border-slate-800 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Tiga Prinsip Utama Sistem Engineering Pabrik</span>
            </h3>

            <div class="space-y-3 text-xs leading-relaxed">
                <div class="flex items-start space-x-3">
                    <div class="w-7 h-7 rounded-lg bg-blue-500/20 text-blue-400 font-black flex items-center justify-center shrink-0 text-xs">
                        1
                    </div>
                    <div>
                        <strong class="text-white block font-extrabold text-sm">Mudah Digunakan</strong>
                        <span class="text-slate-300">Teknisi bisa melakukan pekerjaan langsung dari HP melalui QR Code di setiap mesin tanpa harus mengetik manual.</span>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 font-black flex items-center justify-center shrink-0 text-xs">
                        2
                    </div>
                    <div>
                        <strong class="text-white block font-extrabold text-sm">Semua Tercatat</strong>
                        <span class="text-slate-300">Setiap aktivitas mempunyai nama teknisi, tanggal, jam, mesin, dan foto bukti dokumentasi sebelum & sesudah.</span>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-7 h-7 rounded-lg bg-amber-500/20 text-amber-400 font-black flex items-center justify-center shrink-0 text-xs">
                        3
                    </div>
                    <div>
                        <strong class="text-white block font-extrabold text-sm">Perhitungan Otomatis</strong>
                        <span class="text-slate-300">MTBF, MTTR, downtime, jumlah kerusakan, dan persentase KPI engineering dihitung otomatis oleh sistem dari data riil.</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
