
@extends('admin.layouts.app')

@section('title', 'Payment Center | ARKTOUR')
@section('activeMenu', 'payments')
@section('eyebrow', 'ARKTOUR / FINANCIAL')
@section('page-title', 'Payment Center')
@section('page-description', 'Pantau seluruh transaksi pembayaran peserta turnamen.')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="muted small">Total Transaksi</div>
            <div class="fs-3 fw-bold">{{ $totalPayments }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="muted small">Pembayaran Berhasil</div>
            <div class="fs-3 fw-bold">{{ $paidPayments }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="muted small">Menunggu Pembayaran</div>
            <div class="fs-3 fw-bold">{{ $pendingPayments }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="muted small">Total Pendapatan Tercatat</div>
            <div class="fw-bold fs-4">
                Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}
            </div>
        </div>
    </div>

</div>

<div class="panel">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <div class="section-heading mb-1">Transaction History</div>
            <div class="muted small">
                Daftar pembayaran seluruh peserta ARKTOUR.
            </div>
        </div>

        <span class="status">
            {{ $payments->total() }} TRANSACTIONS
        </span>
    </div>

    <div class="table-responsive">

        <table class="table">

            <thead>
                <tr>
                    <th>ORDER ID</th>
                    <th>TEAM / CAPTAIN</th>
                    <th>TOURNAMENT</th>
                    <th>AMOUNT</th>
                    <th>PAYMENT TYPE</th>
                    <th>STATUS</th>
                    <th>PAID AT</th>
                </tr>
            </thead>

            <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>
                            <div class="fw-bold">
                                {{ $payment->order_id ?? 'PAY-' . $payment->id }}
                            </div>
                            <div class="muted" style="font-size:10px">
                                #{{ $payment->id }}
                            </div>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $payment->registration->team->name ?? 'Tim tidak tersedia' }}
                            </div>
                            <div class="muted small">
                                {{ $payment->registration->team->captain_name ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $payment->registration->tournament->name ?? 'Turnamen tidak tersedia' }}
                        </td>

                        <td>
                            <div class="fw-bold">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </div>
                        </td>

                        <td>
                            {{ $payment->payment_type ?? '-' }}
                        </td>

                        <td>
                            @if($payment->status === 'paid')
                                <span class="status paid">PAID</span>
                            @elseif($payment->status === 'pending')
                                <span class="status pending">PENDING</span>
                            @else
                                <span class="status">{{ strtoupper($payment->status) }}</span>
                            @endif
                        </td>

                        <td>
                            @if($payment->paid_at)
                                <div>{{ $payment->paid_at->format('d M Y') }}</div>
                                <div class="muted small">
                                    {{ $payment->paid_at->format('H:i') }}
                                </div>
                            @else
                                <span class="muted">Belum dibayar</span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-wallet2 fs-2 d-block mb-2"></i>
                                Belum ada transaksi pembayaran.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">
        {{ $payments->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
