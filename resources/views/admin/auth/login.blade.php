
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background:
                radial-gradient(ellipse at 15% 20%, #292044 0%, transparent 40%),
                radial-gradient(ellipse at 85% 80%, #1a1834 0%, transparent 40%),
                #090910;
            color: #f5f3ff;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            font-size: 30px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 28px;
        }

        .brand span { color: #a78bfa; }

        .login-card {
            background: rgba(20,20,33,.95);
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 25px 80px rgba(0,0,0,.4);
        }

        .login-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            background: #302148;
            color: #c5a6ff;
            border-radius: 15px;
            font-size: 24px;
            margin-bottom: 23px;
        }

        .subtitle {
            color: #89899e;
            font-size: 13px;
        }

        .form-label {
            color: #d9d4e8;
            font-size: 12px;
            font-weight: 650;
        }

        .form-control {
            background: #0e0e18;
            border: 1px solid #303044;
            color: white;
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 13px;
        }

        .form-control:focus {
            background: #0e0e18;
            color: white;
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167,139,250,.12);
        }

        .form-control::placeholder { color: #66667a; }

        .btn-login {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 13px;
            color: white;
            font-size: 13px;
            font-weight: 750;
            background: linear-gradient(100deg, #7545ce, #a278ff);
            transition: .2s;
        }

        .btn-login:hover {
            color: white;
            filter: brightness(1.12);
            transform: translateY(-1px);
        }

        .back-link {
            color: #aaa1c2;
            text-decoration: none;
            font-size: 12px;
        }

        .back-link:hover { color: white; }

        .security-note {
            color: #77778b;
            font-size: 10px;
            text-align: center;
            margin-top: 23px;
        }

        @media(max-width: 480px) {
            .login-card { padding: 27px 22px; }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="login-card">

        <div class="login-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>

        <div class="text-uppercase mb-2"
            style="color:#a78bfa;font-size:10px;font-weight:800;letter-spacing:2px">
            Restricted Access
        </div>

        <h3 class="fw-bold mb-2">Admin Portal</h3>

        <p class="subtitle mb-4">
            Sign in to manage your tournament operations.
        </p>

        @if(session('success'))
            <div class="alert alert-success small">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Administrator Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="admin@arktour.com"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                ACCESS ADMIN PANEL
                <i class="bi bi-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>
                Back to ARKTOUR Website
            </a>
        </div>

    </div>

    <div class="security-note">
        ARKTOUR ADMINISTRATION SYSTEM · AUTHORIZED PERSONNEL ONLY
    </div>

</div>

</body>
</html>
