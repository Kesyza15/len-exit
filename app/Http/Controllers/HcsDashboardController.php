<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use App\Models\User;
use Illuminate\Http\Request;

class HcsDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalPeserta = User::where('role', 'peserta')->count();
        $totalMentor = User::where('role', 'mentor')->count();
        $totalIzin = Permit::count();

        $query = Permit::with('user')->where('status', 'approved_mentor');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('search_peserta')) {
            $search = $request->search_peserta;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'peserta_asc':
                    $query->orderBy('user_id', 'asc');
                    break;
                case 'peserta_desc':
                    $query->orderBy('user_id', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $perPage = $request->input('per_page', 5);
        $permits = $query->paginate($perPage)->withQueryString();
        $pendingHcs = $query->count();

        return view('hcs.dashboard', compact('totalPeserta', 'totalMentor', 'pendingHcs', 'totalIzin', 'permits'));
    }
}