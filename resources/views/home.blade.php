@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'BidHub — Discover amazing auctions. Bid on electronics, vehicles, art, jewelry, and more.')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 40%, #312e81 100%);
        min-height: 520px;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(99,102,241,.3) 0%, transparent 70%);
    }
    .hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(245,158,11,.15) 0%, transparent 70%);
    }
    .hero-content { position: relative; z-index: 1; }
    .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; line-height: 1.15; color: #fff; }
    .hero h1 span { background: linear-gradient(135deg, #f59e0b, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero p { color: rgba(255,255,255,.75); font-size: 1.15rem; max-width: 520px; }
    .hero-search {
        background: rgba(255,255,255,.1);
        border-radius: 16px;
        padding: 1rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,.15);
    }
    .hero-search input {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff;
        border-radius: 10px;
        padding: .75rem 1rem;
    }
    .hero-search input::placeholder { color: rgba(255,255,255,.5); }
    .hero-search input:focus { background: rgba(255,255,255,.2); border-color: rgba(99,102,241,.6); box-shadow: 0 0 0 3px rgba(99,102,241,.2); color: #fff; outline: none; }

    .stat-counter { text-align: center; }
    .stat-counter .num { font-size: 2.2rem; font-weight: 800; color: #fff; line-height: 1; }
    .stat-counter .lbl { color: rgba(255,255,255,.6); font-size: .85rem; margin-top: .25rem; }

    .category-card {
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        text-decoration: none;
        color: inherit;
        background: #fff;
        border: 1px solid var(--border);
        transition: all .25s;
        display: block;
    }
    .category-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(99,102,241,.15); color: inherit; border-color: var(--primary); }
    .category-card .cat-icon { font-size: 2rem; width: 60px; height: 60px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
    .category-card .cat-name { font-weight: 700; font-size: .95rem; }
    .category-card .cat-count { color: var(--muted); font-size: .8rem; }

    .section-cta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
    .section-cta h2 { font-size: 1.5rem; font-weight: 800; margin: 0; }
    .section-cta a { font-weight: 600; color: var(--primary); text-decoration: none; font-size: .9rem; }

    .auction-img-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #94a3b8;
    }

    .cta-section {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 24px;
        padding: 3rem;
        text-align: center;
        color: #fff;
        margin: 2rem 0;
    }
    .cta-section h2 { font-size: 2rem; font-weight: 800; }
    .cta-section p { color: rgba(255,255,255,.8); max-width: 480px; margin: 0 auto 1.5rem; }
    .btn-cta-white { background: #fff; color: var(--primary); font-weight: 700; padding: .75rem 2rem; border-radius: 10px; text-decoration: none; transition: transform .2s; }
    .btn-cta-white:hover { transform: translateY(-2px); color: var(--primary); }

    .ending-card {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border);
        background: #fff;
        transition: all .25s;
    }
    .ending-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .ending-badge { position: absolute; top: 10px; left: 10px; background: rgba(239,68,68,.9); color: #fff; font-size: .72rem; font-weight: 700; padding: .2rem .6rem; border-radius: 99px; }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container hero-content">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1>Bid. Win. <span>Own Amazing</span> Things.</h1>
                <p class="my-3">Discover thousands of auctions — from electronics and vehicles to art and collectibles. Start bidding today!</p>

                <!-- Search -->
                <div class="hero-search">
                    <form action="{{ route('auctions.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Search auctions..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-warning px-4 fw-700">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Stats row -->
                <div class="row g-3 mt-3">
                    <div class="col-3 stat-counter">
                        <div class="num">{{ number_format($stats['total_auctions']) }}</div>
                        <div class="lbl">Auctions</div>
                    </div>
                    <div class="col-3 stat-counter">
                        <div class="num">{{ number_format($stats['active_auctions']) }}</div>
                        <div class="lbl">Live Now</div>
                    </div>
                    <div class="col-3 stat-counter">
                        <div class="num">{{ number_format($stats['total_categories']) }}</div>
                        <div class="lbl">Categories</div>
                    </div>
                    <div class="col-3 stat-counter">
                        <div class="num">{{ number_format($stats['total_bids']) }}</div>
                        <div class="lbl">Total Bids</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div style="position:relative;width:100%;max-width:420px;">
                    <!-- Floating auction preview card -->
                    <div class="card p-3 shadow-lg" style="border-radius:20px;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-hammer text-white fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-700">Live Auction</div>
                                <span class="badge badge-live px-2 py-1" style="font-size:.72rem;">● LIVE</span>
                            </div>
                        </div>
                        <div class="fw-700 mb-1">MacBook Pro 16" M3 Max</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted" style="font-size:.8rem;">Current Bid</div>
                                <div style="font-size:1.5rem;font-weight:800;color:#6366f1;">$2,450.00</div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted" style="font-size:.8rem;">Time Left</div>
                                <div class="fw-700 text-warning">2h 34m</div>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 mt-2">Place Bid</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <div class="section-cta">
            <h2><i class="bi bi-grid me-2 text-primary"></i>Browse Categories</h2>
            <a href="{{ route('auctions.index') }}">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
            <div class="col-6 col-md-3 col-lg-{{ count($categories) <= 4 ? 3 : 2 }}">
                <a href="{{ route('auctions.index', ['category' => $category->id]) }}" class="category-card">
                    <div class="cat-icon" style="background:linear-gradient(135deg,rgba(99,102,241,.1),rgba(99,102,241,.2));">
                        <i class="bi {{ $category->icon }} text-primary"></i>
                    </div>
                    <div class="cat-name">{{ $category->name }}</div>
                    <div class="cat-count">{{ $category->auctions_count }} auctions</div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Auctions -->
<section class="py-4" style="background:#fff;">
    <div class="container">
        <div class="section-cta">
            <h2><i class="bi bi-fire me-2 text-danger"></i>Featured Auctions</h2>
            <a href="{{ route('auctions.index') }}">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse($featuredAuctions as $auction)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <a href="{{ route('auctions.show', $auction) }}" class="text-decoration-none">
                    <div class="card auction-card h-100">
                        @if($auction->firstImage())
                            <img src="{{ Storage::url($auction->firstImage()) }}" class="card-img-top" alt="{{ $auction->title }}" style="height:200px;object-fit:cover;">
                        @else
                            <div class="auction-img-placeholder">
                                <i class="bi {{ $auction->category?->icon ?? 'bi-image' }}"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="badge" style="background:rgba(99,102,241,.1);color:#6366f1;font-size:.75rem;">{{ $auction->category?->name }}</span>
                                <span class="badge badge-live" style="font-size:.7rem;">LIVE</span>
                            </div>
                            <h6 class="fw-700 mb-2" style="font-size:.9rem;">{{ Str::limit($auction->title, 45) }}</h6>
                            <div class="current-price mb-1">${{ number_format($auction->current_price, 2) }}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size:.78rem;"><i class="bi bi-hand-thumbs-up me-1"></i>{{ $auction->bids_count }} bids</span>
                                <span class="countdown normal" data-end-time="{{ $auction->end_time?->toIso8601String() }}"></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-collection fs-1 d-block mb-2"></i>No active auctions yet.
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Ending Soon -->
@if($endingSoon->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="section-cta">
            <h2><i class="bi bi-clock me-2 text-warning"></i>Ending Soon</h2>
            <a href="{{ route('auctions.index', ['sort' => 'ending_soon']) }}">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($endingSoon as $auction)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('auctions.show', $auction) }}" class="text-decoration-none">
                    <div class="ending-card position-relative">
                        <div class="ending-badge">⏰ ENDING SOON</div>
                        @if($auction->firstImage())
                            <img src="{{ Storage::url($auction->firstImage()) }}" style="width:100%;height:140px;object-fit:cover;" alt="{{ $auction->title }}">
                        @else
                            <div style="height:140px;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#94a3b8;">
                                <i class="bi {{ $auction->category?->icon ?? 'bi-image' }}"></i>
                            </div>
                        @endif
                        <div class="p-3">
                            <div class="fw-700 mb-1" style="font-size:.9rem;">{{ Str::limit($auction->title, 40) }}</div>
                            <div class="d-flex justify-content-between">
                                <span class="fw-800 text-primary">${{ number_format($auction->current_price, 2) }}</span>
                                <span class="countdown urgent" data-end-time="{{ $auction->end_time?->toIso8601String() }}"></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
@guest
<div class="container mb-5">
    <div class="cta-section">
        <div class="mb-2" style="font-size:2.5rem;">🎯</div>
        <h2>Ready to Start Bidding?</h2>
        <p>Join thousands of buyers and sellers on BidHub. It's free to register!</p>
        <a href="{{ route('register') }}" class="btn-cta-white">Create Free Account</a>
    </div>
</div>
@endguest
@endsection
