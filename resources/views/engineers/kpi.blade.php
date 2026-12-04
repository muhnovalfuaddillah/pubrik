@extends('layouts.app')

@section('title', 'Nilai Persentase Teknisi Benerin Mesin (KPI)')

@section('content')
<div class="space-y-5">

    <!-- Header Sederhana -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block mb-0.5">
                    <i class="fa-solid fa-award mr-1"></i> Kinerja Teknisi
                </span>
                <h1 class="text-xl font-black text-slate-900">Berapa % Setiap Teknisi Benerin Mesin?</h1>
                <p class="text-xs text-slate-500 mt-0.5">Persentase keberhasilan menuntaskan perbaikan mesin di pabrik.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('repairs.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <i class="fa-solid fa-wrench mr-1"></i> Lihat Semua Perbaikan
                </a>
            </div>
        </div>
    </div>

    <!-- 2 Grafik Bersih & Sederhana -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Grafik Donat: Porsi Dari Seluruh Pabrik -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase mb-3">
                <i class="fa-solid fa-chart-pie text-blue-600 mr-1"></i> Porsi Kontribusi Perbaikan Pabrik (%)
            </h3>
            <div class="h-56 flex items-center justify-center">
                <canvas id="shareChart"></canvas>
            </div>
        </div>

        <!-- Grafik Batang: % Tuntas Benerin Mesin -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase mb-3">
                <i class="fa-solid fa-chart-simple text-emerald-600 mr-1"></i> % Mesin Berhasil Dibetulkan
            </h3>
            <div class="h-56 flex items-center justify-center">
                <canvas id="completionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- KARTU PERINGKAT TEKNISI (SANGAT MUDAH DIBACA) -->
    <div class="space-y-3">
        <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">
            Daftar Performa Teknisi Pabrik:
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @foreach($kpiData as $idx => $row)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 hover:shadow-md transition-all relative overflow-hidden">
                    
                    <!-- Medali / Ranking -->
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-black text-sm border border-blue-200">
                                {{ substr($row['engineer']->name, 0, 2) }}
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-slate-900 leading-tight">{{ $row['engineer']->name }}</h3>
                                <span class="text-[11px] text-slate-500 font-medium">{{ $row['engineer']->specialization }}</span>
                            </div>
                        </div>

                        <div>
                            @if($idx === 0)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                    👑 Juara 1
                                </span>
                            @elseif($idx === 1)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                    🥈 Juara 2
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-50 text-slate-500">
                                    Posisi #{{ $idx + 1 }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- NILAI PERSEN BESAR UTAMA -->
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 mb-3">
                        <div class="flex items-baseline justify-between mb-1.5">
                            <span class="text-xs font-bold text-slate-700">% Pekerjaan Tuntas (Perbaikan, WO & PM):</span>
                            <span class="text-2xl font-black text-emerald-600 font-mono">{{ $row['completion_rate'] }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-emerald-500 h-3 rounded-full transition-all duration-500" style="width: {{ $row['completion_rate'] }}%"></div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-1 text-[10px] text-slate-500 mt-1.5">
                            <span>
                                Menuntaskan <strong>{{ $row['total_completed'] }}</strong> dari <strong>{{ $row['total_assigned'] }}</strong> total tugas.
                            </span>
                            <span class="font-bold text-slate-600">
                                Rusak: {{ $row['completed_repairs'] }}/{{ $row['assigned_repairs'] }} &bull;
                                WO: {{ $row['completed_wo'] }}/{{ $row['assigned_wo'] }} &bull;
                                PM: {{ $row['completed_preventive'] }}/{{ $row['assigned_preventive'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Rincian Sederhana -->
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-bold block uppercase">Porsi Pabrik</span>
                            <span class="font-extrabold text-blue-600">{{ $row['contribution_share'] }}%</span>
                        </div>
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-bold block uppercase">Rata2 Waktu</span>
                            <span class="font-extrabold text-slate-700">{{ $row['avg_resolution_time'] }} mnt</span>
                        </div>
                        <div class="p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-bold block uppercase">Ceklis / Part</span>
                            <span class="font-extrabold text-indigo-700">{{ $row['checklists_count'] }} / {{ $row['parts_count'] }}</span>
                        </div>
                        <div class="p-2 rounded-lg bg-emerald-50 border border-emerald-100">
                            <span class="text-[10px] text-emerald-700 font-bold block uppercase">Skor Nilai</span>
                            <span class="font-black text-emerald-700">{{ $row['score'] }} / 100</span>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const labels = @json($chartLabels);
        const shareData = @json($chartShareData);
        const completionRate = @json($chartCompletionRate);

        // Grafik Donat
        new Chart(document.getElementById('shareChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: shareData,
                    backgroundColor: ['#2563eb', '#06b6d4', '#10b981', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 10 } }
                }
            }
        });

        // Grafik Batang
        new Chart(document.getElementById('completionChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: '% Benerin Mesin',
                    data: completionRate,
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endpush
@endsection
