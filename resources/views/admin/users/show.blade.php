@extends('layouts.admin')

@section('page-title', 'User Profile')

@section('content')
<style>
    .profile-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .profile-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at top right, rgba(99,102,241,0.35) 0%, transparent 60%);
    }
    .avatar-lg {
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; font-weight: 700; color: #fff;
        border: 3px solid rgba(255,255,255,0.3);
        flex-shrink: 0;
    }
    .info-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    }
    .info-row {
        display: flex; align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        gap: 1rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        min-width: 140px; font-size: 0.78rem;
        font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.05em; color: #94a3b8;
    }
    .info-value { font-size: 0.9rem; color: #1e293b; font-weight: 500; }

    .table thead th {
        background: #f8fafc; font-size: 0.74rem; font-weight: 700;
        letter-spacing: 0.06em; text-transform: uppercase;
        color: #64748b; border-bottom: 2px solid #e2e8f0;
        padding: 12px 16px;
    }
    .table tbody td { padding: 12px 16px; }
    .table tbody tr:last-child td { border-bottom: none; }

    .badge-active  { background:#dcfce7; color:#15803d; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-banned  { background:#fee2e2; color:#b91c1c; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-admin   { background:#ede9fe; color:#6d28d9; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-user-r  { background:#e0f2fe; color:#0369a1; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-pending { background:#fef3c7; color:#92400e; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }
    .badge-closed  { background:#f1f5f9; color:#475569; font-weight:600; font-size:0.71rem; padding:4px 10px; border-radius:20px; }

    .stat-pill {
        background: rgba(255,255,255,0.12);
        border-radius: 10px;
        padding: 10px 20px;
        text-align: center;
    }
    .stat-pill .sp-val { font-size: 1.5rem; font-weight: 700; }
    .stat-pill .sp-lbl { font-size: 0.72rem; opacity: 0.75; }
</style>

<div class="container-fluid py-4 px-4">

    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm" style="background:#f1f5f9;color:#475569;border:none;border-radius:10px;font-weight:600;">
            <i class="bi bi-arrow-left me-1"></i>Back to Users
        </a>
    </div>

    {{-- Session Alerts --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ── Profile Hero ── --}}
    <div class="profile-hero">
        <div class="d-flex align-items-start gap-4 flex-wrap position-relative" style="z-index:1;">
            @php
                $colors = ['#6366f1','#10b981','#f59e0b','#ef4444','#0ea5e9','#7c3aed'];
                $color  = $colors[crc32($user->name) % count($colors)];
                $initials = collect(explode(' ', $user->name))->map(fn($w)=>strtoupper($w[0]))->take(2)->join('');
            @endphp
            <div class="avatar-lg" style="background:{{ $color }};">{{ $initials }}</div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-3 flex-wrap mb-1">
                    <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
                    @if(($user->role ?? 'user') === 'admin')
                        <span class="badge rounded-pill px-3" style="background:rgba(99,102,241,0.35);color:#c4b5fd;font-weight:600;">
                            <i class="bi bi-shield-fill me-1"></i>Admin
                        </span>
                    @else
                        <span class="badge rounded-pill px-3" style="background:rgba(255,255,255,0.15);color:#e2e8f0;font-weight:600;">
                            <i class="bi bi-person-fill me-1"></i>User
                        </span>
                    @endif
                    @if(($user->status ?? 'active') === 'banned')
                        <span class="badge rounded-pill px-3" style="background:rgba(239,68,68,0.3);color:#fca5a5;font-weight:600;">
                            <i class="bi bi-x-circle me-1"></i>Banned
                        </span>
                    @else
                        <span class="badge rounded-pill px-3" style="background:rgba(16,185,129,0.3);color:#6ee7b7;font-weight:600;">
                            <i class="bi bi-check-circle me-1"></i>Active
                        </span>
                    @endif
                </div>
                <div class="opacity-75 mb-3">{{ $user->email }}</div>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="stat-pill">
                        <div class="sp-val">{{ $auctions->count() }}</div>
                        <div class="sp-lbl">Auctions</div>
                    </div>
                    <div class="stat-pill">
                        <div class="sp-val">{{ $bids->count() }}</div>
                        <div class="sp-lbl">Bids</div>
                    </div>
                    <div class="stat-pill">
                        <div class="sp-val">{{ $user->created_at->format('M Y') }}</div>
                        <div class="sp-lbl">Joined</div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex gap-2 flex-wrap">
                {{-- Ban / Unban --}}
                <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST">
                    @csrf
                    @if(($user->status ?? 'active') === 'banned')
                        <button type="submit" class="btn text-white fw-semibold"
                                style="background:rgba(16,185,129,0.25);border:1px solid rgba(16,185,129,0.5);"
                                onclick="return confirm('Unban this user?')">
                            <i class="bi bi-person-check me-1"></i>Unban User
                        </button>
                    @else
                        <button type="submit" class="btn text-white fw-semibold"
                                style="background:rgba(239,68,68,0.25);border:1px solid rgba(239,68,68,0.5);"
                                onclick="return confirm('Ban this user?')">
                            <i class="bi bi-person-x me-1"></i>Ban User
                        </button>
                    @endif
                </form>

                {{-- Change Role --}}
                <button type="button" class="btn text-white fw-semibold"
                        style="background:rgba(99,102,241,0.25);border:1px solid rgba(99,102,241,0.5);"
                        data-bs-toggle="modal" data-bs-target="#changeRoleModal">
                    <i class="bi bi-shield-lock me-1"></i>Change Role
                </button>

                {{-- Delete --}}
                @if(auth()->id() !== $user->id)
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn text-white fw-semibold"
                            style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);"
                            onclick="return confirm('Permanently delete this user? This cannot be undone.')">
                        <i class="bi bi-trash3 me-1"></i>Delete
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- ── User Info Card ── --}}
        <div class="col-lg-4">
            <div class="card info-card mb-4">
                <div class="card-body px-4 py-3">
                    <h6 class="fw-bold mb-3" style="color:#1e293b;"><i class="bi bi-info-circle me-2" style="color:#6366f1;"></i>Account Details</h6>

                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value">{{ $user->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Role</span>
                        <span class="info-value">
                            @if(($user->role ?? 'user') === 'admin')
                                <span class="badge-admin"><i class="bi bi-shield-fill me-1"></i>Admin</span>
                            @else
                                <span class="badge-user-r"><i class="bi bi-person-fill me-1"></i>User</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            @if(($user->status ?? 'active') === 'banned')
                                <span class="badge-banned"><i class="bi bi-x-circle me-1"></i>Banned</span>
                            @else
                                <span class="badge-active"><i class="bi bi-check-circle me-1"></i>Active</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Joined</span>
                        <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Last Updated</span>
                        <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                    @if($user->email_verified_at)
                    <div class="info-row">
                        <span class="info-label">Email Verified</span>
                        <span class="info-value">
                            <span class="badge-active"><i class="bi bi-patch-check me-1"></i>Verified</span>
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Auctions & Bids ── --}}
        <div class="col-lg-8">
            {{-- Auctions --}}
            <div class="card info-card mb-4">
                <div class="card-body p-0">
                    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0" style="color:#1e293b;">
                            <i class="bi bi-hammer me-2" style="color:#6366f1;"></i>Recent Auctions
                        </h6>
                        <span class="badge rounded-pill px-3" style="background:#ede9fe;color:#6366f1;font-size:0.75rem;">{{ $auctions->count() }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Title</th>
                                    <th>Category</th>
                                    <th>Starting Bid</th>
                                    <th>Status</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($auctions as $auction)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold small" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                            {{ $auction->title }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $auction->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="small fw-semibold" style="color:#10b981;">${{ number_format($auction->starting_bid, 2) }}</span>
                                    </td>
                                    <td>
                                        @php $sc = ['pending'=>'badge-pending','active'=>'badge-active','closed'=>'badge-closed','rejected'=>'badge-banned']; @endphp
                                        <span class="{{ $sc[$auction->status] ?? 'badge-closed' }}">{{ ucfirst($auction->status) }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ \Carbon\Carbon::parse($auction->end_date)->format('M d, Y') }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>No auctions
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Bids --}}
            <div class="card info-card">
                <div class="card-body p-0">
                    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0" style="color:#1e293b;">
                            <i class="bi bi-currency-dollar me-2" style="color:#f59e0b;"></i>Recent Bids
                        </h6>
                        <span class="badge rounded-pill px-3" style="background:#fef3c7;color:#92400e;font-size:0.75rem;">{{ $bids->count() }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Auction</th>
                                    <th>Amount</th>
                                    <th>Bid At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bids as $bid)
                                <tr>
                                    <td class="ps-4">
                                        <span class="small fw-semibold" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block;">
                                            {{ $bid->auction->title ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold small" style="color:#10b981;">${{ number_format($bid->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $bid->created_at->format('M d, Y H:i') }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>No bids
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Change Role Modal ── --}}
<div class="modal fade" id="changeRoleModal" tabindex="-1" aria-labelledby="changeRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold" id="changeRoleModalLabel">
                    <i class="bi bi-shield-lock me-2" style="color:#6366f1;"></i>Change User Role
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.show', $user) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="change_role">
                <div class="modal-body px-4 py-3">
                    <p class="text-muted small mb-3">
                        Changing role for <strong>{{ $user->name }}</strong>. Select the new role below.
                    </p>
                    <div class="d-flex gap-3">
                        <div class="flex-grow-1">
                            <input type="radio" class="btn-check" name="role" id="roleUser" value="user"
                                   {{ ($user->role ?? 'user') === 'user' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="roleUser">
                                <i class="bi bi-person-fill fs-4 d-block mb-1"></i>
                                <span class="fw-semibold">User</span>
                                <div class="small text-muted">Standard user</div>
                            </label>
                        </div>
                        <div class="flex-grow-1">
                            <input type="radio" class="btn-check" name="role" id="roleAdmin" value="admin"
                                   {{ ($user->role ?? 'user') === 'admin' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary w-100 py-3 rounded-3" for="roleAdmin">
                                <i class="bi bi-shield-fill fs-4 d-block mb-1"></i>
                                <span class="fw-semibold">Admin</span>
                                <div class="small text-muted">Full access</div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn text-white rounded-3 fw-semibold px-4"
                            style="background:#6366f1;border-color:#6366f1;">
                        <i class="bi bi-check-lg me-1"></i>Update Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
