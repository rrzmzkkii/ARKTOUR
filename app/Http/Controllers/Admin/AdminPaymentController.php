<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'registration.tournament',
            'registration.team',
        ])
        ->latest()
        ->paginate(15);

        $totalPayments = Payment::count();

        $paidPayments = Payment::where('status', 'paid')->count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        $totalRevenue = Payment::where('status', 'paid')->sum('amount');

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'paidPayments',
            'pendingPayments',
            'totalRevenue'
        ));
    }
}
