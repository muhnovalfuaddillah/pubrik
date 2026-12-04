<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        $machines = Machine::select('id', 'code', 'name', 'location', 'production_area', 'qr_token')
            ->orderBy('id', 'asc')
            ->get();
        return view('scan.index', compact('machines'));
    }

    public function resolveManual(Request $request)
    {
        $token = $request->input('token') ?? $request->input('code') ?? $request->input('q');
        return $this->resolve($request, $token);
    }

    public function resolve(Request $request, $token = null)
    {
        $raw = trim($token ?? $request->input('token', ''));

        if (empty($raw)) {
            return redirect()->route('scan.index')
                ->with('error', 'Silakan masukkan kode mesin atau pindai QR Code.');
        }

        // Ekstraksi token jika input berupa URL lengkap (misal http://.../scan/TOKEN)
        $cleanToken = $raw;
        if (str_contains($raw, '/scan/')) {
            $parts = explode('/scan/', $raw);
            $lastPart = end($parts);
            $cleanToken = explode('?', $lastPart)[0];
            $cleanToken = explode('#', $cleanToken)[0];
        } elseif (str_contains($raw, '/machines/')) {
            $parts = explode('/machines/', $raw);
            $lastPart = end($parts);
            $cleanToken = explode('?', $lastPart)[0];
            $cleanToken = explode('#', $cleanToken)[0];
        } elseif (str_contains($raw, '/')) {
            $parts = array_filter(explode('/', $raw));
            $cleanToken = end($parts);
        }

        $cleanToken = urldecode(trim($cleanToken));

        // 1. Pencarian Eksak berdasarkan qr_token, code, id, serial_number, machine_number
        $machine = Machine::where('qr_token', $cleanToken)
            ->orWhere('code', $cleanToken)
            ->orWhere('code', str_replace(' ', '', $cleanToken))
            ->orWhere('code', strtoupper($cleanToken))
            ->orWhere('id', is_numeric($cleanToken) ? (int)$cleanToken : 0)
            ->orWhere('serial_number', $cleanToken)
            ->orWhere('machine_number', $cleanToken)
            ->first();

        // 2. Jika tidak ditemukan, coba cari dengan pencarian parsial / LIKE
        if (!$machine) {
            $machine = Machine::where('code', 'like', '%' . $cleanToken . '%')
                ->orWhere('qr_token', 'like', '%' . $cleanToken . '%')
                ->orWhere('name', 'like', '%' . $cleanToken . '%')
                ->first();
        }

        if (!$machine) {
            return redirect()->route('scan.index')
                ->with('error', "QR Code / Kode Mesin '{$raw}' tidak ditemukan dalam database pabrik. Silakan cek kembali atau pilih dari daftar di bawah.");
        }

        // Tandai bahwa akses berasal dari QR Scanner
        session()->flash('from_qr_scan', true);

        return redirect()->route('machines.show', ['machine' => $machine->id, 'from_qr' => 1])
            ->with('success', "Mesin {$machine->name} ({$machine->code}) berhasil terverifikasi via QR Scanner!");
    }
}
