@extends('layouts.app')

@section('title', 'Won Auctions')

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
        background: radial-gradient(circle, rgba(245,158,11,.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dashboard-nav-pills .nav-link {
        color: #64748b; font-weight: 600; border-radius: 10px;
        padding: .5rem 1.1rem; transition: all .2s; font-size: .9rem;
    }
    .dashboard-nav-pills .nav-link:hover { color: #6366f1; background: #ede9fe; }
    .dashboard-nav-pills .nav-link.active { color: #fff; background: linear-gradient(135deg,#6366f1,#4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,.3); }

    .won-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
    }
    .won-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(245,158,11,.15);
    }
    .won-badge {
        position: absolute;
        top: 12px; left: 12px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        padding: .3rem .75rem;
        border-radius: 99px;
        letter-spacing: .04em;
        text-transform: uppercase;
        display: flex; align-items: center; gap: 4px;
    }
    .auction-img {
        width: 100%; height: 200px;
        object-fit: cover;
    }
    .auction-img-placeholder {
        width: 100%; height: 200px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 3rem; color: #94a3b8;
    }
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
                 style="width:56px;height:56px;font-size:1.4rem;background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 4px 16px rgba(245,158,11,.4);">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <div class="text-white fw-800" style="font-size:1.6rem;line-height:1.1;">Won Auctions</div>
                <div style="color:rgba(255,255,255,.55);font-size:.9rem;">
                    <i class="bi bi-trophy me-1"></i>Your winning bids — {{ $auctions->total() }} {{ Str::plural('item', $auctions->total()) }} won
                </div>
            </div>
        </div>

        {{-- Dashboard Nav Pills --}}
        <nav class="dashboard-nav-pills">
            <ul class="nav gap-1 flex-wrap">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-auctions') }}"><i class="bi bi-collection me-1"></i>My Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-bids') }}"><i class="bi bi-hand-thumbs-up me-1"></i>My Bids</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.won') }}"><i class="bi bi-trophy me-1"></i>Won Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.watchlist') }}"><i class="bi bi-eye me-1"></i>Watchlist</a></li>
            </ul>
        </nav>
    </div>
</div>

<div class="container py-4">

    @forelse($auctions as $auction)
    <div class="won-card mb-4">
        <div class="row g-0 align-items-center">
            {{-- Image --}}
            <div class="col-md-3 position-relative" style="max-height:180px;overflow:hidden;">
                @if($auction->images && count($auction->images) > 0)
                    <img src="{{ asset('storage/' . $auction->images[0]) }}" class="auction-img" alt="{{ $auction->title }}"
                         style="height:180px;object-fit:cover;width:100%;border-radius:16px 0 0 16px;">
                @else
                    <div class="auction-img-placeholder" style="height:180px;border-radius:16px 0 0 16px;">
                        <i class="bi bi-image"></i>
                    </div>
                @endif
                <div class="won-badge"><i class="bi bi-trophy-fill"></i> Won</div>
            </div>

            {{-- Details --}}
            <div class="col-md-9 p-4">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-700 mb-1" style="color:#0f172a;">{{ $auction->title }}</h5>
                        <div class="text-muted small mb-2">
                            @if($auction->category)
                                <span class="me-3"><i class="bi bi-tag me-1"></i>{{ $auction->category->name }}</span>
                            @endif
                            @if($auction->seller)
                                <span class="me-3"><i class="bi bi-person me-1"></i>Sold by {{ $auction->seller->name }}</span>
                            @endif
                            <span><i class="bi bi-calendar-check me-1"></i>Closed {{ \Carbon\Carbon::parse($auction->end_time)->format('M d, Y') }}</span>
                        </div>
                        @if($auction->location)
                        <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $auction->location }}</div>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="text-muted small fw-600 mb-1">Winning Bid</div>
                        <div class="fw-800" style="font-size:1.6rem;color:#f59e0b;">${{ number_format($auction->current_price, 2) }}</div>
                        <div class="text-muted small">{{ $auction->total_bids ?? 0 }} total bids</div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3 flex-wrap align-items-center">
                    <span class="badge px-3 py-2" style="background:#d1fae5;color:#065f46;border-radius:8px;font-size:.8rem;font-weight:700;">
                        <i class="bi bi-check-circle-fill me-1"></i>Congratulations!
                    </span>
                    <a href="{{ route('auctions.show', $auction) }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-weight:600;">
                        <i class="bi bi-eye me-1"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-trophy"></i>
        <p class="fw-700 fs-5 mb-1">No won auctions yet</p>
        <p class="small mb-3">Place bids on active auctions and win items you love!</p>
        <a href="{{ route('auctions.index') }}" class="btn btn-primary">
            <i class="bi bi-search me-1"></i>Browse Auctions
        </a>
    </div>
    @endforelse

    {{-- Pagination --}}
    @if($auctions->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $auctions->links() }}
    </div>
    @endif
</div>
@endsection
