<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JoinTournamentController extends Controller
{
    public function show(Tournament $tournament)
    {
        $gameConfig = config('games.' . $tournament->game);

        if (!$gameConfig) {
            abort(404, 'Konfigurasi game tidak ditemukan.');
        }

        $registration = Registration::with([
            'team.members',
            'payment'
        ])
        ->where('tournament_id', $tournament->id)
        ->whereHas('team', function ($query) {
            $query->where('created_by', auth()->id());
        })
        ->latest()
        ->first();

        return view('tournaments.join', compact(
            'tournament',
            'gameConfig',
            'registration'
        ));
    }

    public function store(Request $request, Tournament $tournament)
    {
        $gameConfig = config('games.' . $tournament->game);

        if (!$gameConfig) {
            return back()->with('error', 'Konfigurasi game tidak ditemukan.');
        }

        if ($tournament->status !== 'Upcoming') {
            return back()->with('error', 'Turnamen tidak tersedia.');
        }

        if (
            $tournament->registration_start &&
            now()->lt($tournament->registration_start)
        ) {
            return back()->with('error', 'Pendaftaran belum dibuka.');
        }

        if (
            $tournament->registration_end &&
            now()->gt(\Carbon\Carbon::parse($tournament->registration_end)->endOfDay())
        ) {
            return back()->with('error', 'Pendaftaran sudah ditutup.');
        }

        $memberCount = $gameConfig['players'] - 1;

        $rules = [
            'team_name' => ['required', 'string', 'max:255'],
            'team_tag' => ['required', 'string', 'max:20'],
            'captain_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($memberCount > 0) {
            $rules['members'] = ['required', 'array', 'size:' . $memberCount];
            $rules['members.*'] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        $alreadyRegistered = Registration::where('tournament_id', $tournament->id)
            ->whereHas('team', function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'Akun kamu sudah terdaftar di turnamen ini.');
        }

        $totalRegistrations = Registration::where('tournament_id', $tournament->id)
            ->count();

        if ($totalRegistrations >= $tournament->max_teams) {
            return back()->with('error', 'Kuota turnamen sudah penuh.');
        }

        DB::transaction(function () use (
            $validated,
            $request,
            $tournament,
            $memberCount
        ) {
            $logoPath = null;

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('team-logos', 'public');
            }

            $team = Team::create([
                'created_by' => auth()->id(),
                'name' => $validated['team_name'],
                'tag' => $validated['team_tag'],
                'logo' => $logoPath,
                'captain_name' => $validated['captain_name'],
                'contact_email' => $validated['contact_email'],
            ]);

            if ($memberCount > 0) {
                foreach ($validated['members'] as $memberName) {
                    TeamMember::create([
                        'team_id' => $team->id,
                        'name' => $memberName,
                        'role' => 'member',
                    ]);
                }
            }

            Registration::create([
                'tournament_id' => $tournament->id,
                'team_id' => $team->id,
                'status' => 'pending',
                'registered_at' => now(),
            ]);
        });

        return redirect()
            ->route('tournaments.join.form', $tournament->id)
            ->with('success', 'Pendaftaran tim berhasil disimpan! Silakan lanjutkan pembayaran.');
    }
}
