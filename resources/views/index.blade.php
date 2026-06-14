@extends('layouts.app')

@section('title', 'Browse Auctions')
@section('meta_description', 'Browse all live auctions on BidHub. Filter by category, price, and sort by what matters most.')

@push('styles')
<style>
    /* ── Page shell ─────────────────────────────────────────────── */
    .browse-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
        padding: 2.5rem 0 3.5rem;
        position: relative;
        overflow: hidden;
    }
    .browse-header::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 280px; height: 280px;
        background: radial-gradient(circle, rgba(99,102,241,.3) 0%, transparent 70%);
    }
    .browse-header h1 { font-size: 2rem; font-weight: 800; color: #fff; margin: 0; }
    .browse-header p  { color: rgba(255,255,255,.65); font-size: .95rem; margin: .4rem 0 0; }
    .breadcrumb-custom { display: flex; gap: .5rem; align-items: center; margin-bottom: .75rem; }
    .breadcrumb-custom a { color: rgba(255,255,255,.55); font-size: .82rem; text-decoration: none; }
    .breadcrumb-custom a:hover { color: #fff; }
    .breadcrumb-custom .sep { color: rgba(255,255,255,.35); font-size: .75rem; }
    .breadcrumb-custom .cur { color: rgba(255,255,255,.85); font-size: .82rem; }

    /* ── Layout ──────────────────────────────────────────────────── */
    .browse-layout { display: flex; gap: 1.5rem; align-items: flex-start; padding: 2rem 0 4rem; }
    .sidebar { width: 260px; flex-shrink: 0; position: sticky; top: 80px; }
    .browse-main { flex: 1; min-width: 0; }

    /* ── Sidebar card ────────────────────────────────────────────── */
    .filter-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
    }
    .filter-card-head {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: .9rem 1.25rem;
        display: flex; align-items: center; justify-content: space-between;
    }
    .filter-card-head span { color: #fff; font-weight: 700; font-size: .9rem; }
    .filter-card-head a { color: rgba(255,255,255,.6); font-size: .78rem; text-decoration: none; }
    .filter-card-head a:hover { color: #fff; }
    .filter-section { padding: 1rem 1.25rem; border-bottom: 1px solid var(--border); }
    .filter-section:last-child { border-bottom: none; }
    .filter-label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); margin-bottom: .6rem; }
    .filter-input {
        width: 100%; border: 1px solid var(--border); border-radius: 8px;
        padding: .5rem .75rem; font-size: .85rem; color: #1e293b;
        background: #f8fafc; transition: border-color .2s, box-shadow .2s;
        outline: none; font-family: inherit;
    }
    .filter-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,.15); background: #fff; }
    .filter-input option { background: #fff; }
    .price-row { display: flex; gap: .5rem; align-items: center; }
    .price-sep { color: var(--muted); font-size: .8rem; flex-shrink: 0; }

    /* Category pills in sidebar */
    .cat-pill {
        display: flex; align-items: center; gap: .5rem;
        padding: .45rem .75rem; border-radius: 8px; cursor: pointer;
        border: none; background: none; width: 100%; text-align: left;
        font-size: .83rem; color: #334155; transition: background .18s;
    }
    .cat-pill:hover { background: #f1f5f9; }
    .cat-pill.active { background: rgba(99,102,241,.1); color: var(--primary); font-weight: 600; }
    .cat-pill .cat-icon-sm { font-size: 1rem; }
    .cat-pill .cat-count-sm { margin-left: auto; font-size: .72rem; color: var(--muted); }
    .cat-pill.active .cat-count-sm { color: var(--primary); }

    .btn-apply {
        width: 100%; background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff; border: none; border-radius: 8px; padding: .6rem 1rem;
        font-weight: 700; font-size: .88rem; cursor: pointer; transition: transform .15s, box-shadow .15s;
        font-family: inherit;
    }
    .btn-apply:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,.35); }

    /* ── Toolbar ─────────────────────────────────────────────────── */
    .browse-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;
    }
    .result-count { font-weight: 700; font-size: .95rem; color: #1e293b; }
    .result-count span { color: var(--primary); }
    .sort-select {
        border: 1px solid var(--border); border-radius: 8px; padding: .45rem .75rem;
        font-size: .85rem; background: #fff; color: #1e293b; outline: none;
        font-family: inherit; cursor: pointer;
    }
    .sort-select:focus { border-color: var(--primary); }

    /* Active-filter chips */
    .active-filters { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: 1rem; }
    .filter-chip {
        display: inline-flex; align-items: center; gap: .35rem;
        background: rgba(99,102,241,.1); color: var(--primary);
        border-radius: 99px; padding: .25rem .75rem; font-size: .78rem; font-weight: 600;
    }
    .filter-chip a { color: inherit; text-decoration: none; line-height: 1; font-size: .9rem; }
    .filter-chip a:hover { color: var(--danger); }

    /* ── Auction Cards ───────────────────────────────────────────── */
    .auction-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.25rem; }
    .a-card {
        background: #fff; border: 1px solid var(--border); border-radius: 16px;
        overflow: hidden; text-decoration: none; color: inherit;
        display: flex; flex-direction: column;
        transition: transform .22s, box-shadow .22s;
    }
    .a-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(99,102,241,.16); color: inherit; border-color: rgba(99,102,241,.3); }
    .a-img {
        position: relative; height: 190px; overflow: hidden;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex; align-items: center; justify-content: center;
    }
    .a-img img { width: 100%; height: 100%; object-fit: cover; }
    .a-img-icon { font-size: 2.8rem; color: #94a3b8; }
    .a-badge-wrap { position: absolute; top: 10px; left: 10px; right: 10px; display: flex; justify-content: space-between; align-items: flex-start; }
    .badge-cat { background: rgba(15,23,42,.72); color: #fff; font-size: .7rem; font-weight: 600; padding: .25rem .6rem; border-radius: 99px; backdrop-filter: blur(4px); }
    .badge-live-sm { background: rgba(16,185,129,.85); color: #fff; font-size: .68rem; font-weight: 700; padding: .25rem .6rem; border-radius: 99px; animation: pulse-live 2s infinite; }
    .badge-bids { position: absolute; bottom: 8px; right: 8px; background: rgba(15,23,42,.75); color: #fff; font-size: .7rem; padding: .2rem .55rem; border-radius: 99px; }
    .a-body { padding: 1rem; flex: 1; display: flex; flex-direction: column; gap: .35rem; }
    .a-title { font-weight: 700; font-size: .9rem; color: #0f172a; line-height: 1.35; }
    .a-price { font-size: 1.25rem; font-weight: 800; color: var(--primary); line-height: 1; }
    .a-price-label { font-size: .7rem; color: var(--muted); font-weight: 500; }
    .a-meta { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: .4rem; border-top: 1px solid #f1f5f9; }
    .a-loc { font-size: .75rem; color: var(--muted); display: flex; align-items: center; gap: .2rem; }

    /* ── Empty state ─────────────────────────────────────────────── */
    .empty-state { text-align: center; padding: 4rem 1rem; }
    .empty-icon { font-size: 4rem; color: #cbd5e1; display: block; margin-bottom: 1rem; }
    .empty-state h4 { font-weight: 800; color: #475569; margin-bottom: .5rem; }
    .empty-state p  { color: var(--muted); max-width: 340px; margin: 0 auto 1.5rem; }

    /* ── Pagination tweak ────────────────────────────────────────── */
    .page-link { border-radius: 8px !important; margin: 0 2px; }

    /* ── Responsive ──────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .sidebar { display: none; }
        .browse-layout { padding: 1rem 0 3rem; }
        .mobile-filter-btn { display: inline-flex !important; }
        .auction-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: .75rem; }
        .a-img { height: 140px; }
    }
    .mobile-filter-btn { display: none; }
</style>
@endpush

@section('content')

{{-- ── Page header ─────────────────────────────────────────────── --}}
<div class="browse-header">
    <div class="container" style="position:relative;z-index:1;">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
            <span class="sep"><i class="bi bi-chevron-right"></i></span>
            <span class="cur">Browse Auctions</span>
        </div>
        <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap">
            <div>
                <h1><i class="bi bi-hammer me-2" style="color:var(--accent);"></i>Browse Auctions</h1>
                <p>
                    @if($auctions->total() > 0)
                        <span style="color:var(--accent);font-weight:700;">{{ number_format($auctions->total()) }}</span> live auction{{ $auctions->total() !== 1 ? 's' : '' }} available
                        @if(request('search') || request('category') || request('min_price') || request('max_price'))
                            — filtered results
                        @endif
                    @else
                        No auctions match your current filters
                    @endif
                </p>
            </div>
            {{-- Mobile filter toggle --}}
            <button class="btn mobile-filter-btn" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2);"
                    data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                <i class="bi bi-sliders me-2"></i>Filters
            </button>
        </div>
    </div>
</div>

<div class="container">
    <div class="browse-layout">

        {{-- ── SIDEBAR (desktop) ────────────────────────────────── --}}
        <aside class="sidebar">
            <form method="GET" action="{{ route('auctions.index') }}" id="filterForm">
                {{-- Preserve sort if set --}}
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="filter-card">
                    {{-- Head --}}
                    <div class="filter-card-head">
                        <span><i class="bi bi-sliders me-2"></i>Filters</span>
                        @if(request('search') || request('category') || request('min_price') || request('max_price'))
                            <a href="{{ route('auctions.index', request()->only('sort')) }}">Clear all</a>
                        @endif
                    </div>

                    {{-- Search --}}
                    <div class="filter-section">
                        <div class="filter-label"><i class="bi bi-search me-1"></i>Search</div>
                        <input type="text" name="search" class="filter-input"
                               placeholder="Keyword, title…"
                               value="{{ request('search') }}">
                    </div>

                    {{-- Categories --}}
                    <div class="filter-section">
                        <div class="filter-label"><i class="bi bi-grid me-1"></i>Category</div>
                        <button type="submit" name="category" value=""
                                class="cat-pill {{ !request('category') ? 'active' : '' }}">
                            <i class="bi bi-collection cat-icon-sm"></i>
                            All Categories
                        </button>
                        @foreach($categories as $cat)
                            <button type="submit" name="category" value="{{ $cat->id }}"
                                    class="cat-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                                <i class="bi {{ $cat->icon ?? 'bi-tag' }} cat-icon-sm"></i>
                                {{ $cat->name }}
                                @if(isset($cat->auctions_count))
                                    <span class="cat-count-sm">{{ $cat->auctions_count }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    {{-- Price range --}}
                    <div class="filter-section">
                        <div class="filter-label"><i class="bi bi-currency-dollar me-1"></i>Price Range</div>
                        <div class="price-row">
                            <input type="number" name="min_price" class="filter-input"
                                   placeholder="Min $" min="0" step="0.01"
                                   value="{{ request('min_price') }}" style="width:50%;">
                            <span class="price-sep">–</span>
                            <input type="number" name="max_price" class="filter-input"
                                   placeholder="Max $" min="0" step="0.01"
                                   value="{{ request('max_price') }}" style="width:50%;">
                        </div>
                    </div>

                    {{-- Apply button --}}
                    <div class="filter-section">
                        <button type="submit" class="btn-apply">
                            <i class="bi bi-search me-1"></i>Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </aside>

        {{-- ── MAIN CONTENT ─────────────────────────────────────── --}}
        <div class="browse-main">

            {{-- Active filter chips --}}
            @php
                $hasFilters = request('search') || request('category') || request('min_price') || request('max_price');
                $selectedCat = $categories->firstWhere('id', request('category'));
            @endphp
            @if($hasFilters)
            <div class="active-filters">
                @if(request('search'))
                    <span class="filter-chip">
                        <i class="bi bi-search" style="font-size:.75rem;"></i>
                        "{{ request('search') }}"
                        <a href="{{ route('auctions.index', array_merge(request()->except('search'), request()->only('sort', 'category', 'min_price', 'max_price'))) }}">×</a>
                    </span>
                @endif
                @if($selectedCat)
                    <span class="filter-chip">
                        <i class="bi {{ $selectedCat->icon ?? 'bi-tag' }}" style="font-size:.75rem;"></i>
                        {{ $selectedCat->name }}
                        <a href="{{ route('auctions.index', array_merge(request()->except('category'), [])) }}">×</a>
                    </span>
                @endif
                @if(request('min_price'))
                    <span class="filter-chip">
                        Min ${{ number_format(request('min_price'), 0) }}
                        <a href="{{ route('auctions.index', array_merge(request()->except('min_price'), [])) }}">×</a>
                    </span>
                @endif
                @if(request('max_price'))
                    <span class="filter-chip">
                        Max ${{ number_format(request('max_price'), 0) }}
                        <a href="{{ route('auctions.index', array_merge(request()->except('max_price'), [])) }}">×</a>
                    </span>
                @endif
                <a href="{{ route('auctions.index', request()->only('sort')) }}"
                   style="font-size:.78rem;color:var(--muted);text-decoration:none;">
                    Clear all ×
                </a>
            </div>
            @endif

            {{-- Toolbar --}}
            <div class="browse-toolbar">
                <div class="result-count">
                    @if($auctions->total() > 0)
                        <span>{{ number_format($auctions->total()) }}</span>
                        auction{{ $auctions->total() !== 1 ? 's' : '' }} found
                    @else
                        No results
                    @endif
                </div>
                <form method="GET" action="{{ route('auctions.index') }}" id="sortForm">
                    {{-- Preserve all current filters --}}
                    @foreach(request()->except('sort') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <div class="d-flex align-items-center gap-2">
                        <label for="sort" style="font-size:.83rem;color:var(--muted);white-space:nowrap;">Sort by</label>
                        <select name="sort" id="sort" class="sort-select"
                                onchange="document.getElementById('sortForm').submit()">
                            <option value=""            {{ !request('sort') ? 'selected' : '' }}>Newest</option>
                            <option value="ending_soon" {{ request('sort') === 'ending_soon' ? 'selected' : '' }}>Ending Soon</option>
                            <option value="price_asc"   {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low → High</option>
                            <option value="price_desc"  {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                            <option value="most_bids"   {{ request('sort') === 'most_bids' ? 'selected' : '' }}>Most Bids</option>
                        </select>
                    </div>
                </form>
            </div>

            {{-- Auction grid --}}
            @forelse($auctions as $auction)
                @if($loop->first)<div class="auction-grid">@endif

                <a href="{{ route('auctions.show', $auction) }}" class="a-card">
                    {{-- Image --}}
                    <div class="a-img">
                        @if($auction->firstImage())
                            <img src="{{ Storage::url($auction->firstImage()) }}"
                                 alt="{{ $auction->title }}" loading="lazy">
                        @else
                            <i class="bi {{ $auction->category?->icon ?? 'bi-image' }} a-img-icon"></i>
                        @endif
                        <div class="a-badge-wrap">
                            <span class="badge-cat">{{ $auction->category?->name ?? 'Uncategorised' }}</span>
                            <span class="badge-live-sm">● LIVE</span>
                        </div>
                        <span class="badge-bids">
                            <i class="bi bi-hand-thumbs-up me-1"></i>{{ $auction->bids_count }} bid{{ $auction->bids_count !== 1 ? 's' : '' }}
                        </span>
                    </div>

                    {{-- Body --}}
                    <div class="a-body">
                        <div class="a-title">{{ Str::limit($auction->title, 55) }}</div>
                        <div>
                            <div class="a-price-label">Current bid</div>
                            <div class="a-price">${{ number_format($auction->current_price, 2) }}</div>
                        </div>
                        <div class="a-meta">
                            @if($auction->location)
                                <span class="a-loc">
                                    <i class="bi bi-geo-alt"></i>{{ Str::limit($auction->location, 18) }}
                                </span>
                            @else
                                <span></span>
                            @endif
                            <span class="countdown {{ $auction->end_time?->diffInHours(now()) < 1 ? 'urgent' : ($auction->end_time?->diffInHours(now()) < 24 ? 'warning' : 'normal') }}"
                                  data-end-time="{{ $auction->end_time?->toIso8601String() }}">
                            </span>
                        </div>
                    </div>
                </a>

                @if($loop->last)</div>@endif
            @empty
                <div class="empty-state">
                    <i class="bi bi-search empty-icon"></i>
                    <h4>No auctions found</h4>
                    <p>
                        @if($hasFilters)
                            Try adjusting or removing your filters to see more results.
                        @else
                            There are no active auctions right now. Check back soon!
                        @endif
                    </p>
                    @if($hasFilters)
                        <a href="{{ route('auctions.index') }}" class="btn btn-primary">
                            <i class="bi bi-x-circle me-1"></i>Clear All Filters
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="bi bi-house me-1"></i>Back to Home
                        </a>
                    @endif
                </div>
            @endforelse

            {{-- Pagination --}}
            @if($auctions->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
                    <p class="text-muted mb-0" style="font-size:.85rem;">
                        Showing {{ $auctions->firstItem() }}–{{ $auctions->lastItem() }}
                        of {{ number_format($auctions->total()) }} auctions
                    </p>
                    {{ $auctions->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>{{-- /browse-main --}}
    </div>{{-- /browse-layout --}}
</div>{{-- /container --}}

{{-- ── Mobile offcanvas filter ──────────────────────────────────── --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas" style="width:280px;">
    <div class="offcanvas-header" style="background:linear-gradient(135deg,#0f172a,#1e293b);">
        <h6 class="offcanvas-title text-white fw-700">
            <i class="bi bi-sliders me-2"></i>Filters
        </h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <form method="GET" action="{{ route('auctions.index') }}">
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <div class="filter-section">
                <div class="filter-label"><i class="bi bi-search me-1"></i>Search</div>
                <input type="text" name="search" class="filter-input"
                       placeholder="Keyword, title…" value="{{ request('search') }}">
            </div>

            <div class="filter-section">
                <div class="filter-label"><i class="bi bi-grid me-1"></i>Category</div>
                <select name="category" class="filter-input">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-section">
                <div class="filter-label"><i class="bi bi-currency-dollar me-1"></i>Price Range</div>
                <div class="price-row">
                    <input type="number" name="min_price" class="filter-input"
                           placeholder="Min $" value="{{ request('min_price') }}" style="width:50%;">
                    <span class="price-sep">–</span>
                    <input type="number" name="max_price" class="filter-input"
                           placeholder="Max $" value="{{ request('max_price') }}" style="width:50%;">
                </div>
            </div>

            <div class="filter-section">
                <button type="submit" class="btn-apply">
                    <i class="bi bi-search me-1"></i>Apply Filters
                </button>
</div>

@endsection