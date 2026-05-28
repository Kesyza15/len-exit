<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permit;
use Illuminate\Http\Request;

class MentorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $mentees = User::where('mentor_id', auth()->id())->get();
        $totalPending = 0;
        
        $query = Permit::with('user')
            ->whereHas('user', function($q) {
                $q->where('mentor_id', auth()->id());
            })
            ->where('status', 'pending');
        
        if ($request->filled('search_peserta')) {
            $search = $request->search_peserta;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        
        $perPage = $request->input('per_page', 5);
        $pendingPermits = $query->latest()->paginate($perPage)->withQueryString();
        
        foreach($mentees as $peserta) {
            $totalPending += $peserta->permits()->where('status', 'pending')->count();
        }
        
        return view('mentor.dashboard', compact('mentees', 'pendingPermits', 'totalPending'));
    }
}