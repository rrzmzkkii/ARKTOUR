
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ARKTOUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0f0f18;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            background: #191925;
            border: 1px solid #343044;
            border-radius: 16px;
            padding: 35px;
            width: 100%;
            max-width: 440px;
        }
        .brand { color: #a855f7; }
        .form-control {
            background: #10101a;
            border: 1px solid #393347;
            color: white;
            padding: 12px;
        }
        .form-control:focus {
            background: #10101a;
            color: white;
            border-color: #a855f7;
            box-shadow: none;
        }
        .btn-register {
            background: #9333ea;
            color: white;
            padding: 12px;
            border: none;
        }
        .btn-register:hover {
            background: #7e22ce;
            color: white;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h2 class="text-center fw-bold brand mb-2">ARKTOUR</h2>
    <p class="text-center text-secondary mb-4">Buat akun customer baru</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-register w-100">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-secondary mt-4 mb-0">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="brand text-decoration-none">
            Login
        </a>
    </p>
</div>

</body>
</html>
