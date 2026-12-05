<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tournament - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #090b14;
            --panel: #141827;
            --purple: #8b5cf6;
            --muted: #9ca3af;
        }

        body {
            background: var(--bg);
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #101421;
            border-bottom: 1px solid #252b3d;
        }

        .brand {
            color: var(--purple);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #d1d5db;
        }

        .nav-link:hover {
            color: white;
        }

        .page-header {
            background:
                radial-gradient(circle at 80% 30%, #44218b, transparent 45%),
                linear-gradient(135deg, #171b35, #101421);
            padding: 75px 0;
            border-bottom: 1px solid #252b3d;
        }

        .gradient-text {
            background: linear-gradient(90deg, #a78bfa, #60a5fa);
            -webkit-background-clip: text;
            color: transparent;
        }

        .tournament-card {
            background: var(--panel);
            border: 1px solid #293047;
            border-radius: 15px;
            height: 100%;
            transition: .2s;
        }

        .tournament-card:hover {
            transform: translateY(-5px);
            border-color: var(--purple);
        }

        .game-label {
            background: #292052;
            color: #c4b5fd;
        }

        .price {
            color: #a78bfa;
            font-weight: 800;
        }

        .muted {
            color: var(--muted);
        }

        .btn-main {
            background: var(--purple);
            color: white;
            border: none;
            font-weight: 700;
        }

        .btn-main:hover {
            background: #7c3aed;
            color: white;
        }

        .footer {
            background: #101421;
            border-top: 1px solid #252b3d;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand brand" href="{{ route('home') }}">
            ARKTOUR
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('tournaments.index') }}">
                        Tournament
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#games">
                        Games
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#about">
                        About Us
                    </a>
                </li>
            </ul>

            <div class="d-flex gap-2 align-items-center">

                @auth
                    <span class="text-white">
                        Halo, {{ Auth::user()->name }}
                    </span>

                    <a href="{{ route('notifications.index') }}"
                        class="btn btn-outline-light btn-sm">
                        Notifikasi
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="btn btn-outline-light">
                        Login
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>

<!-- HEADER -->
<section class="page-header">
    <div class="container">

        <span class="badge bg-primary mb-3">
            ARKTOUR COMPETITION
        </span>

        <h1 class="fw-bold display-4">
            EXPLORE <span class="gradient-text">TOURNAMENTS.</span>
        </h1>

        <p class="muted fs-5 mt-3 mb-0">
            Temukan kompetisi esports favoritmu dan buktikan kemampuan timmu.
        </p>

    </div>
</section>

<!-- TOURNAMENT LIST -->
<section class="container py-5">

    <div class="mb-4">
        <p class="text-primary fw-bold mb-1">
            COMPETITION LIST
        </p>

        <h2 class="fw-bold">
            Semua Tournament
        </h2>

        <p class="muted">
            Pilih turnamen dan lihat informasi lengkapnya.
        </p>
    </div>

    <div class="row g-4">

        @forelse($tournaments as $tournament)

            <div class="col-md-6 col-lg-4">

                <div class="tournament-card p-4">

                    <div class="d-flex justify-content-between mb-3">

                        <span class="badge game-label">
                            {{ $tournament->game }}
                        </span>

                        <span class="badge
                            {{ $tournament->status === 'Upcoming'
                                ? 'bg-success'
                                : 'bg-secondary' }}">

                            {{ $tournament->status }}

                        </span>

                    </div>

                    <h4 class="fw-bold">
                        {{ $tournament->name }}
                    </h4>

                    <p class="muted small">
                        {{ \Illuminate\Support\Str::limit($tournament->description, 110) }}
                    </p>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="muted">Prize Pool</span>

                        <strong>
                            Rp{{ number_format($tournament->prize_pool, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="muted">Biaya Pendaftaran</span>

                        <span class="price">
                            Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
                        </span>
                    </div>

                    @if($tournament->registration_end)
                        <p class="muted small">
                            <i class="bi bi-calendar-event"></i>
                            Pendaftaran berakhir:
                            {{ \Carbon\Carbon::parse($tournament->registration_end)->format('d M Y') }}
                        </p>
                    @endif

                    <a href="{{ route('tournaments.show', $tournament) }}"
                        class="btn btn-outline-light w-100 mt-2">

                        Lihat Detail →

                    </a>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="tournament-card text-center p-5">

                    <h4>Belum Ada Tournament</h4>

                    <p class="muted mb-0">
                        Nantikan kompetisi terbaru dari ARKTOUR.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-5">
        {{ $tournaments->links('pagination::bootstrap-5') }}
    </div>

</section>

<!-- FOOTER -->
<footer class="footer py-4 mt-5">
    <div class="container d-flex justify-content-between flex-wrap gap-2">

        <strong class="brand">ARKTOUR</strong>

        <span class="muted">
            © {{ date('Y') }} ARKTOUR. All rights reserved.
        </span>

    </div>
</footer>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>