<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\Registration;
use App\Models\MatchGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMatchController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::withCount([
            'registrations' => function ($query) {
                $query->where('status', 'confirmed')
                    ->whereHas('payment', function ($payment) {
                        $payment->where('status', 'paid');
                    });
            }
        ])->latest()->get();

        return view('admin.matches.index', compact('tournaments'));
    }

    public function show(Tournament $tournament)
    {
        $participants = $this->getParticipants($tournament);

        $matches = MatchGame::with([
            'teamOne',
            'teamTwo',
            'winner'
        ])->where('tournament_id', $tournament->id)
          ->orderBy('id')
          ->get()
          ->groupBy('round');

        $preview = session('bracket_preview_' . $tournament->id);

        return view('admin.matches.show', compact(
            'tournament',
            'participants',
            'matches',
            'preview'
        ));
    }

    public function shuffle(Tournament $tournament)
    {
        if (MatchGame::where('tournament_id', $tournament->id)->exists()) {
            return back()->with('error',
                'Bracket sudah dibuat. Pengacakan ulang tidak dapat dilakukan setelah bracket tersimpan.'
            );
        }

        $participants = $this->getParticipants($tournament)
            ->shuffle()
            ->values();

        if ($participants->count() < 2) {
            return back()->with('error',
                'Minimal harus ada 2 peserta dengan pembayaran berstatus paid.'
            );
        }

        session([
            'bracket_preview_' . $tournament->id =>
                $participants->pluck('team_id')->all()
        ]);

        return back()->with('success',
            'Pengacakan berhasil. Periksa hasilnya sebelum membuat bracket.'
        );
    }

    public function generate(Tournament $tournament)
    {
        if (MatchGame::where('tournament_id', $tournament->id)->exists()) {
            return back()->with('error', 'Bracket untuk turnamen ini sudah dibuat.');
        }

        $sessionKey = 'bracket_preview_' . $tournament->id;
        $shuffledIds = session($sessionKey);

        if (!$shuffledIds || count($shuffledIds) < 2) {
            return back()->with('error',
                'Hasil pengacakan tidak ditemukan. Silakan acak peserta kembali.'
            );
        }

        $participants = $this->getParticipants($tournament)
            ->keyBy('team_id');

        // Pastikan peserta masih valid dan belum berubah.
        if (
            count($shuffledIds) !== $participants->count() ||
            count(array_diff($shuffledIds, $participants->keys()->all())) > 0
        ) {
            return back()->with('error',
                'Daftar peserta berubah. Silakan lakukan pengacakan ulang.'
            );
        }

        DB::transaction(function () use ($tournament, $shuffledIds) {
            $round = 'Round 1';

            foreach (array_chunk($shuffledIds, 2) as $pair) {
                $teamOne = $pair[0];
                $teamTwo = $pair[1] ?? null;

                MatchGame::create([
                    'tournament_id' => $tournament->id,
                    'team_one_id' => $teamOne,
                    'team_two_id' => $teamTwo,
                    'winner_team_id' => $teamTwo === null ? $teamOne : null,
                    'round' => $round,
                    'scheduled_at' => null,
                    'score_one' => 0,
                    'score_two' => 0,
                    'status' => $teamTwo === null ? 'Bye' : 'Pending',
                ]);
            }
        });

        session()->forget($sessionKey);

        return redirect()
            ->route('admin.matches.show', $tournament)
            ->with('success', 'Bracket berhasil dibuat!');
    }

    private function getParticipants(Tournament $tournament)
    {
        return Registration::with(['team.members', 'payment'])
            ->where('tournament_id', $tournament->id)
            ->where('status', 'confirmed')
            ->whereHas('payment', function ($query) {
                $query->where('status', 'paid');
            })
            ->whereHas('team')
            ->get()
            ->map(function ($registration) {
                return [
                    'team_id' => $registration->team->id,
                    'team_name' => $registration->team->name,
                    'captain_name' => $registration->team->captain_name,
                    'members' => $registration->team->members,
                ];
            });
    }
}
