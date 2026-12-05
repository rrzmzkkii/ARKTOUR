
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ARKTOUR | Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #090910;
            --panel: #12121d;
            --panel-light: #191927;
            --border: rgba(255,255,255,.07);
            --purple: #9b6dff;
            --muted: #85859b;
            --white: #f5f3ff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--white);
            font-family: Inter, 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #10101a;
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .brand span { color: var(--purple); }

        .side-label {
            color: #69697d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin: 20px 10px 10px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #9696aa;
            text-decoration: none;
            padding: 12px 13px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: .2s;
            cursor: pointer;
            position: relative;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: white;
            background: linear-gradient(90deg, #33234f, #201a30);
        }

        .nav-link-custom.active {
            border-left: 3px solid var(--purple);
        }

        .nav-link-custom i { font-size: 17px; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 18px;
        }

        .main {
            margin-left: 255px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 38px;
            gap: 15px;
        }

        .eyebrow {
            color: var(--purple);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .page-title {
            font-size: 29px;
            font-weight: 800;
            margin-top: 7px;
        }

        .muted { color: var(--muted); }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--panel);
            border: 1px solid var(--border);
            padding: 9px 14px;
            border-radius: 12px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            border-radius: 10px;
            background: linear-gradient(135deg, #a78bfa, #6338b8);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .section-heading {
            font-size: 16px;
            font-weight: 750;
            margin-bottom: 17px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
        }

        .stat-card {
            background: linear-gradient(145deg, #171725, #11111a);
            border: 1px solid var(--border);
            padding: 21px;
            border-radius: 15px;
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: rgba(155,109,255,.4);
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .purple { background: #302148; color: #bd9aff; }
        .blue { background: #192d49; color: #75b5ff; }
        .green { background: #18382d; color: #72d9ac; }
        .orange { background: #3c2b1b; color: #ffbd76; }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e9e5f5;
            --bs-table-border-color: var(--border);
            font-size: 12px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table th {
            color: #85859b;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 800;
            padding: 13px 10px;
            white-space: nowrap;
        }

        .table td { padding: 15px 10px; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            background: #29213a;
            color: #c5a6ff;
        }

        .status.pending {
            background: #3a2b19;
            color: #ffc17b;
        }

        .status.paid {
            background: #18382d;
            color: #7ce0b1;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 18px;
            font-weight: 600;
        }

        .btn-purple:hover {
            background: #8350ed;
            color: white;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 30px 10px;
            font-size: 12px;
        }

        .mobile-menu { display: none; }

        @media(max-width: 1000px) {
            .sidebar { width: 215px; }
            .main { margin-left: 215px; padding: 25px 20px; }
        }

        @media(max-width: 700px) {
            .sidebar {
                display: none;
                width: 255px;
            }

            .sidebar.show { display: flex; }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .mobile-menu { display: inline-block; }
            .page-title { font-size: 23px; }
            .topbar { align-items: flex-start; }
        }

        @yield('page-styles')
    </style>
</head>

<body>

@php
    $activeMenu = trim($__env->yieldContent('activeMenu'));
@endphp

<aside class="sidebar" id="sidebar">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="side-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="nav-link-custom {{ $activeMenu === 'dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        Command Center
    </a>

    <div class="side-label">TOURNAMENT OPERATIONS</div>

    <a href="{{ route('admin.tournaments.index') }}"
       class="nav-link-custom {{ $activeMenu === 'tournaments' ? 'active' : '' }}">
        <i class="bi bi-trophy"></i>
        Tournaments
    </a>

    <a href="{{ route('admin.teams.index') }}"
       class="nav-link-custom {{ $activeMenu === 'teams' ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        Team Management
    </a>

    <a href="{{ route('admin.matches.index') }}"
       class="nav-link-custom {{ $activeMenu === 'matches' ? 'active' : '' }}">
        <i class="bi bi-diagram-3"></i>
        Match & Bracket
    </a>

    <a href="{{ route('admin.schedule.index') }}"
   class="nav-link-custom {{ $activeMenu === 'schedule' ? 'active' : '' }}">
    <i class="bi bi-calendar-event"></i>
    Match Schedule
    </a>

    <div class="side-label">FINANCIAL</div>

    <a href="{{ route('admin.payments.index') }}"
    class="nav-link-custom {{ $activeMenu === 'payments' ? 'active' : '' }}">
        <i class="bi bi-wallet2"></i>
        Payment Center
    </a>

    <a href="{{ route('admin.revenue.index') }}"
   class="nav-link-custom {{ $activeMenu === 'revenue' ? 'active' : '' }}">
    <i class="bi bi-graph-up-arrow"></i>
    Revenue Reports
    </a>

    <div class="sidebar-bottom">
        <div class="side-label">SYSTEM</div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="nav-link-custom w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i>
                Sign Out
            </button>
        </form>

        <div class="muted mt-3 px-2" style="font-size:10px">
            ARKTOUR CONTROL SYSTEM<br>
            Version 1.0.0
        </div>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <button class="btn btn-dark mobile-menu mb-2"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>

            <div class="eyebrow">@yield('eyebrow', 'ARKTOUR / ADMINISTRATION')</div>
            <div class="page-title">@yield('page-title', 'Admin Panel')</div>
            <div class="muted small">@yield('page-description')</div>
        </div>

        <div class="admin-profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div>
                <div class="fw-bold small">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="muted" style="font-size:10px">Administrator</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

    <div class="text-center muted py-4" style="font-size:10px">
        © {{ date('Y') }} ARKTOUR Tournament Management System. All rights reserved.
    </div>

</main>

@yield('page-scripts')

</body>
</html>
