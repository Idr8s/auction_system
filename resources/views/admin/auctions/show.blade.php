@extends('layouts.admin')

@section('page-title', 'Auction Details')

@section('content')
<div class="container-fluid py-4">

    {{-- Back + Actions Header --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <a href="{{ route('admin.auctions.index') }}"
           class="btn btn-light rounded-3 border fw-medium"
           style="color:#334155;">
            <i class="bi bi-arrow-left me-1"></i> Back to Auctions
        </a>

        <div class="d-flex flex-wrap gap-2">
            @if($auction->status === 'pending')
                {{-- Approve --}}
                <form action="{{ route('admin.auctions.approve', $auction) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit"
                            class="btn rounded-3 fw-semibold px-4"
                            style="background:#10b981;color:#fff;border:none;"
                            onclick="return confirm('Approve this auction?')">
                        <i class="bi bi-check-circle me-1"></i>Approve
                    </button>
                </form>

                {{-- Reject --}}
                <button type="button"
                        class="btn rounded-3 fw-semibold px-4"
                        style="background:#ef4444;color:#fff;border:none;"
                        data-bs-toggle="modal" data-bs-target="#rejectModal{{ $auction->id }}">
                    <i class="bi bi-x-circle me-1"></i>Reject
                </button>
            @endif

            @if($auction->status === 'active')
                {{-- Force Close --}}
                <form action="{{ route('admin.auctions.force-close', $auction) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit"
                            class="btn rounded-3 fw-semibold px-4"
                            style="background:#f59e0b;color:#fff;border:none;"
                            onclick="return confirm('Force-close this auction? This will end bidding immediately.')">
                        <i class="bi bi-stop-circle me-1"></i>Force Close
                    </button>
                </form>
            @endif

            {{-- Delete --}}
            <form action="{{ route('admin.auctions.destroy', $auction) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn rounded-3 fw-semibold px-4"
                        style="background:#fff;color:#ef4444;border:1px solid #fca5a5;"
                        onclick="return confirm('Permanently delete this auction? This cannot be undone.')">
                    <i class="bi bi-trash3 me-1"></i>Delete
                </button>
            </form>
        </div>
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

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-12 col-xl-8">

            {{-- Image Gallery --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                @if(!empty($auction->images) && count($auction->images) > 0)
                    <div id="auctionGallery" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($auction->images as $i => $image)
                                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image) }}"
                                         class="d-block w-100"
                                         alt="Auction image {{ $i + 1 }}"
                                         style="height:380px;object-fit:cover;">
                                </div>
                            @endforeach
                        </div>
                        @if(count($auction->images) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#auctionGallery" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#auctionGallery" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                            <div class="carousel-indicators" style="bottom:-2rem;position:static;margin-top:.75rem;justify-content:start;padding-left:1.25rem;">
                                @foreach($auction->images as $i => $image)
                                    <button type="button" data-bs-target="#auctionGallery" data-bs-slide-to="{{ $i }}"
                                            class="{{ $i === 0 ? 'active' : '' }}"
                                            style="background:#6366f1;width:8px;height:8px;border-radius:50%;">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:280px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
                        <div class="text-center">
                            <i class="bi bi-image" style="font-size:4rem;color:#cbd5e1;"></i>
                            <p class="text-muted mt-2 mb-0">No images uploaded</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Auction Info --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <h4 class="fw-bold mb-0" style="color:#0f172a;">{{ $auction->title }}</h4>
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
                        <span class="badge rounded-pill px-3 py-2 flex-shrink-0 ms-2"
                              style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};font-size:.85rem;font-weight:700;">
                            <i class="bi {{ $sm['icon'] }} me-1"></i>{{ ucfirst($auction->status) }}
                        </span>
                    </div>

                    <p class="text-muted lh-lg">{{ $auction->description }}</p>

                    <hr style="border-color:#f1f5f9;">

                    <div class="row g-3 mt-1">
                        @php
                            $details = [
                                ['icon'=>'bi-tag','label'=>'Category',       'value'=> $auction->category->name ?? '—'],
                                ['icon'=>'bi-geo-alt','label'=>'Location',    'value'=> $auction->location ?? '—'],
                                ['icon'=>'bi-star','label'=>'Condition',      'value'=> ucfirst($auction->condition ?? '—')],
                                ['icon'=>'bi-eye','label'=>'Views',           'value'=> number_format($auction->views ?? 0)],
                                ['icon'=>'bi-calendar-plus','label'=>'Created','value'=> $auction->created_at?->format('M d, Y')],
                                ['icon'=>'bi-calendar-x','label'=>'Ends At',  'value'=> $auction->end_time ? \Carbon\Carbon::parse($auction->end_time)->format('M d, Y H:i') : '—'],
                            ];
                        @endphp
                        @foreach($details as $d)
                            <div class="col-6 col-md-4">
                                <div class="p-3 rounded-3" style="background:#f8fafc;">
                                    <div class="text-muted small mb-1">
                                        <i class="bi {{ $d['icon'] }} me-1"></i>{{ $d['label'] }}
                                    </div>
                                    <div class="fw-semibold" style="color:#1e293b;">{{ $d['value'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Bids Table --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between p-4 pb-0">
                        <h5 class="fw-bold mb-0" style="color:#0f172a;">
                            <i class="bi bi-list-ul me-2" style="color:#6366f1;"></i>Bid History
                        </h5>
                        <span class="badge rounded-pill px-3"
                              style="background:#ede9fe;color:#6366f1;font-weight:700;font-size:.85rem;">
                            {{ $auction->bids->count() }} bids
                        </span>
                    </div>
                    <div class="table-responsive mt-3">
                        @if($auction->bids->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size:2.5rem;color:#cbd5e1;"></i>
                                <p class="text-muted mt-2 mb-0">No bids placed yet</p>
                            </div>
                        @else
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr style="background:#f8fafc;">
                                        <th class="ps-4 py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">#</th>
                                        <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Bidder</th>
                                        <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Amount</th>
                                        <th class="py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Status</th>
                                        <th class="pe-4 py-3 fw-semibold text-muted small text-uppercase" style="border-bottom:2px solid #e2e8f0;">Placed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($auction->bids->sortByDesc('amount') as $index => $bid)
                                        <tr class="border-bottom" style="border-color:#f1f5f9 !important;
                                            {{ $bid->is_winning ? 'background:linear-gradient(90deg,#f0fdf4,#fff);' : '' }}">
                                            <td class="ps-4 py-3 text-muted small">{{ $index + 1 }}</td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                                         style="width:32px;height:32px;
                                                                background:{{ $bid->is_winning ? 'linear-gradient(135deg,#10b981,#34d399)' : 'linear-gradient(135deg,#94a3b8,#cbd5e1)' }};
                                                                color:#fff;font-size:.75rem;font-weight:700;">
                                                        {{ strtoupper(substr($bid->user->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                    <span class="fw-medium" style="color:#334155;">
                                                        {{ $bid->user->name ?? '—' }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <span class="fw-bold {{ $bid->is_winning ? '' : 'text-muted' }}"
                                                      style="{{ $bid->is_winning ? 'color:#10b981;' : '' }}">
                                                    ${{ number_format($bid->amount, 2) }}
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                @if($bid->is_winning)
                                                    <span class="badge rounded-pill px-3"
                                                          style="background:#d1fae5;color:#065f46;font-weight:700;">
                                                        <i class="bi bi-trophy-fill me-1"></i>Winning
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill px-3"
                                                          style="background:#f1f5f9;color:#64748b;font-weight:600;">
                                                        Outbid
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="pe-4 py-3 text-muted small">
                                                {{ $bid->created_at?->format('M d, Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-12 col-xl-4">

            {{-- Pricing Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4"
                 style="background:linear-gradient(135deg,#6366f1 0%,#818cf8 100%);">
                <div class="card-body p-4">
                    <p class="text-white-50 small mb-1 text-uppercase fw-semibold">Current Price</p>
                    <h2 class="fw-bold text-white mb-0">
                        ${{ number_format($auction->current_price, 2) }}
                    </h2>
                    <hr style="border-color:rgba(255,255,255,.2);">
                    <div class="row g-2">
                        <div class="col-6">
                            <p class="text-white-50 small mb-0">Starting Price</p>
                            <p class="text-white fw-semibold mb-0">${{ number_format($auction->starting_price, 2) }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-white-50 small mb-0">Bid Increment</p>
                            <p class="text-white fw-semibold mb-0">${{ number_format($auction->bid_increment ?? 0, 2) }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-white-50 small mb-0">Total Bids</p>
                            <p class="text-white fw-semibold mb-0">{{ $auction->bids->count() }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-white-50 small mb-0">Views</p>
                            <p class="text-white fw-semibold mb-0">{{ number_format($auction->views ?? 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Seller Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#0f172a;">
                        <i class="bi bi-person-circle me-2" style="color:#6366f1;"></i>Seller Information
                    </h6>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:linear-gradient(135deg,#6366f1,#818cf8);
                                    color:#fff;font-size:1.25rem;font-weight:700;">
                            {{ strtoupper(substr($auction->seller->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold" style="color:#1e293b;">{{ $auction->seller->name ?? '—' }}</div>
                            <div class="small text-muted">{{ $auction->seller->email ?? '—' }}</div>
                        </div>
                    </div>
                    @if($auction->seller)
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge rounded-pill px-3 py-1"
                                  style="background:#f1f5f9;color:#475569;font-weight:600;">
                                <i class="bi bi-calendar3 me-1"></i>
                                Joined {{ $auction->seller->created_at?->format('M Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Winner Card --}}
            @if($auction->winner_id && $auction->winner)
                <div class="card border-0 shadow-sm rounded-4 mb-4"
                     style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-left:4px solid #10b981 !important;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color:#065f46;">
                            <i class="bi bi-trophy-fill me-2" style="color:#f59e0b;"></i>Auction Winner
                        </h6>
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:52px;height:52px;background:linear-gradient(135deg,#10b981,#34d399);
                                        color:#fff;font-size:1.25rem;font-weight:700;">
                                {{ strtoupper(substr($auction->winner->name ?? 'W', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold" style="color:#065f46;">{{ $auction->winner->name }}</div>
                                <div class="small text-muted">{{ $auction->winner->email }}</div>
                                @php
                                    $winningBid = $auction->bids->where('is_winning', true)->first();
                                @endphp
                                @if($winningBid)
                                    <div class="fw-bold mt-1" style="color:#10b981;font-size:1.1rem;">
                                        ${{ number_format($winningBid->amount, 2) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Timeline / Quick Stats --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color:#0f172a;">
                        <i class="bi bi-clock-history me-2" style="color:#6366f1;"></i>Timeline
                    </h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:36px;height:36px;background:#ede9fe;">
                                <i class="bi bi-plus-circle" style="color:#6366f1;"></i>
                            </div>
                            <div>
                                <div class="small fw-semibold" style="color:#1e293b;">Created</div>
                                <div class="small text-muted">{{ $auction->created_at?->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                        @if($auction->end_time)
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:36px;height:36px;background:{{ \Carbon\Carbon::parse($auction->end_time)->isFuture() ? '#d1fae5' : '#f1f5f9' }};">
                                    <i class="bi bi-calendar-x"
                                       style="color:{{ \Carbon\Carbon::parse($auction->end_time)->isFuture() ? '#10b981' : '#94a3b8' }};"></i>
                                </div>
                                <div>
                                    <div class="small fw-semibold" style="color:#1e293b;">
                                        {{ \Carbon\Carbon::parse($auction->end_time)->isFuture() ? 'Ends' : 'Ended' }}
                                    </div>
                                    <div class="small text-muted">
                                        {{ \Carbon\Carbon::parse($auction->end_time)->format('M d, Y H:i') }}
                                        <span class="ms-1" style="color:#6366f1;">
                                            ({{ \Carbon\Carbon::parse($auction->end_time)->diffForHumans() }})
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Reject Modal --}}
@if($auction->status === 'pending')
    <div class="modal fade" id="rejectModal{{ $auction->id }}" tabindex="-1"
         aria-labelledby="rejectModalLabel{{ $auction->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="rejectModalLabel{{ $auction->id }}" style="color:#0f172a;">
                        <i class="bi bi-x-circle-fill me-2" style="color:#ef4444;"></i>Reject Auction
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.auctions.reject', $auction) }}" method="POST">
                    @csrf
                    <div class="modal-body px-4 py-3">
                        <p class="text-muted small mb-3">
                            You are about to reject:
                            <strong class="text-dark">{{ $auction->title }}</strong>
                        </p>
                        <div class="mb-3">
                            <label for="rejectReason" class="form-label fw-semibold">
                                Rejection Reason <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="rejectReason"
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

@endsection
