@extends('layouts.app')

@section('title', $auction->title)
@section('meta_description', Str::limit(strip_tags($auction->description), 155))

@push('styles')
<style>
/* ── Page header bar ─────────────────────────────────────────── */
.detail-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
    padding: 1.25rem 0;
    border-bottom: 1px solid rgba(255,255,255,.06);
}
.breadcrumb-custom { display:flex; gap:.45rem; align-items:center; }
.breadcrumb-custom a { color:rgba(255,255,255,.5); font-size:.82rem; text-decoration:none; }
.breadcrumb-custom a:hover { color:#fff; }
.breadcrumb-custom .sep { color:rgba(255,255,255,.3); font-size:.75rem; }
.breadcrumb-custom .cur { color:rgba(255,255,255,.85); font-size:.82rem;
    max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

/* ── Two-column layout ───────────────────────────────────────── */
.detail-layout { display:flex; gap:1.75rem; align-items:flex-start; padding:2rem 0 4rem; }
.detail-left  { flex:1; min-width:0; }
.detail-right { width:340px; flex-shrink:0; position:sticky; top:80px; }

/* ── Image gallery ───────────────────────────────────────────── */
.gallery-main {
    border-radius:16px; overflow:hidden; background:linear-gradient(135deg,#f1f5f9,#e2e8f0);
    aspect-ratio:4/3; display:flex; align-items:center; justify-content:center;
    position:relative; border:1px solid var(--border);
}
.gallery-main img { width:100%; height:100%; object-fit:cover; }
.gallery-main-icon { font-size:5rem; color:#94a3b8; }
.gallery-thumbs { display:flex; gap:.5rem; margin-top:.6rem; overflow-x:auto; padding-bottom:.25rem; }
.gallery-thumb {
    width:72px; height:72px; border-radius:8px; overflow:hidden; flex-shrink:0;
    cursor:pointer; border:2px solid transparent; transition:border-color .18s;
    background:#e2e8f0; display:flex; align-items:center; justify-content:center;
}
.gallery-thumb.active { border-color:var(--primary); }
.gallery-thumb img { width:100%; height:100%; object-fit:cover; }

/* ── Detail pills ────────────────────────────────────────────── */
.detail-pills { display:flex; flex-wrap:wrap; gap:.5rem; margin:1rem 0; }
.dpill {
    display:inline-flex; align-items:center; gap:.35rem;
    background:#f8fafc; border:1px solid var(--border);
    border-radius:99px; padding:.3rem .85rem; font-size:.8rem; color:#475569;
}
.dpill i { font-size:.9rem; }

/* ── Description ─────────────────────────────────────────────── */
.desc-text { font-size:.93rem; line-height:1.75; color:#334155; }
.desc-text.collapsed { max-height:120px; overflow:hidden; position:relative; }
.desc-text.collapsed::after {
    content:''; position:absolute; bottom:0; left:0; right:0;
    height:50px; background:linear-gradient(to bottom,transparent,#fff);
}
.btn-read-more { background:none; border:none; color:var(--primary); font-size:.85rem;
    font-weight:600; padding:0; cursor:pointer; margin-top:.35rem; }

/* ── Bid sidebar card ────────────────────────────────────────── */
.bid-card {
    background:#fff; border:1px solid var(--border); border-radius:20px;
    overflow:hidden; box-shadow:0 4px 24px rgba(99,102,241,.1);
}
.bid-card-head {
    background:linear-gradient(135deg,#0f172a,#1e1b4b);
    padding:1.25rem 1.5rem;
}
.bid-card-head .auction-title-sm { color:rgba(255,255,255,.7); font-size:.8rem; margin-bottom:.25rem; }
.bid-card-head .live-dot { display:inline-flex; align-items:center; gap:.4rem;
    background:rgba(16,185,129,.2); border:1px solid rgba(16,185,129,.4);
    color:#6ee7b7; font-size:.75rem; font-weight:700;
    padding:.2rem .6rem; border-radius:99px; }
.live-dot-pulse { width:7px; height:7px; background:#10b981; border-radius:50%;
    animation:pulse-live 1.5s infinite; }

.price-display { padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); }
.price-label { font-size:.75rem; color:var(--muted); font-weight:600;
    text-transform:uppercase; letter-spacing:.05em; margin-bottom:.2rem; }
.price-big { font-size:2.4rem; font-weight:800; color:var(--primary); line-height:1;
    transition:color .3s; }
.price-big.flash { color:var(--success); }
.price-meta { display:flex; gap:1rem; margin-top:.5rem; }
.price-meta-item { font-size:.8rem; color:var(--muted); }
.price-meta-item strong { color:#334155; }

.timer-display { padding:.9rem 1.5rem; background:#fafafa; border-bottom:1px solid var(--border); }
.timer-label { font-size:.72rem; color:var(--muted); text-transform:uppercase;
    letter-spacing:.05em; margin-bottom:.3rem; }
.timer-units { display:flex; gap:.6rem; }
.timer-unit { text-align:center; flex:1; }
.timer-unit .tu-num { font-size:1.5rem; font-weight:800; line-height:1;
    color:#0f172a; font-variant-numeric:tabular-nums; }
.timer-unit .tu-lab { font-size:.65rem; color:var(--muted); margin-top:.1rem; text-transform:uppercase; }
.timer-sep { font-size:1.3rem; font-weight:800; color:var(--muted); align-self:flex-start; margin-top:.1rem; }

.bid-form-wrap { padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); }
.bid-amount-row { display:flex; gap:.5rem; }
.bid-input {
    flex:1; border:2px solid var(--border); border-radius:10px;
    padding:.65rem 1rem; font-size:1rem; font-weight:600; color:#0f172a;
    outline:none; transition:border-color .2s, box-shadow .2s; font-family:inherit;
}
.bid-input:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(99,102,241,.15); }
.bid-input.error { border-color:var(--danger); box-shadow:0 0 0 4px rgba(239,68,68,.12); }
.bid-submit {
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    color:#fff; border:none; border-radius:10px; padding:.65rem 1.25rem;
    font-weight:700; font-size:.95rem; cursor:pointer; white-space:nowrap;
    transition:transform .15s,box-shadow .15s; font-family:inherit;
}
.bid-submit:hover { transform:translateY(-1px); box-shadow:0 4px 14px rgba(99,102,241,.4); }
.bid-submit:disabled { opacity:.6; cursor:not-allowed; transform:none; }
.bid-hint { font-size:.78rem; color:var(--muted); margin-top:.4rem; }
.bid-feedback { border-radius:8px; padding:.55rem .9rem; font-size:.83rem;
    font-weight:600; margin-top:.6rem; display:none; }
.bid-feedback.success { background:#d1fae5; color:#065f46; }
.bid-feedback.error   { background:#fee2e2; color:#991b1b; }

/* Watch + share row */
.action-row { padding:1rem 1.5rem; display:flex; gap:.6rem; }
.btn-watch {
    flex:1; border:1px solid var(--border); background:#fff; border-radius:10px;
    padding:.6rem; font-size:.85rem; font-weight:600; color:#475569; cursor:pointer;
    display:flex; align-items:center; justify-content:center; gap:.4rem;
    transition:all .18s; font-family:inherit;
}
.btn-watch:hover { border-color:var(--danger); color:var(--danger); }
.btn-watch.watching { border-color:var(--danger); color:var(--danger); background:#fff5f5; }
.btn-share {
    border:1px solid var(--border); background:#fff; border-radius:10px;
    padding:.6rem .9rem; font-size:.85rem; font-weight:600; color:#475569;
    cursor:pointer; display:flex; align-items:center; gap:.4rem;
    transition:all .18s; font-family:inherit;
}
.btn-share:hover { border-color:var(--primary); color:var(--primary); }

/* Seller card */
.seller-card {
    margin-top:1rem; background:#fff; border:1px solid var(--border);
    border-radius:16px; padding:1.25rem 1.5rem;
}
.seller-avatar {
    width:48px; height:48px; border-radius:50%;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    color:#fff; font-size:1.2rem; font-weight:800;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.seller-name { font-weight:700; font-size:.95rem; color:#0f172a; }
.seller-since { font-size:.78rem; color:var(--muted); }

/* ── Bid history ─────────────────────────────────────────────── */
.bids-section { margin-top:2rem; }
.section-title { font-size:1.15rem; font-weight:800; color:#0f172a; margin-bottom:1rem;
    display:flex; align-items:center; gap:.5rem; }
.bid-row {
    display:flex; align-items:center; gap:.75rem;
    padding:.75rem 0; border-bottom:1px solid #f1f5f9;
}
.bid-row:last-child { border-bottom:none; }
.bid-avatar-sm {
    width:34px; height:34px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,#6366f1,#818cf8);
    color:#fff; font-size:.78rem; font-weight:700;
    display:flex; align-items:center; justify-content:center;
}
.bid-winner .bid-avatar-sm { background:linear-gradient(135deg,#f59e0b,#d97706); }
.bid-user { font-size:.85rem; font-weight:600; color:#334155; }
.bid-time { font-size:.75rem; color:var(--muted); }
.bid-amount-val { font-weight:800; color:var(--primary); font-size:.95rem; margin-left:auto; }
.bid-winner .bid-amount-val { color:var(--success); }
.badge-winning { background:#d1fae5; color:#065f46; font-size:.68rem; font-weight:700;
    padding:.15rem .55rem; border-radius:99px; }

/* ── Related auctions ────────────────────────────────────────── */
.related-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:1rem; }

/* ── Closed overlay ──────────────────────────────────────────── */
.closed-banner {
    background:linear-gradient(135deg,#0f172a,#1e293b);
    border-radius:12px; padding:1.25rem 1.5rem; text-align:center; color:#fff;
}
.closed-banner .winner-name { color:var(--accent); font-weight:800; font-size:1.1rem; }

/* ── Responsive ──────────────────────────────────────────────── */
@media(max-width:768px){
    .detail-layout { flex-direction:column; padding:1rem 0 3rem; }
    .detail-right { width:100%; position:static; }
    .price-big { font-size:1.8rem; }
}
</style>
@endpush

@section('content')

{{-- ── Header breadcrumb ─────────────────────────────────────── --}}
<div class="detail-header">
    <div class="container">
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Home</a>
            <span class="sep"><i class="bi bi-chevron-right"></i></span>
            <a href="{{ route('auctions.index') }}">Browse</a>
            <span class="sep"><i class="bi bi-chevron-right"></i></span>
            @if($auction->category)
                <a href="{{ route('auctions.index', ['category' => $auction->category_id]) }}">
                    {{ $auction->category->name }}
                </a>
                <span class="sep"><i class="bi bi-chevron-right"></i></span>
            @endif
            <span class="cur">{{ $auction->title }}</span>
        </div>
    </div>
</div>

<div class="container">
    <div class="detail-layout">

        {{-- ══════════════════════════════════════════════════════
             LEFT — images + details + bid history
        ══════════════════════════════════════════════════════════ --}}
        <div class="detail-left">

            {{-- Gallery --}}
            <div class="gallery-main" id="mainImg">
                @if($auction->images && count($auction->images) > 0)
                    <img src="{{ Storage::url($auction->images[0]) }}"
                         alt="{{ $auction->title }}" id="mainImgEl">
                @else
                    <i class="bi {{ $auction->category?->icon ?? 'bi-image' }} gallery-main-icon"></i>
                @endif
            </div>

            @if($auction->images && count($auction->images) > 1)
            <div class="gallery-thumbs">
                @foreach($auction->images as $i => $img)
                    <div class="gallery-thumb {{ $i === 0 ? 'active' : '' }}"
                         onclick="switchImage('{{ Storage::url($img) }}', this)">
                        <img src="{{ Storage::url($img) }}" alt="Image {{ $i+1 }}">
                    </div>
                @endforeach
            </div>
            @endif

            {{-- Title + pills --}}
            <h1 class="fw-800 mt-3 mb-0" style="font-size:1.6rem;color:#0f172a;line-height:1.25;">
                {{ $auction->title }}
            </h1>

            <div class="detail-pills">
                <span class="dpill">
                    <i class="bi {{ $auction->category?->icon ?? 'bi-tag' }} text-primary"></i>
                    {{ $auction->category?->name ?? 'Uncategorised' }}
                </span>
                <span class="dpill">
                    <i class="bi bi-star-fill text-warning"></i>
                    {{ ucfirst($auction->condition) }}
                </span>
                @if($auction->location)
                <span class="dpill">
                    <i class="bi bi-geo-alt text-danger"></i>
                    {{ $auction->location }}
                </span>
                @endif
                <span class="dpill">
                    <i class="bi bi-eye text-muted"></i>
                    {{ number_format($auction->views) }} views
                </span>
                <span class="dpill">
                    <i class="bi bi-hand-thumbs-up text-primary"></i>
                    {{ $auction->total_bids }} bid{{ $auction->total_bids !== 1 ? 's' : '' }}
                </span>
            </div>

            {{-- Description --}}
            <h2 class="fw-700 mb-2" style="font-size:1rem;color:#0f172a;">Description</h2>
            <div class="desc-text collapsed" id="descBox">
                {!! nl2br(e($auction->description)) !!}
            </div>
            <button class="btn-read-more" id="readMoreBtn" onclick="toggleDesc()">
                Read more <i class="bi bi-chevron-down"></i>
            </button>

            {{-- Bid history --}}
            <div class="bids-section">
                <div class="section-title">
                    <i class="bi bi-clock-history text-primary"></i>
                    Bid History
                    <span class="badge ms-1" style="background:rgba(99,102,241,.1);color:var(--primary);font-size:.75rem;">
                        {{ $auction->bids->count() }}
                    </span>
                </div>

                @if($auction->bids->isEmpty())
                    <div class="text-center py-4 text-muted" style="background:#f8fafc;border-radius:12px;">
                        <i class="bi bi-hand-thumbs-up d-block mb-2 fs-2" style="color:#cbd5e1;"></i>
                        No bids yet — be the first!
                    </div>
                @else
                    <div class="card p-0" style="border-radius:12px;overflow:hidden;">
                        @foreach($auction->bids->sortByDesc('amount') as $bid)
                            @php $isWinner = $auction->winner_bid_id && $bid->id == $auction->winner_bid_id; @endphp
                            <div class="bid-row px-3 {{ $isWinner ? 'bid-winner' : '' }}"
                                 style="{{ $isWinner ? 'background:#f0fdf4;' : '' }}">
                                <div class="bid-avatar-sm">
                                    {{ strtoupper(substr($bid->user?->name ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="bid-user">
                                        {{ $bid->user?->name ?? 'Anonymous' }}
                                        @if($isWinner)
                                            <span class="badge-winning ms-1">🏆 Winner</span>
                                        @endif
                                        @if($bid->is_winning && $auction->isActive())
                                            <span class="badge-winning ms-1">Leading</span>
                                        @endif
                                    </div>
                                    <div class="bid-time">{{ $bid->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="bid-amount-val">${{ number_format($bid->amount, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Related auctions --}}
            @if($relatedAuctions->count() > 0)
            <div class="mt-4">
                <div class="section-title">
                    <i class="bi bi-grid text-primary"></i>
                    More in {{ $auction->category?->name }}
                </div>
                <div class="related-grid">
                    @foreach($relatedAuctions as $rel)
                    <a href="{{ route('auctions.show', $rel) }}" class="text-decoration-none">
                        <div class="card auction-card h-100">
                            @if($rel->firstImage())
                                <img src="{{ Storage::url($rel->firstImage()) }}"
                                     class="card-img-top" alt="{{ $rel->title }}"
                                     style="height:130px;object-fit:cover;">
                            @else
                                <div style="height:130px;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#94a3b8;">
                                    <i class="bi {{ $rel->category?->icon ?? 'bi-image' }}"></i>
                                </div>
                            @endif
                            <div class="card-body p-2">
                                <div class="fw-700 mb-1" style="font-size:.82rem;color:#0f172a;">
                                    {{ Str::limit($rel->title, 35) }}
                                </div>
                                <div style="font-size:1rem;font-weight:800;color:var(--primary);">
                                    ${{ number_format($rel->current_price, 2) }}
                                </div>
                                <span class="countdown normal" style="font-size:.75rem;"
                                      data-end-time="{{ $rel->end_time?->toIso8601String() }}"></span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>{{-- /detail-left --}}

        {{-- ══════════════════════════════════════════════════════
             RIGHT — bid card + seller info
        ══════════════════════════════════════════════════════════ --}}
        <div class="detail-right">

            {{-- Bid card --}}
            <div class="bid-card">

                {{-- Head --}}
                <div class="bid-card-head">
                    <div class="auction-title-sm">{{ Str::limit($auction->title, 50) }}</div>
                    @if($auction->isActive())
                        <span class="live-dot">
                            <span class="live-dot-pulse"></span> LIVE
                        </span>
                    @elseif($auction->status === 'closed')
                        <span style="color:rgba(255,255,255,.5);font-size:.78rem;">
                            <i class="bi bi-lock me-1"></i>Auction closed
                        </span>
                    @endif
                </div>

                {{-- Price display --}}
                <div class="price-display">
                    <div class="price-label">
                        @if($auction->status === 'closed') Final price @else Current bid @endif
                    </div>
                    <div class="price-big" id="currentPrice">
                        ${{ number_format($auction->current_price, 2) }}
                    </div>
                    <div class="price-meta">
                        <div class="price-meta-item">
                            <i class="bi bi-hand-thumbs-up me-1"></i>
                            <strong id="totalBids">{{ $auction->total_bids }}</strong> bids
                        </div>
                        @if($auction->reserve_price)
                        <div class="price-meta-item">
                            <i class="bi bi-shield-check me-1"></i>
                            Reserve: ${{ number_format($auction->reserve_price, 2) }}
                        </div>
                        @endif
                        <div class="price-meta-item">
                            <i class="bi bi-arrow-up-circle me-1"></i>
                            +${{ number_format($auction->bid_increment, 2) }} min raise
                        </div>
                    </div>
                </div>

                {{-- Timer --}}
                @if($auction->isActive())
                <div class="timer-display">
                    <div class="timer-label"><i class="bi bi-clock me-1"></i>Time remaining</div>
                    <div class="timer-units">
                        <div class="timer-unit">
                            <div class="tu-num" id="t-days">00</div>
                            <div class="tu-lab">Days</div>
                        </div>
                        <div class="timer-sep">:</div>
                        <div class="timer-unit">
                            <div class="tu-num" id="t-hours">00</div>
                            <div class="tu-lab">Hours</div>
                        </div>
                        <div class="timer-sep">:</div>
                        <div class="timer-unit">
                            <div class="tu-num" id="t-mins">00</div>
                            <div class="tu-lab">Mins</div>
                        </div>
                        <div class="timer-sep">:</div>
                        <div class="timer-unit">
                            <div class="tu-num" id="t-secs">00</div>
                            <div class="tu-lab">Secs</div>
                        </div>
                    </div>
                </div>
                @elseif($auction->status === 'closed')
                <div class="timer-display">
                    <div class="closed-banner">
                        <div style="font-size:1.5rem;margin-bottom:.35rem;">🏆</div>
                        <div style="font-size:.8rem;color:rgba(255,255,255,.6);margin-bottom:.25rem;">Auction won by</div>
                        <div class="winner-name">
                            {{ $auction->winner?->name ?? 'No winner (no bids)' }}
                        </div>
                        @if($auction->winner_bid_id)
                        <div style="font-size:.82rem;color:rgba(255,255,255,.55);margin-top:.2rem;">
                            Winning bid: ${{ number_format($auction->current_price, 2) }}
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Bid form / auth gate / closed state --}}
                @if($auction->isActive())
                    @auth
                        @if(auth()->id() === $auction->user_id)
                        <div class="bid-form-wrap">
                            <div style="text-align:center;padding:.75rem;background:#f8fafc;border-radius:10px;">
                                <i class="bi bi-person-check text-muted d-block mb-1 fs-4"></i>
                                <span style="font-size:.85rem;color:var(--muted);">This is your auction</span>
                            </div>
                        </div>
                        @else
                        <div class="bid-form-wrap">
                            <div class="bid-hint mb-2">
                                Minimum bid:
                                <strong id="minBid">${{ number_format($auction->minimumBid(), 2) }}</strong>
                            </div>
                            <div class="bid-amount-row">
                                <input type="number"
                                       id="bidAmount"
                                       class="bid-input"
                                       placeholder="${{ number_format($auction->minimumBid(), 2) }}"
                                       min="{{ $auction->minimumBid() }}"
                                       step="{{ $auction->bid_increment }}"
                                       value="{{ number_format($auction->minimumBid(), 2, '.', '') }}">
                                <button class="bid-submit" id="bidBtn" onclick="submitBid()">
                                    <i class="bi bi-hammer me-1"></i>Bid
                                </button>
                            </div>
                            <div class="bid-feedback" id="bidFeedback"></div>
                            <div class="bid-hint mt-2">
                                <i class="bi bi-shield-check me-1 text-success"></i>
                                Secure auction — bids are binding
                            </div>
                        </div>
                        @endif
                    @else
                    <div class="bid-form-wrap">
                        <a href="{{ route('login') }}" class="bid-submit d-block text-center text-decoration-none"
                           style="display:flex!important;align-items:center;justify-content:center;gap:.4rem;">
                            <i class="bi bi-box-arrow-in-right"></i>Login to Place a Bid
                        </a>
                        <div class="bid-hint mt-2 text-center">
                            Don't have an account?
                            <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600;">Register free</a>
                        </div>
                    </div>
                    @endauth
                @endif

                {{-- Watch + share --}}
                @auth
                <div class="action-row">
                    <form action="{{ route('auctions.watch', $auction) }}" method="POST" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn-watch {{ $isWatching ? 'watching' : '' }}" style="width:100%;">
                            <i class="bi {{ $isWatching ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            {{ $isWatching ? 'Watching' : 'Watch' }}
                        </button>
                    </form>
                    <button class="btn-share" onclick="shareAuction()">
                        <i class="bi bi-share"></i> Share
                    </button>
                </div>
                @endauth

            </div>{{-- /bid-card --}}

            {{-- Seller card --}}
            <div class="seller-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="seller-avatar">
                        {{ strtoupper(substr($auction->seller?->name ?? 'S', 0, 1)) }}
                    </div>
                    <div>
                        <div class="seller-name">{{ $auction->seller?->name ?? 'Unknown Seller' }}</div>
                        <div class="seller-since">
                            Member since {{ $auction->seller?->created_at?->format('M Y') }}
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-2" style="font-size:.82rem;color:var(--muted);">
                    <span>
                        <i class="bi bi-collection me-1"></i>
                        <strong style="color:#334155;">
                            {{ $auction->seller?->auctions()->count() ?? 0 }}
                        </strong> auctions
                    </span>
                    <span>
                        <i class="bi bi-calendar me-1"></i>
                        Listed {{ $auction->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            {{-- Auction ID / admin link --}}
            @auth
                @if(auth()->user()->isAdmin())
                <div class="mt-2 text-center">
                    <a href="{{ route('admin.auctions.show', $auction) }}"
                       style="font-size:.78rem;color:var(--muted);text-decoration:none;">
                        <i class="bi bi-shield-check me-1"></i>Admin view
                    </a>
                </div>
                @endif
            @endauth

        </div>{{-- /detail-right --}}
    </div>{{-- /detail-layout --}}
</div>{{-- /container --}}

@endsection

@push('scripts')
<script>
/* ── Data from Laravel ────────────────────────────────────── */
const AUCTION_SLUG   = @json($auction->slug);
const AUCTION_ID     = @json($auction->id);
const IS_ACTIVE      = @json($auction->isActive());
const END_TIME       = @json($auction->end_time?->toIso8601String());
const PRICE_ENDPOINT = "{{ route('auctions.price', $auction) }}";
const BID_ENDPOINT   = "{{ route('auctions.bids.store', $auction) }}";
const CSRF           = document.querySelector('meta[name=csrf-token]').content;

/* ── Image gallery ────────────────────────────────────────── */
function switchImage(src, thumb) {
    const el = document.getElementById('mainImgEl');
    if (el) el.src = src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

/* ── Description toggle ───────────────────────────────────── */
function toggleDesc() {
    const box = document.getElementById('descBox');
    const btn = document.getElementById('readMoreBtn');
    const collapsed = box.classList.toggle('collapsed');
    btn.innerHTML = collapsed
        ? 'Read more <i class="bi bi-chevron-down"></i>'
        : 'Show less <i class="bi bi-chevron-up"></i>';
}
// Auto-hide read-more if text is short
window.addEventListener('DOMContentLoaded', () => {
    const box = document.getElementById('descBox');
    if (box && box.scrollHeight <= 130) {
        box.classList.remove('collapsed');
        document.getElementById('readMoreBtn').style.display = 'none';
    }
});

/* ── Countdown timer ──────────────────────────────────────── */
function updateTimer() {
    if (!IS_ACTIVE || !END_TIME) return;
    const diff = new Date(END_TIME) - new Date();
    if (diff <= 0) {
        ['t-days','t-hours','t-mins','t-secs'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '00';
        });
        return;
    }
    const d = Math.floor(diff / 86400000);
    const h = Math.floor((diff % 86400000) / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    const pad = n => String(n).padStart(2, '0');

    const setEl = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = pad(val); };
    setEl('t-days', d); setEl('t-hours', h); setEl('t-mins', m); setEl('t-secs', s);

    // Urgent colouring
    const wrap = document.querySelector('.timer-display');
    if (wrap) {
        if (diff < 3600000) wrap.style.background = '#fff5f5';
        else if (diff < 86400000) wrap.style.background = '#fefce8';
    }
}
if (IS_ACTIVE) { updateTimer(); setInterval(updateTimer, 1000); }

/* ── AJAX price polling ───────────────────────────────────── */
function pollPrice() {
    if (!IS_ACTIVE) return;
    fetch(PRICE_ENDPOINT)
        .then(r => r.json())
        .then(data => {
            const priceEl = document.getElementById('currentPrice');
            const bidsEl  = document.getElementById('totalBids');
            const minEl   = document.getElementById('minBid');
            const inputEl = document.getElementById('bidAmount');

            if (priceEl) {
                const newPrice = '$' + parseFloat(data.current_price).toLocaleString('en-US',
                    { minimumFractionDigits:2, maximumFractionDigits:2 });
                if (priceEl.textContent !== newPrice) {
                    priceEl.textContent = newPrice;
                    priceEl.classList.add('flash');
                    setTimeout(() => priceEl.classList.remove('flash'), 800);
                }
            }
            if (bidsEl)  bidsEl.textContent  = data.total_bids;
            if (minEl)   minEl.textContent    = '$' + parseFloat(data.minimum_bid)
                .toLocaleString('en-US', { minimumFractionDigits:2 });
            if (inputEl && document.activeElement !== inputEl) {
                inputEl.min   = data.minimum_bid;
                inputEl.value = parseFloat(data.minimum_bid).toFixed(2);
                inputEl.placeholder = '$' + parseFloat(data.minimum_bid).toFixed(2);
            }
        })
        .catch(() => {}); // silently ignore network errors
}
if (IS_ACTIVE) { setInterval(pollPrice, 8000); } // poll every 8s

/* ── Submit bid via AJAX ──────────────────────────────────── */
function submitBid() {
    const input    = document.getElementById('bidAmount');
    const btn      = document.getElementById('bidBtn');
    const feedback = document.getElementById('bidFeedback');
    if (!input || !btn || !feedback) return;

    const amount = parseFloat(input.value);
    input.classList.remove('error');
    feedback.style.display = 'none';

    if (!amount || isNaN(amount)) {
        showFeedback('Please enter a valid bid amount.', false);
        input.classList.add('error');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Placing…';

    fetch(BID_ENDPOINT, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept':        'application/json',
            'X-CSRF-TOKEN':  CSRF,
        },
        body: JSON.stringify({ amount })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showFeedback('🎉 ' + data.message, true);
            pollPrice(); // immediately refresh price
        } else {
            showFeedback(data.message || 'Bid failed. Please try again.', false);
            input.classList.add('error');
        }
    })
    .catch(() => showFeedback('Network error — please try again.', false))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-hammer me-1"></i>Bid';
    });
}

function showFeedback(msg, success) {
    const el = document.getElementById('bidFeedback');
    if (!el) return;
    el.textContent = msg;
    el.className = 'bid-feedback ' + (success ? 'success' : 'error');
    el.style.display = 'block';
    if (success) setTimeout(() => { el.style.display = 'none'; }, 4000);
}

// Allow Enter key in bid input
const bidInput = document.getElementById('bidAmount');
if (bidInput) bidInput.addEventListener('keydown', e => { if (e.key === 'Enter') submitBid(); });

/* ── Share ────────────────────────────────────────────────── */
function shareAuction() {
    if (navigator.share) {
        navigator.share({ title: document.title, url: window.location.href })
            .catch(() => {});
    } else {
        navigator.clipboard.writeText(window.location.href)
            .then(() => alert('Link copied to clipboard!'))
            .catch(() => {});
    }
}
</script>
@endpush