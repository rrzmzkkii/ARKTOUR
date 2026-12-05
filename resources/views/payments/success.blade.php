
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f0f18;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .success-card {
            background: #191925;
            border: 1px solid #303044;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 550px;
            text-align: center;
        }

        .success-icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .15);
            color: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 25px;
        }

        .detail-box {
            background: #10101a;
            border: 1px solid #303044;
            border-radius: 12px;
            padding: 18px;
            text-align: left;
            margin: 25px 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .muted {
            color: #a1a1b5;
        }

        .btn-purple {
            background: #9333ea;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-purple:hover {
            background: #7e22ce;
            color: white;
        }

        .btn-outline {
            border: 1px solid #55556b;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            background: #29293a;
            color: white;
        }
    </style>
</head>
<body>

<div class="success-card">

    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <h2 class="fw-bold mb-2">Pembayaran Berhasil!</h2>

    <p class="muted">
        Pembayaran simulasi ARKTOUR berhasil diproses.
        Tim kamu sudah terdaftar dalam turnamen.
    </p>

    <div class="detail-box">

        <div class="detail-row">
            <span class="muted">Turnamen</span>
            <strong>{{ $registration->tournament->name }}</strong>
        </div>

        <div class="detail-row">
            <span class="muted">Nama Tim</span>
            <strong>{{ $registration->team->name }}</strong>
        </div>

        <div class="detail-row">
            <span class="muted">Order ID</span>
            <strong>{{ $payment->order_id }}</strong>
        </div>

        <div class="detail-row">
            <span class="muted">Metode Pembayaran</span>
            <strong>{{ $payment->payment_type }}</strong>
        </div>

        <div class="detail-row">
            <span class="muted">ID Transaksi</span>
            <strong>{{ $payment->transaction_id }}</strong>
        </div>

        <hr style="border-color: #44445a;">

        <div class="detail-row">
            <span class="muted">Total Pembayaran</span>
            <strong class="text-success">
                Rp {{ number_format($payment->amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="detail-row">
            <span class="muted">Status</span>
            <strong class="text-success">PAID</strong>
        </div>

    </div>

    <div class="alert alert-warning text-start small">
        <i class="bi bi-info-circle-fill me-1"></i>
        Ini merupakan simulasi pembayaran untuk demonstrasi proyek ARKTOUR,
        bukan transaksi uang sungguhan.
    </div>

    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">

        <a href="{{ route('tournaments.show', $registration->tournament_id) }}"
           class="btn-purple text-decoration-none">
            <i class="bi bi-trophy me-1"></i>
            Lihat Turnamen
        </a>

        <a href="{{ route('notifications.index') }}"
           class="btn-outline">
            <i class="bi bi-bell me-1"></i>
            Notifikasi
        </a>

    </div>

</div>

</body>
</html>
