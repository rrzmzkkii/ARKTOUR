<?php

namespace App\Http\Controllers;

use App\Models\Tournament;

class HomeController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::where('status', 'Upcoming')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('tournaments'));
    }

    public function tournaments()
    {
        $tournaments = Tournament::latest()->paginate(9);

        return view('tournaments.index', compact('tournaments'));
    }

    public function showTournament(Tournament $tournament)
    {
        return view('tournaments.show', compact('tournament'));
    }

    public function showGame($game)
    {
        $games = [
            'mobile-legends' => 'Mobile Legends',
            'pubg-mobile' => 'PUBG Mobile',
            'valorant' => 'Valorant',
            'magic-chess-go-go' => 'Magic Chess: Go Go',
        ];

        if (!array_key_exists($game, $games)) {
            abort(404);
        }

        $gameName = $games[$game];

        $tournaments = Tournament::where('game', $gameName)
            ->where('status', 'Upcoming')
            ->latest()
            ->paginate(9);

        return view('games.show', compact(
            'gameName',
            'tournaments'
        ));
    }
}
