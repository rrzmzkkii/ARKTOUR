
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Team Detail</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #090910;
            color: #f5f3ff;
            font-family: Inter, 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #10101a;
            border-right: 1px solid rgba(255,255,255,.07);
            padding: 28px 18px;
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

        .brand span { color: #9b6dff; }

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
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: white;
            background: linear-gradient(90deg,#33234f,#201a30);
        }

        .nav-link-custom.active {
            border-left: 3px solid #9b6dff;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.07);
            padding-top: 18px;
        }

        .main {
            margin-left: 255px;
            padding: 35px;
        }

        .muted { color: #85859b; }

        .panel {
            background: #12121d;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .team-avatar {
            width: 75px;
            height: 75px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: linear-gradient(135deg,#a78bfa,#6338b8);
            font-size: 30px;
            font-weight: 900;
        }

        .info-label {
            color: #85859b;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 700;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e9e5f5;
            --bs-table-border-color: rgba(255,255,255,.07);
            font-size: 12px;
            vertical-align: middle;
        }

        .table th {
            color: #85859b;
            font-size: 10px;
            white-space: nowrap;
        }

        .badge-purple {
            background: #302148;
            color: #bd9aff;
        }

        .badge-green {
            background: #18382d;
            color: #7ce0b1;
        }

        .badge-orange {
            background: #3a2b19;
            color: #ffc17b;
        }

        .btn-purple {
            background: #9b6dff;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #8152e5;
            color: white;
        }

        @media(max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-bottom { margin-top: 20px; }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="side-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
        <i class="bi bi-grid-1x2-fill"></i>
        Command Center
    </a>

    <div class="side-label">TOURNAMENT OPERATIONS</div>

    <a href="{{ route('admin.tournaments.index') }}" class="nav-link-custom">
        <i class="bi bi-trophy"></i>
        Tournaments
    </a>

    <a href="{{ route('admin.teams.index') }}" class="nav-link-custom active">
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
    </div>

</aside>

<main class="main">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="muted small">ARKTOUR / TEAM MANAGEMENT / DETAIL</div>
            <h2 class="fw-bold mt-2">Team Detail</h2>
            <div class="muted small">Informasi lengkap dan aktivitas tim.</div>
        </div>

        <a href="{{ route('admin.teams.index') }}"
           class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- TEAM PROFILE -->

    <div class="panel">
        <div class="d-flex align-items-center gap-4 flex-wrap">

            <div class="team-avatar">
                {{ strtoupper(substr($team->name, 0, 1)) }}
            </div>

            <div>
                <div class="muted small">TEAM PROFILE</div>
                <h3 class="fw-bold mb-1">{{ $team->name }}</h3>
                <span class="badge badge-purple">
                    {{ $team->tag ?: 'NO TAG' }}
                </span>
            </div>

        </div>
    </div>

    <!-- TEAM INFORMATION -->

    <div class="panel">
        <div class="section-title">
            <i class="bi bi-info-circle text-primary"></i>
            Team Information
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="info-label">TEAM NAME</div>
                <div class="info-value">{{ $team->name }}</div>
            </div>

            <div class="col-md-4">
                <div class="info-label">TEAM TAG</div>
                <div class="info-value">{{ $team->tag ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="info-label">TEAM CAPTAIN</div>
                <div class="info-value">{{ $team->captain_name ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="info-label">CONTACT EMAIL</div>
                <div class="info-value">{{ $team->contact_email ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="info-label">ACCOUNT OWNER</div>
                <div class="info-value">
                    {{ $team->creator->name ?? 'Tidak diketahui' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-label">REGISTERED DATE</div>
                <div class="info-value">
                    {{ $team->created_at?->format('d M Y') ?? '-' }}
                </div>
            </div>

        </div>
    </div>

    <!-- REGISTRATION HISTORY -->

    <div class="panel">
        <div class="section-title">
            <i class="bi bi-trophy text-warning"></i>
            Tournament Registration History
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>TOURNAMENT</th>
                        <th>REGISTRATION STATUS</th>
                        <th>PAYMENT STATUS</th>
                        <th>AMOUNT</th>
                        <th>REGISTERED DATE</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($team->registrations as $registration)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-bold">
                                {{ $registration->tournament->name ?? 'Tournament tidak tersedia' }}
                            </td>

                            <td>
                                <span class="badge badge-purple">
                                    {{ strtoupper($registration->status ?? 'UNKNOWN') }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $paymentStatus = $registration->payment->status ?? 'unpaid';
                                @endphp

                                @if($paymentStatus === 'paid')
                                    <span class="badge badge-green">PAID</span>
                                @elseif($paymentStatus === 'pending')
                                    <span class="badge badge-orange">PENDING</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ strtoupper($paymentStatus) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($registration->payment)
                                    Rp {{ number_format($registration->payment->amount, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $registration->registered_at?->format('d M Y') ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center muted py-4">
                                Tim ini belum memiliki riwayat pendaftaran tournament.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MATCH HISTORY -->

    <div class="panel">
        <div class="section-title">
            <i class="bi bi-diagram-3 text-info"></i>
            Match History
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>MATCH</th>
                        <th>TEAM ONE</th>
                        <th>TEAM TWO</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $matches = $team->matchesAsTeamOne
                            ->merge($team->matchesAsTeamTwo)
                            ->unique('id');
                    @endphp

                    @forelse($matches as $match)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $match->id }}</td>
                            <td>
                                {{ $match->teamOne->name ?? 'TBD' }}
                            </td>
                            <td>
                                {{ $match->teamTwo->name ?? 'TBD' }}
                            </td>
                            <td>
                                <span class="badge badge-purple">
                                    {{ strtoupper($match->status ?? 'SCHEDULED') }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center muted py-4">
                                Belum ada pertandingan untuk tim ini.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center muted py-3 small">
        © {{ date('Y') }} ARKTOUR Tournament Management System.
    </div>

</main>

</body>
</html>
