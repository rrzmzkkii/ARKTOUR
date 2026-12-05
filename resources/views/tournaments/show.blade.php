
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tournament->name }} - ARKTOUR</title>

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
        }

        .detail-header {
            padding: 65px 0;
            background:
                radial-gradient(circle at 80% 30%, #44218b, transparent 45%),
                linear-gradient(135deg, #171b35, #101421);
            border-bottom: 1px solid #252b3d;
        }

        .gradient-text {
            background: linear-gradient(90deg, #a78bfa, #60a5fa);
            -webkit-background-clip: text;
            color: transparent;
        }

        .detail-card {
            background: var(--panel);
            border: 1px solid #293047;
            border-radius: 15px;
        }

        .info-box {
            background: #101421;
            border: 1px solid #293047;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
        }

        .muted {
            color: var(--muted);
        }

        .price {
            color: #a78bfa;
            font-weight: 800;
        }

        .btn-main {
            background: var(--purple);
            color: white;
            border: none;
            font-weight: 700;
            padding: 12px 25px;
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
                    <a class="nav-link" href="{{ route('tournaments.index') }}">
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
<section class="detail-header">
    <div class="container">

        <a href="{{ route('tournaments.index') }}"
            class="text-info text-decoration-none">
            ← Kembali ke Tournament
        </a>

        <div class="mt-4">

            <span class="badge bg-primary mb-3">
                {{ $tournament->game }}
            </span>

            <h1 class="display-4 fw-bold">
                {{ $tournament->name }}
            </h1>

            <span class="badge
                {{ $tournament->status === 'Upcoming'
                    ? 'bg-success'
                    : 'bg-secondary' }}">

                {{ $tournament->status }}

            </span>

            <p class="muted fs-5 mt-3 mb-0">
                Informasi lengkap kompetisi ARKTOUR.
            </p>

        </div>
    </div>
</section>

<!-- DETAIL CONTENT -->
<section class="container py-5">

    <div class="row g-4">

        <!-- INFORMASI TURNAMEN -->
        <div class="col-lg-8">

            <div class="detail-card p-4 p-md-5">

                <h3 class="fw-bold mb-4">
                    Tentang Tournament
                </h3>

                <p class="muted" style="line-height: 1.9;">
                    {{ $tournament->description ?: 'Belum ada deskripsi untuk turnamen ini.' }}
                </p>

                <hr class="border-secondary my-4">

                <h4 class="fw-bold mb-3">
                    Informasi Kompetisi
                </h4>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-box">
                            <small class="muted">Nama Tournament</small>
                            <h5 class="fw-bold mt-2">
                                {{ $tournament->name }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <small class="muted">Game</small>
                            <h5 class="fw-bold mt-2">
                                {{ $tournament->game }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <small class="muted">Status</small>
                            <h5 class="fw-bold mt-2">
                                {{ $tournament->status }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <small class="muted">Biaya Pendaftaran</small>
                            <h5 class="price mt-2">
                                Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4">

            <div class="detail-card p-4">

                <h4 class="fw-bold mb-4">
                    Tournament Summary
                </h4>

                <div class="mb-3">
                    <small class="muted">Game</small>
                    <h6 class="fw-bold mt-1">
                        {{ $tournament->game }}
                    </h6>
                </div>

                <hr class="border-secondary">

                <div class="mb-3">
                    <small class="muted">Prize Pool</small>
                    <h5 class="price mt-1">
                        Rp{{ number_format($tournament->prize_pool, 0, ',', '.') }}
                    </h5>
                </div>

                <hr class="border-secondary">

                <div class="mb-3">
                    <small class="muted">Registration Fee</small>
                    <h5 class="price mt-1">
                        Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
                    </h5>
                </div>

                <hr class="border-secondary">

                <div class="mb-4">
                    <small class="muted">Registration Deadline</small>

                    <h6 class="fw-bold mt-1">
                        {{ $tournament->registration_end
                            ? \Carbon\Carbon::parse($tournament->registration_end)->format('d M Y')
                            : 'Belum ditentukan' }}
                    </h6>
                </div>

                @if($tournament->status === 'Upcoming')

                    @auth
                        <a href="{{ route('tournaments.join.form', $tournament->id) }}"
                           class="btn btn-main w-100">
                            JOIN TOURNAMENT
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn btn-main w-100">
                            LOGIN UNTUK BERGABUNG
                        </a>
                    @endauth

                @else

                    <button class="btn btn-secondary w-100" disabled>
                        REGISTRATION UNAVAILABLE
                    </button>

                @endif

                <a href="{{ route('tournaments.index') }}"
                   class="btn btn-outline-light w-100 mt-3">
                    Kembali
                </a>

            </div>

        </div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
