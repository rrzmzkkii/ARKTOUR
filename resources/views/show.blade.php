
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tournament->name }} - ARKTOUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#090b14; color:white; }
        .panel { background:#141827; border:1px solid #293047; border-radius:15px; }
        .muted { color:#9ca3af; }
    </style>
</head>
<body>
<div class="container py-5">
    <a href="{{ route('tournaments.index') }}" class="text-info text-decoration-none">
        ← Kembali ke Tournament
    </a>

    <div class="panel p-4 p-md-5 mt-4">
        <span class="badge bg-primary">{{ $tournament->game }}</span>

        <h1 class="fw-bold mt-3">{{ $tournament->name }}</h1>

        <p class="muted">{{ $tournament->description }}</p>

        <hr class="border-secondary">

        <div class="row g-4">
            <div class="col-md-6">
                <p class="muted mb-1">Prize Pool</p>
                <h4>Rp{{ number_format($tournament->prize_pool, 0, ',', '.') }}</h4>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Biaya Pendaftaran</p>
                <h4>Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}</h4>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Maksimal Tim</p>
                <h5>{{ $tournament->max_teams }} Tim</h5>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Format</p>
                <h5>{{ $tournament->format }}</h5>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Pendaftaran Dibuka</p>
                <h5>{{ $tournament->registration_start?->format('d M Y') ?? '-' }}</h5>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Pendaftaran Ditutup</p>
                <h5>{{ $tournament->registration_end?->format('d M Y') ?? '-' }}</h5>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Tanggal Tournament</p>
                <h5>{{ $tournament->start_date?->format('d M Y') ?? 'Menunggu jadwal' }}</h5>
            </div>

            <div class="col-md-6">
                <p class="muted mb-1">Status</p>
                <h5>{{ $tournament->status }}</h5>
            </div>
        </div>

        <hr class="border-secondary">

        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                Masuk Dashboard untuk Mendaftar
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                Login untuk Mendaftar
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-light">
                Buat Akun
            </a>
        @endauth
    </div>
</div>
</body>
</html>
