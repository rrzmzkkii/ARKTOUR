<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Join Tournament | ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f0f18;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #191925;
            border-bottom: 1px solid #29293b;
        }

        .brand {
            color: #a855f7;
            font-size: 25px;
            font-weight: bold;
        }

        .join-card {
            background: #191925;
            border: 1px solid #303044;
            border-radius: 15px;
            padding: 30px;
        }

        .form-control {
            background: #10101b;
            border: 1px solid #39394e;
            color: white;
            padding: 12px;
        }

        .form-control:focus {
            background: #10101b;
            color: white;
            border-color: #a855f7;
            box-shadow: 0 0 0 0.2rem rgba(168,85,247,.15);
        }

        .form-control::file-selector-button {
            background: #a855f7;
            color: white;
            border: none;
        }

        .form-label {
            color: #ddd;
            font-weight: 600;
        }

        .btn-main {
            background: #9333ea;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
        }

        .btn-main:hover {
            background: #7e22ce;
            color: white;
        }

        .muted {
            color: #aaa;
        }

        .section-title {
            color: #c084fc;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <a href="{{ route('home') }}" class="text-decoration-none brand">
        ARKTOUR
    </a>

    <a href="{{ route('tournaments.show', $tournament->id) }}"
       class="btn btn-outline-light btn-sm">
        Kembali
    </a>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Join Tournament</h2>
        <p class="muted mb-1">
            Daftarkan tim kamu untuk mengikuti kompetisi.
        </p>
        <h5 class="text-white">{{ $tournament->name }}</h5>
        <span class="badge bg-secondary">{{ $tournament->game }}</span>
        <span class="badge bg-primary">{{ $gameConfig['label'] }}</span>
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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($registration)

        <div class="join-card">
            <h4 class="section-title mb-4">Informasi Tim</h4>

            <h3>{{ $registration->team->name }}</h3>

            @if($registration->team->logo)
                <img
                    src="{{ asset('storage/' . $registration->team->logo) }}"
                    alt="Logo Tim"
                    style="width:100px;height:100px;object-fit:cover;"
                    class="rounded mb-3"
                >
            @endif

            <p class="muted mb-1">
                Tag Tim: {{ $registration->team->tag }}
            </p>

            <p class="muted mb-1">
                Kapten: {{ $registration->team->captain_name }}
            </p>

            <p class="muted">
                Email: {{ $registration->team->contact_email }}
            </p>

            <hr class="border-secondary">

            <h5 class="section-title">Anggota Tim</h5>

            @foreach($registration->team->members as $index => $member)
                <p class="mb-2">
                    {{ $index + 1 }}. {{ $member->name }}
                </p>
            @endforeach

            <hr class="border-secondary">

            <h5 class="section-title">Pembayaran</h5>

            <h3 class="fw-bold">
                Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
            </h3>

            @if($registration->status === 'confirmed')
                <div class="alert alert-success mt-3">
                    Pembayaran berhasil. Tim kamu sudah terdaftar.
                </div>
            @else
                <form action="{{ route('payments.create', $registration->id) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn btn-main w-100 mt-3">
                        LANJUTKAN PEMBAYARAN
                    </button>
                </form>
            @endif
        </div>

    @else

        <div class="join-card">

            <h4 class="section-title mb-4">Team Registration Form</h4>

            <form action="{{ route('tournaments.join', $tournament->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Tim</label>
                    <input type="text"
                           name="team_name"
                           class="form-control"
                           placeholder="Masukkan nama tim"
                           value="{{ old('team_name') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tag Tim</label>
                    <input type="text"
                           name="team_tag"
                           class="form-control"
                           placeholder="Contoh: ARK"
                           value="{{ old('team_tag') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Tim</label>
                    <input type="file"
                           name="logo"
                           class="form-control"
                           accept="image/png,image/jpeg,image/webp">
                </div>

                <hr class="border-secondary my-4">

                <h5 class="section-title mb-3">Informasi Kapten</h5>

                <div class="mb-3">
                    <label class="form-label">Nama Kapten</label>
                    <input type="text"
                           name="captain_name"
                           class="form-control"
                           placeholder="Nama kapten tim"
                           value="{{ old('captain_name') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Kontak</label>
                    <input type="email"
                           name="contact_email"
                           class="form-control"
                           value="{{ old('contact_email', auth()->user()->email) }}"
                           required>
                </div>

                @if($gameConfig['players'] > 1)

                    <hr class="border-secondary my-4">

                    <h5 class="section-title mb-3">
                        Anggota Tim
                    </h5>

                    <p class="muted">
                        Masukkan {{ $gameConfig['players'] - 1 }}
                        anggota selain kapten.
                    </p>

                    @for($i = 0; $i < $gameConfig['players'] - 1; $i++)
                        <div class="mb-3">
                            <label class="form-label">
                                Anggota {{ $i + 1 }}
                            </label>

                            <input type="text"
                                   name="members[]"
                                   class="form-control"
                                   placeholder="Nama anggota {{ $i + 1 }}"
                                   value="{{ old('members.' . $i) }}"
                                   required>
                        </div>
                    @endfor

                @else

                    <div class="alert alert-info">
                        Game ini menggunakan format solo. Kapten menjadi
                        peserta tunggal.
                    </div>

                @endif

                <hr class="border-secondary my-4">

                <h5 class="section-title">Biaya Pendaftaran</h5>

                <h3 class="fw-bold mb-4">
                    Rp{{ number_format($tournament->registration_fee, 0, ',', '.') }}
                </h3>

                <button type="submit" class="btn btn-main w-100">
                    DAFTARKAN TIM
                </button>

            </form>
        </div>

    @endif

</div>

</body>
</html>