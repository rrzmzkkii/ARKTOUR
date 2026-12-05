<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AdminTournamentController extends Controller
{
    // Menampilkan semua tournament
    public function index()
    {
        $tournaments = Tournament::withCount('registrations')
            ->withCount([
                'registrations as paid_teams_count' => function ($query) {
                    $query->whereHas('payment', function ($paymentQuery) {
                        $paymentQuery->where('status', 'paid');
                    });
                },
            ])
            ->latest()
            ->paginate(10);

        return view('admin.tournaments.index', compact('tournaments'));
    }

    // Form tambah tournament
    public function create()
    {
        return view('admin.tournaments.create');
    }

    // Menyimpan tournament baru
    public function store(Request $request)
    {
        $validated = $this->validateTournament($request);

        $validated['created_by'] = auth()->id();
        $validated['min_teams'] = 15;
        $validated['registration_deadline_at'] =
            Carbon::parse($validated['registration_end'])->endOfDay();

        Tournament::create($validated);

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Tournament berhasil ditambahkan!');
    }

    // Detail tournament
    public function show(Tournament $tournament)
    {
        $tournament->load([
            'creator',
            'registrations.team',
            'registrations.payment',
            'matches',
        ]);

        $paidTeams = $tournament->registrations()
            ->whereHas('payment', function ($query) {
                $query->where('status', 'paid');
            })
            ->count();

        return view('admin.tournaments.show', compact(
            'tournament',
            'paidTeams'
        ));
    }

    // Form edit tournament
    public function edit(Tournament $tournament)
    {
        return view('admin.tournaments.edit', compact('tournament'));
    }

    // Memperbarui tournament
    public function update(Request $request, Tournament $tournament)
    {
        $validated = $this->validateTournament($request);

        $validated['min_teams'] = 15;
        $validated['registration_deadline_at'] =
            Carbon::parse($validated['registration_end'])->endOfDay();

        $tournament->update($validated);

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Tournament berhasil diperbarui!');
    }

    // Menghapus tournament dengan perlindungan data
    public function destroy(Tournament $tournament)
    {
        if (
            $tournament->registrations()->exists() ||
            $tournament->matches()->exists()
        ) {
            return redirect()
                ->route('admin.tournaments.index')
                ->with('error', 'Tournament tidak bisa dihapus karena sudah memiliki pendaftaran atau pertandingan.');
        }

        $tournament->delete();

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Tournament berhasil dihapus!');
    }

    // Validasi data tournament
    private function validateTournament(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'game' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'format' => [
                'required',
                Rule::in([
                    'Single Elimination',
                    'Double Elimination',
                    'Round Robin',
                ]),
            ],
            'max_teams' => ['required', 'integer', 'min:15'],
            'prize_pool' => ['required', 'numeric', 'min:0'],
            'registration_fee' => ['required', 'numeric', 'min:0'],
            'registration_start' => ['required', 'date'],
            'registration_end' => [
                'required',
                'date',
                'after_or_equal:registration_start',
            ],
            'start_date' => [
                'required',
                'date',
                'after:registration_end',
            ],
            'status' => [
                'required',
                Rule::in([
                    'Upcoming',
                    'Ongoing',
                    'Completed',
                    'Cancelled',
                ]),
            ],
        ]);

        $start = Carbon::parse($validated['registration_start']);
        $end = Carbon::parse($validated['registration_end']);

        if ($end->gt($start->copy()->addDays(7))) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'registration_end' => 'Periode pendaftaran maksimal 7 hari.',
            ]);
        }

        return $validated;
    }
}
