<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\User;
use App\Models\Repair;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak: Hanya Administrator yang memiliki wewenang ke Pengaturan Sistem.');
        }

        $totalMachines = Machine::count();
        $totalUsers = User::count();
        $totalRepairs = Repair::count();
        $totalLogs = ActivityLog::count();

        return view('settings.index', compact('totalMachines', 'totalUsers', 'totalRepairs', 'totalLogs'));
    }
}
