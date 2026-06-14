@extends('layouts.app')

@section('title', $auction->title)
@section('meta_description', Str::limit(strip_tags($auction->description), 160))

@push('styles')
<style>
    .auction-hero {
        background: #fff;
        border-radius: 20px;
        border: 1px solid var(--border);
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(0,0,0,.06);
    }
    .auction-gallery {
        position: relative;
        background: #f8fafc;
    }
    .auction-gallery .main-img {
        width: 100%;
        max-height: 480px;
        object-fit: contain;
        background: #f1f5f9;
    }
    .auction-gallery .main-placeholder {
        height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        color: #cbd5e1;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    }
    .thumb-strip { display: flex; gap: .5rem; padding: .75rem; overflow-x: auto; background: #f8fafc; }
    .thumb-strip img {
        width: 72px; height: 72px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid transparent;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color .15s;
    }
    .thumb-strip img.active, .thumb-strip img:hover { border-color: var(--primary); }

    .bid-panel {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--border);
        padding: 1.5rem;
        position: sticky;
        top: 80px;
    }
    .bid-panel .price-display {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
    }
    .bid-panel .price-label {
        font-size: .82rem;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }
    .bid-input-wrap {
        position: relative;
    }
    .bid-input-wrap .currency-prefix {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 700;
        color: var(--muted);
    }
    .bid-input-wrap input {
        padding-left: 28px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 10px;
        border: 2px solid var(--border);
    }
    .bid-input-wrap input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(99,102,241,.15);
    }
    .time-box {
        background: linear-gradient(135deg, #0f172a, #1e1b4b);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .time-box .label { font-size: .78rem; color: rgba(255,255,255,.6); font-weight: 600; }
    .time-box .value { font-size: 1.1rem; font-weight: 800; }

    .info-row { display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid var(--border); font-size: .88rem; }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { color: var(--muted); font-weight: 500; }
    .info-row .val { font-weight: 600; color: #1e293b; }

    .bids-table .bid-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .6rem .5rem;
        border-radius: 8px;
        transition: background .15s;
        font-size: .88rem;
    }
    .bids-table .bid-row:hover { background: #f8fafc; }
    .bids-table .bid-row.top-bid { background: rgba(99,102,241,.06); }
    .bidder-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        flex-shrink: 0;
    }
    .bid-amount { font-weight: 800; color: var(--primary); }
    .top-badge { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; font-size: .68rem; font-weight: 700; padding: .1rem .45rem; border-radius: 99px; }

    .section-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--border);
        padding: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .section-card h5 {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 1rem;
        padding-bottom: .75rem;
        border-bottom: 1px solid var(--border);
    }

    .related-card img { height: 140px; object-fit: cover; }
    .related-card .card-body { padding: .85rem; }

    .live-dot {
        display: inline-block;
        width: 8px; height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-live 1.5s infinite;
        margin-right: 5px;
    }

    .status-closed .bid-panel { opacity: .8; }
    .winner-banner {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        color: #fff;
        margin-bottom: 1rem;
    }
</style>
@endpush

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb" style="font-size:.85rem;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('auctions.index') }}">Auctions</a></li>
            @if($auction->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('auctions.index', ['category' => $auction->category_id]) }}">{{ $auction->category->name }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active">{{ Str::limit($auction->title, 40) }}</li>
        </ol>
    </nav>

    <div class="row g-4">

        {{-- LEFT: Gallery + Details --}}
        <div class="col-lg-8">

            {{-- Gallery --}}
            <div class="auction-hero mb-3">
                <div class="auction-gallery">
                    @if($auction->images && count($auction->images) > 0)
                        <img id="mainImage"
                             src="{{ Storage::url($auction->images[0]) }}"
                             class="main-img w-100"
                             alt="{{ $auction->title }}">
                        @if(count($auction->images) > 1)
                            <div class="thumb-strip" id="thumbStrip">
                                @foreach($auction->images as $i => $img)
                                    <img src="{{ Storage::url($img) }}"
                                         class="{{ $i === 0 ? 'active' : '' }}"
                                         onclick="switchImage(this, '{{ Storage::url($img) }}')"
                                         alt="Image {{ $i+1 }}">
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="main-placeholder">
                            <i class="bi {{ $auction->category?->icon ?? 'bi-image' }}"></i>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Title + status --}}
            <div class="section-card">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    @if($auction->isActive())
                        <span class="badge badge-live px-3 py-2" style="font-size:.8rem;">
                            <span class="live-dot"></span>LIVE AUCTION
                        </span>
                    @elseif($auction->status === 'closed')
                        <span class="badge badge-closed px-3 py-2" style="font-size:.8rem;">CLOSED</span>
                    @endif
                    @if($auction->category)
                        <span class="badge" style="background:rgba(99,102,241,.1);color:#6366f1;font-size:.8rem;">
                            <i class="bi {{ $auction->category->icon ?? 'bi-tag' }} me-1"></i>{{ $auction->category->name }}
                        </span>
                    @endif
                    @if($auction->condition)
                        <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:.78rem;">{{ ucfirst($auction->condition) }}</span>
                    @endif
                </div>
                <h1 style="font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:.75rem;">{{ $auction->title }}</h1>
                <div class="d-flex flex-wrap gap-3 text-muted" style="font-size:.85rem;">
                    <span><i class="bi bi-person me-1"></i>Seller: <strong>{{ $auction->seller?->name }}</strong></span>
                    <span><i class="bi bi-eye me-1"></i>{{ number_format($auction->views) }} views</span>
                    <span><i class="bi bi-calendar me-1"></i>Listed {{ $auction->created_at->diffForHumans() }}</span>
                    @if($auction->location)
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $auction->location }}</span>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            <div class="section-card">
                <h5><i class="bi bi-file-text me-2 text-primary"></i>Description</h5>
                <div style="line-height:1.75;color:#374151;font-size:.95rem;">
                    {!! nl2br(e($auction->description)) !!}
                </div>
            </div>

            {{-- Auction Details --}}
            <div class="section-card">
                <h5><i class="bi bi-info-circle me-2 text-primary"></i>Auction Details</h5>
                <div class="info-row">
                    <span class="lbl">Starting Price</span>
                    <span class="val">${{ number_format($auction->starting_price, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Current Price</span>
                    <span class="val text-primary fw-800" id="currentPriceDetail">${{ number_format($auction->current_price, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Bid Increment</span>
                    <span class="val">${{ number_format($auction->bid_increment, 2) }}</span>
                </div>
                @if($auction->reserve_price)
                    <div class="info-row">
                        <span class="lbl">Reserve Price</span>
                        <span class="val">
                            @if($auction->current_price >= $auction->reserve_price)
                                <span class="text-success"><i class="bi bi-check-circle me-1"></i>Reserve met</span>
                            @else
                                <span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Reserve not met</span>
                            @endif
                        </span>
                    </div>
                @endif
                <div class="info-row">
                    <span class="lbl">Total Bids</span>
                    <span class="val" id="totalBidsDetail">{{ $auction->bids->count() }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Start Time</span>
                    <span class="val">{{ $auction->start_time ? $auction->start_time->format('M d, Y H:i') : '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">End Time</span>
                    <span class="val">{{ $auction->end_time?->format('M d, Y H:i') }}</span>
                </div>
                @if($auction->condition)
                    <div class="info-row">
                        <span class="lbl">Condition</span>
                        <span class="val">{{ ucfirst($auction->condition) }}</span>
                    </div>
                @endif
                @if($auction->location)
                    <div class="info-row">
                        <span class="lbl">Location</span>
                        <span class="val">{{ $auction->location }}</span>
                    </div>
                @endif
            </div>

            {{-- Bid History --}}
            <div class="section-card">
                <h5><i class="bi bi-list-ol me-2 text-primary"></i>Bid History
                    <span class="badge ms-1" style="background:rgba(99,102,241,.1);color:var(--primary);font-size:.8rem;">
                        {{ $auction->bids->count() }} bids
                    </span>
                </h5>
                @forelse($auction->bids->take(15) as $bid)
                    <div class="bids-table">
                        <div class="bid-row {{ $loop->first ? 'top-bid' : '' }}">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bidder-avatar">{{ strtoupper(substr($bid->user?->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="fw-600" style="font-size:.85rem;">{{ $bid->user?->name ?? 'Anonymous' }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $bid->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if($loop->first)
                                    <span class="top-badge">🏆 TOP</span>
                                @endif
                                <span class="bid-amount">${{ number_format($bid->amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-hand-thumbs-up fs-3 d-block mb-2 opacity-25"></i>
                        <small>No bids yet. Be the first to bid!</small>
                    </div>
                @endforelse
            </div>

        </div>

        {{-- RIGHT: Bid Panel --}}
        <div class="col-lg-4">
            <div class="bid-panel {{ $auction->status === 'closed' ? 'status-closed' : '' }}">

                {{-- Winner banner (closed auction) --}}
                @if($auction->status === 'closed' && $auction->winner)
                    <div class="winner-banner">
                        <div class="fw-700"><i class="bi bi-trophy me-2"></i>Auction Winner</div>
                        <div class="mt-1">{{ $auction->winner->name }}</div>
                        <div style="font-size:1.4rem;font-weight:800;">${{ number_format($auction->current_price, 2) }}</div>
                    </div>
                @endif

                {{-- Live price --}}
                <div class="mb-3">
                    <div class="price-label mb-1">
                        {{ $auction->isActive() ? 'Current Bid' : 'Final Price' }}
                    </div>
                    <div class="price-display" id="livePrice">${{ number_format($auction->current_price, 2) }}</div>
                    <div class="text-muted mt-1" style="font-size:.8rem;">
                        <span id="liveBidCount">{{ $auction->bids->count() }}</span> bid{{ $auction->bids->count() != 1 ? 's' : '' }}
                        &bull; Next min: <strong id="liveMinBid">${{ number_format($auction->minimumBid(), 2) }}</strong>
                    </div>
                </div>

                {{-- Countdown timer --}}
                @if($auction->isActive())
                    <div class="time-box mb-3">
                        <div>
                            <div class="label">Time Remaining</div>
                            <div class="value">
                                <span class="countdown" data-end-time="{{ $auction->end_time?->toIso8601String() }}"></span>
                            </div>
                        </div>
                        <i class="bi bi-clock fs-3 text-warning"></i>
                    </div>
                @else
                    <div class="time-box mb-3" style="background:linear-gradient(135deg,#374151,#4b5563);">
                        <div>
                            <div class="label">Auction Ended</div>
                            <div class="value">{{ $auction->end_time?->format('M d, Y') }}</div>
                        </div>
                        <i class="bi bi-lock fs-3 opacity-50"></i>
                    </div>
                @endif

                {{-- Bid form --}}
                @if($auction->isActive())
                    @auth
                        @if(Auth::id() !== $auction->user_id)
                            <form action="{{ route('auctions.bids.store', $auction) }}" method="POST" id="bidForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-600" style="font-size:.85rem;">Your Bid Amount</label>
                                    <div class="bid-input-wrap">
                                        <span class="currency-prefix">$</span>
                                        <input type="number"
                                               name="amount"
                                               id="bidAmount"
                                               class="form-control"
                                               min="{{ $auction->minimumBid() }}"
                                               step="0.01"
                                               value="{{ number_format($auction->minimumBid(), 2, '.', '') }}"
                                               required>
                                    </div>
                                    <small class="text-muted mt-1 d-block">
                                        Minimum bid: <strong>${{ number_format($auction->minimumBid(), 2) }}</strong>
                                    </small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-700 mb-2">
                                    <i class="bi bi-hammer me-2"></i>Place Bid
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning text-center" style="font-size:.88rem;">
                                <i class="bi bi-info-circle me-1"></i>You cannot bid on your own auction.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 fw-700 mb-2">
                            <i class="bi bi-person me-2"></i>Login to Bid
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 fw-600">
                            Create Free Account
                        </a>
                    @endauth
                @endif

                {{-- Watchlist toggle --}}
                @auth
                    @if(Auth::id() !== $auction->user_id)
                        <form action="{{ route('auctions.watch', $auction) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn w-100 fw-600 {{ $isWatching ? 'btn-warning' : 'btn-outline-secondary' }}" style="font-size:.88rem;">
                                <i class="bi {{ $isWatching ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                                {{ $isWatching ? 'Remove from Watchlist' : 'Add to Watchlist' }}
                            </button>
                        </form>
                    @endif
                @endauth

                {{-- Seller info --}}
                <hr class="my-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bidder-avatar" style="width:40px;height:40px;font-size:1rem;">
                        {{ strtoupper(substr($auction->seller?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-700" style="font-size:.9rem;">{{ $auction->seller?->name }}</div>
                        <div class="text-muted" style="font-size:.78rem;">Seller</div>
                    </div>
                </div>

                {{-- Edit/delete (own auction) --}}
                @auth
                    @if(Auth::id() === $auction->user_id && in_array($auction->status, ['pending', 'rejected']))
                        <hr class="my-3">
                        <div class="d-flex gap-2">
                            <a href="{{ route('auctions.edit', $auction) }}" class="btn btn-outline-primary btn-sm flex-fill fw-600">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form action="{{ route('auctions.destroy', $auction) }}" method="POST"
                                  onsubmit="return confirm('Delete this auction? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm fw-600">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth

            </div>
        </div>
    </div>

    {{-- Related Auctions --}}
    @if($relatedAuctions->count() > 0)
        <div class="mt-5">
            <h5 class="fw-800 mb-3">
                <i class="bi bi-grid me-2 text-primary"></i>More in {{ $auction->category?->name }}
            </h5>
            <div class="row g-3">
                @foreach($relatedAuctions as $related)
                    <div class="col-sm-6 col-md-3">
                        <a href="{{ route('auctions.show', $related) }}" class="text-decoration-none">
                            <div class="card auction-card h-100 related-card">
                                @if($related->firstImage())
                                    <img src="{{ Storage::url($related->firstImage()) }}" class="card-img-top" alt="{{ $related->title }}">
                                @else
                                    <div style="height:140px;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#94a3b8;">
                                        <i class="bi {{ $related->category?->icon ?? 'bi-image' }}"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <div class="fw-700 mb-1" style="font-size:.85rem;color:#1e293b;">{{ Str::limit($related->title, 40) }}</div>
                                    <div class="fw-800 text-primary">${{ number_format($related->current_price, 2) }}</div>
                                    <div class="text-muted mt-1" style="font-size:.75rem;">
                                        <span class="countdown" data-end-time="{{ $related->end_time?->toIso8601String() }}"></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
// Image gallery switcher
function switchImage(thumb, url) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('#thumbStrip img').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

// AJAX price polling every 8 seconds
@if($auction->isActive())
(function pollPrice() {
    setInterval(async () => {
        try {
            const res  = await fetch('{{ route('auctions.price', $auction) }}');
            const data = await res.json();
            if (!data.is_active) { location.reload(); return; }

            const fmt = n => '$' + parseFloat(n).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});

            document.getElementById('livePrice').textContent      = fmt(data.current_price);
            document.getElementById('liveMinBid').textContent     = fmt(data.minimum_bid);
            document.getElementById('liveBidCount').textContent   = data.total_bids;
            document.getElementById('currentPriceDetail').textContent = fmt(data.current_price);
            document.getElementById('totalBidsDetail').textContent = data.total_bids;

            const bidInput = document.getElementById('bidAmount');
            if (bidInput) {
                bidInput.min   = data.minimum_bid;
                bidInput.value = parseFloat(data.minimum_bid).toFixed(2);
            }
        } catch (e) { /* silent */ }
    }, 8000);
})();
@endif
</script>
@endpush
