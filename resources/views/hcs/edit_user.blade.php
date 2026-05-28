@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <a href="{{ route('hcs.dashboard') }}">Dashboard</a>
            <span class="bc-sep">›</span>
            <a href="{{ route('hcs.users.index') }}">Kelola Pengguna</a>
            <span class="bc-sep">›</span>
            <span class="bc-cur">Edit Pengguna</span>
        </div>
        <h1 class="page-title">Edit <em>Pengguna</em></h1>
    </div>
</div>

<div style="max-width:680px;">

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="alert-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div>
                <strong>Terdapat kesalahan:</strong>
                <ul style="margin:0.35rem 0 0 1rem;padding:0;">
                    @foreach($errors->all() as $error)
                        <li style="font-size:0.83rem;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="
                    width:40px;height:40px;border-radius:50%;
                    background:var(--navy-pale);border:2px solid var(--navy-border);
                    display:flex;align-items:center;justify-content:center;
                    font-family:'Barlow Condensed',sans-serif;font-size:0.9rem;
                    font-weight:800;color:var(--navy);flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1)) }}
                </div>
                <div>
                    <div class="card-title" style="margin:0;">
                        <div class="card-title-bar"></div>
                        Edit Data Pengguna
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-soft);margin-top:2px;">{{ $user->name }} · {{ $user->email }}</div>
                </div>
            </div>
        </div>

        <div style="padding:1.5rem;">
            <form method="POST" action="{{ route('hcs.users.update', $user) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control {{ $errors->has('name') ? 'is-error' : '' }}"
                               value="{{ old('name', $user->name) }}"
                               required>
                        @error('name')
                            <p class="form-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email"
                               name="email"
                               class="form-control {{ $errors->has('email') ? 'is-error' : '' }}"
                               value="{{ old('email', $user->email) }}"
                               required>
                        @error('email')
                            <p class="form-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role <span class="req">*</span></label>
                        <select name="role" class="form-control {{ $errors->has('role') ? 'is-error' : '' }}" required>
                            <option value="peserta" {{ old('role', $user->role) == 'peserta' ? 'selected' : '' }}>Peserta Magang</option>
                            <option value="mentor"  {{ old('role', $user->role) == 'mentor'  ? 'selected' : '' }}>Mentor</option>
                            <option value="satpam"  {{ old('role', $user->role) == 'satpam'  ? 'selected' : '' }}>Satpam</option>
                        </select>
                        @error('role')
                            <p class="form-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Absensi <span style="color:var(--text-soft);font-size:0.68rem;letter-spacing:0;">(khusus Peserta)</span></label>
                        <input type="text"
                               name="nomor_absensi"
                               class="form-control"
                               value="{{ old('nomor_absensi', $user->nomor_absensi) }}"
                               placeholder="cth. 001">
                        <p class="form-hint">Kosongkan jika bukan peserta</p>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Password Baru <span style="color:var(--text-soft);font-size:0.68rem;letter-spacing:0;">(kosongkan jika tidak diubah)</span></label>
                        <input type="password"
                               name="password"
                               class="form-control {{ $errors->has('password') ? 'is-error' : '' }}"
                               placeholder="Minimal 6 karakter">
                        @error('password')
                            <p class="form-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;padding-top:0.75rem;border-top:1px solid var(--border);margin-top:0.25rem;">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('hcs.users.index') }}" class="btn btn-secondary btn-lg">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
