
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $gameName }} - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #090b14;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #101421;
            border-bottom: 1px solid #252b3d;
        }

        .brand {
            color: #8b5cf6;
            font-size: 25px;
            font-weight: 900;
            text-decoration: none;
        }

        .hero {
            background: linear-gradient(120deg, #292052, #172443);
            padding: 65px 0;
        }

        .panel {
            background: #141827;
            border: 1px solid #293047;
            border-radius: 15px;
            height: 100%;
            transition: .2s;
        }

        .panel:hover {
            transform: translateY(-4px);
            border-color: #8b5cf6;
        }

        .muted {
            color: #9ca3af;
        }

        .price {
            color: #a78bfa;
            font-weight: bold;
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

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">ARKTOUR</a>

        <a href="{{ route('tournaments.index') }}"
           class="btn btn-outline-light">
            Semua Tournament
        </a>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <p class="text-info fw-bold mb-2">GAME COMPETITION</p>

        <h1 class="fw-bold">{{ $gameName }}</h1>

        <p class="muted mb-0">
            Temukan dan ikuti turnamen {{ $gameName }} bersama ARKTOUR.
        </p>
    </div>
</section>

<section class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Tournament {{ $gameName }}</h3>

        <p class="muted">
            Berikut daftar turnamen yang tersedia untuk game ini.
        </p>
    </div>

    <div class="row g-4">

        @forelse($tournaments as $tournament)

            <div class="col-md-6 col-lg-4">

                <div class="panel p-4">

                    <span class="badge bg-primary mb-3">
                        {{ $tournament->game }}
                    </span>

                    <h5 class="fw-bold">
                        {{ $tournament->name }}
                    </h5>

                    <p class="muted small">
                        {{ \Illuminate\Support\Str::limit($tournament->description, 100) }}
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

                    <a href="{{ route('tournaments.show', $tournament) }}"
                       class="btn btn-outline-light w-100">
                        Lihat Detail
                    </a>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="panel p-5 text-center">

                    <h4 class="fw-bold mb-3">
                        Belum Ada Tournament
                    </h4>

                    <p class="muted mb-4">
                        Saat ini belum ada turnamen {{ $gameName }}
                        yang tersedia. Silakan cek kembali nanti!
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn btn-purple">
                        Kembali ke Homepage
                    </a>

                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $tournaments->links() }}
    </div>

</section>

<footer class="text-center py-4 border-top border-secondary">
    <small class="muted">
        © {{ date('Y') }} ARKTOUR. All rights reserved.
    </small>
</footer>

</body>
</html>
