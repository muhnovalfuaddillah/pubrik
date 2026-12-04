<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT. CANADA GREEN GATE - Engineering Dept')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome Icons 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- QRCode.js & HTML5 QR Scanner -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            -webkit-tap-highlight-color: transparent;
        }
        .btn-press {
            transition: all 0.12s ease;
        }
        .btn-press:active {
            transform: scale(0.97);
            filter: brightness(0.92);
        }
        /* Custom scrollbar for sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 4px;
        }
        @media print {
            .no-print, header, aside, nav, #mobileDrawerBackdrop, .btn-press { 
                display: none !important; 
            }
            .print-only { 
                display: block !important; 
            }
            @page {
                size: A4 landscape;
                margin: 8mm 8mm 8mm 8mm;
            }
            html, body {
                background: #ffffff !important;
                color: #0f172a !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            div.lg\:pl-72, main, .flex-1 {
                padding-left: 0 !important;
                margin-left: 0 !important;
                padding-bottom: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .max-w-7xl, .max-w-6xl, .max-w-5xl {
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .overflow-x-auto {
                overflow: visible !important;
                display: block !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                table-layout: auto !important;
                page-break-inside: auto !important;
                font-size: 10px !important;
            }
            tr {
                page-break-inside: avoid !important;
                page-break-after: auto !important;
            }
            thead {
                display: table-header-group !important;
            }
            th, td {
                border: 1px solid #94a3b8 !important;
                padding: 4px 6px !important;
                word-wrap: break-word !important;
            }
            th {
                background-color: #f1f5f9 !important;
                color: #0f172a !important;
                font-weight: 800 !important;
            }
            .rounded-3xl, .rounded-2xl, .rounded-xl {
                border-radius: 4px !important;
            }
            .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
                box-shadow: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex antialiased">

    <!-- BACKDROP MOBILE DRAWER -->
    <div id="mobileDrawerBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden transition-opacity lg:hidden" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR UTAMA (RESPONSIF: FIXED DI DESKTOP, OFF-CANVAS DI MOBILE) -->
    <aside id="mainSidebar" class="fixed top-0 bottom-0 left-0 w-72 bg-slate-900 text-slate-200 z-50 flex flex-col shadow-2xl transition-transform duration-300 -translate-x-full lg:translate-x-0 no-print">
        
        <!-- Sidebar Brand Header -->
        <div class="h-20 px-4 border-b border-slate-800 flex items-center justify-between shrink-0 bg-slate-950/40">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-white p-1 flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/20">
                    <img src="{{ asset('images/logo.png') }}" alt="PT. CANADA GREEN GATE" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <span class="font-black text-xs text-white tracking-wide block truncate">PT. CANADA GREEN GATE</span>
                    <span class="block text-[10px] text-emerald-400 font-extrabold uppercase tracking-widest">ENGINEERING DEPT</span>
                </div>
            </a>
            <!-- Mobile Close Button -->
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-2 rounded-lg text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Info Singkat Shift / Status Pabrik -->
        <div class="px-4 py-2.5 bg-slate-850/80 border-b border-slate-800/80 flex items-center justify-between text-xs">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-slate-300 font-bold text-[11px]">{{ __('100 Unit Mesin') }}</span>
            </div>
            @php
                $h = (int)date('G');
                $sidebarShift = ($h >= 6 && $h < 14) ? 'Shift 1 (06-14)' : (($h >= 14 && $h < 22) ? 'Shift 2 (14-22)' : 'Shift 3 (22-06)');
            @endphp
            <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-300 font-extrabold border border-emerald-500/30" title="{{ __('Shift Operasional Berjalan') }}">
                <i class="fa-solid fa-clock text-[8px] mr-1"></i>{{ $sidebarShift }}
            </span>
        </div>

        <!-- Daftar 15 Menu Sidebar Berdasarkan Kategori -->
        <div class="flex-1 overflow-y-auto sidebar-scroll px-3 py-3 space-y-4">
            
            <!-- KELOMPOK 1: MENU UTAMA -->
            <div class="space-y-1">
                <div class="px-3 pt-1 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center space-x-1.5">
                    <i class="fa-solid fa-compass text-blue-400 text-[10px]"></i>
                    <span>{{ __('MENU UTAMA') }}</span>
                </div>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-400' }}"><i class="fa-solid fa-gauge-high"></i></span>
                    <span class="flex-1">{{ __('Dashboard') }}</span>
                </a>

                <!-- QR Code Scanner -->
                <a href="{{ route('scan.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('scan.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('scan.*') ? 'text-white' : 'text-yellow-400' }}"><i class="fa-solid fa-qrcode"></i></span>
                    <span class="flex-1">{{ __('QR Code Scanner') }}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/20 text-blue-300 font-extrabold">HP</span>
                </a>
            </div>

            <!-- KELOMPOK 2: MASTER DATA -->
            <div class="space-y-1 pt-2 border-t border-slate-800/80">
                <div class="px-3 pt-1 pb-1 text-[10px] font-black text-amber-400/90 uppercase tracking-widest flex items-center justify-between">
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-database text-amber-400 text-[10px]"></i>
                        <span>{{ __('DATA MASTER') }}</span>
                    </span>
                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20 font-bold">MASTER</span>
                </div>

                <!-- Data Mesin -->
                <a href="{{ route('machines.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('machines.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('machines.*') ? 'text-white' : 'text-amber-400' }}"><i class="fa-solid fa-gears"></i></span>
                    <span class="flex-1">{{ __('Data Mesin') }}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 font-bold">{{ __('100 Unit Mesin') }}</span>
                </a>

                <!-- Area Produksi -->
                <a href="{{ route('areas.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('areas.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('areas.*') ? 'text-white' : 'text-cyan-400' }}"><i class="fa-solid fa-industry"></i></span>
                    <span class="flex-1">{{ __('Area Produksi') }}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 font-bold">{{ __('4 Divisi') }}</span>
                </a>

                <!-- Data Engineering -->
                <a href="{{ route('engineers.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ (request()->routeIs('engineers.*') && !request()->routeIs('engineers.kpi')) ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ (request()->routeIs('engineers.*') && !request()->routeIs('engineers.kpi')) ? 'text-white' : 'text-sky-400' }}"><i class="fa-solid fa-users-gear"></i></span>
                    <span class="flex-1">{{ auth()->check() && !auth()->user()->canViewAllData() ? __('Profil Saya') : __('Data Engineering') }}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 font-bold">{{ auth()->check() && !auth()->user()->canViewAllData() ? __('Akun') : __('9 Akun') }}</span>
                </a>

                <!-- Spare Part & Komponen -->
                <a href="{{ route('spare-parts.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('spare-parts.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('spare-parts.*') ? 'text-white' : 'text-orange-400' }}"><i class="fa-solid fa-boxes-stacked"></i></span>
                    <span class="flex-1">{{ __('Spare Part & Komponen') }}</span>
                </a>
            </div>

            <!-- KELOMPOK 3: AKTIVITAS MAINTENANCE -->
            <div class="space-y-1 pt-2 border-t border-slate-800/80">
                <div class="px-3 pt-1 pb-1 text-[10px] font-black text-emerald-400/90 uppercase tracking-widest flex items-center justify-between">
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-toolbox text-emerald-400 text-[10px]"></i>
                        <span>{{ __('AKTIVITAS MAINTENANCE') }}</span>
                    </span>
                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">OPS</span>
                </div>

                <!-- Checklist Maintenance -->
                <a href="{{ route('checklists.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('checklists.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('checklists.*') ? 'text-white' : 'text-emerald-400' }}"><i class="fa-solid fa-clipboard-check"></i></span>
                    <span class="flex-1">{{ __('Checklist Maintenance') }}</span>
                </a>

                <!-- Preventive Maintenance -->
                <a href="{{ route('preventive.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('preventive.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('preventive.*') ? 'text-white' : 'text-teal-400' }}"><i class="fa-solid fa-calendar-check"></i></span>
                    <span class="flex-1">{{ __('Preventive Maintenance') }}</span>
                </a>

                <!-- Corrective Maintenance -->
                <a href="{{ route('corrective.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('corrective.*') || request()->routeIs('repairs.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('corrective.*') || request()->routeIs('repairs.*') ? 'text-white' : 'text-rose-400' }}"><i class="fa-solid fa-wrench"></i></span>
                    <span class="flex-1">{{ __('Corrective Maintenance') }}</span>
                </a>

                <!-- Work Order PM & Project -->
                <a href="{{ route('work-orders.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('work-orders.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('work-orders.*') ? 'text-white' : 'text-indigo-400' }}"><i class="fa-solid fa-list-check"></i></span>
                    <span class="flex-1">{{ __('Work Order PM & Project') }}</span>
                </a>

                <!-- Purchase Requisition (PR) -->
                <a href="{{ route('pr.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('pr.*') ? 'bg-amber-600 text-white shadow-md shadow-amber-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('pr.*') ? 'text-white' : 'text-amber-400' }}"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                    <span class="flex-1">{{ __('Purchase Requisition (PR)') }}</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-500/30 font-extrabold">3 TAHAP</span>
                </a>
            </div>

            <!-- KELOMPOK 4: ANALISIS & LAPORAN -->
            <div class="space-y-1 pt-2 border-t border-slate-800/80">
                <div class="px-3 pt-1 pb-1 text-[10px] font-black text-cyan-400/90 uppercase tracking-widest flex items-center justify-between">
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-chart-pie text-cyan-400 text-[10px]"></i>
                        <span>{{ __('ANALISIS & LAPORAN') }}</span>
                    </span>
                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 font-bold">DATA</span>
                </div>

                <!-- MTBF, MTTR & Downtime -->
                <a href="{{ route('reliability.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('reliability.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('reliability.*') ? 'text-white' : 'text-emerald-400' }}"><i class="fa-solid fa-chart-line"></i></span>
                    <span class="flex-1">{{ __('MTBF, MTTR & Downtime') }}</span>
                </a>

                <!-- Kinerja Engineering -->
                <a href="{{ route('engineers.kpi') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('engineers.kpi') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('engineers.kpi') ? 'text-white' : 'text-fuchsia-400' }}"><i class="fa-solid fa-trophy"></i></span>
                    <span class="flex-1">{{ __('Kinerja Engineering') }}</span>
                </a>

                <!-- History Per Mesin -->
                <a href="{{ route('history.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('history.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('history.*') ? 'text-white' : 'text-violet-400' }}"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    <span class="flex-1">{{ __('History Per Mesin') }}</span>
                </a>

                <!-- Laporan -->
                <a href="{{ route('reports.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="w-6 text-center text-sm {{ request()->routeIs('reports.*') ? 'text-white' : 'text-pink-400' }}"><i class="fa-solid fa-file-invoice"></i></span>
                    <span class="flex-1">{{ __('Laporan (Export PDF/XLS)') }}</span>
                </a>
            </div>

            <!-- KELOMPOK 5: PENGATURAN SISTEM (HANYA ADMINISTRATOR) -->
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="space-y-1 pt-2 border-t border-slate-800/80">
                    <div class="px-3 pt-1 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center space-x-1.5">
                        <i class="fa-solid fa-sliders text-slate-400 text-[10px]"></i>
                        <span>{{ __('SISTEM') }}</span>
                    </div>

                    <!-- Pengaturan -->
                    <a href="{{ route('settings.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-extrabold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="w-6 text-center text-sm {{ request()->routeIs('settings.*') ? 'text-white' : 'text-slate-400' }}"><i class="fa-solid fa-sliders"></i></span>
                        <span class="flex-1">{{ __('Pengaturan') }}</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Sidebar Footer / User Profile & Logout -->
        <div class="p-3 border-t border-slate-800 bg-slate-950/80 shrink-0">
            @auth
                <div class="flex items-center justify-between gap-2 px-1">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black flex items-center justify-center text-xs shadow-md shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <span class="text-xs font-black text-white block truncate">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-emerald-400 font-bold block truncate">
                                {{ Auth::user()->position ?? ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-slate-800 transition-all text-xs" title="Keluar / Logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-press w-full py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk ke Akun</span>
                </a>
            @endauth
        </div>
    </aside>

    <!-- WRAPPER KONTEN UTAMA (BERGESER DI SAMPING SIDEBAR PADA DESKTOP) -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72 pb-24 lg:pb-10">
        
        <!-- HEADER ATAS (NAVBAR) -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs no-print">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                
                <!-- Sisi Kiri: Tombol Menu Mobile & Judul Halaman -->
                <div class="flex items-center space-x-3">
                    <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 text-base">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <img src="{{ asset('images/logo.png') }}" alt="PT. CANADA GREEN GATE" class="w-8 h-8 object-contain hidden sm:block">
                    <div>
                        <h1 class="font-extrabold text-sm sm:text-base text-slate-900 tracking-tight flex items-center space-x-2">
                            <span>@yield('page_title', 'PT. CANADA GREEN GATE')</span>
                        </h1>
                        <span class="hidden sm:block text-[11px] text-slate-500 font-medium">Engineering Dept &bull; {{ __('Sistem Monitoring & Maintenance 100 Mesin Pabrik') }}</span>
                    </div>
                </div>

                <!-- Sisi Tengah (Desktop): Dropdown Menu Cepat Berdasarkan Kategori -->
                <div class="hidden xl:flex items-center space-x-1.5 text-xs font-bold">
                    
                    <!-- 1. Dropdown DATA MASTER -->
                    <div class="relative group">
                        <button class="flex items-center space-x-1.5 px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('machines.*') || request()->routeIs('areas.*') || (request()->routeIs('engineers.*') && !request()->routeIs('engineers.kpi')) || request()->routeIs('spare-parts.*') ? 'bg-amber-100 text-amber-900 font-extrabold border border-amber-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="fa-solid fa-database text-amber-500 text-xs"></i>
                            <span>{{ __('Data Master') }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-slate-400 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute left-0 top-full mt-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 hidden group-hover:block z-50">
                            <div class="px-3.5 py-1 text-[10px] font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1 flex items-center justify-between">
                                <span>{{ __('Master Sistem') }}</span>
                                <span class="text-amber-600 font-extrabold">{{ __('4 Modul') }}</span>
                            </div>
                            <a href="{{ route('machines.index') }}" class="flex items-center justify-between px-3.5 py-2 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 font-bold rounded-lg mx-1 transition-colors">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-gears text-amber-500 w-4"></i> {{ __('Data Mesin') }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ __('100 Unit Mesin') }}</span>
                            </a>
                            <a href="{{ route('areas.index') }}" class="flex items-center justify-between px-3.5 py-2 text-xs text-slate-700 hover:bg-cyan-50 hover:text-cyan-900 font-bold rounded-lg mx-1 transition-colors">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-industry text-cyan-500 w-4"></i> {{ __('Area Produksi') }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ __('4 Divisi') }}</span>
                            </a>
                            <a href="{{ route('engineers.index') }}" class="flex items-center justify-between px-3.5 py-2 text-xs text-slate-700 hover:bg-sky-50 hover:text-sky-900 font-bold rounded-lg mx-1 transition-colors">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-users-gear text-sky-500 w-4"></i> {{ __('Data Engineering') }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ __('9 Akun') }}</span>
                            </a>
                            <a href="{{ route('spare-parts.index') }}" class="flex items-center justify-between px-3.5 py-2 text-xs text-slate-700 hover:bg-orange-50 hover:text-orange-900 font-bold rounded-lg mx-1 transition-colors">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-boxes-stacked text-orange-500 w-4"></i> {{ __('Spare Part') }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ __('Katalog') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- 2. Dropdown AKTIVITAS MAINTENANCE -->
                    <div class="relative group">
                        <button class="flex items-center space-x-1.5 px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('checklists.*') || request()->routeIs('preventive.*') || request()->routeIs('corrective.*') || request()->routeIs('repairs.*') || request()->routeIs('work-orders.*') || request()->routeIs('pr.*') ? 'bg-emerald-100 text-emerald-900 font-extrabold border border-emerald-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="fa-solid fa-toolbox text-emerald-500 text-xs"></i>
                            <span>{{ __('Maintenance') }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-slate-400 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute left-0 top-full mt-1 w-60 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 hidden group-hover:block z-50">
                            <div class="px-3.5 py-1 text-[10px] font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1 flex items-center justify-between">
                                <span>{{ __('Aktivitas Bengkel') }}</span>
                                <span class="text-emerald-600 font-extrabold">{{ __('Operasional') }}</span>
                            </div>
                            <a href="{{ route('pr.index') }}" class="flex items-center justify-between px-3.5 py-2 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 font-bold rounded-lg mx-1 transition-colors">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-file-invoice-dollar text-amber-500 w-4"></i> {{ __('Purchase Requisition (PR)') }}</span>
                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-extrabold">{{ __('3 Tahap Foto') }}</span>
                            </a>
                            <a href="{{ route('checklists.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-clipboard-check text-emerald-500 w-4"></i> {{ __('Checklist Maintenance') }}
                            </a>
                            <a href="{{ route('preventive.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-teal-50 hover:text-teal-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-calendar-check text-teal-500 w-4"></i> {{ __('Preventive Maintenance') }}
                            </a>
                            <a href="{{ route('corrective.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-rose-50 hover:text-rose-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-wrench text-rose-500 w-4"></i> {{ __('Corrective Maintenance') }}
                            </a>
                            <a href="{{ route('work-orders.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-indigo-50 hover:text-indigo-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-list-check text-indigo-500 w-4"></i> {{ __('Work Order PM & Project') }}
                            </a>
                        </div>
                    </div>

                    <!-- 3. Dropdown ANALISIS & LAPORAN -->
                    <div class="relative group">
                        <button class="flex items-center space-x-1.5 px-3 py-1.5 rounded-xl transition-all {{ request()->routeIs('reliability.*') || request()->routeIs('engineers.kpi') || request()->routeIs('history.*') || request()->routeIs('reports.*') ? 'bg-cyan-100 text-cyan-900 font-extrabold border border-cyan-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="fa-solid fa-chart-pie text-cyan-500 text-xs"></i>
                            <span>{{ __('Analisis & Laporan') }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-slate-400 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute left-0 top-full mt-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 hidden group-hover:block z-50">
                            <div class="px-3.5 py-1 text-[10px] font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1 flex items-center justify-between">
                                <span>{{ __('Analisis & Rekap') }}</span>
                                <span class="text-cyan-600 font-extrabold">{{ __('Data') }}</span>
                            </div>
                            <a href="{{ route('reliability.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-cyan-50 hover:text-cyan-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-chart-line text-emerald-500 w-4"></i> {{ __('MTBF, MTTR & Downtime') }}
                            </a>
                            <a href="{{ route('engineers.kpi') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-fuchsia-50 hover:text-fuchsia-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-trophy text-fuchsia-500 w-4"></i> {{ __('Kinerja Engineering') }}
                            </a>
                            <a href="{{ route('history.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-violet-50 hover:text-violet-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-clock-rotate-left text-violet-500 w-4"></i> {{ __('History Per Mesin') }}
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-slate-700 hover:bg-pink-50 hover:text-pink-900 font-bold rounded-lg mx-1 transition-colors">
                                <i class="fa-solid fa-file-invoice text-pink-500 w-4"></i> {{ __('Laporan (Export PDF/XLS)') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Tombol Aksi Cepat Teknisi & Profile -->
                <div class="flex items-center space-x-2">
                    <!-- Tombol Cepat Cetak Stiker QR -->
                    <a href="{{ route('machines.qr-print') }}" class="btn-press hidden sm:inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold" title="{{ __('Cetak QR Code Semua Mesin') }}">
                        <i class="fa-solid fa-print text-slate-500"></i>
                        <span>{{ __('Cetak QR') }}</span>
                    </a>

                    <!-- Language Switcher (Bilingual EN / ID Toggle) -->
                    <div class="inline-flex items-center rounded-xl bg-slate-100 p-0.5 border border-slate-200 text-xs font-bold shrink-0" title="Switch Language / Ganti Bahasa">
                        <a href="{{ route('lang.switch', 'id') }}" class="px-2 py-1 rounded-lg transition-all flex items-center gap-1 {{ app()->getLocale() == 'id' ? 'bg-white text-slate-900 shadow-xs font-black' : 'text-slate-500 hover:text-slate-800' }}">
                            <span>🇮🇩</span>
                            <span class="text-[11px]">ID</span>
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 rounded-lg transition-all flex items-center gap-1 {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white shadow-xs font-black' : 'text-slate-500 hover:text-blue-600' }}">
                            <span>🇬🇧</span>
                            <span class="text-[11px]">EN</span>
                        </a>
                    </div>

                    <!-- Tombol Scan QR (Sangat Menonjol untuk Teknisi Lapangan) -->
                    <a href="{{ route('scan.index') }}" class="btn-press inline-flex items-center space-x-1.5 px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold shadow-md shadow-blue-500/25">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>{{ __('SCAN QR') }}</span>
                    </a>

                    <!-- Profile & Logout di Navbar -->
                    @auth
                        <div class="hidden md:flex items-center space-x-2 pl-2 border-l border-slate-200">
                            <div class="text-right">
                                <span class="text-xs font-black text-slate-900 block leading-tight">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-emerald-700 font-black block">{{ Auth::user()->role_label }}</span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-press p-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 transition-all text-xs" title="Keluar / Logout">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-press hidden sm:inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Login</span>
                        </a>
                    @endauth
                </div>

            </div>
        </header>

        <!-- NOTIFIKASI FLASH MESSAGE & VALIDATION ERRORS -->
        @if(session('success'))
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 mt-4">
                <div class="bg-emerald-50 border-2 border-emerald-400 text-emerald-900 p-3.5 rounded-2xl flex items-center justify-between text-xs font-bold shadow-xs">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 text-base font-bold ml-2">×</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 mt-4">
                <div class="bg-rose-50 border-2 border-rose-400 text-rose-900 p-3.5 rounded-2xl flex items-center justify-between text-xs font-bold shadow-xs">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 text-base font-bold ml-2">×</button>
                </div>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 mt-4">
                <div class="bg-rose-50 border-2 border-rose-400 text-rose-900 p-4 rounded-2xl text-xs font-bold shadow-xs">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-2 text-rose-700 font-extrabold text-sm">
                            <i class="fa-solid fa-circle-exclamation text-base"></i>
                            <span>Mohon Periksa Isian Form Berikut:</span>
                        </div>
                        <button onclick="this.closest('.bg-rose-50').remove()" class="text-rose-700 hover:text-rose-900 text-base font-bold">×</button>
                    </div>
                    <ul class="list-disc list-inside space-y-1 font-semibold text-rose-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- AREA KONTEN UTAMA -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-3 sm:px-6 py-4 sm:py-6">
            @yield('content')
        </main>

    </div>

    <!-- BOTTOM BAR CEPAT UNTUK TEKNISI HP (STICKY MOBILE NAV) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-slate-200 z-40 shadow-2xl py-1.5 px-3 lg:hidden no-print">
        <div class="max-w-md mx-auto flex items-center justify-around">
            
            <!-- 1. Beranda -->
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 px-2.5 text-xs {{ request()->routeIs('dashboard') ? 'text-blue-600 font-extrabold' : 'text-slate-400 font-bold hover:text-slate-700' }}">
                <i class="fa-solid fa-house text-base mb-0.5"></i>
                <span class="text-[10px]">{{ __('Home') }}</span>
            </a>

            <!-- 2. Ceklis -->
            <a href="{{ route('checklists.index') }}" class="flex flex-col items-center py-1 px-2.5 text-xs {{ request()->routeIs('checklists.*') ? 'text-emerald-600 font-extrabold' : 'text-slate-400 font-bold hover:text-slate-700' }}">
                <i class="fa-solid fa-clipboard-check text-base mb-0.5"></i>
                <span class="text-[10px]">{{ __('Ceklis') }}</span>
            </a>

            <!-- 3. SCAN QR (TOMBOL TENGAH BESAR MENONJOL) -->
            <a href="{{ route('scan.index') }}" class="btn-press flex flex-col items-center -mt-6">
                <div class="w-13 h-13 rounded-full bg-gradient-to-tr from-blue-700 to-indigo-600 flex items-center justify-center text-white shadow-xl shadow-blue-600/40 border-3 border-white">
                    <i class="fa-solid fa-qrcode text-2xl"></i>
                </div>
                <span class="text-[10px] font-black text-blue-600 mt-0.5 tracking-wider">{{ __('SCAN') }}</span>
            </a>

            <!-- 4. Lapor Rusak -->
            <a href="{{ route('corrective.index') }}" class="flex flex-col items-center py-1 px-2.5 text-xs {{ request()->routeIs('corrective.*') || request()->routeIs('repairs.*') ? 'text-rose-600 font-extrabold' : 'text-slate-400 font-bold hover:text-slate-700' }}">
                <i class="fa-solid fa-wrench text-base mb-0.5"></i>
                <span class="text-[10px]">{{ __('Rusak') }}</span>
            </a>

            <!-- Menu Drawer -->
            <button onclick="toggleSidebar()" class="flex flex-col items-center py-1 px-2.5 text-xs text-slate-400 font-bold hover:text-slate-700">
                <i class="fa-solid fa-bars text-base mb-0.5"></i>
                <span class="text-[10px]">{{ __('Menu') }}</span>
            </button>

        </div>
    </nav>

    <!-- MODAL FOTO BUKTI / DOKUMENTASI -->
    <div id="imageModal" class="fixed inset-0 bg-black/85 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm" onclick="closeImageModal()">
        <div class="relative max-w-2xl w-full" onclick="event.stopPropagation()">
            <div class="relative rounded-2xl overflow-hidden border-2 border-white/20 bg-slate-900 flex items-center justify-center min-h-[220px]">
                <img id="modalImage" src="" alt="Dokumentasi Bukti" class="w-full max-h-[80vh] object-contain" onerror="document.getElementById('modalImageError').classList.remove('hidden'); this.classList.add('hidden');">
                <div id="modalImageError" class="hidden p-8 text-center text-slate-300 text-xs space-y-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-400 text-2xl block"></i>
                    <p class="font-bold">Foto bukti tidak dapat dimuat di pratinjau.</p>
                    <p class="text-[11px] text-slate-400">Silakan klik tombol "Buka Tab Baru" di bawah atau periksa ulang upload foto.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 mt-3 text-white">
                <p id="modalCaption" class="font-bold text-sm truncate flex-1"></p>
                <div class="flex items-center space-x-2 shrink-0">
                    <a id="modalOpenNewTab" href="#" target="_blank" rel="noopener" class="bg-blue-600 hover:bg-blue-500 text-white rounded-xl px-3 py-1.5 font-bold text-xs flex items-center space-x-1">
                        <i class="fa-solid fa-up-right-from-square"></i>
                        <span>Buka Tab Baru</span>
                    </a>
                    <button type="button" onclick="closeImageModal()" class="bg-white/20 hover:bg-white/30 text-white rounded-xl px-3 py-1.5 font-bold text-xs flex items-center space-x-1">
                        <i class="fa-solid fa-xmark"></i>
                        <span>{{ __('Tutup') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT GLOBAL -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const backdrop = document.getElementById('mobileDrawerBackdrop');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function openImageModal(src, caption) {
            const img = document.getElementById('modalImage');
            const err = document.getElementById('modalImageError');
            const link = document.getElementById('modalOpenNewTab');
            err.classList.add('hidden');
            img.classList.remove('hidden');
            img.src = src;
            if (link) link.href = src;
            document.getElementById('modalCaption').textContent = caption || 'Dokumentasi Foto Bukti';
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('modalImage').src = '';
        }
    </script>
    @stack('scripts')
</body>
</html>
