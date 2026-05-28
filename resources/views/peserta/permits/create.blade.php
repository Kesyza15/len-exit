@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <a href="{{ route('peserta.dashboard') }}">Dashboard</a>
            <span class="bc-sep">›</span>
            <a href="{{ route('peserta.permits.index') }}">Riwayat Izin</a>
            <span class="bc-sep">›</span>
            <span class="bc-cur">Ajukan Izin Baru</span>
        </div>
        <h1 class="page-title">Ajukan <em>Izin Keluar</em></h1>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Form Pengajuan Izin Keluar Sementara
        </div>
    </div>
    <div style="padding:1.5rem;">
        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:1.5rem;">
                <div class="alert-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <div>
                    <strong>Terdapat kesalahan pada form:</strong>
                    <ul style="margin:0.35rem 0 0 1rem;padding:0;">
                        @foreach($errors->all() as $error)
                            <li style="font-size:0.83rem;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('peserta.permits.store') }}" novalidate>
            @csrf

            <div class="form-group">
                <label class="form-label" for="tanggal">
                    Tanggal Izin <span class="req">*</span>
                </label>
                <input type="date"
                       id="tanggal"
                       name="tanggal"
                       class="form-control {{ $errors->has('tanggal') ? 'is-error' : '' }}"
                       value="{{ old('tanggal') }}"
                       min="{{ date('Y-m-d') }}"
                       required>
                @error('tanggal')
                    <p class="form-error">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                @enderror
                <p class="form-hint">Minimal tanggal hari ini</p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="jam_keluar">
                        Jam Keluar <span class="req">*</span>
                    </label>
                    <input type="time"
                           id="jam_keluar"
                           name="jam_keluar"
                           class="form-control {{ $errors->has('jam_keluar') ? 'is-error' : '' }}"
                           value="{{ old('jam_keluar') }}"
                           required>
                    @error('jam_keluar')
                        <p class="form-error">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jam_kembali">
                        Jam Kembali <span class="req">*</span>
                    </label>
                    <input type="time"
                           id="jam_kembali"
                           name="jam_kembali"
                           class="form-control {{ $errors->has('jam_kembali') ? 'is-error' : '' }}"
                           value="{{ old('jam_kembali') }}"
                           required>
                    @error('jam_kembali')
                        <p class="form-error">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="form-hint">Harus lebih dari jam keluar</p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="keperluan">
                    Keperluan / Alasan <span class="req">*</span>
                </label>
                <textarea id="keperluan"
                          name="keperluan"
                          class="form-control {{ $errors->has('keperluan') ? 'is-error' : '' }}"
                          rows="4"
                          placeholder="Jelaskan keperluan izin keluar Anda secara singkat dan jelas..."
                          required>{{ old('keperluan') }}</textarea>
                @error('keperluan')
                    <p class="form-error">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                @enderror
                <p class="form-hint">Minimal 10 karakter</p>
            </div>

            <div class="info-box" style="margin-bottom:1.5rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>
                    Pengajuan akan diproses oleh <strong>Mentor</strong> terlebih dahulu, lalu diteruskan ke <strong>HCS</strong> untuk persetujuan akhir. Surat izin dapat diunduh setelah disetujui HCS.
                </span>
            </div>

            <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    Kirim Pengajuan
                </button>
                <a href="{{ route('peserta.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<style>
    @media (min-width: 1200px) {
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .form-row {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
    }
</style>

@endsection