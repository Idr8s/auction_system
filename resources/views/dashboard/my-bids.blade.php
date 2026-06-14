@extends('layouts.app')

@section('title', 'My Bids')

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
    .dashboard-nav-pills .nav-link {
        color: #64748b; font-weight: 600; border-radius: 10px;
        padding: .5rem 1.1rem; transition: all .2s; font-size: .9rem;
    }
    .dashboard-nav-pills .nav-link:hover { color: #6366f1; background: #ede9fe; }
    .dashboard-nav-pills .nav-link.active { color: #fff; background: linear-gradient(135deg,#6366f1,#4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,.3); }

    .bid-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        transition: transform .2s, box-shadow .2s;
        overflow: hidden;
    }
    .bid-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(99,102,241,.12);
    }
    .auction-thumb {
        width: 72px; height: 72px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .auction-thumb-placeholder {
        width: 72px; height: 72px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #94a3b8; flex-shrink: 0;
    }
    .bid-amount {
        font-size: 1.2rem; font-weight: 800; color: #6366f1;
    }
    .status-badge {
        font-size: .72rem; font-weight: 700; letter-spacing: .04em;
        padding: .28rem .65rem; border-radius: 6px; text-transform: uppercase;
    }
    .status-won      { background: #d1fae5; color: #065f46; }
    .status-winning  { background: #d1fae5; color: #065f46; }
    .status-outbid   { background: #fee2e2; color: #991b1b; }
    .status-active   { background: #dcfce7; color: #166534; }
    .status-closed   { background: #f1f5f9; color: #475569; }

    .empty-state { padding: 5rem 1rem; text-align: center; color: #64748b; }
    .empty-state i { font-size: 4rem; opacity: .2; margin-bottom: 1rem; display: block; }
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
                <div class="text-white fw-800" style="font-size:1.6rem;line-height:1.1;">My Bids</div>
                <div style="color:rgba(255,255,255,.55);font-size:.9rem;">
                    <i class="bi bi-hand-thumbs-up me-1"></i>All your bidding history
                </div>
            </div>
        </div>

        {{-- Dashboard Nav Pills --}}
        <nav class="dashboard-nav-pills">
            <ul class="nav gap-1 flex-wrap">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-auctions') }}"><i class="bi bi-collection me-1"></i>My Auctions</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.my-bids') }}"><i class="bi bi-hand-thumbs-up me-1"></i>My Bids</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.won') }}"><i class="bi bi-trophy me-1"></i>Won Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.watchlist') }}"><i class="bi bi-eye me-1"></i>Watchlist</a></li>
            </ul>
        </nav>
    </div>
</div>

<div class="container py-4">

    {{-- Summary Strip --}}
    <div class="row g-3 mb-4" style="margin-top:-1rem;">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-3 text-center">
                    <div class="fw-800 fs-3 text-primary">{{ $bids->total() }}</div>
                    <div class="text-muted small fw-600">Total Bids</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-3 text-center">
                    <div class="fw-800 fs-3" style="color:#10b981;">${{ number_format($bids->max('amount') ?? 0, 2) }}</div>
                    <div class="text-muted small fw-600">Highest Bid</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-3 text-center">
                    <div class="fw-800 fs-3" style="color:#f59e0b;">${{ number_format($bids->avg('amount') ?? 0, 2) }}</div>
                    <div class="text-muted small fw-600">Average Bid</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-3 text-center">
                    <div class="fw-800 fs-3" style="color:#6366f1;">{{ $bids->where('auction.status', 'active')->count() }}</div>
                    <div class="text-muted small fw-600">Active Bids</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bid List --}}
    @forelse($bids as $bid)
    @php
        $bidStatus = 'active';
        if ($bid->auction && $bid->auction->status === 'closed') {
            $bidStatus = $bid->is_winning ? 'won' : 'outbid';
        } elseif ($bid->auction && $bid->auction->status === 'active') {
            $bidStatus = $bid->is_winning ? 'winning' : 'outbid';
        }
    @endphp
    <div class="bid-card mb-3 p-3">
        <div class="d-flex align-items-center gap-3">
            @if($bid->auction && $bid->auction->images && count($bid->auction->images) > 0)
                <img src="{{ asset('storage/' . $bid->auction->images[0]) }}" class="auction-thumb" alt="">
            @else
                <div class="auction-thumb-placeholder"><i class="bi bi-image"></i></div>
            @endif

            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
                    <div>
                        @if($bid->auction)
                        <a href="{{ route('auctions.show', $bid->auction) }}" class="text-dark text-decoration-none fw-700" style="font-size:.95rem;">
                            {{ Str::limit($bid->auction->title, 55) }}
                        </a>
                        @else
                        <span class="fw-700 text-muted" style="font-size:.95rem;">Auction Removed</span>
                        @endif
                        <div class="text-muted small mt-1">
                            @if($bid->auction?->category)
                                <span class="me-2"><i class="bi bi-tag me-1"></i>{{ $bid->auction->category->name }}</span>
                            @endif
                            <span><i class="bi bi-clock me-1"></i>{{ $bid->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="bid-amount">${{ number_format($bid->amount, 2) }}</div>
                        @if($bidStatus === 'won')
                            <span class="status-badge status-won mt-1 d-inline-block"><i class="bi bi-trophy-fill me-1"></i>Won!</span>
                        @elseif($bidStatus === 'winning')
                            <span class="status-badge status-winning mt-1 d-inline-block"><i class="bi bi-arrow-up me-1"></i>Winning</span>
                        @elseif($bidStatus === 'outbid')
                            <span class="status-badge status-outbid mt-1 d-inline-block"><i class="bi bi-x-circle me-1"></i>Outbid</span>
                        @else
                            <span class="status-badge status-active mt-1 d-inline-block"><i class="bi bi-lightning-fill me-1"></i>Active</span>
                        @endif
                    </div>
                </div>

                @if($bid->auction && $bid->auction->status === 'active' && !$bid->is_winning)
                <div class="mt-2">
                    <a href="{{ route('auctions.show', $bid->auction) }}" class="btn btn-sm btn-primary" style="border-radius:7px;font-size:.8rem;font-weight:600;">
                        <i class="bi bi-hammer me-1"></i>Bid Again
                    </a>
                    <span class="text-muted small ms-2">
                        Min next bid: ${{ number_format($bid->auction->minimumBid(), 2) }}
                    </span>
                </div>
                @elseif($bid->auction && $bidStatus === 'won')
                <div class="mt-2">
                    <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.78rem;padding:.3rem .7rem;border-radius:6px;">
                        <i class="bi bi-check-circle-fill me-1"></i>Congratulations! You won this auction.
                    </span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-hand-thumbs-up"></i>
        <p class="fw-700 fs-5 mb-1">No bids yet</p>
        <p class="small mb-3">Start bidding on auctions to see your history here.</p>
        <a href="{{ route('auctions.index') }}" class="btn btn-primary">
            <i class="bi bi-search me-1"></i>Browse Auctions
        </a>
    </div>
    @endforelse

    {{-- Pagination --}}
    @if($bids->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $bids->links() }}
    </div>
    @endif
</div>
@endsection
