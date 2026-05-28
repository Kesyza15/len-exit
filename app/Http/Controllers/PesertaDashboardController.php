<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permit;
use Illuminate\Http\Request;

class PesertaDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $activePermits = $user->permits()
            ->whereIn('status', ['pending', 'approved_mentor'])
            ->latest()
            ->get();
        
        $totalPermits = $user->permits()->count();
        $pendingCount = $user->permits()->whereIn('status', ['pending', 'approved_mentor'])->count();
        $approvedCount = $user->permits()->where('status', 'approved_hcs')->count();
        $rejectedCount = $user->permits()->where('status', 'rejected')->count();
        
        return view('peserta.dashboard', compact('user', 'activePermits', 'totalPermits', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }
}