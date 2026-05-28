@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <span class="bc-cur">Dashboard</span>
        </div>
        <h1 class="page-title">Dashboard <em>HCS</em></h1>
    </div>
    <a href="{{ route('hcs.users.index') }}" class="btn btn-secondary" style="height:40px;padding:0 1rem;font-size:0.85rem;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
        </svg>
        Kelola Pengguna
    </a>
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
        <div class="stat-label">Total Peserta</div>
        <div class="stat-value">{{ $totalPeserta }}</div>
        <div class="stat-sub">Peserta magang</div>
    </div>
    <div class="stat-card sc-green">
        <div class="stat-label">Total Mentor</div>
        <div class="stat-value">{{ $totalMentor }}</div>
        <div class="stat-sub">Mentor aktif</div>
    </div>
    <div class="stat-card sc-amber">
        <div class="stat-label">Menunggu HCS</div>
        <div class="stat-value">{{ $pendingHcs }}</div>
        <div class="stat-sub">Perlu diproses</div>
    </div>
    <div class="stat-card" style="border-top-color:var(--navy-mid);">
        <div class="stat-label">Total Izin</div>
        <div class="stat-value" style="color:var(--navy-mid);">{{ $totalIzin }}</div>
        <div class="stat-sub">Semua aktivitas</div>
    </div>
</div>

@if($pendingHcs > 0)
    <div class="alert alert-warning" style="margin-bottom:1.5rem;">
        <div class="alert-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div>
            Terdapat <strong>{{ $pendingHcs }} pengajuan izin</strong> yang menunggu persetujuan Anda.
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Izin Menunggu Persetujuan HCS
        </div>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
            <form method="GET" action="{{ route('hcs.dashboard') }}" id="filterForm" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div class="form-group" style="margin-bottom:0;">
                    <input type="date" name="tanggal_mulai" class="form-control" style="height:36px;width:140px;" placeholder="Mulai" value="{{ request('tanggal_mulai') }}" onchange="this.form.submit()">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="date" name="tanggal_akhir" class="form-control" style="height:36px;width:140px;" placeholder="Akhir" value="{{ request('tanggal_akhir') }}" onchange="this.form.submit()">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <select name="per_page" class="form-control" style="height:36px;width:80px;" onchange="this.form.submit()">
                        <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;position:relative;">
                    <input type="text" name="search_peserta" id="searchPeserta" class="form-control" style="height:36px;width:200px;" placeholder="Cari nama peserta..." value="{{ request('search_peserta') }}" autocomplete="off">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <select name="sort" class="form-control" style="height:36px;width:120px;" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="peserta_asc" {{ request('sort') == 'peserta_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="peserta_desc" {{ request('sort') == 'peserta_desc' ? 'selected' : '' }}>Nama Z-A</option>
                    </select>
                </div>
                @if(request('tanggal_mulai') || request('tanggal_akhir') || request('search_peserta') || request('sort') || request('per_page'))
                    <a href="{{ route('hcs.dashboard') }}" class="btn btn-secondary" style="height:36px;padding:0 12px;">Reset</a>
                @endif
            </form>
            <span style="font-size:0.73rem;color:var(--text-soft);">{{ $permits->total() }} pengajuan</span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="len-table">
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Tanggal</th>
                    <th>Jam Keluar – Kembali</th>
                    <th>Keperluan</th>
                    <th style="min-width:260px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permits as $permit)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:var(--navy-pale);border:1.5px solid var(--navy-border);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:0.75rem;font-weight:800;color:var(--navy);flex-shrink:0;">
                                {{ strtoupper(substr($permit->user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $permit->user->name)[1] ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--navy);font-size:0.85rem;line-height:1.2;">{{ $permit->user->name }}</div>
                                @if($permit->user->nomor_absensi)
                                    <div style="font-size:0.68rem;color:var(--text-soft);"># {{ $permit->user->nomor_absensi }}</div>
                                @endif
                                @if($permit->user->instansi)
                                    <div style="font-size:0.65rem;color:var(--text-soft);">{{ $permit->user->instansi }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="white-space:nowrap;font-weight:600;color:var(--navy);">
                        {{ \Carbon\Carbon::parse($permit->tanggal)->format('d M Y') }}
                    </td>
                    <td style="white-space:nowrap;color:var(--text-mid);">
                        {{ $permit->jam_keluar }} – {{ $permit->jam_kembali }}
                    </td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-mid);" title="{{ $permit->keperluan }}">
                        {{ $permit->keperluan }}
                    </td>
                    <td>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <form method="POST" action="{{ route('hcs.permits.approve', $permit) }}" style="display:flex;align-items:center;gap:6px;">
                                @csrf
                                <input type="text" name="alasan" placeholder="Catatan (opsional)" class="action-input">
                                <button type="submit" class="action-btn action-btn-approve">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('hcs.permits.reject', $permit) }}" style="display:flex;align-items:center;gap:6px;">
                                @csrf
                                <input type="text" name="alasan" placeholder="Alasan penolakan" class="action-input" required>
                                <button type="submit" class="action-btn action-btn-reject">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"/>
                                        <line x1="6" y1="6" x2="18" y2="18"/>
                                    </svg>
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="td-empty">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="display:block;margin:0 auto 0.5rem;opacity:0.25;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            Tidak ada pengajuan yang menunggu persetujuan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $permits->links('vendor.pagination.len') }}
    </div>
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
    .action-input {
        flex: 1;
        height: 32px;
        padding: 0 10px;
        font-family: 'Barlow', sans-serif;
        font-size: 0.78rem;
        color: var(--text-dark);
        background: var(--white);
        border: 1.5px solid var(--border);
        border-radius: 7px;
        outline: none;
        min-width: 0;
        transition: border-color 0.18s, box-shadow 0.18s;
    }
    .action-input:focus {
        border-color: var(--navy-mid);
        box-shadow: 0 0 0 3px rgba(26,43,109,0.08);
    }
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 32px;
        padding: 0 12px;
        border-radius: 7px;
        font-family: 'Barlow', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s;
    }
    .action-btn:active { transform: scale(0.96); }
    .action-btn-approve {
        background: #F0FDF4;
        color: #166534;
        border: 1.5px solid #BBF7D0;
    }
    .action-btn-approve:hover {
        background: #DCFCE7;
        border-color: #86EFAC;
        box-shadow: 0 2px 8px rgba(22,101,52,0.12);
    }
    .action-btn-reject {
        background: var(--red-pale);
        color: var(--red);
        border: 1.5px solid var(--red-border);
    }
    .action-btn-reject:hover {
        background: #FAD7D8;
        border-color: var(--red-soft);
        box-shadow: 0 2px 8px rgba(200,40,46,0.12);
    }
    .pagination-wrap {
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }
    @media (max-width: 768px) {
        .action-input { font-size: 0.72rem; }
        .action-btn   { font-size: 0.72rem; padding: 0 9px; }
    }
</style>

@endsection