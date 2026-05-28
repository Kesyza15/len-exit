<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PermitController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->permits();

        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        $perPage = $request->input('per_page', 5);
        $permits = $query->latest()->paginate($perPage)->withQueryString();
        
        return view('peserta.permits.index', compact('permits'));
    }

    public function create()
    {
        if (Auth::user()->hasPendingPermit()) {
            return redirect()->route('peserta.dashboard')
                ->with('error', 'Anda masih memiliki pengajuan izin yang belum selesai.');
        }
        return view('peserta.permits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_keluar' => 'required',
            'jam_kembali' => 'required|after:jam_keluar',
            'keperluan' => 'required|min:5',
        ]);

        if (Auth::user()->hasPendingPermit()) {
            return back()->with('error', 'Tidak bisa mengajukan karena masih ada pengajuan aktif.');
        }

        DB::transaction(function () use ($request) {
            Permit::create([
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'jam_keluar' => $request->jam_keluar,
                'jam_kembali' => $request->jam_kembali,
                'keperluan' => $request->keperluan,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('peserta.permits.index')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    public function download(Permit $permit)
    {
        if ($permit->user_id !== Auth::id() || $permit->status !== 'approved_hcs') {
            abort(403);
        }
        $pdf = Pdf::loadView('pdf.bukti_izin', compact('permit'));
        return $pdf->download('izin_'.$permit->kode_unik.'.pdf');
    }

    public function approveByMentor(Permit $permit, Request $request)
    {
        if (Auth::user()->role !== 'mentor' || $permit->user->mentor_id !== Auth::id()) {
            abort(403);
        }

        $permit->update([
            'status' => 'approved_mentor',
            'approved_by_mentor' => Auth::id(),
            'approved_mentor_at' => now(),
        ]);

        return back()->with('success', 'Izin disetujui, menunggu approval HCS.');
    }

    public function rejectByMentor(Permit $permit, Request $request)
    {
        if (Auth::user()->role !== 'mentor' || $permit->user->mentor_id !== Auth::id()) {
            abort(403);
        }

        $permit->update([
            'status' => 'rejected',
        ]);

        return back()->with('error', 'Izin ditolak.');
    }

    public function approveByHcs(Permit $permit, Request $request)
    {
        if (Auth::user()->role !== 'hcs') abort(403);
        if ($permit->status !== 'approved_mentor') {
            return back()->with('error', 'Izin belum disetujui mentor.');
        }

        DB::transaction(function () use ($permit) {
            do {
                $code = 'LEN-'.strtoupper(substr(md5(uniqid()), 0, 10));
            } while (Permit::where('kode_unik', $code)->exists());

            $permit->update([
                'status' => 'approved_hcs',
                'kode_unik' => $code,
                'approved_by_hcs' => Auth::id(),
                'approved_hcs_at' => now(),
            ]);
        });

        return back()->with('success', "Izin final disetujui. Kode unik: {$permit->kode_unik}");
    }

    public function rejectByHcs(Permit $permit, Request $request)
    {
        if (Auth::user()->role !== 'hcs') abort(403);

        $permit->update([
            'status' => 'rejected',
        ]);

        return back()->with('error', 'Izin ditolak oleh HCS.');
    }
}