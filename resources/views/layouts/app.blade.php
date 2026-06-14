<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Auction System') — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Find and bid on amazing auctions. Buy and sell with confidence.')">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:    #6366f1;
            --primary-dark: #4f46e5;
            --accent:     #f59e0b;
            --success:    #10b981;
            --danger:     #ef4444;
            --dark:       #0f172a;
            --surface:    #1e293b;
            --muted:      #64748b;
            --border:     #e2e8f0;
            --radius:     12px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; }
        .fw-600 { font-weight: 600 !important; }
        .fw-700 { font-weight: 700 !important; }
        .fw-800 { font-weight: 800 !important; }

        /* Navbar */
        .navbar-custom {
            background: rgba(15, 23, 42, 0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            color: #fff !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--accent); }
        .nav-link { color: rgba(255,255,255,0.8) !important; font-weight: 500; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .btn-nav-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff !important;
            border-radius: 8px;
            padding: 0.4rem 1.1rem;
            font-weight: 600;
            border: none;
            transition: transform .2s, box-shadow .2s;
        }
        .btn-nav-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,.4); }

        /* Cards */
        .card { border-radius: var(--radius); border: 1px solid var(--border); box-shadow: 0 1px 4px rgba(0,0,0,.05); }
        .card:hover { transition: box-shadow .25s; }

        /* Buttons */
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; font-weight: 600; }
        .btn-primary:hover { background: linear-gradient(135deg, var(--primary-dark), #3730a3); transform: translateY(-1px); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; font-weight: 600; }
        .btn-warning { background: linear-gradient(135deg, #f59e0b, #d97706); border: none; font-weight: 600; color: #fff; }
        .btn { border-radius: 8px; transition: all .2s; }
        .btn-warning:hover { color: #fff; }

        /* Badges */
        .badge-live { background: linear-gradient(135deg, #10b981, #059669); color: #fff; animation: pulse-live 2s infinite; }
        @keyframes pulse-live { 0%,100%{opacity:1} 50%{opacity:.7} }
        .badge-pending { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
        .badge-closed  { background: #64748b; color: #fff; }
        .badge-rejected { background: #ef4444; color: #fff; }

        /* Countdown */
        .countdown { font-size: 0.85rem; font-weight: 700; display: inline-block; }
        .countdown.urgent { color: var(--danger); animation: pulse-live 1s infinite; }
        .countdown.warning { color: #f59e0b; }
        .countdown.normal { color: var(--success); }

        /* Auction card */
        .auction-card { transition: transform .25s, box-shadow .25s; overflow: hidden; cursor: pointer; }
        .auction-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(99,102,241,.18) !important; }
        .auction-card .card-img-top { height: 200px; object-fit: cover; }
        .auction-card .current-price { font-size: 1.3rem; font-weight: 800; color: var(--primary); }

        /* Flash messages */
        .alert { border-radius: var(--radius); border: none; font-weight: 500; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef3c7; color: #92400e; }

        /* Footer */
        .footer { background: var(--dark); color: rgba(255,255,255,.6); padding: 2.5rem 0 1.5rem; margin-top: 4rem; }
        .footer a { color: rgba(255,255,255,.6); text-decoration: none; transition: color .2s; }
        .footer a:hover { color: #fff; }

        /* Notification bell */
        .notif-bell { position: relative; }
        .notif-count { position: absolute; top: -6px; right: -8px; background: var(--danger); color: #fff;
            font-size: 0.65rem; font-weight: 700; width: 18px; height: 18px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; }

        /* Pagination */
        .pagination .page-link { border-radius: 8px !important; margin: 0 2px; border: 1px solid var(--border); color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* Stat card */
        .stat-card { border-radius: 16px; padding: 1.5rem; border: none; }
        .stat-card .stat-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat-card .stat-label { color: var(--muted); font-size: 0.85rem; font-weight: 500; }

        /* Section headers */
        .section-header { font-size: 1.5rem; font-weight: 800; color: var(--dark); }

        @media (max-width: 768px) {
            .auction-card .card-img-top { height: 160px; }
            .stat-card .stat-value { font-size: 1.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-hammer me-1"></i>Bid<span>Hub</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <i class="bi bi-list text-white fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto ms-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('auctions.*') ? 'active' : '' }}" href="{{ route('auctions.index') }}">Browse Auctions</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    @auth
                        <!-- Notification Bell -->
                        <li class="nav-item dropdown">
                            <a class="nav-link notif-bell" href="#" id="notifDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5"></i>
                                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                                @if($unreadCount > 0)
                                    <span class="notif-count" id="notif-count">{{ $unreadCount }}</span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end shadow-lg p-0" style="width:340px;border-radius:12px;overflow:hidden;">
                                <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background:#1e293b;">
                                    <span class="fw-600 text-white">Notifications</span>
                                    <form action="{{ route('notifications.read-all') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm text-white-50 p-0 border-0" style="font-size:.8rem;background:none;">Mark all read</button>
                                    </form>
                                </div>
                                <div style="max-height:300px;overflow-y:auto;">
                                    @forelse(auth()->user()->unreadNotifications->take(5) as $notif)
                                        <a href="{{ route('auctions.show', $notif->data['auction_slug'] ?? '') }}"
                                           class="dropdown-item py-2 px-3 border-bottom">
                                            <div class="d-flex gap-2 align-items-start">
                                                <i class="bi {{ $notif->data['icon'] ?? 'bi-bell' }} text-{{ $notif->data['color'] ?? 'primary' }} fs-5 flex-shrink-0 mt-1"></i>
                                                <div>
                                                    <div class="fw-600" style="font-size:.85rem;">{{ $notif->data['title'] }}</div>
                                                    <div class="text-muted" style="font-size:.78rem;">{{ Str::limit($notif->data['message'], 65) }}</div>
                                                    <div class="text-muted" style="font-size:.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="text-center py-4 text-muted" style="font-size:.85rem;">No new notifications</div>
                                    @endforelse
                                </div>
                                <div class="text-center py-2 border-top">
                                    <a href="{{ route('notifications.index') }}" class="small text-primary fw-600">View all notifications</a>
                                </div>
                            </div>
                        </li>

                        <!-- Sell Button -->
                        <li class="nav-item">
                            <a class="btn btn-nav-primary" href="{{ route('auctions.create') }}">
                                <i class="bi bi-plus-lg me-1"></i>Sell Item
                            </a>
                        </li>

                        <!-- User Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-700"
                                     style="width:32px;height:32px;font-size:.85rem;background:linear-gradient(135deg,#6366f1,#4f46e5);flex-shrink:0;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius:12px;min-width:200px;">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-600">{{ auth()->user()->name }}</div>
                                    <div class="text-muted" style="font-size:.8rem;">{{ auth()->user()->email }}</div>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.index') }}"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.my-auctions') }}"><i class="bi bi-collection me-2 text-primary"></i>My Auctions</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.my-bids') }}"><i class="bi bi-hand-thumbs-up me-2 text-primary"></i>My Bids</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.won') }}"><i class="bi bi-trophy me-2 text-warning"></i>Won Auctions</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 text-primary fw-600" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profile Settings</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-nav-primary" href="{{ route('register') }}">Register Free</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success') || session('error') || session('warning') || $errors->any())
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <span>{{ session('warning') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill me-2"></i><strong>Please fix the errors below:</strong>
                <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>
    @endif

    <!-- Main Content -->
    <main>@yield('content')</main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="fs-4 fw-800 text-white mb-2"><i class="bi bi-hammer me-1"></i>Bid<span style="color:var(--accent)">Hub</span></div>
                    <p class="small">Your trusted online auction platform. Bid, sell and win amazing items every day.</p>
                </div>
                <div class="col-md-2">
                    <h6 class="text-white fw-600 mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-1"><a href="{{ route('home') }}">Home</a></li>
                        <li class="mb-1"><a href="{{ route('auctions.index') }}">Browse</a></li>
                        <li class="mb-1"><a href="{{ route('auctions.create') }}">Sell Item</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-600 mb-3">Account</h6>
                    <ul class="list-unstyled small">
                        @auth
                            <li class="mb-1"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="mb-1"><a href="{{ route('dashboard.my-bids') }}">My Bids</a></li>
                        @else
                            <li class="mb-1"><a href="{{ route('login') }}">Login</a></li>
                            <li class="mb-1"><a href="{{ route('register') }}">Register</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-600 mb-3">Contact</h6>
                    <p class="small"><i class="bi bi-envelope me-2"></i>support@bidhub.com</p>
                    <p class="small"><i class="bi bi-geo-alt me-2"></i>University Project</p>
                </div>
            </div>
            <hr class="border-secondary mt-3">
            <div class="text-center small">© {{ date('Y') }} BidHub — University Auction System Project</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function initCountdowns() {
        document.querySelectorAll('[data-end-time]').forEach(el => {
            function update() {
                const end = new Date(el.dataset.endTime);
                const diff = end - new Date();
                if (diff <= 0) { el.textContent = 'Ended'; el.className = 'countdown normal'; return; }
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                if (d > 0) { el.textContent = d + 'd ' + h + 'h'; el.className = 'countdown normal'; }
                else if (h > 0) { el.textContent = h + 'h ' + m + 'm'; el.className = 'countdown warning'; }
                else { el.textContent = m + 'm ' + s + 's'; el.className = 'countdown urgent'; }
            }
            update(); setInterval(update, 1000);
        });
    }
    document.addEventListener('DOMContentLoaded', initCountdowns);
    </script>
    @stack('scripts')
</body>
</html>
