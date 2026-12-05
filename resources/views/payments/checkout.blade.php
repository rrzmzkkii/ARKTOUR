
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ARKTOUR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #0f0f18;
            color: #fff;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #191925;
            border-bottom: 1px solid #29293a;
        }

        .brand {
            color: #a855f7;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .checkout-card {
            background: #191925;
            border: 1px solid #303044;
            border-radius: 18px;
            padding: 28px;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 22px;
        }

        .summary-box {
            background: #222233;
            border-radius: 12px;
            padding: 20px;
        }

        .payment-option {
            display: block;
            background: #222233;
            border: 1px solid #38384d;
            border-radius: 12px;
            padding: 17px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .payment-option:hover {
            border-color: #a855f7;
        }

        .payment-option:has(input:checked) {
            border-color: #a855f7;
            background: #321052;
        }

        .payment-option input {
            accent-color: #a855f7;
        }

        .btn-pay {
            background: #9333ea;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            transition: .2s;
        }

        .btn-pay:hover {
            background: #7e22ce;
            color: white;
        }

        .muted {
            color: #a1a1b5;
        }

        .price {
            color: #c084fc;
            font-size: 27px;
            font-weight: 800;
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <span class="brand">ARKTOUR</span>
        </a>

        <a href="{{ route('tournaments.index') }}"
           class="text-decoration-none text-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Checkout Pembayaran</h2>
        <p class="muted">
            Selesaikan pembayaran pendaftaran turnamen kamu.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">

        <!-- ORDER SUMMARY -->
        <div class="col-lg-5">

            <div class="checkout-card">

                <h4 class="section-title">
                    <i class="bi bi-receipt text-purple"></i>
                    Ringkasan Pesanan
                </h4>

                <div class="summary-box">

                    <p class="muted mb-1">Nama Turnamen</p>
                    <h5 class="fw-bold">
                        {{ $registration->tournament->name }}
                    </h5>

                    <hr class="border-secondary">

                    <p class="muted mb-1">Nama Tim</p>
                    <h6 class="fw-bold">
                        {{ $registration->team->name }}
                    </h6>

                    <p class="muted mb-1 mt-3">Kapten Tim</p>
                    <h6>
                        {{ $registration->team->captain_name }}
                    </h6>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between">
                        <span class="muted">Kode Transaksi</span>
                        <span>{{ $payment->order_id }}</span>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <span class="muted">Status</span>
                        <span class="text-warning fw-bold">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>

                </div>

                <div class="mt-4">
                    <p class="muted mb-1">Total Pembayaran</p>

                    <div class="price">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        </div>

        <!-- PAYMENT METHOD -->
        <div class="col-lg-7">

            <div class="checkout-card">

                <h4 class="section-title">
                    <i class="bi bi-wallet2"></i>
                    Metode Pembayaran
                </h4>

                <form action="{{ route('payments.process', $payment->id) }}"
                      method="POST">

                    @csrf

                    <label class="payment-option">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-bank fs-3"></i>

                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">Transfer Bank</h6>
                                <small class="muted">
                                    Simulasi pembayaran transfer bank
                                </small>
                            </div>

                            <input type="radio"
                                   name="payment_method"
                                   value="Transfer Bank"
                                   required>
                        </div>
                    </label>

                    <label class="payment-option">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-phone fs-3"></i>

                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">E-Wallet</h6>
                                <small class="muted">
                                    Simulasi pembayaran dompet digital
                                </small>
                            </div>

                            <input type="radio"
                                   name="payment_method"
                                   value="E-Wallet"
                                   required>
                        </div>
                    </label>

                    <label class="payment-option">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-qr-code fs-3"></i>

                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">QRIS</h6>
                                <small class="muted">
                                    Simulasi pembayaran menggunakan QRIS
                                </small>
                            </div>

                            <input type="radio"
                                   name="payment_method"
                                   value="QRIS"
                                   required>
                        </div>
                    </label>

                    @error('payment_method')
                        <div class="text-danger small mb-3">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle"></i>
                        Ini adalah simulasi pembayaran internal ARKTOUR.
                        Tidak ada uang sungguhan yang ditransfer.
                    </div>

                    <button type="submit" class="btn-pay mt-2">
                        <i class="bi bi-lock-fill"></i>
                        Bayar Sekarang
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>
