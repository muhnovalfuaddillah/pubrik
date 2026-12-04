<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('login'));
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Check if user exists
        $user = User::where($fieldType, $loginInput)->first();

        if (!$user) {
            return back()->withInput($request->only('login', 'remember'))
                ->with('error', "Akun dengan {$fieldType} '{$loginInput}' tidak ditemukan dalam sistem.");
        }

        // Check active status
        if (!$user->is_active) {
            return back()->withInput($request->only('login'))
                ->with('error', "Akun '{$user->name}' saat ini berstatus NON-AKTIF. Silakan hubungi Administrator Engineering.");
        }

        $remember = $request->boolean('remember');

        // Attempt login
        if (Auth::attempt([$fieldType => $loginInput, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();

            // Record last login
            $user->update(['last_login_at' => Carbon::now()]);

            // Audit Trail Log
            ActivityLog::create([
                'user_id' => $user->id,
                'action_type' => 'user_login',
                'description' => "Personel {$user->name} ({$user->position}) berhasil login ke sistem.",
            ]);

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()->withInput($request->only('login', 'remember'))
            ->with('error', 'Password yang Anda masukkan salah. Silakan coba kembali.');
    }

    public function logout(Request $request)
    {
        if ($user = Auth::user()) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action_type' => 'user_logout',
                'description' => "Personel {$user->name} logout dari sistem.",
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
