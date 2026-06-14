@extends('layouts.app')

@section('title', 'My Dashboard')

@push('styles')
<style>
    .dashboard-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        padding: 2.5rem 0 3.5rem;
        position: relative;
        overflow: hidden;
    }
    .dashboard-hero::before {
        content: '';
        position: absolute;
        top: -80px; right: -80px;
        width: 320px; height: 320px;
        background: radial-gradient(circle, rgba(99,102,241,.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dashboard-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; left: -60px;
        width: 240px; height: 240px;
        background: radial-gradient(circle, rgba(245,158,11,.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dashboard-nav-pills .nav-link {
        color: #64748b;
        font-weight: 600;
        border-radius: 10px;
        padding: .5rem 1.1rem;
        transition: all .2s;
        font-size: .9rem;
    }
    .dashboard-nav-pills .nav-link:hover { color: #6366f1; background: #ede9fe; }
    .dashboard-nav-pills .nav-link.active { color: #fff; background: linear-gradient(135deg,#6366f1,#4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,.3); }
    .dashboard-nav-pills .nav-link i { font-size: 1rem; }

    .stat-card-purple  { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .stat-card-blue    { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .stat-card-green   { background: linear-gradient(135deg, #10b981, #059669); }
    .stat-card-yellow  { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-card-cyan    { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .stat-card-red     { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .stat-card-wrap {
        border-radius: 18px;
        border: none;
        color: #fff;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,.12);
        transition: transform .25s, box-shadow .25s;
        position: relative;
        overflow: hidden;
    }
    .stat-card-wrap:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,.18); }
    .stat-card-wrap::after {
        content: '';
        position: absolute;
        top: -20px; right: -20px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,.08);
        border-radius: 50%;
    }
    .stat-icon-wrap {
        width: 50px; height: 50px;
        background: rgba(255,255,255,.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
    }
    .stat-value { font-size: 2rem; font-weight: 800; line-height: 1.1; }
    .stat-label { font-size: .82rem; font-weight: 500; opacity: .85; }

    .section-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        background: #fff;
    }
    .section-card .card-header {
        background: transparent;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
        border-radius: 16px 16px 0 0;
    }
    .table th {
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #64748b;
        border-bottom: 2px solid #f1f5f9;
        padding: .75rem 1rem;
    }
    .table td { padding: .85rem 1rem; vertical-align: middle; font-size: .9rem; }
    .table tbody tr { transition: background .15s; }
    .table tbody tr:hover { background: #f8fafc; }

    .status-badge {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .04em;
        padding: .28rem .65rem;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .status-won      { background: #d1fae5; color: #065f46; }
    .status-winning  { background: #d1fae5; color: #065f46; }
    .status-outbid   { background: #fee2e2; color: #991b1b; }
    .status-active   { background: #dcfce7; color: #166534; }
    .status-pending  { background: #fef3c7; color: #92400e; }
    .status-closed   { background: #f1f5f9; color: #475569; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-approved { background: #dbeafe; color: #1e40af; }

    .empty-state { padding: 4rem 1rem; text-align: center; color: #64748b; }
    .empty-state i { font-size: 3.5rem; opacity: .3; margin-bottom: 1rem; display: block; }
</style>
@endpush

@section('content')
{{-- Dashboard Hero --}}
<div class="dashboard-hero">
    <div class="container position-relative" style="z-index:1;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-800 flex-shrink-0"
                 style="width:56px;height:56px;font-size:1.4rem;background:linear-gradient(135deg,#6366f1,#4f46e5);box-shadow:0 4px 16px rgba(99,102,241,.4);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="text-white fw-800" style="font-size:1.6rem;line-height:1.1;">
                    Welcome back, {{ explode(' ', auth()->user()->name)[0] }}!
                </div>
                <div style="color:rgba(255,255,255,.55);font-size:.9rem;">
                    <i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, F j, Y') }}
                </div>
            </div>
        </div>

        {{-- Dashboard Nav Pills --}}
        <nav class="dashboard-nav-pills">
            <ul class="nav gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard.index') }}">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.my-auctions') }}">
                        <i class="bi bi-collection me-1"></i>My Auctions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.my-bids') }}">
                        <i class="bi bi-hand-thumbs-up me-1"></i>My Bids
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.won') }}">
                        <i class="bi bi-trophy me-1"></i>Won Auctions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.watchlist') }}">
                        <i class="bi bi-eye me-1"></i>Watchlist
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<div class="container py-4">

    {{-- Stat Cards Row --}}
    <div class="row g-3 mb-4" style="margin-top:-1.8rem;">
        {{-- My Auctions --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-purple h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-collection text-white"></i>
                </div>
                <div class="stat-value">{{ $stats['my_auctions'] ?? 0 }}</div>
                <div class="stat-label mt-1">My Auctions</div>
            </div>
        </div>
        {{-- Active Auctions --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-blue h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-lightning text-white"></i>
                </div>
                <div class="stat-value">{{ $stats['active_auctions'] ?? 0 }}</div>
                <div class="stat-label mt-1">Active Auctions</div>
            </div>
        </div>
        {{-- My Bids --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-green h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-hand-thumbs-up text-white"></i>
                </div>
                <div class="stat-value">{{ $stats['my_bids'] ?? 0 }}</div>
                <div class="stat-label mt-1">My Bids</div>
            </div>
        </div>
        {{-- Won Auctions --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-yellow h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-trophy text-white"></i>
                </div>
                <div class="stat-value">{{ $stats['auctions_won'] ?? 0 }}</div>
                <div class="stat-label mt-1">Won Auctions</div>
            </div>
        </div>
        {{-- Watching --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-cyan h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-eye text-white"></i>
                </div>
                <div class="stat-value">{{ $stats['watching'] ?? 0 }}</div>
                <div class="stat-label mt-1">Watching</div>
            </div>
        </div>
        {{-- Total Spent --}}
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card-wrap stat-card-red h-100">
                <div class="stat-icon-wrap mb-3">
                    <i class="bi bi-currency-dollar text-white"></i>
                </div>
                <div class="stat-value" style="font-size:1.5rem;">${{ number_format($stats['total_spent'] ?? 0) }}</div>
                <div class="stat-label mt-1">Total Spent</div>
            </div>
        </div>
    </div>

    {{-- Two Column Layout --}}
    <div class="row g-4">

        {{-- Recent Bids --}}
        <div class="col-lg-6">
            <div class="section-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;background:linear-gradient(135deg,#10b981,#059669);">
                            <i class="bi bi-hand-thumbs-up text-white" style="font-size:.95rem;"></i>
                        </div>
                        <span class="fw-700" style="font-size:1.05rem;">Recent Bids</span>
                    </div>
                    <a href="{{ route('dashboard.my-bids') }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:.8rem;font-weight:600;">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentBids as $bid)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-700"
                             style="width:38px;height:38px;font-size:.85rem;background:linear-gradient(135deg,#6366f1,#4f46e5);">
                            {{ strtoupper(substr($bid->auction->title ?? 'A', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-600 text-truncate" style="font-size:.9rem;">
                                <a href="{{ route('auctions.show', $bid->auction) }}" class="text-dark text-decoration-none stretched-link-none">
                                    {{ Str::limit($bid->auction->title ?? 'Unknown Auction', 35) }}
                                </a>
                            </div>
                            <div class="text-muted" style="font-size:.78rem;">
                                <i class="bi bi-clock me-1"></i>{{ $bid->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-800 text-primary" style="font-size:1rem;">${{ number_format($bid->amount, 2) }}</div>
                            @php
                                $bidStatus = 'active';
                                if ($bid->auction && $bid->auction->status === 'closed') {
                                    $bidStatus = $bid->is_winning ? 'won' : 'outbid';
                                } elseif (isset($bid->is_winning)) {
                                    $bidStatus = $bid->is_winning ? 'active' : 'outbid';
                                }
                            @endphp
                            <span class="status-badge status-{{ $bidStatus }}">
                                @if($bidStatus === 'won') <i class="bi bi-trophy-fill me-1"></i>Won
                                @elseif($bidStatus === 'outbid') <i class="bi bi-x-circle me-1"></i>Outbid
                                @else <i class="bi bi-lightning-fill me-1"></i>Active
                                @endif
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state py-5">
                        <i class="bi bi-hand-thumbs-up"></i>
                        <p class="fw-600 mb-1">No bids yet</p>
                        <p class="small mb-3">Start bidding on auctions to see your history here.</p>
                        <a href="{{ route('auctions.index') }}" class="btn btn-primary btn-sm">Browse Auctions</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Auctions --}}
        <div class="col-lg-6">
            <div class="section-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#4f46e5);">
                            <i class="bi bi-collection text-white" style="font-size:.95rem;"></i>
                        </div>
                        <span class="fw-700" style="font-size:1.05rem;">My Recent Auctions</span>
                    </div>
                    <a href="{{ route('dashboard.my-auctions') }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:.8rem;font-weight:600;">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentAuctions as $auction)
                    <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-700"
                             style="width:38px;height:38px;font-size:.85rem;background:linear-gradient(135deg,#f59e0b,#d97706);">
                            {{ strtoupper(substr($auction->title, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-600 text-truncate" style="font-size:.9rem;">
                                <a href="{{ route('auctions.show', $auction) }}" class="text-dark text-decoration-none">
                                    {{ Str::limit($auction->title, 35) }}
                                </a>
                            </div>
                            <div class="text-muted d-flex align-items-center gap-2" style="font-size:.78rem;">
                                @if($auction->category)
                                    <span><i class="bi bi-tag me-1"></i>{{ $auction->category->name }}</span>
                                @endif
                                <span><i class="bi bi-people me-1"></i>{{ $auction->total_bids ?? 0 }} bids</span>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-800 text-primary" style="font-size:1rem;">
                                ${{ number_format($auction->current_price ?? $auction->starting_price, 2) }}
                            </div>
                            @php
                                $statusClass = match($auction->status) {
                                    'active'   => 'status-active',
                                    'pending'  => 'status-pending',
                                    'closed'   => 'status-closed',
                                    'rejected' => 'status-rejected',
                                    'approved' => 'status-approved',
                                    default    => 'status-pending'
                                };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ ucfirst($auction->status) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state py-5">
                        <i class="bi bi-collection"></i>
                        <p class="fw-600 mb-1">No auctions yet</p>
                        <p class="small mb-3">List your first item to start selling.</p>
                        <a href="{{ route('auctions.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Create Auction
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>{{-- end row --}}

    {{-- Quick Actions Footer --}}
    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="section-card p-4">
                <div class="fw-700 mb-3" style="font-size:1.05rem;">
                    <i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('auctions.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>New Auction
                    </a>
                    <a href="{{ route('auctions.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-search me-1"></i>Browse Auctions
                    </a>
                    <a href="{{ route('dashboard.my-bids') }}" class="btn btn-outline-success">
                        <i class="bi bi-hand-thumbs-up me-1"></i>My Bids
                    </a>
                    <a href="{{ route('dashboard.watchlist') }}" class="btn btn-outline-info">
                        <i class="bi bi-eye me-1"></i>Watchlist
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-person-gear me-1"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
