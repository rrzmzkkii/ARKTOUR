
@extends('admin.layouts.app')

@section('title', 'Revenue Reports | ARKTOUR')
@section('activeMenu', 'revenue')
@section('eyebrow', 'ARKTOUR / FINANCIAL')
@section('page-title', 'Revenue Reports')
@section('page-description', 'Analisis pendapatan dari pembayaran peserta yang berhasil.')

@section('content')

@php
    $averageRevenue = $totalTransactions > 0
        ? $totalRevenue / $totalTransactions
        : 0;
@endphp

<!-- SUMMARY -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="muted small">Total Revenue</span>
                <i class="bi bi-wallet2 purple fs-4"></i>
            </div>
            <h3 class="fw-bold mb-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
            <small class="muted">Total pembayaran berhasil</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="muted small">Successful Transactions</span>
                <i class="bi bi-receipt purple fs-4"></i>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalTransactions }}</h3>
            <small class="muted">Transaksi berstatus paid</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="muted small">Average Transaction</span>
                <i class="bi bi-graph-up-arrow purple fs-4"></i>
            </div>
            <h3 class="fw-bold mb-1">
                Rp {{ number_format($averageRevenue, 0, ',', '.') }}
            </h3>
            <small class="muted">Rata-rata nilai transaksi</small>
        </div>
    </div>

</div>

<!-- MONTHLY REVENUE -->
<div class="panel mb-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="section-heading mb-1">Monthly Revenue</h5>
            <small class="muted">Pendapatan berdasarkan tanggal pembayaran</small>
        </div>
        <i class="bi bi-bar-chart-line purple fs-4"></i>
    </div>

    @if($monthlyRevenue->isNotEmpty())
        <div style="height:300px; position:relative;">
            <canvas id="revenueChart"></canvas>
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-bar-chart fs-1 d-block mb-3"></i>
            Belum ada data pendapatan bulanan.
        </div>
    @endif

</div>

<!-- REVENUE BY TOURNAMENT -->
<div class="panel mb-4">

    <div class="mb-4">
        <h5 class="section-heading mb-1">Revenue by Tournament</h5>
        <small class="muted">Rincian pendapatan setiap turnamen</small>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>TOURNAMENT</th>
                    <th>TRANSACTIONS</th>
                    <th>TOTAL REVENUE</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tournamentRevenue as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item['name'] }}</td>
                        <td>{{ $item['transactions'] }} transaksi</td>
                        <td class="fw-bold purple">
                            Rp {{ number_format($item['total'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                Belum ada pendapatan dari turnamen.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- RECENT TRANSACTIONS -->
<div class="panel">

    <div class="mb-4">
        <h5 class="section-heading mb-1">Recent Successful Payments</h5>
        <small class="muted">Daftar pembayaran berhasil terbaru</small>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ORDER ID</th>
                    <th>TEAM / CAPTAIN</th>
                    <th>TOURNAMENT</th>
                    <th>AMOUNT</th>
                    <th>PAID DATE</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentPayments as $payment)
                    <tr>
                        <td class="fw-semibold">
                            {{ $payment->order_id ?? '-' }}
                        </td>

                        <td>
                            {{ $payment->registration?->team?->name ?? $payment->registration?->team?->captain_name ?? '-' }}
                        </td>

                        <td>
                            {{ $payment->registration?->tournament?->name ?? '-' }}
                        </td>

                        <td class="fw-bold purple">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $payment->paid_at?->format('d M Y, H:i') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                Belum ada transaksi pembayaran berhasil.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($recentPayments->hasPages())
        <div class="mt-4">
            {{ $recentPayments->links() }}
        </div>
    @endif

</div>

@endsection

@section('page-scripts')
@if($monthlyRevenue->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const revenueLabels = @json($monthlyRevenue->pluck('label')->values());
        const revenueValues = @json($monthlyRevenue->pluck('total')->values());

        const revenueCanvas = document.getElementById('revenueChart');

        new Chart(revenueCanvas, {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Revenue',
                    data: revenueValues,
                    backgroundColor: 'rgba(155, 109, 255, 0.65)',
                    borderColor: '#9b6dff',
                    borderWidth: 1,
                    borderRadius: 7,
                    maxBarThickness: 55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#85859b'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255,255,255,0.06)'
                        },
                        ticks: {
                            color: '#85859b',
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>
@endif
@endsection
