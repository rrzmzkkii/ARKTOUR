<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $registrations = Registration::with([
            'team',
            'tournament',
            'payment',
        ])
        ->whereHas('team', function ($query) use ($userId) {
            $query->where('created_by', $userId);
        })
        ->latest()
        ->get();

        $totalRegistrations = $registrations->count();

        $confirmedRegistrations = $registrations
            ->where('status', 'confirmed')
            ->count();

        $pendingPayments = $registrations
            ->filter(function ($registration) {
                return $registration->payment?->status === 'pending';
            })
            ->count();

        $upcomingMatches = collect();

        if ($registrations->isNotEmpty()) {
            $tournamentIds = $registrations
                ->pluck('tournament_id')
                ->unique();

            $upcomingMatches = \App\Models\MatchGame::with([
                'tournament',
                'teamOne',
                'teamTwo',
            ])
            ->whereIn('tournament_id', $tournamentIds)
            ->where('status', 'Scheduled')
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')
            ->get();
        }

        return view('dashboard', compact(
            'registrations',
            'totalRegistrations',
            'confirmedRegistrations',
            'pendingPayments',
            'upcomingMatches'
        ));
    }
}
