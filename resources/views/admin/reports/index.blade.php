@extends('layouts.admin')

@section('page-title', 'Reports & Analytics')

@section('content')
<style>
    .metric-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
    }
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(0,0,0,.14) !important;
    }
    .chart-wrap {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,.06);
        background: #fff;
    }
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }
    .table thead th {
        background: #f8fafc;
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
    }
    .rank-badge {
        width: 28px; height: 28px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .75rem;
        font-weight: 700;
    }
    .category-bar-outer {
        height: 10px;
        border-radius: 99px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .category-bar-inner {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #6366f1, #818cf8);
        transition: width .8s ease;
    }
    .tab-nav .nav-link {
        border-radius: 10px;
        font-weight: 600;
        font-size: .875rem;
        color: #64748b;
        padding: .45rem 1rem;
        border: none;
    }
    .tab-nav .nav-link.active {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: #fff;
        box-shadow: 0 4px 12px rgba(99,102,241,.3);
    }
</style>

<div class="container-fluid py-4 px-4">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#0f172a;">
                <i class="bi bi-bar-chart-line-fill me-2" style="color:#6366f1;"></i>Reports & Analytics
            </h4>
            <p class="text-muted mb-0 small">Platform performance overview and insights</p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:#ede9fe;color:#6366f1;font-weight:600;">
            <i class="bi bi-calendar3 me-1"></i>Last 12 months
        </span>
    </div>

    {{-- ── Summary KPIs ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card metric-card shadow-sm" style="background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;">
                <div class="card-body p-4">
                    <div style="width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:.75rem;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div style="font-size:.75rem;font-weight:600;opacity:.85;text-transform:uppercase;letter-spacing:.06em;">Total Revenue</div>
                    <div style="font-size:1.8rem;font-weight:800;line-height:1.1;">${{ number_format($summary['total_revenue'], 0) }}</div>
                    <div style="font-size:.75rem;opacity:.75;margin-top:2px;">From closed auctions</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card metric-card shadow-sm" style="background:linear-gradient(135deg,#10b981,#059669);color:#fff;">
                <div class="card-body p-4">
                    <div style="width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:.75rem;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div style="font-size:.75rem;font-weight:600;opacity:.85;text-transform:uppercase;letter-spacing:.06em;">Avg Bid Amount</div>
                    <div style="font-size:1.8rem;font-weight:800;line-height:1.1;">${{ number_format($summary['avg_bid'], 2) }}</div>
                    <div style="font-size:.75rem;opacity:.75;margin-top:2px;">Per bid placed</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card metric-card shadow-sm" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;">
                <div class="card-body p-4">
                    <div style="width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:.75rem;">
                        <i class="bi bi-hand-thumbs-up"></i>
                    </div>
                    <div style="font-size:.75rem;font-weight:600;opacity:.85;text-transform:uppercase;letter-spacing:.06em;">Avg Bids/Auction</div>
                    <div style="font-size:1.8rem;font-weight:800;line-height:1.1;">{{ $summary['avg_bids_per_auction'] }}</div>
                    <div style="font-size:.75rem;opacity:.75;margin-top:2px;">Engagement rate</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card metric-card shadow-sm" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;">
                <div class="card-body p-4">
                    <div style="width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:.75rem;">
                        <i class="bi bi-percent"></i>
                    </div>
                    <div style="font-size:.75rem;font-weight:600;opacity:.85;text-transform:uppercase;letter-spacing:.06em;">Success Rate</div>
                    <div style="font-size:1.8rem;font-weight:800;line-height:1.1;">{{ $summary['success_rate'] }}%</div>
                    <div style="font-size:.75rem;opacity:.75;margin-top:2px;">Auctions with winner</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Monthly Chart ── --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="chart-wrap p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="section-title">Monthly Activity</div>
                        <p class="text-muted small mb-0">Auctions, bids, and revenue over 12 months</p>
                    </div>
                    <ul class="nav tab-nav gap-1" id="chartTabs">
                        <li><button class="nav-link active" data-chart="auctions" id="tabAuctions">Auctions</button></li>
                        <li><button class="nav-link" data-chart="bids" id="tabBids">Bids</button></li>
                        <li><button class="nav-link" data-chart="revenue" id="tabRevenue">Revenue</button></li>
                    </ul>
                </div>
                <canvas id="monthlyChart" style="max-height:300px;"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-wrap p-4 h-100">
                <div class="section-title mb-1">Auction Status</div>
                <p class="text-muted small mb-3">Current distribution</p>
                <canvas id="statusChart" style="max-height:200px;"></canvas>
                @php
                    $statusDefs = [
                        'active'   => ['label'=>'Active',   'color'=>'#10b981'],
                        'pending'  => ['label'=>'Pending',  'color'=>'#f59e0b'],
                        'closed'   => ['label'=>'Closed',   'color'=>'#64748b'],
                        'rejected' => ['label'=>'Rejected', 'color'=>'#ef4444'],
                    ];
                @endphp
                <div class="mt-3">
                    @foreach($statusDefs as $key => $def)
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:10px;height:10px;border-radius:50%;background:{{ $def['color'] }};display:inline-block;"></span>
                            <span class="small text-muted">{{ $def['label'] }}</span>
                        </div>
                        <span class="fw-700 small">{{ number_format($statusStats[$key] ?? 0) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ── Top Tables ── --}}
    <div class="row g-4 mb-4">
        {{-- Top Auctions --}}
        <div class="col-lg-6">
            <div class="chart-wrap">
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div class="section-title mb-0"><i class="bi bi-hammer me-2" style="color:#6366f1;"></i>Top Auctions by Bids</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">#</th>
                                <th>Title</th>
                                <th>Bids</th>
                                <th>Current Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topAuctions as $i => $auction)
                            <tr>
                                <td class="px-4">
                                    @if($i < 3)
                                        <div class="rank-badge text-white" style="background:{{ ['#f59e0b','#94a3b8','#cd7f32'][$i] }};">{{ $i+1 }}</div>
                                    @else
                                        <div class="rank-badge" style="background:#f1f5f9;color:#64748b;">{{ $i+1 }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-600 small" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $auction->title }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background:#ede9fe;color:#6366f1;font-weight:700;padding:4px 10px;">{{ $auction->bids_count }}</span>
                                </td>
                                <td>
                                    <span class="fw-700 small" style="color:#10b981;">${{ number_format($auction->current_price, 2) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-inbox d-block fs-4 mb-1 opacity-25"></i>No auction data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Bidders --}}
        <div class="col-lg-6">
            <div class="chart-wrap">
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div class="section-title mb-0"><i class="bi bi-hand-thumbs-up me-2" style="color:#f59e0b;"></i>Top Bidders</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">#</th>
                                <th>User</th>
                                <th>Total Bids</th>
                                <th>Member Since</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topBidders as $i => $user)
                            <tr>
                                <td class="px-4">
                                    @if($i < 3)
                                        <div class="rank-badge text-white" style="background:{{ ['#f59e0b','#94a3b8','#cd7f32'][$i] }};">{{ $i+1 }}</div>
                                    @else
                                        <div class="rank-badge" style="background:#f1f5f9;color:#64748b;">{{ $i+1 }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-700 flex-shrink-0"
                                             style="width:30px;height:30px;font-size:.8rem;background:linear-gradient(135deg,#6366f1,#4f46e5);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-600 small">{{ $user->name }}</div>
                                            <div class="text-muted" style="font-size:.72rem;">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background:#fef3c7;color:#92400e;font-weight:700;padding:4px 10px;">{{ $user->bids_count }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $user->created_at->format('M Y') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-inbox d-block fs-4 mb-1 opacity-25"></i>No data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Top Sellers --}}
        <div class="col-lg-6">
            <div class="chart-wrap">
                <div class="px-4 py-3 border-bottom">
                    <div class="section-title mb-0"><i class="bi bi-shop me-2" style="color:#10b981;"></i>Top Sellers</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">#</th>
                                <th>Seller</th>
                                <th>Closed Auctions</th>
                                <th>Since</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSellers as $i => $user)
                            <tr>
                                <td class="px-4">
                                    @if($i < 3)
                                        <div class="rank-badge text-white" style="background:{{ ['#f59e0b','#94a3b8','#cd7f32'][$i] }};">{{ $i+1 }}</div>
                                    @else
                                        <div class="rank-badge" style="background:#f1f5f9;color:#64748b;">{{ $i+1 }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-700 flex-shrink-0"
                                             style="width:30px;height:30px;font-size:.8rem;background:linear-gradient(135deg,#10b981,#059669);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-600 small">{{ $user->name }}</div>
                                            <div class="text-muted" style="font-size:.72rem;">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background:#d1fae5;color:#065f46;font-weight:700;padding:4px 10px;">{{ $user->closed_auctions_count }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $user->created_at->format('M Y') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-inbox d-block fs-4 mb-1 opacity-25"></i>No data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Category Distribution --}}
        <div class="col-lg-6">
            <div class="chart-wrap p-4">
                <div class="section-title mb-1"><i class="bi bi-pie-chart me-2" style="color:#7c3aed;"></i>Category Distribution</div>
                <p class="text-muted small mb-3">Auctions per category</p>
                @php $maxCat = $categoryStats->max('auctions_count') ?: 1; @endphp
                @forelse($categoryStats as $cat)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi {{ $cat->icon ?? 'bi-tag' }} text-primary" style="font-size:.9rem;"></i>
                            <span class="small fw-600">{{ $cat->name }}</span>
                        </div>
                        <span class="small fw-700 text-primary">{{ $cat->auctions_count }}</span>
                    </div>
                    <div class="category-bar-outer">
                        <div class="category-bar-inner" style="width:{{ round(($cat->auctions_count / $maxCat) * 100) }}%;"></div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-pie-chart d-block fs-3 mb-2 opacity-25"></i>
                    No category data available
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    const monthly = @json($monthlyData);
    const labels  = monthly.map(d => d.month);
    const auctions = monthly.map(d => d.auctions);
    const bids     = monthly.map(d => d.bids);
    const revenue  = monthly.map(d => d.revenue);

    const statusData = {
        labels: ['Active', 'Pending', 'Closed', 'Rejected'],
        datasets: [{
            data: [
                {{ $statusStats['active'] ?? 0 }},
                {{ $statusStats['pending'] ?? 0 }},
                {{ $statusStats['closed'] ?? 0 }},
                {{ $statusStats['rejected'] ?? 0 }},
            ],
            backgroundColor: ['#10b981','#f59e0b','#64748b','#ef4444'],
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 8,
        }]
    };

    // Status doughnut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: statusData,
        options: { cutout:'68%', responsive:true, plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label: ctx => ` ${ctx.label}: ${ctx.parsed}` }} } }
    });

    // Monthly line chart (switchable)
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    const datasets = {
        auctions: { label:'Auctions', data: auctions, borderColor:'#6366f1', backgroundColor:'rgba(99,102,241,.12)', tension:.4, fill:true, borderWidth:2.5, pointRadius:4, pointBackgroundColor:'#6366f1' },
        bids:     { label:'Bids',     data: bids,    borderColor:'#f59e0b', backgroundColor:'rgba(245,158,11,.1)',  tension:.4, fill:true, borderWidth:2.5, pointRadius:4, pointBackgroundColor:'#f59e0b' },
        revenue:  { label:'Revenue ($)', data: revenue, borderColor:'#10b981', backgroundColor:'rgba(16,185,129,.1)', tension:.4, fill:true, borderWidth:2.5, pointRadius:4, pointBackgroundColor:'#10b981' },
    };

    let activeKey = 'auctions';
    const chart = new Chart(monthlyCtx, {
        type: 'line',
        data: { labels, datasets: [datasets[activeKey]] },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode:'index', intersect:false }
            },
            scales: {
                x: { grid:{ display:false }, ticks:{ font:{ family:'Inter', size:11 } } },
                y: { beginAtZero:true, grid:{ color:'#f1f5f9' }, ticks:{ font:{ family:'Inter', size:11 } } }
            }
        }
    });

    document.querySelectorAll('[data-chart]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('[data-chart]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeKey = this.dataset.chart;
            chart.data.datasets = [datasets[activeKey]];
            chart.update();
        });
    });
})();
</script>
@endpush
