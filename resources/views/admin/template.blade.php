<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="api-token" content="{{ session('api_token') }}">
    <title>@yield('title', 'Admin Klinik Cahaya Kemang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        const API_TOKEN = "{{ session('api_token') }}";
    </script>
    <style>
        :root {
            --ck-navy: #123763;
            --ck-navy-dark: #0B2545;
            --ck-orange: #F39221;
            --ck-orange-soft: #FFF4E5;
            --ck-bg: #F4F7FA;
            --ck-sidebar-bg: #FFFFFF;
            --ck-text: #1E293B;
            --ck-muted: #64748B;
            --ck-border: #E2E8F0;
            --sidebar-width: 250px;
        }

        body {
            background-color: var(--ck-bg);
            color: var(--ck-text);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }

        .admin-sidebar {
            width: var(--sidebar-width);
            background-color: var(--ck-sidebar-bg);
            border-right: 1px solid var(--ck-border);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 20px 14px;
            z-index: 1040;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 18px;
            border-bottom: 1px solid var(--ck-border);
            margin-bottom: 16px;
            text-decoration: none;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            background-color: var(--ck-navy);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .brand-text h6 {
            margin: 0;
            font-weight: 700;
            color: var(--ck-navy);
            line-height: 1.2;
        }

        .brand-text small {
            color: var(--ck-orange);
            font-weight: 600;
            font-size: 0.72rem;
            letter-spacing: 0.3px;
        }

        .admin-sidebar .nav-link {
            color: var(--ck-muted);
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .admin-sidebar .nav-link i {
            font-size: 1.05rem;
        }

        .admin-sidebar .nav-link:hover {
            background-color: var(--ck-orange-soft);
            color: var(--ck-orange);
        }

        .admin-sidebar .nav-link.active {
            background-color: var(--ck-navy);
            color: #FFFFFF;
        }

        .admin-sidebar .nav-link.active i {
            color: var(--ck-orange);
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--ck-border);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 6px;
            color: #DC2626;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-logout:hover {
            background-color: #FEF2F2;
            color: #B91C1C;
        }

        .admin-content {
            margin-left: var(--sidebar-width);
            padding: 24px 28px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .admin-topbar {
            background-color: #FFFFFF;
            border: 1px solid var(--ck-border);
            border-radius: 6px;
            padding: 14px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 6px;
            border: 1px solid var(--ck-border);
            border-radius: 6px;
            background-color: var(--ck-bg);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            background-color: var(--ck-orange);
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .card {
            border: 1px solid var(--ck-border) !important;
            border-radius: 6px !important;
        }

        .card-header {
            border-bottom: 1px solid var(--ck-border) !important;
        }

        .btn-primary {
            background-color: var(--ck-orange);
            border-color: var(--ck-orange);
            font-weight: 500;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #DC7F15;
            border-color: #DC7F15;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(11, 37, 69, 0.45);
            z-index: 1035;
        }

        .sidebar-overlay.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-content {
                margin-left: 0;
                padding: 16px;
            }

            .admin-topbar {
                padding: 12px 16px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.home') }}" class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="brand-text">
                <h6>Cahaya Kemang</h6>
                <small>ADMIN PANEL</small>
            </div>
        </a>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}"
                    href="{{ route('admin.home') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}"
                    href="{{ route('admin.kegiatan.index') }}">
                    <i class="bi bi-calendar-event-fill"></i>
                    <span>Kegiatan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Users</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="{{ url('/') }}" class="nav-link mb-1" target="_blank">
                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>
            <a href="{{ route('logout') }}" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i>
                <span>Log out</span>
            </a>
        </div>
    </aside>

    <main class="admin-content">
        <div class="position-relative w-100" style="height: 0; z-index: -1;">
            <img src="{{ asset('images/decor2.gif') }}" class="position-absolute"
                style="top: 440px; left: 50%; max-width: 450px;">
        </div>
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" id="sidebarToggle" type="button"
                    aria-label="Toggle Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--ck-navy);">
                        @yield('page-title', 'Selamat datang, Admin!')
                    </h5>
                    <small class="text-muted d-none d-sm-inline">
                        Kelola informasi & kegiatan Klinik Cahaya Kemang
                    </small>
                </div>
            </div>

            <div class="user-box">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="d-none d-sm-block lh-1">
                    <div class="fw-semibold small">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Administrator</small>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (overlay) overlay.addEventListener('click', toggleSidebar);
    </script>

    @stack('scripts')
</body>

</html>
