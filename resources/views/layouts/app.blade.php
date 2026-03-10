<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Siandalan - Dishub Sulteng')</title>
    <meta name="description" content="Sistem Informasi Analisis Dampak Lalu Lintas - Dinas Perhubungan Provinsi Sulawesi Tengah">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2D336B;
            --primary-dark: #1e2249;
            --primary-light: #3d4590;
            --accent: #f59e0b;
            --sidebar-width: 260px;
            --topbar-h: 64px;
            --bg: #f1f5f9;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: #1e293b; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-width);
            height: 100vh; background: var(--primary); z-index: 1000;
            display: flex; flex-direction: column; transition: transform 0.3s;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 20px 20px 16px; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-logo {
            width: 44px; height: 44px; border-radius: 10px;
            background: rgba(255,255,255,0.15); display: flex;
            align-items: center; justify-content: center; flex-shrink: 0;
        }
        .sidebar-logo img { width: 36px; height: 36px; object-fit: contain; }
        .sidebar-brand-text { line-height: 1.2; }
        .sidebar-brand-title {
            font-size: 13px; font-weight: 700; color: #fff;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .sidebar-brand-sub { font-size: 10px; color: rgba(255,255,255,0.55); }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 0; }
        .sidebar-nav::-webkit-scrollbar { width: 0; }

        .nav-section-title {
            font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.4);
            text-transform: uppercase; letter-spacing: 0.1em;
            padding: 8px 20px 4px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 20px; color: rgba(255,255,255,0.75);
            font-size: 14px; font-weight: 500; text-decoration: none;
            border-radius: 0; transition: all 0.2s; position: relative;
            margin: 1px 10px; border-radius: 8px;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.1); }
        .nav-link.active {
            color: #fff; background: rgba(255,255,255,0.15);
            font-weight: 600;
        }
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 50%;
            transform: translateY(-50%); width: 3px; height: 60%;
            background: var(--accent); border-radius: 0 2px 2px 0;
        }
        .nav-link i { font-size: 18px; width: 22px; text-align: center; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto; background: #ef4444; color: #fff;
            border-radius: 20px; padding: 1px 7px; font-size: 10px; font-weight: 700;
        }

        .sidebar-footer {
            padding: 12px 20px; border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-user { display: flex; align-items: center; gap: 10px; }
        .sidebar-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,0.15); display: flex;
            align-items: center; justify-content: center; color: #fff;
            font-weight: 700; font-size: 14px; flex-shrink: 0;
        }
        .sidebar-user-info { flex: 1; min-width: 0; }
        .sidebar-user-name { font-size: 13px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-role { font-size: 11px; color: rgba(255,255,255,0.5); }
        .sidebar-logout {
            width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
            background: rgba(239,68,68,0.15); border: none; border-radius: 8px;
            color: #fca5a5; cursor: pointer; transition: all 0.2s; flex-shrink: 0;
        }
        .sidebar-logout:hover { background: rgba(239,68,68,0.3); color: #fff; }

        /* ===== TOPBAR ===== */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0;
            height: var(--topbar-h); background: #fff;
            border-bottom: 1px solid #e2e8f0; z-index: 900;
            display: flex; align-items: center; padding: 0 24px;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-toggle {
            display: none; background: none; border: none;
            font-size: 22px; color: var(--primary); cursor: pointer; padding: 4px;
        }
        .topbar-breadcrumb { font-size: 14px; color: #64748b; }
        .topbar-breadcrumb strong { color: var(--primary); font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-user-name { font-size: 14px; font-weight: 600; color: #334155; }
        .topbar-user-role { font-size: 11px; color: #94a3b8; text-align: right; }

        /* ===== MAIN ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-h);
            padding: 28px 28px;
            min-height: calc(100vh - var(--topbar-h));
        }
        .page-header { margin-bottom: 24px; }
        .page-title { font-size: 22px; font-weight: 700; color: #0f172a; }
        .page-subtitle { font-size: 14px; color: #64748b; margin-top: 2px; }

        /* ===== CARDS ===== */
        .card-stat {
            background: #fff; border-radius: 16px; padding: 24px;
            border: 1px solid #e2e8f0; transition: box-shadow 0.2s, transform 0.2s;
        }
        .card-stat:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .stat-icon i { font-size: 22px; }
        .stat-value { font-size: 28px; font-weight: 700; color: #0f172a; line-height: 1; }
        .stat-label { font-size: 13px; color: #64748b; margin-top: 4px; font-weight: 500; }

        /* ===== BADGES STATUS ===== */
        .badge { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .status-draft { background: #f1f5f9; color: #64748b; }
        .status-diajukan { background: #eff6ff; color: #2563eb; }
        .status-diverifikasi { background: #f0fdf4; color: #16a34a; }
        .status-dinilai { background: #fff7ed; color: #d97706; }
        .status-disetujui { background: #d1fae5; color: #065f46; }
        .status-ditolak { background: #fee2e2; color: #b91c1c; }
        .status-revisi { background: #fef3c7; color: #92400e; }

        /* ===== TABLE ===== */
        .table-andalalin { border-collapse: collapse; width: 100%; font-size: 14px; }
        .table-andalalin th {
            background: #f8fafc; font-size: 12px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.04em; color: #64748b;
            padding: 12px 16px; border-bottom: 2px solid #e2e8f0;
        }
        .table-andalalin td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .table-andalalin tr:last-child td { border-bottom: none; }
        .table-andalalin tr:hover td { background: #f8fafc; }

        /* ===== FORMS ===== */
        .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-control, .form-select {
            font-size: 14px; border: 2px solid #e2e8f0; border-radius: 10px;
            padding: 10px 14px; transition: border-color 0.2s, box-shadow 0.2s;
            color: #0f172a;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(45,51,107,0.1);
        }
        textarea.form-control { resize: vertical; }

        /* ===== BUTTONS ===== */
        .btn-primary-custom {
            background: var(--primary); color: #fff; border: none;
            padding: 10px 22px; border-radius: 10px; font-weight: 600;
            font-size: 14px; cursor: pointer; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary-custom:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(45,51,107,0.3); color: #fff; }
        .btn-success-custom { background: #16a34a; color: #fff; }
        .btn-success-custom:hover { background: #15803d; }
        .btn-danger-custom { background: #dc2626; color: #fff; }
        .btn-danger-custom:hover { background: #b91c1c; }
        .btn-warning-custom { background: #d97706; color: #fff; }
        .btn-warning-custom:hover { background: #b45309; }
        .btn-outline-custom {
            background: transparent; color: var(--primary); border: 2px solid var(--primary);
            padding: 9px 20px; border-radius: 10px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; }
        .btn-sm-custom { padding: 6px 14px; font-size: 13px; }

        /* ===== ALERTS ===== */
        .alert-custom {
            border-radius: 12px; padding: 14px 18px; font-size: 14px;
            display: flex; align-items: flex-start; gap: 12px;
            margin-bottom: 20px; border: 1px solid;
        }
        .alert-success-custom { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
        .alert-error-custom { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .alert-info-custom { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .alert-warning-custom { background: #fffbeb; color: #b45309; border-color: #fde68a; }
        .alert-custom i { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

        /* ===== TIMELINE ===== */
        .timeline { position: relative; padding-left: 24px; }
        .timeline::before { content: ''; position: absolute; left: 8px; top: 0; bottom: 0; width: 2px; background: #e2e8f0; }
        .timeline-item { position: relative; margin-bottom: 24px; }
        .timeline-dot {
            position: absolute; left: -24px; top: 4px; width: 16px; height: 16px;
            border-radius: 50%; background: var(--primary); border: 3px solid #fff;
            box-shadow: 0 0 0 2px var(--primary);
        }
        .timeline-dot.dot-success { background: #16a34a; box-shadow: 0 0 0 2px #16a34a; }
        .timeline-dot.dot-danger { background: #dc2626; box-shadow: 0 0 0 2px #dc2626; }
        .timeline-dot.dot-warning { background: #d97706; box-shadow: 0 0 0 2px #d97706; }
        .timeline-time { font-size: 11px; color: #94a3b8; margin-bottom: 2px; }
        .timeline-title { font-size: 14px; font-weight: 600; color: #1e293b; }
        .timeline-desc { font-size: 13px; color: #64748b; margin-top: 2px; }

        /* ===== SIDEBAR OVERLAY (Mobile) ===== */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 999;
        }
        .sidebar-overlay.active { display: block; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .topbar-toggle { display: flex; }
            .main-content { margin-left: 0; padding: 20px 16px; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img src="{{ asset('images/dishub_logo.png') }}" alt="Logo Dishub"
                     onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-truck\' style=\'font-size:22px;color:rgba(255,255,255,0.9)\'></i>'">
            </div>
            <div class="sidebar-brand-text">
                <div class="sidebar-brand-title">Siandalan</div>
                <div class="sidebar-brand-sub">Dishub Prov. Sulteng</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            @if(Auth::user()->isAdmin())
                <div class="nav-section-title">Menu Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('admin.pengajuan.index') }}" class="nav-link {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text-fill"></i> Semua Pengajuan
                    @php $pending = \App\Models\PengajuanAndalalin::where('status','diajukan')->count(); @endphp
                    @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
                </a>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.pengguna.index') }}" class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Manajemen Pengguna
                </a>
                @endif
            @else
                <div class="nav-section-title">Menu Pemohon</div>
                <a href="{{ route('pemohon.dashboard') }}" class="nav-link {{ request()->routeIs('pemohon.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('pemohon.pengajuan.create') }}" class="nav-link {{ request()->routeIs('pemohon.pengajuan.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle-fill"></i> Buat Pengajuan Baru
                </a>
                <a href="{{ route('pemohon.dashboard') }}" class="nav-link {{ request()->routeIs('pemohon.pengajuan.show') || request()->routeIs('pemohon.pengajuan.upload') ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i> Pengajuan Saya
                </a>
            @endif

            <div class="nav-section-title" style="margin-top:12px;">Informasi</div>
            <a href="#" class="nav-link">
                <i class="bi bi-info-circle-fill"></i> Tentang Andalalin
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-question-circle-fill"></i> Panduan
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-role">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="topbar-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-breadcrumb">
                <strong>@yield('page_title', 'Dashboard')</strong>
            </div>
        </div>
        <div class="topbar-right">
            <div class="text-end">
                <div class="topbar-user-name">{{ Auth::user()->name }}</div>
                <div class="topbar-user-role">{{ ucfirst(Auth::user()->role) }} &bull; {{ Auth::user()->instansi ?? 'Siandalan' }}</div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
        <div class="alert-custom alert-success-custom">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="alert-custom alert-error-custom">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('active');
        }
    </script>
    @yield('scripts')
</body>
</html>
