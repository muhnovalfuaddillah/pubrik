<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login Engineering - PT. CANADA GREEN GATE</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-press:active { transform: scale(0.98); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-850 to-indigo-950 text-slate-100 min-h-screen flex flex-col justify-between antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Top Header Bar -->
    <header class="w-full px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-md">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="font-black text-xs text-white tracking-wider block">PT. CANADA GREEN GATE</span>
                <span class="block text-[10px] text-emerald-400 font-extrabold tracking-widest uppercase">ENGINEERING DEPT</span>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-right hidden sm:block">
                <span class="text-xs text-slate-400 font-semibold">{{ __('Sistem Monitoring & Maintenance 100 Mesin Pabrik') }}</span>
                <span class="text-[10px] text-emerald-400 font-bold block">{{ __('4 Divisi') }} {{ __('Operasional') }}</span>
            </div>
            <!-- Language Switcher (Bilingual EN / ID Toggle) -->
            <div class="inline-flex items-center rounded-xl bg-slate-800 p-0.5 border border-slate-700 text-xs font-bold shrink-0" title="Switch Language / Ganti Bahasa">
                <a href="{{ route('lang.switch', 'id') }}" class="px-2.5 py-1 rounded-lg transition-all flex items-center gap-1 {{ app()->getLocale() == 'id' ? 'bg-slate-900 text-white shadow-xs font-black border border-slate-600' : 'text-slate-400 hover:text-white' }}">
                    <span>🇮🇩</span>
                    <span class="text-[11px]">ID</span>
                </a>
                <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-lg transition-all flex items-center gap-1 {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white shadow-xs font-black' : 'text-slate-400 hover:text-blue-300' }}">
                    <span>🇬🇧</span>
                    <span class="text-[11px]">EN</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="w-full max-w-5xl mx-auto px-4 py-6 flex-1 flex flex-col justify-center">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Kolom Kiri: Branding & Informasi Sistem -->
            <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Portal Autentikasi Resmi Teknisi</span>
                </div>

                <div class="space-y-2">
                    <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                        Engineering CMMS <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-sky-400">
                            Monitoring Pabrik
                        </span>
                    </h1>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Masuk untuk mencatat checklist mesin harian, memantau corrective breakdown, jadwal preventive, work order project, serta riwayat QR mesin di 4 divisi pabrik.
                    </p>
                </div>

                <!-- 4 Divisi Badges -->
                <div class="grid grid-cols-2 gap-2.5 pt-2 max-w-md mx-auto lg:mx-0 text-left">
                    <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/80 flex items-center space-x-2.5">
                        <div class="w-7 h-7 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-xs shrink-0 font-bold">
                            <i class="fa-solid fa-soap"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="font-extrabold text-xs text-white block truncate">Saponification</span>
                            <span class="text-[10px] text-slate-400 block truncate">52 Mesin Pengolahan</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/80 flex items-center space-x-2.5">
                        <div class="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xs shrink-0 font-bold">
                            <i class="fa-solid fa-boxes-packing"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="font-extrabold text-xs text-white block truncate">Packing Line</span>
                            <span class="text-[10px] text-slate-400 block truncate">34 Mesin Wrapping & Box</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/80 flex items-center space-x-2.5">
                        <div class="w-7 h-7 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center text-xs shrink-0 font-bold">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="font-extrabold text-xs text-white block truncate">Kalibrasi</span>
                            <span class="text-[10px] text-slate-400 block truncate">Timbangan & Sensor</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/80 flex items-center space-x-2.5">
                        <div class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs shrink-0 font-bold">
                            <i class="fa-solid fa-helmet-safety"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="font-extrabold text-xs text-white block truncate">Tim Project</span>
                            <span class="text-[10px] text-slate-400 block truncate">Bangunan, Las & Pintu</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Card Form Login -->
            <div class="lg:col-span-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-2xl text-slate-900 border border-slate-100">
                    
                    <div class="mb-6">
                        <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ __('Masuk ke Akun Anda') }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ __('Masukkan kredensial login Anda untuk melanjutkan ke sistem monitoring mesin pabrik.') }}</p>
                    </div>

                    <!-- Notifikasi Pesan Flash -->
                    @if(session('error'))
                        <div class="mb-4 bg-rose-50 border-2 border-rose-300 text-rose-800 p-3.5 rounded-2xl text-xs font-bold flex items-center space-x-2">
                            <i class="fa-solid fa-triangle-exclamation text-rose-600 text-sm shrink-0"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mb-4 bg-emerald-50 border-2 border-emerald-300 text-emerald-800 p-3.5 rounded-2xl text-xs font-bold flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm shrink-0"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(isset($errors) && $errors->any())
                        <div class="mb-4 bg-rose-50 border-2 border-rose-300 text-rose-800 p-3.5 rounded-2xl text-xs font-bold">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- Input Username / Email -->
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                {{ __('Username / ID Teknisi') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <input type="text" id="loginInput" name="login" value="{{ old('login') }}" required autofocus placeholder="username / email" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                            </div>
                        </div>

                        <!-- Input Password -->
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                {{ __('Kata Sandi') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <input type="password" id="passwordInput" name="password" required placeholder="••••••••" class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                                <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="passwordEye" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between text-xs">
                            <label class="flex items-center space-x-2 cursor-pointer select-none">
                                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-slate-600 font-bold">{{ __('Ingat Saya') }}</span>
                            </label>
                            <span class="text-slate-400 text-[11px]">2 {{ __('Jam') }}</span>
                        </div>

                        <!-- Tombol Masuk -->
                        <button type="submit" class="btn-press w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-black text-xs uppercase tracking-wider shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-right-to-bracket text-sm"></i>
                            <span>{{ __('Masuk ke Akun') }}</span>
                        </button>
                    </form>

                    <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                        <span class="text-[11px] text-slate-400 font-semibold">
                            Gunakan kredensial resmi yang telah diberikan oleh Administrator Engineering.
                        </span>
                    </div>

                </div>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full py-4 text-center text-xs text-slate-500">
        <span>&copy; {{ date('Y') }} PT. CANADA GREEN GATE &bull; Engineering Department. Hak Cipta Dilindungi.</span>
    </footer>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('passwordEye');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
