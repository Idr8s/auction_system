<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — @yield('title', 'Dashboard') | BidHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 250px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #0f172a;
            --surface: #1e293b;
            --border: #e2e8f0;
            --radius: 12px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; margin: 0; }
        .fw-600 { font-weight: 600 !important; }
        .fw-700 { font-weight: 700 !important; }
        .fw-800 { font-weight: 800 !important; }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--dark);
            position: fixed;
            top: 0; left: 0;
            overflow-y: auto;
            z-index: 100;
            transition: transform .3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: block;
        }
        .sidebar-brand span { color: var(--accent); }
        .sidebar-section {
            padding: .75rem 1rem .25rem;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,255,255,.35);
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .6rem 1.25rem;
            color: rgba(255,255,255,.7);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-radius: 8px;
            margin: .15rem .5rem;
            transition: all .2s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(99,102,241,.2);
            color: #fff;
        }
        .sidebar-link.active { background: var(--primary); color: #fff; }
        .sidebar-link i { font-size: 1.05rem; width: 20px; text-align: center; }

        /* Admin content */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-title { font-weight: 700; font-size: 1.1rem; color: var(--dark); }

        /* Cards */
        .card { border-radius: var(--radius); border: 1px solid var(--border); box-shadow: 0 1px 4px rgba(0,0,0,.05); }
        .btn { border-radius: 8px; font-weight: 500; transition: all .2s; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; color: #fff; }
        .btn-warning { background: linear-gradient(135deg, #f59e0b, #d97706); border: none; color: #fff; }
        .btn-danger  { background: linear-gradient(135deg, #ef4444, #dc2626); border: none; }

        /* Stats cards */
        .stat-card {
            border-radius: 16px;
            padding: 1.4rem;
            border: none;
            background: #fff;
        }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .stat-value { font-size: 1.8rem; font-weight: 800; line-height: 1.1; }
        .stat-label { color: #64748b; font-size: .82rem; font-weight: 500; }

        /* Table */
        .table { font-size: .875rem; }
        .table th { font-weight: 600; color: #64748b; font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; border-bottom: 2px solid var(--border); }
        .table td { vertical-align: middle; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* Badges */
        .badge { font-weight: 600; border-radius: 6px; padding: .3em .6em; }
        .bg-active { background: #d1fae5; color: #065f46; }
        .bg-pending { background: #fef3c7; color: #92400e; }
        .bg-closed  { background: #e2e8f0; color: #475569; }
        .bg-rejected { background: #fee2e2; color: #991b1b; }
        .bg-approved { background: #dbeafe; color: #1e40af; }
        .bg-banned { background: #fee2e2; color: #991b1b; }
        .bg-user { background: #ede9fe; color: #5b21b6; }
        .bg-admin { background: #dbeafe; color: #1e40af; }

        /* Alert */
        .alert { border-radius: var(--radius); border: none; font-weight: 500; }

        /* Content area */
        .admin-content { padding: 1.5rem; flex: 1; }

        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-hammer me-1"></i>Bid<span>Hub</span>
            <div style="font-size:.65rem;font-weight:400;color:rgba(255,255,255,.4);margin-top:2px;">Admin Panel</div>
        </a>

        <div class="py-2">
            <div class="sidebar-section">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-section mt-2">Management</div>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
                @php $pendingUsers = \App\Models\User::where('role','user')->count(); @endphp
            </a>
            <a href="{{ route('admin.auctions.index') }}" class="sidebar-link {{ request()->routeIs('admin.auctions.*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i> Auctions
                @php $pendingCount = \App\Models\Auction::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="badge ms-auto" style="background:#ef4444;color:#fff;border-radius:99px;font-size:.7rem;">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Categories
            </a>

            <div class="sidebar-section mt-2">Analytics</div>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Reports
            </a>

            <div class="sidebar-section mt-2">Account</div>
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> View Site
            </a>
            <a href="{{ route('profile.edit') }}" class="sidebar-link">
                <i class="bi bi-person-gear"></i> Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="sidebar-link w-100 border-0 text-start" style="background:none;">
                    <i class="bi bi-box-arrow-right text-danger"></i> <span style="color:rgba(255,255,255,.6);">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="admin-main">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-inline">{{ auth()->user()->name }}</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-700"
                     style="width:34px;height:34px;font-size:.85rem;background:linear-gradient(135deg,#6366f1,#4f46e5);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3">
                    <strong>Errors:</strong>
                    <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.getElementById('adminSidebar').classList.toggle('show');
    });
    </script>
    @stack('scripts')
</body>
</html>
