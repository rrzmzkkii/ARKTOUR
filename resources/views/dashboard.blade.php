
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Dashboard - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #090b14;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #101421;
            min-height: 100vh;
            border-right: 1px solid #252b3d;
        }

        .brand {
            color: #a78bfa;
            font-size: 25px;
            font-weight: 900;
        }

        .menu-link {
            display: block;
            color: #aeb5c5;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 7px;
        }

        .menu-link:hover, .menu-active {
            background: #292044;
            color: white;
        }

        .panel {
            background: #141827;
            border: 1px solid #293047;
            border-radius: 14px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
        }

        .muted {
            color: #9ca3af;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: white;
            --bs-table-border-color: #293047;
        }

        .table th {
            color: #a78bfa;
        }

        .btn-purple {
            background: #8b5cf6;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #7c3aed;
            color: white;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <aside class="col-lg-2 sidebar p-4">
            <div class="brand mb-5">ARKTOUR</div>

            <a href="{{ route('dashboard') }}" class="menu-link menu-active">
                Dashboard
            </a>

            <a href="{{ route('tournaments.index') }}" class="menu-link">
                Tournament
            </a>

            <a href="{{ route('home') }}" class="menu-link">
                Homepage
            </a>

            <hr class="border-secondary">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger w-100">
                    Logout
                </button>
            </form>
        </aside>

        <main class="col-lg-10 p-4 p-lg-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">
                <div>
                    <h3 class="fw-bold">Customer Dashboard</h3>
                    <p class="muted mb-0">
                        Selamat datang, {{ Auth::user()->name }}!
                    </p>
                </div>

                <a href="{{ route('tournaments.index') }}" class="btn btn-purple">
                    + Ikuti Tournament
                </a>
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

            @if(session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            <div class="row g-3 mb-5">
                <div class="col-md-4">
                    <div class="panel p-4">
                        <p class="muted mb-2">Total Pendaftaran</p>
                        <div class="stat-number">{{ $totalRegistrations }}</div>
                        <small class="muted">Seluruh turnamen yang diikuti</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="panel p-4">
                        <p class="muted mb-2">Menunggu Pembayaran</p>
                        <div class="stat-number text-warning">{{ $pendingPayments }}</div>
                        <small class="muted">Pembayaran belum selesai</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="panel p-4">
                        <p class="muted mb-2">Terkonfirmasi</p>
                        <div class="stat-number text-success">{{ $confirmedRegistrations }}</div>
                        <small class="muted">Pendaftaran berhasil</small>
                    </div>
                </div>
            </div>

            <div class="panel p-4 mb-4">
                <h5 class="fw-bold mb-4">Riwayat Tournament</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nama Tim</th>
                                <th>Tournament</th>
                                <th>Game</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($registrations as $registration)
                                <tr>
                                    <td>{{ $registration->team?->name ?? '-' }}</td>

                                    <td>{{ $registration->tournament?->name ?? '-' }}</td>

                                    <td>{{ $registration->tournament?->game ?? '-' }}</td>

                                    <td>
                                        @if($registration->payment?->status === 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @elseif($registration->payment?->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($registration->payment?->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Dibuat</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($registration->status === 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $registration->status }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center muted py-4">
                                        Kamu belum mengikuti tournament.
                                        <br>
                                        <a href="{{ route('tournaments.index') }}"
                                            class="btn btn-sm btn-purple mt-3">
                                            Cari Tournament
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel p-4">
                <h5 class="fw-bold mb-3">Jadwal Pertandingan</h5>

                @forelse($upcomingMatches as $match)
                    <div class="border-bottom border-secondary py-3">
                        <div class="fw-bold">
                            {{ $match->tournament?->name ?? 'Tournament' }}
                        </div>

                        <div class="muted">
                            {{ $match->teamOne?->name ?? 'TBD' }}
                            vs
                            {{ $match->teamTwo?->name ?? 'TBD' }}
                        </div>

                        <div class="text-info small mt-1">
                            {{ $match->scheduled_at?->format('d M Y, H:i') ?? 'Menunggu jadwal' }}
                        </div>
                    </div>
                @empty
                    <p class="muted mb-0">
                        Belum ada jadwal pertandingan yang diumumkan.
                    </p>
                @endforelse
            </div>

        </main>
    </div>
</div>

</body>
</html>
