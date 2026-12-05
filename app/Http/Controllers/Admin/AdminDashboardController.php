<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\Team;
use App\Models\Payment;
use App\Models\Registration;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik turnamen
        $totalTournaments = Tournament::count();

        $activeTournaments = Tournament::whereIn(
            'status',
            ['Upcoming', 'Ongoing']
        )->count();

        // Statistik tim dan pendaftaran
        $totalTeams = Team::count();

        $totalRegistrations = Registration::count();

        // Pendaftaran yang pembayarannya berhasil
        $paidRegistrations = Registration::whereHas(
            'payment',
            function ($query) {
                $query->where('status', 'paid');
            }
        )->count();

        // Pendaftaran yang masih menunggu pembayaran
        $pendingRegistrations = Registration::whereHas(
            'payment',
            function ($query) {
                $query->where('status', 'pending');
            }
        )->count();

        // Statistik pembayaran
        $successfulPayments = Payment::where('status', 'paid')->count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount');

        // Turnamen terbaru beserta progres kuota tim
        $latestTournaments = Tournament::withCount('registrations')
            ->withCount([
                'registrations as paid_teams_count' => function ($query) {
                    $query->whereHas('payment', function ($paymentQuery) {
                        $paymentQuery->where('status', 'paid');
                    });
                },
            ])
            ->latest()
            ->take(5)
            ->get();

        // Pembayaran terbaru
        $latestPayments = Payment::with([
            'registration.team',
            'registration.tournament',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTournaments',
            'activeTournaments',
            'totalTeams',
            'totalRegistrations',
            'paidRegistrations',
            'pendingRegistrations',
            'successfulPayments',
            'pendingPayments',
            'totalRevenue',
            'latestTournaments',
            'latestPayments'
        ));
    }
}
