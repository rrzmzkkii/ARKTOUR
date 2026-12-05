<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchGame;
use Illuminate\Http\Request;

class AdminScheduleController extends Controller
{
    public function index()
    {
        $matches = MatchGame::with([
            'tournament',
            'teamOne',
            'teamTwo',
        ])
        ->orderByRaw('CASE WHEN scheduled_at IS NULL THEN 0 ELSE 1 END')
        ->orderBy('scheduled_at')
        ->orderBy('id')
        ->paginate(15);

        return view('admin.schedule.index', compact('matches'));
    }

    public function update(Request $request, MatchGame $match)
    {
        $validated = $request->validate([
            'scheduled_at' => [
                'required',
                'date',
                'after:now',
            ],
        ], [
            'scheduled_at.required' => 'Tanggal dan jam pertandingan wajib diisi.',
            'scheduled_at.date' => 'Format tanggal atau jam tidak valid.',
            'scheduled_at.after' => 'Jadwal pertandingan harus setelah waktu sekarang.',
        ]);

        if ($match->status === 'Bye') {
            return back()->with('error', 'Pertandingan BYE tidak memerlukan jadwal.');
        }

        $match->update([
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'Scheduled',
        ]);

        return back()->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }
}
