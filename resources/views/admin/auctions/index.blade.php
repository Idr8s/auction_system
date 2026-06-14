@extends('layouts.admin')

@section('page-title', 'Manage Auctions')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color:#0f172a;">
                <i class="bi bi-hammer me-2" style="color:#6366f1;"></i>Manage Auctions
            </h2>
            <p class="text-muted mb-0 mt-1">Overview of all auctions in the system</p>
        </div>
        <span class="badge rounded-pill px-3 py-2 fs-6" style="background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;">
            {{ $auctions->total() }} Total
        </span>
    </div>

    {{-- Session Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.auctions.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    {{-- Search --}}
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold text-muted small text-uppercase ls-1">
                            <i class="bi bi-search me-1"></i>Search
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control border-start-0 ps-0"
                                placeholder="Title, seller name…"
                                value="{{ request('search') }}"
                                style="border-radius:0 8px 8px 0;"
                            >
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold text-muted small text-uppercase ls-1">
                            <i class="bi bi-funnel me-1"></i>Status
                        </label>
                        <select name="status" class="form-select rounded-3">
                            <option value="">All Statuses</option>
                            @foreach(['pending','approved','active','closed','rejected'] as $s)
                                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category --}}
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold text-muted small text-uppercase ls-1">
                            <i class="bi bi-tag me-1"></i>Category
                        </label>
                        <select name="category_id" class="form-select rounded-3">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-3 flex-grow-1" style="background:#6366f1;border-color:#6366f1;">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.auctions.index') }}" class="btn btn-light rounded-3" title="Clear filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Auctions Table --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if($auctions->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox" style="font-size:3.5rem;color:#cbd5e1;"></i>
                    </div>
                    <h5 class="text-muted fw-semibold">No auctions found</h5>
                    <p class="text-muted small">Try adjusting your filters.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
                                <th class="ps-4 py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Title</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Seller</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Category</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Current Price</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase text-center" style="border-bottom:2px solid #e2e8f0;">Bids</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Status</th>
                                <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Ends At</th>
                                <th class="pe-4 py-3 fw-semibold text-muted small text-uppercase text-end" style="border-bottom:2px solid #e2e8f0;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($auctions as $auction)
                                <tr class="border-bottom" style="border-color:#f1f5f9 !important;">
                                    {{-- Title --}}
                                    <td class="ps-4 py-3">
                                        <div class="fw-semibold" style="color:#0f172a;max-width:200px;" title="{{ $auction->title }}">
                                            {{ Str::limit($auction->title, 40) }}
                                        </div>
                                    </td>

                                    {{-- Seller --}}
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                                 style="width:32px;height:32px;background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;font-size:.75rem;font-weight:700;">
                                                {{ strtoupper(substr($auction->seller->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <span class="small fw-medium" style="color:#334155;">
                                                {{ $auction->seller->name ?? '—' }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Category --}}
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-3 py-1" style="background:#f1f5f9;color:#64748b;font-weight:600;">
                                            {{ $auction->category->name ?? '—' }}
                                        </span>
                                    </td>

                                    {{-- Current Price --}}
                                    <td class="py-3">
                                        <span class="fw-bold" style="color:#10b981;">
                                            ${{ number_format($auction->current_price, 2) }}
                                        </span>
                                    </td>

                                    {{-- Bids Count --}}
                                    <td class="py-3 text-center">
                                        <span class="badge rounded-pill px-3" style="background:#ede9fe;color:#6366f1;font-weight:700;">
                                            {{ $auction->bids_count ?? 0 }}
                                        </span>
                                    </td>

                                    {{-- Status Badge --}}
                                    <td class="py-3">
                                        @php
                                            $statusMap = [
                                                'pending'  => ['bg'=>'#fef3c7','color'=>'#92400e','icon'=>'bi-clock'],
                                                'approved' => ['bg'=>'#ede9fe','color'=>'#5b21b6','icon'=>'bi-check-circle'],
                                                'active'   => ['bg'=>'#d1fae5','color'=>'#065f46','icon'=>'bi-lightning-fill'],
                                                'closed'   => ['bg'=>'#f1f5f9','color'=>'#475569','icon'=>'bi-lock'],
                                                'rejected' => ['bg'=>'#fee2e2','color'=>'#991b1b','icon'=>'bi-x-circle'],
                                            ];
                                            $sm = $statusMap[$auction->status] ?? ['bg'=>'#f1f5f9','color'=>'#64748b','icon'=>'bi-question'];
                                        @endphp
                                        <span class="badge rounded-pill px-3 py-1"
                                              style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};font-weight:600;">
                                            <i class="bi {{ $sm['icon'] }} me-1"></i>{{ ucfirst($auction->status) }}
                                        </span>
                                    </td>

                                    {{-- End Time --}}
                                    <td class="py-3">
                                        <div class="small text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $auction->end_time ? \Carbon\Carbon::parse($auction->end_time)->format('M d, Y') : '—' }}
                                        </div>
                                        @if($auction->end_time && \Carbon\Carbon::parse($auction->end_time)->isFuture())
                                            <div class="small" style="color:#6366f1;">
                                                {{ \Carbon\Carbon::parse($auction->end_time)->diffForHumans() }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="pe-4 py-3 text-end">
                                        <div class="d-inline-flex gap-1 flex-wrap justify-content-end">

                                            {{-- View --}}
                                            <a href="{{ route('admin.auctions.show', $auction) }}"
                                               class="btn btn-sm btn-light rounded-3 border"
                                               title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Approve (only pending) --}}
                                            @if($auction->status === 'pending')
                                                <form action="{{ route('admin.auctions.approve', $auction) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-sm rounded-3"
                                                            style="background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;"
                                                            title="Approve Auction"
                                                            onclick="return confirm('Approve this auction?')">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>

                                                {{-- Reject (only pending) --}}
                                                <button type="button"
                                                        class="btn btn-sm rounded-3"
                                                        style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;"
                                                        title="Reject Auction"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#rejectModal{{ $auction->id }}">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            @endif

                                            {{-- Delete --}}
                                            <form action="{{ route('admin.auctions.destroy', $auction) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm rounded-3"
                                                        style="background:#fff0f0;color:#ef4444;border:1px solid #fecaca;"
                                                        title="Delete Auction"
                                                        onclick="return confirm('Permanently delete this auction? This cannot be undone.')">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                                {{-- Reject Modal (unique per auction) --}}
                                @if($auction->status === 'pending')
                                    <div class="modal fade" id="rejectModal{{ $auction->id }}" tabindex="-1"
                                         aria-labelledby="rejectModalLabel{{ $auction->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header border-0 pb-0 px-4 pt-4">
                                                    <h5 class="modal-title fw-bold" id="rejectModalLabel{{ $auction->id }}"
                                                        style="color:#0f172a;">
                                                        <i class="bi bi-x-circle-fill me-2" style="color:#ef4444;"></i>
                                                        Reject Auction
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.auctions.reject', $auction) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body px-4 py-3">
                                                        <p class="text-muted small mb-3">
                                                            You are rejecting:
                                                            <strong class="text-dark">{{ Str::limit($auction->title, 50) }}</strong>
                                                        </p>
                                                        <div class="mb-3">
                                                            <label for="reason{{ $auction->id }}" class="form-label fw-semibold">
                                                                Rejection Reason <span class="text-danger">*</span>
                                                            </label>
                                                            <textarea
                                                                id="reason{{ $auction->id }}"
                                                                name="reason"
                                                                class="form-control rounded-3"
                                                                rows="4"
                                                                placeholder="Explain why this auction is being rejected…"
                                                                required
                                                                style="resize:none;"
                                                            ></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 px-4 pb-4 pt-0">
                                                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">
                                                            Cancel
                                                        </button>
                                                        <button type="submit" class="btn rounded-3 px-4"
                                                                style="background:#ef4444;color:#fff;border:none;">
                                                            <i class="bi bi-x-circle me-1"></i>Confirm Reject
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($auctions->hasPages())
                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top" style="border-color:#f1f5f9 !important;">
                        <p class="text-muted small mb-0">
                            Showing {{ $auctions->firstItem() }}–{{ $auctions->lastItem() }} of {{ $auctions->total() }} auctions
                        </p>
                        <div>
                            {{ $auctions->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection
