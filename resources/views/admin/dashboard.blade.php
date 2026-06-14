@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .stat-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.18) !important;
    }
    .stat-card .card-body { padding: 1.5rem; }
    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }
    .stat-label { font-size: 0.78rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; opacity: 0.85; }
    .stat-value { font-size: 2rem; font-weight: 700; line-height: 1.1; }
    .stat-sub { font-size: 0.78rem; opacity: 0.8; margin-top: 2px; }

    /* Gradient presets */
    .grad-indigo  { background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%); }
    .grad-amber   { background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); }
    .grad-emerald { background: linear-gradient(135deg, #10b981 0%, #34d399 100%); }
    .grad-rose    { background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); }
    .grad-sky     { background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%); }
    .grad-violet  { background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%); }
    .grad-teal    { background: linear-gradient(135deg, #0d9488 0%, #2dd4bf 100%); }
    .grad-orange  { background: linear-gradient(135deg, #ea580c 0%, #fb923c 100%); }
    .grad-slate   { background: linear-gradient(135deg, #334155 0%, #64748b 100%); }
    .grad-pink    { background: linear-gradient(135deg, #db2777 0%, #f472b6 100%); }

    .chart-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    }
    .section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
    }
    .table thead th {
        background: #f8fafc;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
    }
    .badge-status {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
    }
    .avatar-sm {
        width: 32px; height: 32px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="container-fluid py-4 px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#0f172a;">
                <i class="bi bi-speedometer2 me-2" style="color:#6366f1;"></i>Dashboard
            </h4>
            <p class="text-muted mb-0 small">Welcome back! Here's what's happening at BidHub.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:#ede9fe;color:#6366f1;font-weight:600;">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y') }}
        </span>
    </div>

    {{-- ── Stats Row 1: Users ── --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-indigo text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                        <div class="stat-sub"><i class="bi bi-check-circle me-1"></i>{{ number_format($stats['active_users']) }} active</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-emerald text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div>
                        <div class="stat-label">Active Users</div>
                        <div class="stat-value">{{ number_format($stats['active_users']) }}</div>
                        <div class="stat-sub">
                            @if($stats['total_users'] > 0)
                                {{ round(($stats['active_users'] / $stats['total_users']) * 100) }}% of total
                            @else
                                0% of total
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-rose text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-person-x-fill"></i>
                    </div>
                    <div>
                        <div class="stat-label">Banned Users</div>
                        <div class="stat-value">{{ number_format($stats['banned_users']) }}</div>
                        <div class="stat-sub"><i class="bi bi-shield-exclamation me-1"></i>Restricted</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-violet text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                    <div>
                        <div class="stat-label">Categories</div>
                        <div class="stat-value">{{ number_format($stats['total_categories']) }}</div>
                        <div class="stat-sub"><i class="bi bi-grid me-1"></i>All categories</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Stats Row 2: Auctions & Bids ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-amber text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-hammer"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Auctions</div>
                        <div class="stat-value">{{ number_format($stats['total_auctions']) }}</div>
                        <div class="stat-sub"><i class="bi bi-arrow-up-right me-1"></i>All time</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-sky text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                    <div>
                        <div class="stat-label">Active Auctions</div>
                        <div class="stat-value">{{ number_format($stats['active_auctions']) }}</div>
                        <div class="stat-sub"><i class="bi bi-clock me-1"></i>Live now</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-teal text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Bids</div>
                        <div class="stat-value">{{ number_format($stats['total_bids']) }}</div>
                        <div class="stat-sub"><i class="bi bi-graph-up me-1"></i>All time</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm grad-pink text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,0.2);">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</div>
                        <div class="stat-sub"><i class="bi bi-bar-chart me-1"></i>Closed auctions</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Charts Row ── --}}
    <div class="row g-4 mb-4">
        {{-- Bar Chart: Auctions per Month --}}
        <div class="col-lg-8">
            <div class="card chart-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="section-title mb-0">Auctions & Bids per Month</h6>
                            <p class="text-muted small mb-0">Last 12 months activity</p>
                        </div>
                        <span class="badge rounded-pill px-3" style="background:#ede9fe;color:#6366f1;font-weight:600;">
                            <i class="bi bi-bar-chart-fill me-1"></i>Monthly
                        </span>
                    </div>
                    <canvas id="auctionBarChart" style="max-height:280px;"></canvas>
                </div>
            </div>
        </div>

        {{-- Doughnut Chart: Auction Status --}}
        <div class="col-lg-4">
            <div class="card chart-card h-100">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h6 class="section-title mb-0">Auction Status</h6>
                        <p class="text-muted small mb-0">Current distribution</p>
                    </div>
                    <canvas id="statusDoughnut" style="max-height:220px;"></canvas>
                    <div class="mt-3 d-flex flex-column gap-2">
                        @php
                            $statusColors = ['pending'=>'#f59e0b','active'=>'#10b981','closed'=>'#64748b','rejected'=>'#ef4444'];
                            $statusLabels = ['pending'=>'Pending','active'=>'Active','closed'=>'Closed','rejected'=>'Rejected'];
                        @endphp
                        @foreach(['pending','active','closed'] as $st)
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <span style="width:10px;height:10px;border-radius:50%;background:{{ $statusColors[$st] }};display:inline-block;"></span>
                                <span class="small text-muted">{{ $statusLabels[$st] }}</span>
                            </div>
                            <span class="fw-bold small">{{ number_format($stats[$st.'_auctions'] ?? 0) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent Auctions & Bids ── --}}
    <div class="row g-4">
        {{-- Recent Auctions --}}
        <div class="col-lg-7">
            <div class="card chart-card">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                        <h6 class="section-title mb-0"><i class="bi bi-hammer me-2" style="color:#6366f1;"></i>Recent Auctions</h6>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm px-3" style="background:#ede9fe;color:#6366f1;font-weight:600;border-radius:20px;">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Title</th>
                                    <th>Seller</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAuctions as $auction)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-semibold small" style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                            {{ $auction->title }}
                                        </div>
                                        <div class="text-muted" style="font-size:0.72rem;">${{ number_format($auction->current_bid ?? $auction->starting_bid, 2) }}</div>
                                    </td>
                                    <td>
                                        <span class="small">{{ $auction->seller->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-2" style="background:#f1f5f9;color:#475569;font-size:0.7rem;">
                                            {{ $auction->category->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $sc = ['pending'=>'bg-warning text-dark','active'=>'bg-success','closed'=>'bg-secondary','rejected'=>'bg-danger'];
                                        @endphp
                                        <span class="badge badge-status {{ $sc[$auction->status] ?? 'bg-secondary' }}">
                                            {{ ucfirst($auction->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ \Carbon\Carbon::parse($auction->end_date)->format('M d, Y') }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>No auctions yet
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Bids --}}
        <div class="col-lg-5">
            <div class="card chart-card">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                        <h6 class="section-title mb-0"><i class="bi bi-currency-dollar me-2" style="color:#f59e0b;"></i>Recent Bids</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Bidder</th>
                                    <th>Amount</th>
                                    <th>Auction</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBids as $bid)
                                <tr>
                                    <td class="px-4">
                                        <span class="fw-semibold small">{{ $bid->user->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold small" style="color:#10b981;">${{ number_format($bid->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-muted" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block;">
                                            {{ $bid->auction->title ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $bid->created_at->diffForHumans() }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>No bids yet
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Top Categories ── --}}
    @if(isset($topCategories) && count($topCategories))
    <div class="row mt-4">
        <div class="col-12">
            <div class="card chart-card">
                <div class="card-body px-4 py-3 border-bottom">
                    <h6 class="section-title mb-0"><i class="bi bi-grid-fill me-2" style="color:#7c3aed;"></i>Top Categories</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @foreach($topCategories as $cat)
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="text-center p-3 rounded-3" style="background:#f8fafc;">
                                <i class="bi {{ $cat->icon ?? 'bi-tag' }} fs-3" style="color:#6366f1;"></i>
                                <div class="fw-semibold small mt-2">{{ $cat->name }}</div>
                                <div class="text-muted" style="font-size:0.72rem;">{{ $cat->auctions_count }} auctions</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    // ── Data from PHP ──
    const auctionChart = @json($auctionChart ?? []);
    const bidChart     = @json($bidChart ?? []);

    const months      = auctionChart.map(d => d.month);
    const auctionCnts = auctionChart.map(d => d.count);
    const bidCnts     = bidChart.map(d => d.count);

    // ── Bar Chart ──
    const barCtx = document.getElementById('auctionBarChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Auctions',
                    data: auctionCnts,
                    backgroundColor: 'rgba(99,102,241,0.75)',
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Bids',
                    data: bidCnts,
                    backgroundColor: 'rgba(245,158,11,0.75)',
                    borderRadius: 8,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { family: 'Inter', size: 12 }, boxWidth: 12 } },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 } } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { family: 'Inter', size: 11 } } }
            }
        }
    });

    // ── Doughnut Chart ──
    const doughCtx = document.getElementById('statusDoughnut').getContext('2d');
    new Chart(doughCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Active', 'Closed', 'Rejected'],
            datasets: [{
                data: [
                    {{ $stats['pending_auctions'] ?? 0 }},
                    {{ $stats['active_auctions'] ?? 0 }},
                    {{ $stats['closed_auctions'] ?? 0 }},
                    {{ $stats['rejected_auctions'] ?? 0 }},
                ],
                backgroundColor: ['#f59e0b','#10b981','#64748b','#ef4444'],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 8,
            }]
        },
        options: {
            cutout: '68%',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } }
            }
        }
    });
})();
</script>
@endpush
