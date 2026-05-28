@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <div class="page-breadcrumb">
            <a href="{{ route('hcs.dashboard') }}">Dashboard</a>
            <span class="bc-sep">›</span>
            <span class="bc-cur">Kelola Pengguna</span>
        </div>
        <h1 class="page-title">Kelola <em>Pengguna</em></h1>
    </div>
    <div style="display:flex;align-items:center;gap:0.75rem;">
        <a href="{{ route('hcs.dashboard') }}" class="btn btn-secondary" style="height:40px;padding:0 1rem;font-size:0.85rem;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-5v-7H9v7H4a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Dashboard
        </a>
        <button onclick="toggleForm()" class="btn btn-primary" id="toggleBtn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Pengguna
        </button>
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

<div id="addUserForm" style="display:none;margin-bottom:1.5rem;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <div class="card-title-bar"></div>
                Tambah Pengguna Baru
            </div>
            <button onclick="toggleForm()" style="background:none;border:none;cursor:pointer;color:var(--text-soft);padding:4px;border-radius:6px;display:flex;align-items:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div style="padding:1.5rem;">
            <form method="POST" action="{{ route('hcs.users.store') }}" novalidate>
                @csrf
                <div class="form-row" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-error' : '' }}" value="{{ old('name') }}" required>
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-error' : '' }}" value="{{ old('email') }}" required>
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role <span class="req">*</span></label>
                        <select name="role" id="roleSelect" class="form-control {{ $errors->has('role') ? 'is-error' : '' }}" required>
                            <option value="">Pilih Role</option>
                            <option value="peserta" {{ old('role') == 'peserta' ? 'selected' : '' }}>Peserta Magang</option>
                            <option value="mentor"  {{ old('role') == 'mentor'  ? 'selected' : '' }}>Mentor</option>
                            <option value="satpam"  {{ old('role') == 'satpam'  ? 'selected' : '' }}>Satpam</option>
                        </select>
                        @error('role')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group" id="absensiInfo" style="display:none;">
                        <label class="form-label">Nomor Absensi</label>
                        <input type="text" class="form-control" value="Akan terisi otomatis" disabled style="background:var(--bg);color:var(--text-mid);">
                    </div>
                    <div class="form-group" id="mentorField" style="display:none;">
                        <label class="form-label">Pilih Mentor <span class="req">*</span></label>
                        <select name="mentor_id" class="form-control">
                            <option value="">Pilih Mentor</option>
                            @foreach($mentors as $mentor)
                                <option value="{{ $mentor->id }}" {{ old('mentor_id') == $mentor->id ? 'selected' : '' }}>
                                    {{ $mentor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" id="instansiField" style="display:none;">
                        <label class="form-label">Instansi / Universitas <span class="req">*</span></label>
                        <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}" placeholder="Contoh: Universitas Telkom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-error' : '' }}" placeholder="Minimal 6 karakter" required>
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;padding-top:0.5rem;border-top:1px solid var(--border);margin-top:0.25rem;">
                    <button type="button" onclick="toggleForm()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-bar"></div>
            Daftar Pengguna
        </div>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
            <form method="GET" action="{{ route('hcs.users.index') }}" id="filterForm" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div class="form-group" style="margin-bottom:0;">
                    <select name="role_filter" class="form-control" style="height:36px;width:150px;" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="peserta" {{ request('role_filter') == 'peserta' ? 'selected' : '' }}>Peserta Magang</option>
                        <option value="mentor" {{ request('role_filter') == 'mentor' ? 'selected' : '' }}>Mentor</option>
                        <option value="satpam" {{ request('role_filter') == 'satpam' ? 'selected' : '' }}>Satpam</option>
                        <option value="hcs" {{ request('role_filter') == 'hcs' ? 'selected' : '' }}>HCS</option>
                    </select>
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
                    <input type="text" name="search" id="searchInput" class="form-control" style="height:36px;width:220px;" placeholder="Cari nama atau email..." value="{{ request('search') }}" autocomplete="off">
                    <div id="searchSuggestions" style="position:absolute;top:100%;left:0;right:0;background:white;border:1px solid var(--border);border-radius:8px;max-height:300px;overflow-y:auto;z-index:1000;display:none;box-shadow:0 4px 12px rgba(0,0,0,0.1);"></div>
                </div>
                @if(request('search') || request('role_filter') || request('per_page'))
                    <a href="{{ route('hcs.users.index') }}" class="btn btn-secondary" style="height:36px;padding:0 12px;">Reset</a>
                @endif
            </form>
            <span style="font-size:0.73rem;color:var(--text-soft);">{{ $users->total() }} pengguna</span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="len-table">
            <thead>
                <tr>
                    <th style="width:38px;">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>No. Absensi</th>
                    <th>Mentor</th>
                    <th>Instansi</th>
                    <th style="width:80px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                @forelse($users as $i => $user)
                <tr class="user-row">
                    <td style="color:var(--text-soft);font-size:0.75rem;">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:9px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:var(--navy-pale);border:1.5px solid var(--navy-border);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:0.75rem;font-weight:800;color:var(--navy);flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1)) }}
                            </div>
                            <span style="font-weight:600;color:var(--text-dark);">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="color:var(--text-mid);font-size:0.85rem;">{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'peserta')
                            <span class="badge badge-mentor">Peserta</span>
                        @elseif($user->role == 'mentor')
                            <span class="badge badge-hcs">Mentor</span>
                        @elseif($user->role == 'hcs')
                            <span class="badge" style="background:var(--navy-pale);color:var(--navy);border:1px solid var(--navy-border);">HCS</span>
                        @else
                            <span class="badge" style="background:var(--len-gray-100,#F1F3F5);color:var(--text-mid);border:1px solid var(--border);">Satpam</span>
                        @endif
                    </td>
                    <td style="color:var(--text-mid);font-size:0.85rem;">{{ $user->nomor_absensi ?? '—' }}</td>
                    <td style="color:var(--text-mid);font-size:0.85rem;">{{ $user->mentor->name ?? '—' }}</td>
                    <td style="color:var(--text-mid);font-size:0.85rem;">{{ $user->instansi ?? '—' }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <a href="{{ route('hcs.users.edit', $user) }}" style="display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--white);color:var(--navy-mid);" title="Edit">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('hcs.users.destroy', $user) }}" style="margin:0;" onsubmit="return confirm('Yakin hapus pengguna {{ addslashes($user->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--white);color:var(--red);cursor:pointer;" title="Hapus">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6"/><path d="M14 11v6"/>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                     </td>
                 </tr>
                @empty
                    <tr>
                        <td colspan="8" class="td-empty">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="display:block;margin:0 auto 0.5rem;opacity:0.25;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            Belum ada data pengguna
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        @if($users->hasPages())
            <div class="pagination-wrap">
                {{ $users->links('vendor.pagination.len') }}
            </div>
        @endif
    </div>
</div>

<script>
    function toggleForm() {
        var form = document.getElementById('addUserForm');
        var btn  = document.getElementById('toggleBtn');
        var open = form.style.display === 'none' || form.style.display === '';
        form.style.display = open ? 'block' : 'none';
        btn.innerHTML = open
            ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Tutup'
            : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Tambah Pengguna';
        if (open) form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    document.getElementById('roleSelect')?.addEventListener('change', function () {
        var absensiInfo = document.getElementById('absensiInfo');
        var mentor  = document.getElementById('mentorField');
        var instansi = document.getElementById('instansiField');
        if (this.value === 'peserta') {
            absensiInfo.style.display = '';
            mentor.style.display  = '';
            instansi.style.display = '';
        } else {
            absensiInfo.style.display = 'none';
            mentor.style.display  = 'none';
            instansi.style.display = 'none';
        }
    });

    var searchTimeout;
    var searchInput = document.getElementById('searchInput');
    var suggestionsDiv = document.getElementById('searchSuggestions');
    var filterForm = document.getElementById('filterForm');

    if (searchInput) {
        function performSearch() {
            var query = searchInput.value.trim();
            var currentUrl = new URL(window.location.href);
            if (query) {
                currentUrl.searchParams.set('search', query);
            } else {
                currentUrl.searchParams.delete('search');
            }
            currentUrl.searchParams.set('per_page', '{{ request('per_page', 5) }}');
            if (currentUrl.searchParams.get('role_filter')) {
                currentUrl.searchParams.set('role_filter', currentUrl.searchParams.get('role_filter'));
            }
            window.location.href = currentUrl.toString();
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            var query = this.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(function() {
                    performSearch();
                }, 500);
            } else if (query.length === 0) {
                performSearch();
            }
            
            if (query.length < 1) {
                suggestionsDiv.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(function() {
                fetch('{{ route("hcs.users.index") }}?search=' + encodeURIComponent(query) + '&ajax=1')
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            var html = '';
                            data.forEach(function(user) {
                                html += '<div style="padding:10px 15px;cursor:pointer;border-bottom:1px solid var(--border);transition:background 0.15s;" onmouseover="this.style.backgroundColor=\'var(--bg)\'" onmouseout="this.style.backgroundColor=\'white\'" onclick="selectSuggestion(\'' + user.name.replace(/'/g, "\\'") + '\')">';
                                html += '<div style="font-weight:600;">' + user.name + '</div>';
                                html += '<div style="font-size:0.75rem;color:var(--text-soft);">' + user.email + '</div>';
                                html += '</div>';
                            });
                            suggestionsDiv.innerHTML = html;
                            suggestionsDiv.style.display = 'block';
                        } else {
                            suggestionsDiv.innerHTML = '<div style="padding:10px 15px;color:var(--text-soft);">Tidak ada hasil</div>';
                            suggestionsDiv.style.display = 'block';
                        }
                    });
            }, 300);
        });
        
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.style.display = 'none';
            }
        });
    }
    
    function selectSuggestion(name) {
        searchInput.value = name;
        suggestionsDiv.style.display = 'none';
        performSearch();
    }

    @if(old('role') === 'peserta' || $errors->any())
        var f = document.getElementById('addUserForm');
        if (f) f.style.display = 'block';
        @if(old('role') === 'peserta')
            var a = document.getElementById('absensiInfo');
            var m = document.getElementById('mentorField');
            var i = document.getElementById('instansiField');
            if (a) a.style.display = '';
            if (m) m.style.display = '';
            if (i) i.style.display = '';
        @endif
    @endif
</script>

<style>
    .pagination-wrapper {
        margin-top: 1rem;
    }
    .pagination-wrap {
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }
    .pagination {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pagination-item {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 8px;
        border-radius: 8px;
        background: var(--white);
        border: 1px solid var(--border);
        color: var(--text-mid);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.18s;
    }
    .pagination-item:hover:not(.disabled) {
        background: var(--navy-pale);
        border-color: var(--navy-border);
        color: var(--navy);
    }
    .pagination-item.active {
        background: var(--red);
        border-color: var(--red);
        color: white;
    }
    .pagination-item.disabled {
        opacity: 0.4;
        pointer-events: none;
    }
</style>

@endsection