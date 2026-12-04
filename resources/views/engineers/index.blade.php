@extends('layouts.app')

@section('title', 'Data Engineering - Engineering System')
@section('page_title', 'Data Engineering (Manajemen Personel & Akun)')

@section('content')
<div class="space-y-6">

    <!-- Header & Aksi Tambah Akun -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center space-x-2">
                <i class="fa-solid fa-users-gear text-sky-600"></i>
                @if(auth()->user()->canViewAllData())
                    <span>Manajemen Personel & Akun Engineering</span>
                @else
                    <span>Data Akun & Profil Engineering Saya</span>
                @endif
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                @if(auth()->user()->canViewAllData())
                    Data teknisi pabrik, username/password, jabatan, pembagian area kerja, hak akses, dan log aktivitas audit trail.
                @else
                    Informasi akun Anda, jabatan, area penugasan pabrik, dan riwayat tugas Anda.
                @endif
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('engineers.kpi') }}" class="btn-press px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center space-x-1.5">
                <i class="fa-solid fa-trophy text-amber-500"></i>
                <span>Lihat KPI {{ auth()->user()->canViewAllData() ? 'Tim' : 'Saya' }}</span>
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('engineers.create') }}" class="btn-press px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-extrabold shadow-md shadow-sky-600/30 flex items-center space-x-1.5">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>+ Tambah Akun Baru</span>
                </a>
            @endif
        </div>
    </div>

    @if(!auth()->user()->canViewAllData())
        <!-- Informasi Hak Akses Mandiri -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-xs font-semibold text-blue-900 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <i class="fa-solid fa-user-shield text-blue-600 text-base shrink-0"></i>
                <span>
                    <strong>Hak Akses Mandiri:</strong> Anda login sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->position ?? ucfirst(auth()->user()->role) }}). Sistem secara otomatis mengamankan data sehingga Anda hanya melihat data dan tugas Anda sendiri.
                </span>
            </div>
            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-blue-200 text-blue-800 shrink-0 ml-2">Area: {{ auth()->user()->assigned_area ?? 'Semua Area' }}</span>
        </div>
    @endif

    <!-- TABEL DATA PERSONEL TEKNISI & STAFF -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                Daftar Personel Engineering Terdaftar ({{ $engineers->count() }})
            </span>
            <span class="text-xs font-bold text-slate-400">Aktif & Beroperasi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama & Username</th>
                        <th class="py-3 px-4">Jabatan & Spesialisasi</th>
                        <th class="py-3 px-4">Pembagian Area</th>
                        <th class="py-3 px-4">Hak Akses</th>
                        <th class="py-3 px-4 text-center">Beban Kerja</th>
                        <th class="py-3 px-4 text-center">Status Akun</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($engineers as $eng)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Nama & Akun -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-slate-800 to-slate-700 text-white font-black flex items-center justify-center text-xs shadow-xs">
                                        {{ strtoupper(substr($eng->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <span class="font-extrabold text-slate-900 block leading-tight">{{ $eng->name }}</span>
                                        <span class="text-[10px] text-slate-400">@ {{ $eng->username ?? strtolower(explode(' ', $eng->name)[0]) }} &bull; {{ $eng->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Jabatan & Spesialisasi -->
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $eng->position ?? 'Teknisi' }}</span>
                                <span class="text-[10px] text-sky-600 font-semibold">{{ $eng->specialization ?? 'General Maintenance' }}</span>
                            </td>

                            <!-- Area -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-700 inline-block">
                                    <i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $eng->assigned_area ?? 'All Areas' }}
                                </span>
                            </td>

                            <!-- Hak Akses Role -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] {{ $eng->role_badge_class }} inline-block">
                                    {{ $eng->role_label }}
                                </span>
                            </td>

                            <!-- Beban Kerja & Persentase Selesai -->
                            @php
                                $totalAssignedEng = $eng->repairs_count + $eng->work_orders_count + $eng->preventive_schedules_count;
                                $totalCompletedEng = ($eng->completed_repairs_count ?? 0) + ($eng->completed_wo_count ?? 0) + ($eng->completed_pm_count ?? 0);
                                $engRate = $totalAssignedEng > 0 ? round(($totalCompletedEng / $totalAssignedEng) * 100, 1) : 0;
                            @endphp
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-xs font-black text-slate-800 block">
                                    {{ $totalCompletedEng }}/{{ $totalAssignedEng }} Tuntas ({{ $engRate }}%)
                                </span>
                                <span class="text-[9px] text-slate-400">
                                    {{ $eng->repairs_count }} Perbaikan &bull; {{ $eng->work_orders_count }} WO &bull; {{ $eng->checklists_count }} Ceklis
                                </span>
                            </td>

                            <!-- Status Akun -->
                            <td class="py-3.5 px-4 text-center">
                                @if($eng->is_active ?? true)
                                    <span class="inline-flex items-center text-[10px] font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[10px] font-black text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Edit & Hapus -->
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center space-x-1">
                                    <a href="{{ route('engineers.edit', $eng->id) }}" class="btn-press px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all inline-flex items-center space-x-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>

                                    @if(auth()->user()->isAdmin() && auth()->id() != $eng->id)
                                        <form id="delete-eng-{{ $eng->id }}" method="POST" action="{{ route('engineers.destroy', $eng->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus akun {{ $eng->name }} ({{ $eng->username }})? Data dan riwayat penugasan akan dihapus.')){ document.getElementById('delete-eng-{{ $eng->id }}').submit(); }" class="btn-press px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition-all inline-flex items-center space-x-1">
                                                <i class="fa-solid fa-trash"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- LOG AKTIVITAS (AUDIT TRAIL SISTEM ENGINEERING) -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div>
                <h3 class="font-extrabold text-sm text-slate-900">Riwayat Aktivitas & Audit Trail</h3>
                <span class="text-xs text-slate-400">Semua aktivitas tercatat otomatis dengan nama teknisi, tanggal, jam, dan mesin.</span>
            </div>
            <span class="text-xs font-bold text-slate-500">{{ $activityLogs->count() }} Aktivitas Terkini</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($activityLogs as $log)
                <div class="py-3 flex items-start space-x-3 text-xs">
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-extrabold text-slate-900 truncate">
                                {{ $log->user?->name ?? 'System' }}
                            </span>
                            <span class="text-[10px] text-slate-400 shrink-0 font-medium">
                                {{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('H:i') }})
                            </span>
                        </div>
                        <p class="text-slate-600 font-medium mt-0.5">
                            {{ $log->description }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400 font-bold">
                    Belum ada log aktivitas tercatat.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
