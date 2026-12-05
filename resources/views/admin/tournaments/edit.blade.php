
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKTOUR | Edit Tournament</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #090910;
            --panel: #12121d;
            --border: rgba(255,255,255,.07);
            --purple: #9b6dff;
            --muted: #85859b;
            --white: #f5f3ff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--white);
            font-family: Inter, 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #10101a;
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .brand span { color: var(--purple); }

        .side-label {
            color: #69697d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin: 20px 10px 10px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #9696aa;
            text-decoration: none;
            padding: 12px 13px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: white;
            background: linear-gradient(90deg, #33234f, #201a30);
        }

        .nav-link-custom.active {
            border-left: 3px solid var(--purple);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 18px;
        }

        .main {
            margin-left: 255px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .eyebrow {
            color: var(--purple);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .page-title {
            font-size: 29px;
            font-weight: 800;
            margin-top: 7px;
        }

        .muted { color: var(--muted); }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--panel);
            border: 1px solid var(--border);
            padding: 9px 14px;
            border-radius: 12px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            border-radius: 10px;
            background: linear-gradient(135deg, #a78bfa, #6338b8);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .section-heading {
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 20px;
        }

        .form-label {
            color: #d9d3e9;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            background-color: #191927;
            border: 1px solid var(--border);
            color: white;
            border-radius: 9px;
            padding: 12px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #191927;
            color: white;
            border-color: var(--purple);
            box-shadow: 0 0 0 .2rem rgba(155,109,255,.13);
        }

        .form-control::placeholder { color: #68687d; }

        .form-select option {
            background: #191927;
            color: white;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            padding: 11px 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-purple:hover {
            background: #8152e5;
            color: white;
        }

        .btn-secondary-custom {
            background: #252536;
            color: #d5cde8;
            border: 1px solid var(--border);
            padding: 11px 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-secondary-custom:hover {
            background: #302148;
            color: white;
        }

        .info-box {
            background: #211b32;
            border: 1px solid rgba(155,109,255,.18);
            padding: 15px;
            border-radius: 10px;
            font-size: 12px;
            color: #c7b5ec;
        }

        .mobile-menu { display: none; }

        @media(max-width: 1000px) {
            .sidebar { width: 215px; }
            .main { margin-left: 215px; padding: 25px 20px; }
        }

        @media(max-width: 700px) {
            .sidebar {
                display: none;
                width: 255px;
            }

            .sidebar.show { display: flex; }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .mobile-menu { display: inline-block; }
            .page-title { font-size: 23px; }
            .topbar { align-items: flex-start; }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">ARK<span>TOUR</span></div>

    <div class="side-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
        <i class="bi bi-grid-1x2-fill"></i>
        Command Center
    </a>

    <div class="side-label">TOURNAMENT OPERATIONS</div>

    <a href="{{ route('admin.tournaments.index') }}" class="nav-link-custom active">
        <i class="bi bi-trophy"></i>
        Tournaments
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-people"></i>
        Team Management
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-diagram-3"></i>
        Match & Bracket
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-calendar-event"></i>
        Match Schedule
    </a>

    <div class="side-label">FINANCIAL</div>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-wallet2"></i>
        Payment Center
    </a>

    <a href="#" class="nav-link-custom">
        <i class="bi bi-graph-up-arrow"></i>
        Revenue Reports
    </a>

    <div class="sidebar-bottom">
        <div class="side-label">SYSTEM</div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="nav-link-custom w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i>
                Sign Out
            </button>
        </form>

        <div class="muted mt-3 px-2" style="font-size:10px">
            ARKTOUR CONTROL SYSTEM<br>
            Version 1.0.0
        </div>
    </div>

</aside>

<main class="main">

    <div class="topbar">

        <div>
            <button class="btn btn-dark mobile-menu mb-2"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>

            <div class="eyebrow">ARKTOUR / TOURNAMENT OPERATIONS</div>
            <div class="page-title">Edit Tournament</div>
            <div class="muted small">
                Update tournament configuration and information.
            </div>
        </div>

        <div class="admin-profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <div class="fw-bold small">{{ auth()->user()->name }}</div>
                <div class="muted" style="font-size:10px">Administrator</div>
            </div>
        </div>

    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following fields:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tournaments.update', $tournament) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="panel">

            <div class="section-heading">
                <i class="bi bi-info-circle me-2 text-info"></i>
                Basic Information
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Tournament Name *</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $tournament->name) }}"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Game *</label>
                    <input type="text"
                        name="game"
                        class="form-control"
                        value="{{ old('game', $tournament->game) }}"
                        required>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                        class="form-control"
                        rows="4">{{ old('description', $tournament->description) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tournament Format *</label>
                    <select name="format" class="form-select" required>
                        <option value="Single Elimination"
                            @selected(old('format', $tournament->format) === 'Single Elimination')>
                            Single Elimination
                        </option>

                        <option value="Double Elimination"
                            @selected(old('format', $tournament->format) === 'Double Elimination')>
                            Double Elimination
                        </option>

                        <option value="Round Robin"
                            @selected(old('format', $tournament->format) === 'Round Robin')>
                            Round Robin
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Maximum Teams *</label>
                    <input type="number"
                        name="max_teams"
                        class="form-control"
                        value="{{ old('max_teams', $tournament->max_teams) }}"
                        min="15"
                        required>
                    <div class="muted mt-2" style="font-size:10px">
                        Minimum capacity is 15 teams.
                    </div>
                </div>

            </div>

        </div>

        <div class="panel">

            <div class="section-heading">
                <i class="bi bi-calendar-event me-2 text-info"></i>
                Registration & Schedule
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Registration Start *</label>
                    <input type="date"
                        name="registration_start"
                        class="form-control"
                        value="{{ old('registration_start', $tournament->registration_start?->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Registration End *</label>
                    <input type="date"
                        name="registration_end"
                        class="form-control"
                        value="{{ old('registration_end', $tournament->registration_end?->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tournament Start *</label>
                    <input type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ old('start_date', $tournament->start_date?->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-12">
                    <div class="info-box">
                        <i class="bi bi-shield-check me-2"></i>
                        ARKTOUR requires at least 15 paid teams.
                        Registration is limited to a maximum period of 7 days.
                        Match schedules will be announced separately by the admin.
                    </div>
                </div>

            </div>

        </div>

        <div class="panel">

            <div class="section-heading">
                <i class="bi bi-wallet2 me-2 text-info"></i>
                Financial Configuration
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Registration Fee (IDR) *</label>
                    <input type="number"
                        name="registration_fee"
                        class="form-control"
                        value="{{ old('registration_fee', $tournament->registration_fee) }}"
                        min="0"
                        step="1000"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prize Pool (IDR) *</label>
                    <input type="number"
                        name="prize_pool"
                        class="form-control"
                        value="{{ old('prize_pool', $tournament->prize_pool) }}"
                        min="0"
                        step="1000"
                        required>
                </div>

            </div>

        </div>

        <div class="panel">

            <div class="section-heading">
                <i class="bi bi-gear me-2 text-info"></i>
                Tournament Status
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Tournament Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="Upcoming"
                            @selected(old('status', $tournament->status) === 'Upcoming')>
                            Upcoming
                        </option>

                        <option value="Ongoing"
                            @selected(old('status', $tournament->status) === 'Ongoing')>
                            Ongoing
                        </option>

                        <option value="Completed"
                            @selected(old('status', $tournament->status) === 'Completed')>
                            Completed
                        </option>

                        <option value="Cancelled"
                            @selected(old('status', $tournament->status) === 'Cancelled')>
                            Cancelled
                        </option>
                    </select>

                    <div class="muted mt-2" style="font-size:10px">
                        Make sure the status matches the actual tournament progress.
                    </div>
                </div>

            </div>

        </div>

        <div class="d-flex justify-content-between gap-2 flex-wrap mb-4">

            <a href="{{ route('admin.tournaments.index') }}"
                class="btn-secondary-custom">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

            <button type="submit" class="btn-purple">
                <i class="bi bi-check-lg me-1"></i>
                Update Tournament
            </button>

        </div>

    </form>

    <div class="text-center muted py-3" style="font-size:10px">
        © {{ date('Y') }} ARKTOUR Tournament Management System.
        All rights reserved.
    </div>

</main>

</body>
</html>
