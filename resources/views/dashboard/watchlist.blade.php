@extends('layouts.app')

@section('title', 'My Watchlist')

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
        background: radial-gradient(circle, rgba(6,182,212,.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dashboard-nav-pills .nav-link {
        color: #64748b; font-weight: 600; border-radius: 10px;
        padding: .5rem 1.1rem; transition: all .2s; font-size: .9rem;
    }
    .dashboard-nav-pills .nav-link:hover { color: #6366f1; background: #ede9fe; }
    .dashboard-nav-pills .nav-link.active { color: #fff; background: linear-gradient(135deg,#6366f1,#4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,.3); }

    .watch-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
    }
    .watch-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 32px rgba(99,102,241,.15);
    }
    .watch-card .card-img {
        height: 190px;
        object-fit: cover;
    }
    .watch-card .card-img-placeholder {
        height: 190px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem; color: #94a3b8;
    }
    .current-price {
        font-size: 1.3rem;
        font-weight: 800;
        color: #6366f1;
    }
    .badge-live {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        animation: pulse-live 2s infinite;
        border-radius: 99px;
        font-size: .72rem;
        font-weight: 700;
        padding: .25rem .7rem;
    }
    @keyframes pulse-live { 0%,100%{opacity:1} 50%{opacity:.7} }

    .countdown { font-size: .8rem; font-weight: 700; }
    .countdown.urgent { color: #ef4444; animation: pulse-live 1s infinite; }
    .countdown.warning { color: #f59e0b; }
    .countdown.normal { color: #10b981; }

    .watch-toggle-btn {
        position: absolute;
        top: 10px; right: 10px;
        background: rgba(255,255,255,.9);
        border: none;
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        color: #ef4444;
        cursor: pointer;
        transition: all .2s;
        backdrop-filter: blur(4px);
    }
    .watch-toggle-btn:hover { background: #fff; transform: scale(1.1); }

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
                 style="width:56px;height:56px;font-size:1.4rem;background:linear-gradient(135deg,#0ea5e9,#0284c7);box-shadow:0 4px 16px rgba(14,165,233,.4);">
                <i class="bi bi-eye-fill"></i>
            </div>
            <div>
                <div class="text-white fw-800" style="font-size:1.6rem;line-height:1.1;">My Watchlist</div>
                <div style="color:rgba(255,255,255,.55);font-size:.9rem;">
                    <i class="bi bi-eye me-1"></i>{{ $auctions->total() }} active {{ Str::plural('auction', $auctions->total()) }} you're watching
                </div>
            </div>
        </div>

        {{-- Dashboard Nav Pills --}}
        <nav class="dashboard-nav-pills">
            <ul class="nav gap-1 flex-wrap">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-auctions') }}"><i class="bi bi-collection me-1"></i>My Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-bids') }}"><i class="bi bi-hand-thumbs-up me-1"></i>My Bids</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.won') }}"><i class="bi bi-trophy me-1"></i>Won Auctions</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.watchlist') }}"><i class="bi bi-eye me-1"></i>Watchlist</a></li>
            </ul>
        </nav>
    </div>
</div>

<div class="container py-4">

    @forelse($auctions as $auction)
    <div class="row">
        @if($loop->first)
        <div class="row g-4" id="watchlist-grid">
        @endif

        <div class="col-md-6 col-lg-4">
            <div class="watch-card h-100 position-relative">
                {{-- Unwatch button --}}
                <form action="{{ route('auctions.watch', $auction) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="watch-toggle-btn" title="Remove from watchlist">
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </form>

                {{-- Image --}}
                <a href="{{ route('auctions.show', $auction) }}" class="d-block text-decoration-none">
                    @if($auction->images && count($auction->images) > 0)
                        <img src="{{ asset('storage/' . $auction->images[0]) }}" class="card-img w-100" alt="{{ $auction->title }}"
                             style="height:190px;object-fit:cover;">
                    @else
                        <div class="card-img-placeholder"><i class="bi bi-image"></i></div>
                    @endif
                </a>

                {{-- Body --}}
                <div class="p-3">
                    {{-- Status + Timer --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge-live"><i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Live</span>
                        @if($auction->end_time)
                            <span class="countdown" data-end-time="{{ $auction->end_time->toISOString() }}">
                                {{ $auction->timeLeft() }}
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <a href="{{ route('auctions.show', $auction) }}" class="text-dark text-decoration-none">
                        <h6 class="fw-700 mb-1" style="font-size:.95rem;line-height:1.3;">{{ Str::limit($auction->title, 60) }}</h6>
                    </a>

                    {{-- Category --}}
                    @if($auction->category)
                    <div class="text-muted small mb-2">
                        <i class="bi bi-tag me-1"></i>{{ $auction->category->name }}
                    </div>
                    @endif

                    {{-- Seller --}}
                    @if($auction->seller)
                    <div class="text-muted small mb-2">
                        <i class="bi bi-person me-1"></i>{{ $auction->seller->name }}
                    </div>
                    @endif

                    {{-- Price + Bids --}}
                    <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                        <div>
                            <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Current Bid</div>
                            <div class="current-price">${{ number_format($auction->current_price ?? $auction->starting_price, 2) }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted" style="font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Bids</div>
                            <div class="fw-700">{{ $auction->total_bids ?? 0 }}</div>
                        </div>
                    </div>

                    {{-- Bid Now --}}
                    <a href="{{ route('auctions.show', $auction) }}" class="btn btn-primary w-100 mt-3" style="border-radius:10px;font-weight:600;">
                        <i class="bi bi-hammer me-1"></i>Bid Now
                    </a>
                </div>
            </div>
        </div>

        @if($loop->last)
        </div>
        @endif
    @empty
    <div class="empty-state">
        <i class="bi bi-eye"></i>
        <p class="fw-700 fs-5 mb-1">Your watchlist is empty</p>
        <p class="small mb-3">Watch auctions you're interested in to keep track of them here.</p>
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
