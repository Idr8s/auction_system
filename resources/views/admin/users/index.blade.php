@extends('layouts.admin')

@section('page-title', 'Manage Users')

@section('content')
<style>
    .page-hero {
        background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);
        border-radius: 16px;
        padding: 2rem;
        color: #fff;
        margin-bottom: 1.5rem;
    }
    .search-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        margin-bottom: 1.5rem;
    }
    .table-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .table thead th {
        background: #f8fafc;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        padding: 12px 16px;
        white-space: nowrap;
    }
    .table tbody td { padding: 12px 16px; vertical-align: middle; }
    .table tbody tr:last-child td { border-bottom: none; }

    /* Status badges */
    .badge-active  { background:#dcfce7; color:#15803d; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-banned  { background:#fee2e2; color:#b91c1c; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-admin   { background:#ede9fe; color:#6d28d9; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-user    { background:#e0f2fe; color:#0369a1; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }

    .avatar-circle {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.85rem; color: #fff;
        flex-shrink: 0;
    }
    .btn-action {
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 8px;
    }
    .filter-btn.active {
        background: #6366f1 !important;
        color: #fff !important;
        border-color: #6366f1 !important;
    }
    .stats-strip {
        display: flex; gap: 1rem; flex-wrap: wrap;
    }
    .stats-strip .s-item {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 0.82rem;
        backdrop-filter: blur(4px);
    }
</style>

<div class="container-fluid py-4 px-4">

    {{-- ── Page Hero ── --}}
    <div class="page-hero d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-people-fill me-2"></i>User Management</h4>
            <p class="mb-3 opacity-75">Manage all registered users on BidHub.</p>
            <div class="stats-strip">
                <div class="s-item"><i class="bi bi-person-check me-1"></i>Active: {{ $users->where('status','active')->count() }}</div>
                <div class="s-item"><i class="bi bi-person-x me-1"></i>Banned: {{ $users->where('status','banned')->count() }}</div>
                <div class="s-item"><i class="bi bi-people me-1"></i>Total: {{ $users->total() }}</div>
            </div>
        </div>
        <div class="text-end">
            <i class="bi bi-shield-lock" style="font-size:3.5rem;opacity:0.25;"></i>
        </div>
    </div>

    {{-- ── Session Alerts ── --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ── Search & Filter ── --}}
    <div class="card search-card">
        <div class="card-body p-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-muted mb-1">Search Users</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text"
                               name="search"
                               class="form-control border-start-0 ps-0"
                               placeholder="Name, email..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active"  {{ request('status') === 'active'  ? 'selected' : '' }}>Active</option>
                        <option value="banned"  {{ request('status') === 'banned'  ? 'selected' : '' }}>Banned</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Role</label>
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user"  {{ request('role') === 'user'  ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1" style="background:#6366f1;border-color:#6366f1;">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Users Table ── --}}
    <div class="card table-card">
        <div class="card-body p-0">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <h6 class="fw-bold mb-0" style="color:#1e293b;">
                    <i class="bi bi-list-ul me-2" style="color:#6366f1;"></i>
                    Users
                    @if(request('search') || request('status') || request('role'))
                        <span class="badge ms-1 rounded-pill" style="background:#ede9fe;color:#6366f1;font-weight:600;">Filtered</span>
                    @endif
                </h6>
                <span class="text-muted small">{{ $users->total() }} results</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Auctions</th>
                            <th>Bids</th>
                            <th>Joined</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            {{-- # --}}
                            <td class="ps-4 text-muted small">{{ $users->firstItem() + $index }}</td>

                            {{-- User --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @php
                                        $colors = ['#6366f1','#10b981','#f59e0b','#ef4444','#0ea5e9','#7c3aed'];
                                        $color  = $colors[crc32($user->name) % count($colors)];
                                        $initials = collect(explode(' ', $user->name))->map(fn($w)=>strtoupper($w[0]))->take(2)->join('');
                                    @endphp
                                    <div class="avatar-circle" style="background:{{ $color }};">{{ $initials }}</div>
                                    <div>
                                        <div class="fw-semibold small">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td><span class="small text-muted">{{ $user->email }}</span></td>

                            {{-- Role --}}
                            <td>
                                <span class="badge-{{ $user->role ?? 'user' }}">
                                    <i class="bi bi-{{ ($user->role ?? 'user') === 'admin' ? 'shield-fill' : 'person-fill' }} me-1"></i>
                                    {{ ucfirst($user->role ?? 'user') }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if(($user->status ?? 'active') === 'banned')
                                    <span class="badge-banned"><i class="bi bi-x-circle me-1"></i>Banned</span>
                                @else
                                    <span class="badge-active"><i class="bi bi-check-circle me-1"></i>Active</span>
                                @endif
                            </td>

                            {{-- Auctions Count --}}
                            <td>
                                <span class="badge rounded-pill px-2 py-1" style="background:#f1f5f9;color:#475569;font-size:0.72rem;">
                                    {{ number_format($user->auctions_count ?? 0) }}
                                </span>
                            </td>

                            {{-- Bids Count --}}
                            <td>
                                <span class="badge rounded-pill px-2 py-1" style="background:#f1f5f9;color:#475569;font-size:0.72rem;">
                                    {{ number_format($user->bids_count ?? 0) }}
                                </span>
                            </td>

                            {{-- Joined --}}
                            <td><span class="small text-muted">{{ $user->created_at->format('M d, Y') }}</span></td>

                            {{-- Actions --}}
                            <td class="pe-4 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1 flex-wrap">
                                    {{-- View --}}
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="btn btn-sm btn-action"
                                       style="background:#ede9fe;color:#6366f1;border:none;"
                                       title="View User">
                                        <i class="bi bi-eye me-1"></i>View
                                    </a>

                                    {{-- Ban / Unban --}}
                                    <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @if(($user->status ?? 'active') === 'banned')
                                            <button type="submit"
                                                    class="btn btn-sm btn-action"
                                                    style="background:#dcfce7;color:#15803d;border:none;"
                                                    title="Unban User"
                                                    onclick="return confirm('Unban this user?')">
                                                <i class="bi bi-person-check me-1"></i>Unban
                                            </button>
                                        @else
                                            <button type="submit"
                                                    class="btn btn-sm btn-action"
                                                    style="background:#fee2e2;color:#b91c1c;border:none;"
                                                    title="Ban User"
                                                    onclick="return confirm('Ban this user?')">
                                                <i class="bi bi-person-x me-1"></i>Ban
                                            </button>
                                        @endif
                                    </form>

                                    {{-- Delete --}}
                                    @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-action"
                                                style="background:#f1f5f9;color:#64748b;border:none;"
                                                title="Delete User"
                                                onclick="return confirm('Permanently delete this user? This cannot be undone.')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-2 d-block mb-2" style="color:#cbd5e1;"></i>
                                <div class="fw-semibold">No users found</div>
                                <div class="small">Try adjusting your search or filters.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($users->hasPages())
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top">
                <div class="text-muted small">
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
                </div>
                {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>

</div>
@endsection
