
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ARKTOUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #090b14;
            color: white;
            min-height: 100vh;
            display: grid;
            place-items: center;
        }
        .login-card {
            background: #141827;
            border: 1px solid #293047;
            border-radius: 16px;
            padding: 35px;
            width: 100%;
            max-width: 420px;
        }
        .brand { color: #a78bfa; font-weight: 900; }
        .form-control {
            background: #090b14;
            border-color: #293047;
            color: white;
        }
        .form-control:focus {
            background: #090b14;
            color: white;
        }
        .btn-purple {
            background: #8b5cf6;
            color: white;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2 class="brand text-center mb-2">ARKTOUR</h2>
    <h4 class="text-center mb-1">Welcome Back</h4>
    <p class="text-secondary text-center mb-4">Login ke akun customer kamu</p>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-purple py-2">
            Login
        </button>
    </form>

    <p class="text-center text-secondary mt-4 mb-0">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-info">Register</a>
    </p>

    <p class="text-center mt-3 mb-0">
        <a href="{{ route('home') }}" class="text-secondary text-decoration-none">
            Kembali ke Homepage
        </a>
    </p>
</div>

</body>
</html>
