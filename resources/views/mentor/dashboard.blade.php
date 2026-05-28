@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <span class="bc-cur">Dashboard</span>
        </div>
        <h1 class="page-title">Dashboard <em>Mentor</em></h1>
    </div>
</div>

<div class="stats-grid" style="margin-bottom:1.5rem;">
    <div class="stat-card sc-navy">
        <div class="stat-label">Total Bimbingan</div>
        <div class="stat-value">{{ $mentees->count() }}</div>
        <div class="stat-sub">Peserta magang</div>
    </div>
    <div class="stat-card sc-amber">
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $totalPending }}</div>
        <div class="stat-sub">Perlu diproses</div>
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

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Izin Menunggu Persetujuan
        </div>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
            <form method="GET" action="{{ route('mentor.dashboard') }}" id="filterForm" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="search_peserta" id="searchPeserta" class="form-control" style="height:36px;width:200px;" placeholder="Cari nama peserta..." value="{{ request('search_peserta') }}" autocomplete="off">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <select name="per_page" class="form-control" style="height:36px;width:80px;" onchange="this.form.submit()">
                        <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
                @if(request('search_peserta') || request('per_page'))
                    <a href="{{ route('mentor.dashboard') }}" class="btn btn-secondary" style="height:36px;padding:0 12px;">Reset</a>
                @endif
            </form>
            <span style="font-size:0.73rem;color:var(--text-soft);">{{ $pendingPermits->total() }} pengajuan</span>
        </div>
    </div>

    @if($pendingPermits->isEmpty())
        <div style="padding:3rem;text-align:center;color:var(--text-soft);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="display:block;margin:0 auto 0.75rem;opacity:0.3;">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
            <h3 style="margin-bottom:0.5rem;color:var(--text-mid);">Tidak Ada Pengajuan Izin</h3>
            <p style="font-size:0.85rem;">Semua pengajuan izin dari peserta bimbingan sudah diproses.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="len-table">
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Tanggal</th>
                        <th>Jam Keluar</th>
                        <th>Jam Kembali</th>
                        <th>Keperluan</th>
                        <th style="min-width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingPermits as $permit)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:var(--navy-pale);border:1.5px solid var(--navy-border);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:0.7rem;font-weight:800;color:var(--navy);flex-shrink:0;">
                                    {{ strtoupper(substr($permit->user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $permit->user->name)[1] ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;color:var(--navy);font-size:0.85rem;">{{ $permit->user->name }}</div>
                                    @if($permit->user->nomor_absensi)
                                        <div style="font-size:0.65rem;color:var(--text-soft);"># {{ $permit->user->nomor_absensi }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="white-space:nowrap;font-weight:600;color:var(--navy);">
                            {{ \Carbon\Carbon::parse($permit->tanggal)->format('d M Y') }}
                        </td>
                        <td style="white-space:nowrap;color:var(--text-mid);">
                            {{ $permit->jam_keluar }}
                        </td>
                        <td style="white-space:nowrap;color:var(--text-mid);">
                            {{ $permit->jam_kembali }}
                        </td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-mid);" title="{{ $permit->keperluan }}">
                            {{ $permit->keperluan }}
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <form method="POST" action="{{ route('mentor.permits.approve', $permit) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-approve">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('mentor.permits.reject', $permit) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menolak izin ini?')">
                                    @csrf
                                    <button type="submit" class="btn-reject">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <line x1="18" y1="6" x2="6" y2="18"/>
                                            <line x1="6" y1="6" x2="18" y2="18"/>
                                        </svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($pendingPermits->hasPages())
            <div class="pagination-wrap">
                {{ $pendingPermits->appends(request()->query())->links('vendor.pagination.len') }}
            </div>
        @endif
    @endif
</div>

<script>
    var searchInput = document.getElementById('searchPeserta');
    var filterForm = document.getElementById('filterForm');
    
    if (searchInput) {
        var searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                filterForm.submit();
            }, 500);
        });
    }
</script>

<style>
    .btn-approve {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        background: #F0FDF4;
        color: #166534;
        border: 1.5px solid #BBF7D0;
        border-radius: 8px;
        font-family: 'Barlow', sans-serif;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s;
    }
    .btn-approve:hover {
        background: #DCFCE7;
        border-color: #86EFAC;
        transform: translateY(-1px);
    }
    .btn-reject {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        background: var(--red-pale);
        color: var(--red);
        border: 1.5px solid var(--red-border);
        border-radius: 8px;
        font-family: 'Barlow', sans-serif;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s;
    }
    .btn-reject:hover {
        background: #FAD7D8;
        border-color: var(--red-soft);
        transform: translateY(-1px);
    }
    @media (max-width: 768px) {
        .btn-approve, .btn-reject {
            padding: 5px 12px;
            font-size: 0.7rem;
        }
    }
</style>

@endsection