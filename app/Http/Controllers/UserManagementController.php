<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $users = User::where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}")
                ->limit(10)
                ->get(['id', 'name', 'email']);
            return response()->json($users);
        }

        $query = User::with('mentor');

        if ($request->filled('role_filter')) {
            $query->where('role', $request->role_filter);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('per_page', 5);
        $users = $query->orderBy('role')->orderBy('name')->paginate($perPage)->withQueryString();
        $mentors = User::where('role', 'mentor')->get();
        
        return view('hcs.users', compact('users', 'mentors'));
    }

    private function generateNomorAbsensi()
    {
        $lastUser = User::where('role', 'peserta')
            ->whereNotNull('nomor_absensi')
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastUser || !$lastUser->nomor_absensi) {
            return 'P00001';
        }

        $lastNumber = (int) substr($lastUser->nomor_absensi, 1);
        $newNumber = $lastNumber + 1;
        return 'P' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:peserta,mentor,satpam',
            'mentor_id' => 'required_if:role,peserta|exists:users,id',
            'instansi' => 'required_if:role,peserta|nullable|string|max:100',
            'password' => 'required|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'mentor_id' => $request->mentor_id,
            'instansi' => $request->instansi,
        ];

        if ($request->role === 'peserta') {
            $data['nomor_absensi'] = $this->generateNomorAbsensi();
        }

        User::create($data);

        return redirect()->route('hcs.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $mentors = User::where('role', 'mentor')->get();
        return view('hcs.edit_user', compact('user', 'mentors'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:peserta,mentor,satpam',
            'mentor_id' => 'required_if:role,peserta|exists:users,id',
            'instansi' => 'nullable|string|max:100',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'mentor_id' => $request->mentor_id,
            'instansi' => $request->instansi,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->role !== 'peserta') {
            $data['nomor_absensi'] = null;
        }

        $user->update($data);

        return redirect()->route('hcs.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus diri sendiri.');
        }
        $user->delete();
        return back()->with('success', 'User dihapus.');
    }
}