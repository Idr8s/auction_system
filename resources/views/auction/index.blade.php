@extends('layouts.app')

@section('title', 'Browse Auctions')
@section('meta_description', 'Browse all active auctions on BidHub. Filter by category, price, and more.')

@push('styles')
<style>
    .filter-sidebar {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--border);
        padding: 1.5rem;
        position: sticky;
        top: 80px;
    }
    .filter-sidebar h6 {
        font-weight: 700;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--muted);
        margin-bottom: .75rem;
    }
    .category-filter-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .4rem .6rem;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        color: #1e293b;
        font-size: .9rem;
        font-weight: 500;
        transition: background .15s;
    }
    .category-filter-item:hover,
    .category-filter-item.active {
        background: rgba(99,102,241,.08);
        color: var(--primary);
    }
    .category-filter-item .cat-count {
        font-size: .75rem;
        font-weight: 600;
        color: #fff;
        background: var(--primary);
        border-radius: 99px;
        padding: .1rem .5rem;
        min-width: 24px;
        text-align: center;
    }
    .category-filter-item.active .cat-count {
        background: var(--primary-dark);
    }
    .auction-img-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #94a3b8;
    }
    .sort-bar {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border);
        padding: .75rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 1.25rem;
    }
    .sort-btn {
        font-size: .82rem;
        font-weight: 600;
        padding: .3rem .8rem;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--muted);
        cursor: pointer;
        text-decoration: none;
        transition: all .15s;
    }
    .sort-btn:hover,
    .sort-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .page-header-bar {
        background: linear-gradient(135deg, #0f172a, #1e1b4b);
        padding: 2.5rem 0;
        margin-bottom: 2rem;
    }
    .page-header-bar h1 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }
    .page-header-bar p {
        color: rgba(255,255,255,.6);
        margin: .25rem 0 0;
        font-size: .9rem;
    }
    .search-bar-wrap {
        display: flex;
        gap: .5rem;
    }
    .search-bar-wrap input {
        border-radius: 10px;
        border: 1px solid var(--border);
        padding: .55rem 1rem;
        font-size: .9rem;
        flex: 1;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: var(--muted);
    }
    .empty-state i { font-size: 3.5rem; margin-bottom: 1rem; display: block; opacity: .4; }
    .empty-state h5 { font-weight: 700; color: #1e293b; margin-bottom: .5rem; }
</style>
@endpush

@section('content')

{{-- Page header --}}
<div class="page-header-bar">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <h1><i class="bi bi-collection me-2"></i>Browse Auctions</h1>
                <p>
                    {{ $auctions->total() }} active auction{{ $auctions->total() != 1 ? 's' : '' }} available
                    @if(request('search'))
                        for &ldquo;{{ request('search') }}&rdquo;
                    @endif
                </p>
            </div>
            <div class="col-md-6">
                <form action="{{ route('auctions.index') }}" method="GET" class="search-bar-wrap">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    <input type="text" name="search" placeholder="Search auctions..." value="{{ request('search') }}" class="form-control">
                    <button type="submit" class="btn btn-warning px-3 fw-700">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('auctions.index', array_diff_key(request()->all(), ['search' => ''])) }}" class="btn btn-outline-secondary px-3">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">

        {{-- Sidebar filters --}}
        <div class="col-lg-3">
            <div class="filter-sidebar">
                {{-- Categories --}}
                <h6><i class="bi bi-grid me-1"></i>Categories</h6>
                <a href="{{ route('auctions.index', array_diff_key(request()->all(), ['category' => '', 'page' => ''])) }}"
                   class="category-filter-item {{ !request('category') ? 'active' : '' }} mb-1">
                    <span><i class="bi bi-collection me-1"></i>All Categories</span>
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('auctions.index', array_merge(request()->all(), ['category' => $cat->id, 'page' => 1])) }}"
                       class="category-filter-item {{ request('category') == $cat->id ? 'active' : '' }} mb-1">
                        <span>
                            <i class="bi {{ $cat->icon ?? 'bi-tag' }} me-1"></i>
                            {{ $cat->name }}
                        </span>
                        <span class="cat-count">{{ $cat->auctions_count }}</span>
                    </a>
                @endforeach

                <hr class="my-3">

                {{-- Price filter --}}
                <h6><i class="bi bi-currency-dollar me-1"></i>Price Range</h6>
                <form action="{{ route('auctions.index') }}" method="GET">
                    @if(request('search'))   <input type="hidden" name="search"   value="{{ request('search') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('sort'))     <input type="hidden" name="sort"     value="{{ request('sort') }}"> @endif
                    <div class="mb-2">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--muted);">Min Price ($)</label>
                        <input type="number" name="min_price" class="form-control form-control-sm" placeholder="0" value="{{ request('min_price') }}" min="0" step="0.01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--muted);">Max Price ($)</label>
                        <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Any" value="{{ request('max_price') }}" min="0" step="0.01">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Apply Filter</button>
                    @if(request('min_price') || request('max_price'))
                        <a href="{{ route('auctions.index', array_diff_key(request()->all(), ['min_price' => '', 'max_price' => '', 'page' => ''])) }}"
                           class="btn btn-outline-secondary btn-sm w-100 mt-2">Clear Price</a>
                    @endif
                </form>

                @if(request()->hasAny(['search','category','min_price','max_price','sort']))
                    <hr class="my-3">
                    <a href="{{ route('auctions.index') }}" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-x-circle me-1"></i>Clear All Filters
                    </a>
                @endif
            </div>
        </div>

        {{-- Main content --}}
        <div class="col-lg-9">

            {{-- Sort bar --}}
            <div class="sort-bar">
                <div class="d-flex align-items-center gap-1 flex-wrap">
                    <span style="font-size:.82rem;font-weight:600;color:var(--muted);margin-right:.25rem;">Sort:</span>
                    @php
                        $sortParams = fn($s) => array_merge(request()->all(), ['sort' => $s, 'page' => 1]);
                    @endphp
                    <a href="{{ route('auctions.index', $sortParams('')) }}"      class="sort-btn {{ !request('sort') ? 'active' : '' }}">Newest</a>
                    <a href="{{ route('auctions.index', $sortParams('price_asc')) }}"   class="sort-btn {{ request('sort') === 'price_asc' ? 'active' : '' }}">Price ↑</a>
                    <a href="{{ route('auctions.index', $sortParams('price_desc')) }}"  class="sort-btn {{ request('sort') === 'price_desc' ? 'active' : '' }}">Price ↓</a>
                    <a href="{{ route('auctions.index', $sortParams('ending_soon')) }}" class="sort-btn {{ request('sort') === 'ending_soon' ? 'active' : '' }}">Ending Soon</a>
                    <a href="{{ route('auctions.index', $sortParams('most_bids')) }}"   class="sort-btn {{ request('sort') === 'most_bids' ? 'active' : '' }}">Most Bids</a>
                </div>
                <span style="font-size:.82rem;color:var(--muted);">
                    {{ $auctions->firstItem() ?? 0 }}–{{ $auctions->lastItem() ?? 0 }} of {{ $auctions->total() }}
                </span>
            </div>

            {{-- Auction grid --}}
            @forelse($auctions as $auction)
                @if($loop->index % 3 === 0)
                    <div class="row g-4 mb-0">
                @endif

                <div class="col-sm-6 col-md-4">
                    <a href="{{ route('auctions.show', $auction) }}" class="text-decoration-none">
                        <div class="card auction-card h-100">
                            {{-- Image --}}
                            @if($auction->firstImage())
                                <img src="{{ Storage::url($auction->firstImage()) }}"
                                     class="card-img-top" alt="{{ $auction->title }}"
                                     style="height:200px;object-fit:cover;">
                            @else
                                <div class="auction-img-placeholder">
                                    <i class="bi {{ $auction->category?->icon ?? 'bi-image' }}"></i>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                {{-- Category + Status badges --}}
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge" style="background:rgba(99,102,241,.1);color:#6366f1;font-size:.73rem;">
                                        <i class="bi {{ $auction->category?->icon ?? 'bi-tag' }} me-1"></i>
                                        {{ $auction->category?->name ?? 'Uncategorized' }}
                                    </span>
                                    <span class="badge badge-live" style="font-size:.7rem;">● LIVE</span>
                                </div>

                                {{-- Title --}}
                                <h6 class="fw-700 mb-2 flex-grow-1" style="font-size:.88rem;line-height:1.4;color:#1e293b;">
                                    {{ Str::limit($auction->title, 50) }}
                                </h6>

                                {{-- Condition badge --}}
                                @if($auction->condition)
                                    <div class="mb-2">
                                        <span class="badge" style="font-size:.7rem;background:#f1f5f9;color:#64748b;font-weight:600;">
                                            {{ ucfirst($auction->condition) }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Price --}}
                                <div class="current-price mb-1">${{ number_format($auction->current_price, 2) }}</div>

                                {{-- Seller + Bids --}}
                                <div class="d-flex justify-content-between align-items-center text-muted mb-2" style="font-size:.78rem;">
                                    <span><i class="bi bi-person me-1"></i>{{ $auction->seller?->name }}</span>
                                    <span><i class="bi bi-hand-thumbs-up me-1"></i>{{ $auction->bids_count }} bid{{ $auction->bids_count != 1 ? 's' : '' }}</span>
                                </div>

                                {{-- Countdown --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>Ends:</small>
                                    <span class="countdown" data-end-time="{{ $auction->end_time?->toIso8601String() }}"></span>
                                </div>

                                {{-- Location --}}
                                @if($auction->location)
                                    <div class="mt-1" style="font-size:.76rem;color:var(--muted);">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $auction->location }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>

                @if($loop->index % 3 === 2 || $loop->last)
                    </div>
                    @if(!$loop->last)
                        <div class="mb-4"></div>
                    @endif
                @endif

            @empty
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h5>No auctions found</h5>
                    <p>
                        @if(request()->hasAny(['search','category','min_price','max_price']))
                            Try adjusting your filters or
                            <a href="{{ route('auctions.index') }}">clear all filters</a>.
                        @else
                            There are no active auctions right now. Check back soon!
                        @endif
                    </p>
                    @auth
                        <a href="{{ route('auctions.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-lg me-1"></i>List an Item
                        </a>
                    @endauth
                </div>
            @endforelse

            {{-- Pagination --}}
            @if($auctions->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $auctions->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection
