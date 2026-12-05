
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARKTOUR - Esports Tournament</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg: #090b14;
            --panel: #141827;
            --purple: #8b5cf6;
            --blue: #2563eb;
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

        .hero {
            min-height: 470px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(9,11,20,.98), rgba(9,11,20,.68)),
                radial-gradient(circle at 80% 30%, #44218b, transparent 45%),
                linear-gradient(135deg, #171b35, #101421);
            border-bottom: 1px solid #252b3d;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 65px);
            font-weight: 900;
            line-height: 1.1;
        }

        .gradient-text {
            background: linear-gradient(90deg, #a78bfa, #60a5fa);
            -webkit-background-clip: text;
            color: transparent;
        }

        .btn-main {
            background: var(--purple);
            color: white;
            border: 0;
            padding: 12px 25px;
            font-weight: 700;
        }

        .btn-main:hover {
            background: #7c3aed;
            color: white;
        }

        .section-title {
            font-weight: 800;
        }

        .game-card, .tournament-card {
            background: var(--panel);
            border: 1px solid #293047;
            border-radius: 15px;
            height: 100%;
            transition: .2s;
        }

        .game-card {
            overflow: hidden;
        }

        .game-card:hover, .tournament-card:hover {
            transform: translateY(-5px);
            border-color: var(--purple);
        }

        .game-image-wrapper {
            overflow: hidden;
            border-radius: 12px;
        }

        .game-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
            border-radius: 12px;
            background: linear-gradient(135deg, #252044, #172443);
            transition: .3s;
        }

        .game-card:hover .game-image {
            transform: scale(1.04);
        }

        .game-link {
            display: block;
            height: 100%;
            text-decoration: none;
            color: white;
        }

        .game-link:hover {
            color: white;
        }

        .muted {
            color: var(--muted);
        }

        .price {
            color: #a78bfa;
            font-weight: 800;
        }

        .footer {
            background: #101421;
            border-top: 1px solid #252b3d;
        }

        .user-name {
            color: #c4b5fd;
            font-weight: 600;
        }

        .alert {
            border-radius: 10px;
        }

        @media (max-width: 991px) {
            .navbar .d-flex {
                margin-top: 15px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 575px) {
            .game-image {
                height: 120px;
            }

            .game-card h5 {
                font-size: 15px;
            }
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
                    <a class="nav-link" href="{{ route('tournaments.index') }}">
                        Tournament
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#games">
                        Games
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">
                        About Us
                    </a>
                </li>
            </ul>

            <!-- CUSTOMER NAVBAR -->
            <div class="d-flex gap-2 align-items-center">

                @auth
                    <span class="user-name me-2">
                        Halo, {{ Auth::user()->name }}
                    </span>

                    <a href="{{ route('notifications.index') }}"
                        class="btn btn-outline-light">

                        <i class="bi bi-bell"></i>
                        Notifikasi

                        @php
                            $unreadCount = Auth::user()
                                ->notifications()
                                ->whereNull('read_at')
                                ->count();
                        @endphp

                        @if ($unreadCount > 0)
                            <span class="badge bg-danger">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="btn btn-outline-danger">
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

<!-- SUCCESS MESSAGE -->
@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show"
            role="alert">

            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<!-- HERO SECTION -->
<section class="hero">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">

                <span class="badge bg-primary mb-3">
                    THE NEXT LEVEL OF ESPORTS
                </span>

                <h1>
                    COMPETE.<br>
                    <span class="gradient-text">
                        PROVE YOUR SKILL.
                    </span>
                </h1>

                <p class="muted fs-5 mt-3 mb-4">
                    Temukan turnamen esports, bentuk tim terbaikmu,
                    dan raih kesempatan menjadi juara bersama ARKTOUR.
                </p>

                <a href="{{ route('tournaments.index') }}"
                    class="btn btn-main">
                    Explore Tournament
                </a>

            </div>
        </div>
    </div>
</section>

<!-- GAMES SECTION -->
<section class="container py-5" id="games">

    <div class="mb-4">
        <p class="text-primary fw-bold mb-1">
            OUR GAMES
        </p>

        <h2 class="section-title">
            Pilih Game Favoritmu
        </h2>

        <p class="muted">
            Pilih game untuk melihat turnamen yang tersedia di ARKTOUR.
        </p>
    </div>

    <div class="row g-3">

        <!-- MOBILE LEGENDS -->
        <div class="col-6 col-lg-3">
            <a href="{{ route('games.show', 'mobile-legends') }}"
                class="game-link">

                <div class="game-card p-3">
                    <div class="game-image-wrapper">
                        <img src="{{ asset('images/games/mobile-legends.jpg') }}"
                            alt="Mobile Legends"
                            class="game-image">
                    </div>

                    <h5 class="mt-3 mb-1">Mobile Legends</h5>
                    <small class="muted">MOBA</small>

                    <div class="text-info small mt-3">
                        Lihat Tournament →
                    </div>
                </div>

            </a>
        </div>

        <!-- PUBG MOBILE -->
        <div class="col-6 col-lg-3">
            <a href="{{ route('games.show', 'pubg-mobile') }}"
                class="game-link">

                <div class="game-card p-3">
                    <div class="game-image-wrapper">
                        <img src="{{ asset('images/games/pubg-mobile.jpg') }}"
                            alt="PUBG Mobile"
                            class="game-image">
                    </div>

                    <h5 class="mt-3 mb-1">PUBG Mobile</h5>
                    <small class="muted">Battle Royale</small>

                    <div class="text-info small mt-3">
                        Lihat Tournament →
                    </div>
                </div>

            </a>
        </div>

        <!-- VALORANT -->
        <div class="col-6 col-lg-3">
            <a href="{{ route('games.show', 'valorant') }}"
                class="game-link">

                <div class="game-card p-3">
                    <div class="game-image-wrapper">
                        <img src="{{ asset('images/games/valorant.jpg') }}"
                            alt="VALORANT"
                            class="game-image">
                    </div>

                    <h5 class="mt-3 mb-1">VALORANT</h5>
                    <small class="muted">Tactical Shooter</small>

                    <div class="text-info small mt-3">
                        Lihat Tournament →
                    </div>
                </div>

            </a>
        </div>

        <!-- MAGIC CHESS -->
        <div class="col-6 col-lg-3">
            <a href="{{ route('games.show', 'magic-chess-go-go') }}"
                class="game-link">

                <div class="game-card p-3">
                    <div class="game-image-wrapper">
                        <img src="{{ asset('images/games/magic-chess.jpg') }}"
                            alt="Magic Chess Go Go"
                            class="game-image">
                    </div>

                    <h5 class="mt-3 mb-1">Magic Chess: Go Go</h5>
                    <small class="muted">Strategy</small>

                    <div class="text-info small mt-3">
                        Lihat Tournament →
                    </div>
                </div>

            </a>
        </div>

    </div>
</section>

<!-- TOURNAMENT SECTION -->
<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <p class="text-primary fw-bold mb-1">
                COMPETITION
            </p>

            <h2 class="section-title">
                Tournament Terbaru
            </h2>
        </div>

        <a href="{{ route('tournaments.index') }}"
            class="text-info text-decoration-none">
            Lihat Semua →
        </a>

    </div>

    <div class="row g-3">

        @forelse($tournaments as $tournament)

            <div class="col-md-6 col-lg-4">

                <div class="tournament-card p-4">

                    <span class="badge bg-primary mb-3">
                        {{ $tournament->game }}
                    </span>

                    <h5 class="fw-bold">
                        {{ $tournament->name }}
                    </h5>

                    <p class="muted small">
                        {{ Str::limit($tournament->description, 90) }}
                    </p>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="muted">Prize Pool</span>

                        <strong>
                            Rp{{ number_format($tournament->prize_pool, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="muted">Biaya Daftar</span>

                        <span class="price">
                            Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('tournaments.show', $tournament) }}"
                        class="btn btn-outline-light w-100">
                        Lihat Detail
                    </a>

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="tournament-card p-5 text-center">

                    <h5>Belum Ada Tournament</h5>

                    <p class="muted mb-0">
                        Nantikan kompetisi terbaru dari ARKTOUR.
                    </p>

                </div>
            </div>

        @endforelse

    </div>
</section>

<!-- ABOUT SECTION -->
<section class="container py-5" id="about">

    <div class="p-5 rounded-4 text-center"
        style="background:linear-gradient(120deg,#292052,#172443)">

        <h2 class="fw-bold">
            Your Competition Starts Here
        </h2>

        <p class="text-light">
            Bangun tim, ikuti kompetisi, dan buktikan kemampuanmu.
        </p>

        <a href="{{ route('tournaments.index') }}"
            class="btn btn-main">
            Join Tournament
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer py-4 mt-5">

    <div class="container d-flex flex-wrap justify-content-between gap-2">

        <strong class="brand">
            ARKTOUR
        </strong>

        <span class="muted">
            © {{ date('Y') }} ARKTOUR. All rights reserved.
        </span>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
