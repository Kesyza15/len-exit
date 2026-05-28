<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use Illuminate\Http\Request;

class SatpamDashboardController extends Controller
{
    public function index()
    {
        return view('satpam.dashboard');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'kode_unik' => 'required|string'
        ]);

        $kode = $request->kode_unik;
        
        if (!str_starts_with($kode, 'LEN-')) {
            $kode = 'LEN-' . $kode;
        }

        $permit = Permit::where('kode_unik', $kode)
                        ->with('user')
                        ->first();

        if (!$permit || $permit->status !== 'approved_hcs') {
            return redirect()->route('satpam.dashboard')
                           ->with('error', 'Kode tidak valid atau izin belum disetujui HCS.');
        }

        return view('satpam.dashboard', compact('permit'));
    }
}