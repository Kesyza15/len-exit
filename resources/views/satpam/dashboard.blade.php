@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <span class="bc-cur">Verifikasi Izin</span>
        </div>
        <h1 class="page-title">Verifikasi <em>Izin Keluar</em></h1>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Verifikasi Izin Keluar
        </div>
    </div>
    <div style="padding:1.5rem;">
        <form method="POST" action="{{ route('satpam.verify') }}" id="verifyForm" novalidate>
            @csrf
            <div class="form-group">
                <label class="form-label" for="kode_unik">
                    Kode Unik Izin <span class="req">*</span>
                </label>
                <div style="position:relative;display:flex;align-items:center;">
                    <span style="position:absolute;left:14px;font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:700;color:var(--navy);letter-spacing:0.05em;">LEN-</span>
                    <input type="text"
                           id="kode_unik"
                           name="kode_unik"
                           class="form-control"
                           style="padding-left:55px;font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;"
                           placeholder="5A8F3C2D"
                           value="{{ old('kode_unik') }}"
                           autocomplete="off"
                           autofocus
                           required
                           maxlength="10"
                           oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '')">
                </div>
                <p class="form-hint">Contoh: 5A8F3C2D (cukup ketik kode setelah LEN-)</p>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                Verifikasi Izin
            </button>
        </form>
    </div>
</div>

@if(isset($permit) && $permit->status == 'approved_hcs')
<div class="card" style="margin-top:1.5rem;border-top:3px solid #2E7D32;">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar" style="background:#2E7D32;"></div>
            Hasil Verifikasi
        </div>
        <span class="badge badge-hcs" style="font-size:0.72rem;padding:4px 12px;">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
            DISETUJUI HCS
        </span>
    </div>
    <div style="padding:1.5rem;">
        <div class="alert alert-success" style="margin-bottom:1.25rem;">
            <div class="alert-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div>
                <strong>✓ Izin SAH</strong> — Peserta telah mendapatkan persetujuan penuh dari Mentor dan HCS.
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
            <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;">
                <div style="font-size:0.68rem;font-weight:700;color:var(--text-soft);letter-spacing:0.07em;text-transform:uppercase;margin-bottom:0.35rem;">Peserta</div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:800;color:var(--navy);">
                    {{ $permit->user->name }}
                </div>
                <div style="font-size:0.72rem;color:var(--text-soft);margin-top:2px;"># {{ $permit->user->nomor_absensi }}</div>
            </div>

            <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;">
                <div style="font-size:0.68rem;font-weight:700;color:var(--text-soft);letter-spacing:0.07em;text-transform:uppercase;margin-bottom:0.35rem;">Tanggal Izin</div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:800;color:var(--navy);">
                    {{ \Carbon\Carbon::parse($permit->tanggal)->format('d M Y') }}
                </div>
            </div>

            <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;">
                <div style="font-size:0.68rem;font-weight:700;color:var(--text-soft);letter-spacing:0.07em;text-transform:uppercase;margin-bottom:0.35rem;">Jam Keluar</div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:800;color:var(--navy);">
                    {{ \Carbon\Carbon::parse($permit->jam_keluar)->format('H:i') }}
                </div>
            </div>

            <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;">
                <div style="font-size:0.68rem;font-weight:700;color:var(--text-soft);letter-spacing:0.07em;text-transform:uppercase;margin-bottom:0.35rem;">Jam Kembali</div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:800;color:var(--navy);">
                    {{ \Carbon\Carbon::parse($permit->jam_kembali)->format('H:i') }}
                </div>
            </div>

            <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;grid-column:1/-1;">
                <div style="font-size:0.68rem;font-weight:700;color:var(--text-soft);letter-spacing:0.07em;text-transform:uppercase;margin-bottom:0.35rem;">Keperluan</div>
                <div style="font-size:0.875rem;color:var(--text-dark);line-height:1.55;">
                    {{ $permit->keperluan }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="card" style="margin-top:1.5rem;border-top:3px solid var(--red);">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar" style="background:var(--red);"></div>
            Hasil Verifikasi
        </div>
        <span class="badge badge-rejected" style="font-size:0.72rem;padding:4px 12px;">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            TIDAK SAH
        </span>
    </div>
    <div style="padding:1.5rem;">
        <div class="alert alert-danger" style="margin-bottom:0;">
            <div class="alert-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div>
                <strong>✗ Izin TIDAK SAH</strong><br>
                {{ session('error') }}
            </div>
        </div>
    </div>
</div>
@endif

<script>
    document.getElementById('verifyForm')?.addEventListener('submit', function(e) {
        var input = document.getElementById('kode_unik');
        if (input.value.trim().length > 0 && input.value.indexOf('LEN-') === -1) {
            input.value = 'LEN-' + input.value;
        }
    });
</script>

<style>
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: var(--red);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 16px;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s;
    }
    .btn-primary:hover {
        background: #A8212B;
        transform: translateY(-1px);
    }
    .btn-primary.btn-lg {
        height: 48px;
    }
</style>

@endsection