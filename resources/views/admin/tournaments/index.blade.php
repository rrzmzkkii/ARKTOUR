
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Tournament Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #090910;
            --panel: #12121d;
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
            z-index: 100;
            display: flex;
            flex-direction: column;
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
            margin-bottom: 35px;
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

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
        }

        .section-heading {
            font-size: 16px;
            font-weight: 750;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e9e5f5;
            --bs-table-border-color: var(--border);
            font-size: 12px;
            vertical-align: middle;
        }

        .table th {
            color: #85859b;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 800;
            padding: 15px 10px;
            white-space: nowrap;
        }

        .table td { padding: 16px 10px; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            background: #29213a;
            color: #c5a6ff;
        }

        .status.ongoing {
            background: #18382d;
            color: #7ce0b1;
        }

        .status.completed {
            background: #192d49;
            color: #75b5ff;
        }

        .status.cancelled {
            background: #3b2027;
            color: #ff929f;
        }

        .progress {
            background: #29283a;
            height: 6px;
            border-radius: 20px;
            min-width: 85px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #8050e9, #bd9aff);
            border-radius: 20px;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-purple:hover {
            background: #8152e5;
            color: white;
        }

        .btn-action {
            border: 1px solid var(--border);
            background: #1c1c2a;
            color: #d8d1ed;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 12px;
        }

        .btn-action:hover {
            background: #302148;
            color: white;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 45px 10px;
        }

        .pagination {
            --bs-pagination-bg: #191927;
            --bs-pagination-color: #c5b9e7;
            --bs-pagination-border-color: var(--border);
            --bs-pagination-hover-bg: #302148;
            --bs-pagination-hover-color: white;
            --bs-pagination-hover-border-color: var(--purple);
            --bs-pagination-active-bg: #8050e9;
            --bs-pagination-active-border-color: #8050e9;
            --bs-pagination-disabled-bg: #12121d;
            --bs-pagination-disabled-color: #55556a;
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
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="side-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
        <i class="bi bi-grid-1x2-fill"></i>
        Command Center
    </a>

    <div class="side-label">TOURNAMENT OPERATIONS</div>

    <a href="{{ route('admin.tournaments.index') }}" class="nav-link-custom active">
        <i class="bi bi-trophy"></i>
        Tournaments
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-people"></i>
        Team Management
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-diagram-3"></i>
        Match & Bracket
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-calendar-event"></i>
        Match Schedule
    </a>

    <div class="side-label">FINANCIAL</div>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-wallet2"></i>
        Payment Center
    </a>

    <a href="#" class="nav-link-custom">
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

            <div class="eyebrow">ARKTOUR / TOURNAMENT OPERATIONS</div>
            <div class="page-title">Tournament Management</div>
            <div class="muted small">
                Create, monitor and manage your tournaments.
            </div>
        </div>

        <div class="admin-profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <div class="fw-bold small">{{ auth()->user()->name }}</div>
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

    <div class="panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <div class="section-heading">All Tournaments</div>
                <div class="muted small mt-1">
                    Manage tournament registrations and operations.
                </div>
            </div>

            <a href="{{ route('admin.tournaments.create') }}" class="btn-purple">
                <i class="bi bi-plus-lg me-1"></i>
                Create Tournament
            </a>

        </div>

        <div class="table-responsive">

            <table class="table">
                <thead>
                    <tr>
                        <th>TOURNAMENT</th>
                        <th>GAME</th>
                        <th>FORMAT</th>
                        <th>PAID TEAMS</th>
                        <th>REGISTRATION END</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tournaments as $tournament)

                        @php
                            $paid = $tournament->paid_teams_count;
                            $target = 15;
                            $progress = min(100, ($paid / $target) * 100);

                            $statusClass = match($tournament->status) {
                                'Ongoing' => 'ongoing',
                                'Completed' => 'completed',
                                'Cancelled' => 'cancelled',
                                default => '',
                            };
                        @endphp

                        <tr>

                            <td>
                                <div class="fw-bold">
                                    {{ $tournament->name }}
                                </div>
                                <div class="muted" style="font-size:10px">
                                    ID #{{ $tournament->id }}
                                </div>
                            </td>

                            <td>{{ $tournament->game }}</td>

                            <td>{{ $tournament->format }}</td>

                            <td style="min-width:145px">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">
                                        {{ $paid }}/15
                                    </span>
                                    <span class="muted">
                                        {{ number_format($progress, 0) }}%
                                    </span>
                                </div>

                                <div class="progress">
                                    <div class="progress-bar"
                                        style="width: {{ $progress }}%">
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $tournament->registration_end?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ strtoupper($tournament->status) }}
                                </span>
                            </td>

                           <td>
                                <div class="d-flex gap-2">

                                    {{-- View Detail --}}
                                    <a href="{{ route('admin.tournaments.show', $tournament) }}"
                                        class="btn-action"
                                        title="View tournament detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Edit Tournament --}}
                                    <a href="{{ route('admin.tournaments.edit', $tournament) }}"
                                        class="btn-action"
                                        title="Edit tournament">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Delete Tournament --}}
                                    <form action="{{ route('admin.tournaments.destroy', $tournament) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus tournament ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn-action"
                                            title="Delete tournament">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-trophy fs-1 d-block mb-3"></i>
                                    <div class="fw-bold mb-2">
                                        No tournaments found
                                    </div>
                                    <div class="small">
                                        Create your first tournament to get started.
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <div class="muted small">
                Showing {{ $tournaments->firstItem() ?? 0 }}
                to {{ $tournaments->lastItem() ?? 0 }}
                of {{ $tournaments->total() }} tournaments
            </div>

            {{ $tournaments->links() }}

        </div>

    </div>

    <div class="text-center muted py-4" style="font-size:10px">
        © {{ date('Y') }} ARKTOUR Tournament Management System.
        All rights reserved.
    </div>

</main>

</body>
</html>
