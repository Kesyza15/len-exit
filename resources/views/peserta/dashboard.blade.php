@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <span class="bc-cur">Dashboard</span>
        </div>
        <h1 class="page-title">Dashboard <em>Peserta</em></h1>
    </div>
    @if(!$user->hasPendingPermit())
        <a href="{{ route('peserta.permits.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Ajukan Izin Baru
        </a>
    @endif
</div>

<div class="greeting-card">
    <div class="greeting-avatar">
        {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1)) }}
    </div>
    <div class="greeting-text">
        <div class="greeting-hello">Selamat datang,</div>
        <div class="greeting-name">{{ $user->name }}</div>
        <div class="greeting-meta">
            <span class="meta-pill meta-pill-navy">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Peserta Magang
            </span>
            @if($user->nomor_absensi)
                <span class="meta-pill meta-pill-red">
                    # {{ $user->nomor_absensi }}
                </span>
            @endif
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card sc-navy">
        <div class="stat-label">Total Pengajuan</div>
        <div class="stat-value">{{ $totalPermits }}</div>
        <div class="stat-sub">Semua izin</div>
    </div>
    <div class="stat-card sc-amber">
        <div class="stat-label">Diproses</div>
        <div class="stat-value">{{ $pendingCount }}</div>
        <div class="stat-sub">Menunggu</div>
    </div>
    <div class="stat-card sc-green">
        <div class="stat-label">Disetujui</div>
        <div class="stat-value">{{ $approvedCount }}</div>
        <div class="stat-sub">Selesai HCS</div>
    </div>
    <div class="stat-card sc-red">
        <div class="stat-label">Ditolak</div>
        <div class="stat-value">{{ $rejectedCount }}</div>
        <div class="stat-sub">Tidak disetujui</div>
    </div>
</div>

@if($user->hasPendingPermit())
    <div class="alert alert-warning">
        <div class="alert-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div>
            <strong>Pengajuan Sedang Diproses</strong><br>
            Anda memiliki izin yang sedang menunggu persetujuan. Harap tunggu hingga proses selesai sebelum mengajukan izin baru.
        </div>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        <div class="alert-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Izin Sedang Diproses
        </div>
        <a href="{{ route('peserta.permits.index') }}" class="link-subtle">
            Lihat semua
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
    </div>
    <div class="table-wrap">
        <table class="len-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam Keluar – Kembali</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activePermits as $permit)
                <tr>
                    <td style="white-space:nowrap;font-weight:600;color:var(--navy);">
                        {{ \Carbon\Carbon::parse($permit->tanggal)->format('d M Y') }}
                    </td>
                    <td style="white-space:nowrap;color:var(--text-mid);">
                        {{ \Carbon\Carbon::parse($permit->jam_keluar)->format('H:i') }} – {{ \Carbon\Carbon::parse($permit->jam_kembali)->format('H:i') }}
                    </td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-mid);">
                        {{ $permit->keperluan }}
                    </td>
                    <td>
                        @if($permit->status == 'pending')
                            <span class="badge badge-pending">⏳ Menunggu Mentor</span>
                        @elseif($permit->status == 'approved_mentor')
                            <span class="badge badge-mentor">✓ Menunggu HCS</span>
                        @endif
                    </td>
                    <td>
                        @if($permit->status == 'pending')
                            <span style="font-size:0.7rem;color:var(--text-soft);">Menunggu persetujuan Mentor</span>
                        @elseif($permit->status == 'approved_mentor')
                            <span style="font-size:0.7rem;color:var(--text-soft);">Menunggu persetujuan HCS</span>
                        @endif
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="td-empty">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="display:block;margin:0 auto 0.5rem;opacity:0.3;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            Tidak ada izin yang sedang diproses
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection