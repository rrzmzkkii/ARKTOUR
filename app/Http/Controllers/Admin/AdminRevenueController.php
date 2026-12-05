<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class AdminRevenueController extends Controller
{
    public function index()
    {
        $paidPayments = Payment::with([
            'registration.tournament',
            'registration.team',
        ])
        ->where('status', 'paid')
        ->latest()
        ->get();

        // Ringkasan pendapatan
        $totalRevenue = $paidPayments->sum('amount');
        $totalTransactions = $paidPayments->count();

        // Pendapatan per turnamen
        $tournamentRevenue = $paidPayments
            ->filter(fn ($payment) => $payment->registration?->tournament)
            ->groupBy(fn ($payment) => $payment->registration->tournament->id)
            ->map(function ($payments) {
                return [
                    'name' => $payments->first()->registration->tournament->name,
                    'total' => $payments->sum('amount'),
                    'transactions' => $payments->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        // Pendapatan per bulan berdasarkan tanggal pembayaran
        $monthlyRevenue = $paidPayments
            ->filter(fn ($payment) => $payment->paid_at !== null)
            ->groupBy(fn ($payment) => $payment->paid_at->format('Y-m'))
            ->map(fn ($payments, $month) => [
                'month' => $month,
                'label' => \Carbon\Carbon::createFromFormat('Y-m', $month)
                    ->translatedFormat('F Y'),
                'total' => $payments->sum('amount'),
                'transactions' => $payments->count(),
            ])
            ->sortBy('month')
            ->values();

        // Transaksi terbaru
        $recentPayments = Payment::with([
            'registration.tournament',
            'registration.team',
        ])
        ->where('status', 'paid')
        ->latest()
        ->paginate(10);

        return view('admin.revenue.index', compact(
            'totalRevenue',
            'totalTransactions',
            'tournamentRevenue',
            'monthlyRevenue',
            'recentPayments'
        ));
    }
}
