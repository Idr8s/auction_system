@extends('layouts.app')

@section('title', 'My Auctions')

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
        color: #64748b;
        font-weight: 600;
        border-radius: 10px;
        padding: .5rem 1.1rem;
        transition: all .2s;
        font-size: .9rem;
    }
    .dashboard-nav-pills .nav-link:hover { color: #6366f1; background: #ede9fe; }
    .dashboard-nav-pills .nav-link.active { color: #fff; background: linear-gradient(135deg,#6366f1,#4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,.3); }

    .auction-row-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        transition: transform .2s, box-shadow .2s;
        overflow: hidden;
    }
    .auction-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(99,102,241,.12);
    }
    .auction-thumb {
        width: 80px; height: 80px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .auction-thumb-placeholder {
        width: 80px; height: 80px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem;
        color: #94a3b8;
        flex-shrink: 0;
    }
    .status-badge {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .04em;
        padding: .28rem .65rem;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .status-active   { background: #dcfce7; color: #166534; }
    .status-pending  { background: #fef3c7; color: #92400e; }
    .status-closed   { background: #f1f5f9; color: #475569; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-approved { background: #dbeafe; color: #1e40af; }

    .filter-btn { border-radius: 8px; font-weight: 600; font-size: .85rem; }
    .filter-btn.active { background: #6366f1; border-color: #6366f1; color: #fff; }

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
                <div class="text-white fw-800" style="font-size:1.6rem;line-height:1.1;">My Auctions</div>
                <div style="color:rgba(255,255,255,.55);font-size:.9rem;">
                    <i class="bi bi-collection me-1"></i>Manage all your auction listings
                </div>
            </div>
        </div>

        {{-- Dashboard Nav Pills --}}
        <nav class="dashboard-nav-pills">
            <ul class="nav gap-1 flex-wrap">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.my-auctions') }}"><i class="bi bi-collection me-1"></i>My Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.my-bids') }}"><i class="bi bi-hand-thumbs-up me-1"></i>My Bids</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.won') }}"><i class="bi bi-trophy me-1"></i>Won Auctions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.watchlist') }}"><i class="bi bi-eye me-1"></i>Watchlist</a></li>
            </ul>
        </nav>
    </div>
</div>

<div class="container py-4">

    {{-- Filters --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4" style="margin-top:-1rem;">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dashboard.my-auctions') }}" class="btn btn-outline-secondary filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
            @foreach(['active','pending','closed','rejected'] as $s)
            <a href="{{ route('dashboard.my-auctions', ['status' => $s]) }}"
               class="btn btn-outline-secondary filter-btn {{ request('status') === $s ? 'active' : '' }}">
                {{ ucfirst($s) }}
            </a>
            @endforeach
        </div>
        <a href="{{ route('auctions.create') }}" class="btn btn-primary" style="border-radius:10px;font-weight:600;">
            <i class="bi bi-plus-lg me-1"></i>New Auction
        </a>
    </div>

    {{-- Auction List --}}
    @forelse($auctions as $auction)
    <div class="auction-row-card mb-3 p-3">
        <div class="d-flex align-items-start gap-3">
            @if($auction->images && count($auction->images) > 0)
                <img src="{{ asset('storage/' . $auction->images[0]) }}" class="auction-thumb" alt="{{ $auction->title }}">
            @else
                <div class="auction-thumb-placeholder"><i class="bi bi-image"></i></div>
            @endif
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
                    <div>
                        <a href="{{ route('auctions.show', $auction) }}" class="text-dark text-decoration-none fw-700" style="font-size:1rem;">
                            {{ $auction->title }}
                        </a>
                        <div class="text-muted small mt-1">
                            @if($auction->category)
                                <span class="me-2"><i class="bi bi-tag me-1"></i>{{ $auction->category->name }}</span>
                            @endif
                            <span class="me-2"><i class="bi bi-people me-1"></i>{{ $auction->bids_count ?? 0 }} bids</span>
                            @if($auction->end_time)
                                <span><i class="bi bi-clock me-1"></i>Ends {{ \Carbon\Carbon::parse($auction->end_time)->format('M d, Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-800 text-primary" style="font-size:1.1rem;">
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
                        <span class="status-badge {{ $statusClass }} mt-1 d-inline-block">{{ ucfirst($auction->status) }}</span>
                    </div>
                </div>

                @if($auction->status === 'rejected' && $auction->rejection_reason)
                <div class="alert alert-danger py-2 px-3 mb-0 mt-2" style="font-size:.82rem;border-radius:8px;">
                    <i class="bi bi-exclamation-circle me-1"></i><strong>Rejected:</strong> {{ $auction->rejection_reason }}
                </div>
                @endif

                <div class="d-flex gap-2 mt-2 flex-wrap">
                    <a href="{{ route('auctions.show', $auction) }}" class="btn btn-sm btn-outline-primary" style="border-radius:7px;font-size:.8rem;font-weight:600;">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    @if(in_array($auction->status, ['pending', 'rejected']))
                    <a href="{{ route('auctions.edit', $auction) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:7px;font-size:.8rem;font-weight:600;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    @endif
                    @if($auction->status === 'pending')
                    <form action="{{ route('auctions.destroy', $auction) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this auction?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" style="border-radius:7px;font-size:.8rem;font-weight:600;">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-collection"></i>
        <p class="fw-700 fs-5 mb-1">No auctions yet</p>
        <p class="small mb-3">
            @if(request('status'))
                No {{ request('status') }} auctions found. <a href="{{ route('dashboard.my-auctions') }}">View all auctions</a>
            @else
                List your first item and start selling!
            @endif
        </p>
        <a href="{{ route('auctions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Create Your First Auction
        </a>
    </div>
    @endforelse

    {{-- Pagination --}}
    @if($auctions->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $auctions->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
