
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Tournament Detail</title>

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
            gap: 15px;
            margin-bottom: 30px;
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
            padding: 24px;
            margin-bottom: 20px;
        }

        .section-heading {
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #191927;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 20px;
            height: 100%;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: rgba(155,109,255,.13);
            color: var(--purple);
            display: grid;
            place-items: center;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .detail-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 13px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
        }

        .status-upcoming {
            color: #b9a0ff;
            background: rgba(155,109,255,.14);
        }

        .status-ongoing {
            color: #7de5b2;
            background: rgba(46,204,113,.13);
        }

        .status-completed {
            color: #8dc9ff;
            background: rgba(52,152,219,.13);
        }

        .status-cancelled {
            color: #ff9292;
            background: rgba(231,76,60,.13);
        }

        .table {
            color: #e8e3f3;
            font-size: 12px;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            color: #9292a7;
            background: #191927;
            border-bottom: 1px solid var(--border);
            padding: 14px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .table td {
            background: transparent;
            border-color: var(--border);
            padding: 15px 14px;
        }

        .table tbody tr:hover td {
            background: rgba(155,109,255,.035);
        }

        .payment-paid {
            color: #7de5b2;
            background: rgba(46,204,113,.13);
        }

        .payment-pending {
            color: #ffd27d;
            background: rgba(241,196,15,.13);
        }

        .payment-other {
            color: #ff9292;
            background: rgba(231,76,60,.13);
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

        .btn-secondary-custom {
            background: #252536;
            color: #d5cde8;
            border: 1px solid var(--border);
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-secondary-custom:hover {
            background: #302148;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 30px;
            display: block;
            margin-bottom: 12px;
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
            .admin-profile { padding: 7px; }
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
            <div class="page-title">Tournament Detail</div>
            <div class="muted small">
                Complete tournament information and participant overview.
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

    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-4">

        <a href="{{ route('admin.tournaments.index') }}" class="btn-secondary-custom">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Tournaments
        </a>

        <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn-purple">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Tournament
        </a>

    </div>

    @php
        $statusClass = match($tournament->status) {
            'Upcoming' => 'status-upcoming',
            'Ongoing' => 'status-ongoing',
            'Completed' => 'status-completed',
            'Cancelled' => 'status-cancelled',
            default => 'status-upcoming',
        };

        $capacity = (int) $tournament->max_teams;
        $progress = $capacity > 0
            ? min(100, ($paidTeams / $capacity) * 100)
            : 0;
    @endphp

    <div class="panel">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

            <div>
                <div class="eyebrow mb-2">TOURNAMENT OVERVIEW</div>
                <h3 class="fw-bold mb-2">{{ $tournament->name }}</h3>
                <div class="muted small">
                    {{ $tournament->game }} · {{ $tournament->format }}
                </div>
            </div>

            <span class="badge-status {{ $statusClass }}">
                {{ $tournament->status }}
            </span>

        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="detail-label">Tournament Description</div>
                <div class="detail-value fw-normal">
                    {{ $tournament->description ?: 'No description provided.' }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Registration Fee</div>
                <div class="detail-value">
                    Rp {{ number_format((float) $tournament->registration_fee, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Prize Pool</div>
                <div class="detail-value">
                    Rp {{ number_format((float) $tournament->prize_pool, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Registration Start</div>
                <div class="detail-value">
                    {{ $tournament->registration_start?->format('d M Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Registration End</div>
                <div class="detail-value">
                    {{ $tournament->registration_end?->format('d M Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Tournament Start</div>
                <div class="detail-value">
                    {{ $tournament->start_date?->format('d M Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="detail-label">Minimum Paid Teams</div>
                <div class="detail-value">
                    {{ $tournament->min_teams ?? 15 }} Teams
                </div>
            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value">
                    {{ $tournament->registrations->count() }}
                </div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-value">{{ $paidTeams }}</div>
                <div class="stat-label">Successfully Paid Teams</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-trophy"></i>
                </div>
                <div class="stat-value">{{ $capacity }}</div>
                <div class="stat-label">Maximum Team Capacity</div>
            </div>
        </div>

    </div>

    <div class="panel">

        <div class="section-heading">
            <i class="bi bi-bar-chart-line me-2 text-info"></i>
            Registration Progress
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span class="muted small">Paid teams versus maximum capacity</span>
            <span class="fw-bold small">
                {{ $paidTeams }} / {{ $capacity }}
            </span>
        </div>

        <div class="progress" style="height:10px; background:#252536">
            <div class="progress-bar"
                role="progressbar"
                style="width: {{ $progress }}%; background:#9b6dff"
                aria-valuenow="{{ $progress }}"
                aria-valuemin="0"
                aria-valuemax="100">
            </div>
        </div>

        <div class="muted mt-3" style="font-size:11px">
            Minimum requirement:
            {{ $tournament->min_teams ?? 15 }} paid teams before the tournament can proceed.
        </div>

    </div>

    <div class="panel">

        <div class="section-heading">
            <i class="bi bi-people me-2 text-info"></i>
            Registered Teams
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Team Name</th>
                        <th>Registration Date</th>
                        <th>Payment Status</th>
                        <th>Payment Amount</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tournament->registrations as $index => $registration)

                        @php
                            $paymentStatus = $registration->payment?->status ?? 'unpaid';

                            $paymentClass = match(strtolower($paymentStatus)) {
                                'paid', 'settlement', 'capture' => 'payment-paid',
                                'pending' => 'payment-pending',
                                default => 'payment-other',
                            };
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-bold">
                                {{ $registration->team?->name ?? 'Unknown Team' }}
                            </td>

                            <td>
                                {{ $registration->registered_at?->format('d M Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="badge-status {{ $paymentClass }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>

                            <td>
                                @if($registration->payment)
                                    Rp {{ number_format((float) $registration->payment->amount, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <div class="fw-bold">No Teams Registered Yet</div>
                                    <div class="small mt-1">
                                        Registered teams will appear here.
                                    </div>
                                </div>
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
