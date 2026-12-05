
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Admin Command Center</title>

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

        .stat-number {
            font-size: 28px;
            font-weight: 850;
            margin: 4px 0;
            overflow-wrap: anywhere;
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            height: 100%;
        }

        .tournament-item {
            padding: 17px 0;
            border-bottom: 1px solid var(--border);
        }

        .tournament-item:last-child { border: none; }

        .progress {
            background: #29283a;
            height: 7px;
            border-radius: 20px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #8050e9, #bd9aff);
            border-radius: 20px;
        }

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
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="side-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-link-custom active">
        <i class="bi bi-grid-1x2-fill"></i>
        Command Center
    </a>

    <div class="side-label">TOURNAMENT OPERATIONS</div>

    <a href="{{ route('admin.tournaments.index') }}" class="nav-link-custom">
        <i class="bi bi-trophy"></i>
        Tournaments
    </a>

    <a href="{{ route('admin.teams.index') }}" class="nav-link-custom">
    <i class="bi bi-people"></i>
    Team Management
    </a>

    <a href="{{ route('admin.matches.index') }}" class="nav-link-custom">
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

            <div class="eyebrow">ARKTOUR / ADMINISTRATION</div>
            <div class="page-title">Command Center</div>
            <div class="muted small">Monitor and manage your tournament ecosystem.</div>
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

    <div class="section-heading">Business Overview</div>

    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-trophy"></i>
                </div>
                <div class="stat-label">TOTAL TOURNAMENTS</div>
                <div class="stat-number">{{ $totalTournaments }}</div>
                <div class="muted small">{{ $activeTournaments }} active / upcoming</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-label">REGISTERED TEAMS</div>
                <div class="stat-number">{{ $totalTeams }}</div>
                <div class="muted small">{{ $totalRegistrations }} total registrations</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-label">PAID REGISTRATIONS</div>
                <div class="stat-number">{{ $paidRegistrations }}</div>
                <div class="muted small">{{ $pendingRegistrations }} awaiting payment</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-label">TOTAL REVENUE</div>
                <div class="stat-number" style="font-size:23px">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="muted small">{{ $successfulPayments }} successful transactions</div>
            </div>
        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="panel">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="section-heading mb-0">Tournament Operations</div>
                    <span class="muted small">Latest 5</span>
                </div>

                @forelse($latestTournaments as $tournament)

                    @php
                        $paid = $tournament->paid_teams_count;
                        $target = 15;
                        $progress = min(100, ($paid / $target) * 100);
                    @endphp

                    <div class="tournament-item">
                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <div>
                                <div class="fw-bold small">{{ $tournament->name }}</div>
                                <div class="muted" style="font-size:11px">
                                    {{ $tournament->game }} · {{ $tournament->format }}
                                </div>
                            </div>

                            <span class="status">
                                {{ strtoupper($tournament->status) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="muted" style="font-size:11px">
                                Paid teams progress
                            </span>

                            <span class="small fw-bold">
                                {{ $paid }} / {{ $target }} teams
                            </span>
                        </div>

                        <div class="progress">
                            <div class="progress-bar" style="width: {{ $progress }}%"></div>
                        </div>

                        <div class="muted mt-2" style="font-size:10px">
                            {{ max(0, $target - $paid) }} more paid teams needed
                            to reach minimum quota.
                        </div>
                    </div>

                @empty
                    <div class="empty-state">
                        <i class="bi bi-trophy fs-2 d-block mb-2"></i>
                        No tournaments available yet.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel">
                <div class="section-heading">Payment Insights</div>

                <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-secondary">
                    <div>
                        <div class="muted small">Successful Payments</div>
                        <div class="fs-3 fw-bold text-success">{{ $successfulPayments }}</div>
                    </div>
                    <i class="bi bi-check-circle fs-2 text-success"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="muted small">Pending Payments</div>
                        <div class="fs-3 fw-bold text-warning">{{ $pendingPayments }}</div>
                    </div>
                    <i class="bi bi-clock-history fs-2 text-warning"></i>
                </div>

                <div class="mt-3 p-3 rounded-3" style="background:#211b32">
                    <div class="eyebrow">REVENUE GENERATED</div>
                    <div class="fs-4 fw-bold mt-1">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="muted" style="font-size:11px">
                        Based on successful payment records.
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="panel mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-heading mb-0">Recent Transactions</div>
            <span class="muted small">Latest 5 records</span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ORDER ID</th>
                        <th>TEAM</th>
                        <th>TOURNAMENT</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestPayments as $payment)
                        <tr>
                            <td class="fw-bold">{{ $payment->order_id }}</td>

                            <td>
                                {{ $payment->registration?->team?->name ?? 'Unknown Team' }}
                            </td>

                            <td>
                                {{ $payment->registration?->tournament?->name ?? 'Unknown Tournament' }}
                            </td>

                            <td>
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($payment->status === 'paid')
                                    <span class="status paid">PAID</span>
                                @elseif($payment->status === 'pending')
                                    <span class="status pending">PENDING</span>
                                @else
                                    <span class="status">{{ strtoupper($payment->status) }}</span>
                                @endif
                            </td>

                            <td class="muted">
                                {{ $payment->created_at?->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                No transactions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center muted py-3" style="font-size:10px">
        © {{ date('Y') }} ARKTOUR Tournament Management System.
        All rights reserved.
    </div>

</main>

</body>
</html>
