@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <a href="{{ route('peserta.dashboard') }}">Dashboard</a>
            <span class="bc-sep">›</span>
            <span class="bc-cur">Riwayat Izin</span>
        </div>
        <h1 class="page-title">Riwayat <em>Pengajuan Izin</em></h1>
    </div>
    <div style="display:flex;align-items:center;gap:0.75rem;">
        <a href="{{ route('peserta.dashboard') }}" class="btn btn-secondary" style="height:40px;padding:0 1rem;font-size:0.85rem;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-5v-7H9v7H4a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Dashboard
        </a>
        @if(!auth()->user()->hasPendingPermit())
            <a href="{{ route('peserta.permits.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Ajukan Izin Baru
            </a>
        @endif
    </div>
</div>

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

@if(session('error'))
    <div class="alert alert-danger">
        <div class="alert-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        {{ session('error') }}
    </div>
@endif

<div class="stats-grid" style="margin-bottom:1.5rem;">
    <div class="stat-card sc-navy">
        <div class="stat-label">Total</div>
        <div class="stat-value">{{ $permits->total() }}</div>
        <div class="stat-sub">Semua pengajuan</div>
    </div>
    <div class="stat-card sc-amber">
        <div class="stat-label">Diproses</div>
        <div class="stat-value">{{ $permits->getCollection()->whereIn('status',['pending','approved_mentor'])->count() }}</div>
        <div class="stat-sub">Menunggu</div>
    </div>
    <div class="stat-card sc-green">
        <div class="stat-label">Disetujui</div>
        <div class="stat-value">{{ $permits->getCollection()->where('status','approved_hcs')->count() }}</div>
        <div class="stat-sub">Selesai</div>
    </div>
    <div class="stat-card sc-red">
        <div class="stat-label">Ditolak</div>
        <div class="stat-value">{{ $permits->getCollection()->where('status','rejected')->count() }}</div>
        <div class="stat-sub">Tidak disetujui</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Semua Pengajuan Izin
        </div>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
            <form method="GET" action="{{ route('peserta.permits.index') }}" id="filterForm" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <select name="status_filter" class="form-control" style="height:36px;width:140px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status_filter') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved_mentor" {{ request('status_filter') == 'approved_mentor' ? 'selected' : '' }}>Disetujui Mentor</option>
                    <option value="approved_hcs" {{ request('status_filter') == 'approved_hcs' ? 'selected' : '' }}>Disetujui HCS</option>
                    <option value="rejected" {{ request('status_filter') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <select name="per_page" class="form-control" style="height:36px;width:80px;" onchange="this.form.submit()">
                    <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                </select>
                @if(request('status_filter') || request('per_page'))
                    <a href="{{ route('peserta.permits.index') }}" class="btn btn-secondary" style="height:36px;padding:0 12px;">Reset</a>
                @endif
            </form>
            <span style="font-size:0.73rem;color:var(--text-soft);">{{ $permits->total() }} data</span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="len-table">
            <thead>
                <tr>
                    <th style="width:38px;">#</th>
                    <th>Tanggal</th>
                    <th>Jam Keluar</th>
                    <th>Jam Kembali</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permits as $i => $permit)
                <tr>
                    <td style="color:var(--text-soft);font-size:0.75rem;">{{ $permits->firstItem() + $i }}</td>
                    <td style="white-space:nowrap;font-weight:600;color:var(--navy);">
                        {{ \Carbon\Carbon::parse($permit->tanggal)->format('d M Y') }}
                    </td>
                    <td style="white-space:nowrap;color:var(--text-mid);">{{ $permit->jam_keluar }}</td>
                    <td style="white-space:nowrap;color:var(--text-mid);">{{ $permit->jam_kembali }}</td>
                    <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-mid);" title="{{ $permit->keperluan }}">
                        {{ $permit->keperluan }}
                    </td>
                    <td>
                        @if($permit->status == 'pending')
                            <span class="badge badge-pending">⏳ Pending</span>
                        @elseif($permit->status == 'approved_mentor')
                            <span class="badge badge-mentor">✓ Mentor</span>
                        @elseif($permit->status == 'approved_hcs')
                            <span class="badge badge-hcs">✓ Disetujui HCS</span>
                        @elseif($permit->status == 'rejected')
                            <span class="badge badge-rejected">✕ Ditolak</span>
                        @endif
                    </td>
                    <td>
                        @if($permit->status == 'approved_hcs')
                            <a href="{{ route('peserta.permits.download', $permit) }}" class="btn btn-dl">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                PDF
                            </a>
                        @else
                            <span style="color:var(--border-mid);">—</span>
                        @endif
                    </td>
                <tr>
                @empty
                    <tr>
                        <td colspan="7" class="td-empty">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="display:block;margin:0 auto 0.5rem;opacity:0.25;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                            Belum ada pengajuan izin.<br>
                            <a href="{{ route('peserta.permits.create') }}" class="link-subtle" style="margin-top:0.25rem;display:inline-flex;">
                                Buat pengajuan pertama Anda →
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($permits->hasPages())
        <div class="pagination-wrap">
            {{ $permits->links('vendor.pagination.len') }}
        </div>
    @endif
</div>

<script>
    document.getElementById('filterForm').querySelectorAll('select').forEach(function(el) {
        el.addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>

@endsection