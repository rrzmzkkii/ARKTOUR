<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;

class AdminTeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['creator'])
            ->withCount('registrations')
            ->with([
                'registrations.payment',
                'registrations.tournament',
            ])
            ->latest()
            ->paginate(10);

        return view('admin.teams.index', compact('teams'));
    }

    public function show(Team $team)
    {
        $team->load([
            'creator',
            'registrations.tournament',
            'registrations.payment',
            'matchesAsTeamOne',
            'matchesAsTeamTwo',
        ]);

        return view('admin.teams.show', compact('team'));
    }
}
