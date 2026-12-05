
@extends('admin.layouts.app')

@section('title', $tournament->name . ' | Match & Bracket')
@section('activeMenu', 'matches')
@section('eyebrow', 'ARKTOUR / MATCH MANAGEMENT')
@section('page-title', 'Match & Bracket')
@section('page-description', 'Kelola peserta dan bracket pertandingan turnamen.')

@section('content')

    {{-- HEADER --}}
    <div class="mb-4">

        <a href="{{ route('admin.matches.index') }}"
           class="text-decoration-none muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Match & Bracket
        </a>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <div>
                <h4 class="fw-bold mb-1">
                    {{ $tournament->name }}
                </h4>

                <div class="muted small">
                    <i class="bi bi-controller me-1"></i>
                    {{ $tournament->game }} · Match Management
                </div>
            </div>

            <span class="status">
                <i class="bi bi-diagram-3 me-1"></i>
                {{ $matches->isNotEmpty() ? 'Bracket Created' : 'Bracket Not Created' }}
            </span>

        </div>

    </div>


    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">PESERTA LUNAS</div>
                <div class="fs-2 fw-bold">
                    {{ $participants->count() }}
                </div>
                <div class="muted small mt-1">
                    Pembayaran simulasi berstatus paid
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">GAME</div>
                <div class="fs-5 fw-bold mt-2">
                    {{ $tournament->game }}
                </div>
                <div class="muted small mt-2">
                    Tournament category
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">STATUS BRACKET</div>
                <div class="fs-5 fw-bold mt-2">
                    {{ $matches->isNotEmpty() ? 'Sudah Dibuat' : 'Belum Dibuat' }}
                </div>
                <div class="muted small mt-2">
                    {{ $matches->isNotEmpty() ? $matches->count() . ' Pertandingan tersimpan' : 'Menunggu proses pengacakan' }}
                </div>
            </div>
        </div>

    </div>


    {{-- PARTICIPANTS --}}
    <div class="panel mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <div class="section-heading mb-1">
                    <i class="bi bi-people-fill me-2" style="color:var(--purple)"></i>
                    Daftar Peserta
                </div>

                <div class="muted small">
                    Hanya peserta dengan pembayaran berstatus paid yang ditampilkan.
                </div>
            </div>

            <span class="status">
                {{ $participants->count() }} Peserta
            </span>

        </div>


        @forelse($participants as $index => $participant)

            <div class="participant d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">

                    <div class="game-icon" style="width:38px;height:38px;font-size:15px;">
                        {{ $index + 1 }}
                    </div>

                    <div>

                        <div class="fw-bold">
                            @if($tournament->game === 'Magic Chess: Go Go')
                                {{ $participant['captain_name'] ?: $participant['team_name'] }}
                            @else
                                {{ $participant['team_name'] }}
                            @endif
                        </div>

                        <div class="muted small">
                            @if($tournament->game === 'Magic Chess: Go Go')
                                Peserta Individu
                            @else
                                Kapten: {{ $participant['captain_name'] ?: '-' }}
                            @endif
                        </div>

                    </div>

                </div>

                <span class="text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </span>

            </div>

        @empty

            <div class="empty-state">
                <i class="bi bi-people fs-2 d-block mb-2"></i>
                Belum ada peserta dengan pembayaran berstatus paid.
            </div>

        @endforelse

    </div>


    {{-- SHUFFLE AND PREVIEW --}}
    @if($matches->isEmpty())

        <div class="panel mb-4">

            <div class="section-heading mb-1">
                <i class="bi bi-shuffle me-2" style="color:var(--purple)"></i>
                Automatic Shuffle
            </div>

            <p class="muted small mb-4">
                Sistem akan mengacak peserta secara otomatis. Periksa hasil pengacakan
                sebelum menyimpannya menjadi bracket pertandingan.
            </p>

            <form action="{{ route('admin.matches.shuffle', $tournament) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-purple"
                        {{ $participants->count() < 2 ? 'disabled' : '' }}>

                    <i class="bi bi-shuffle me-2"></i>
                    Shuffle Peserta

                </button>

            </form>

            @if($participants->count() < 2)
                <div class="muted small mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Minimal harus ada 2 peserta dengan pembayaran berstatus paid.
                </div>
            @endif

        </div>


        {{-- SHUFFLE PREVIEW --}}
        @if(!empty($preview) && count($preview) >= 2)

            <div class="panel mb-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div>
                        <div class="section-heading mb-1">
                            <i class="bi bi-diagram-3 me-2" style="color:var(--purple)"></i>
                            Shuffle Preview
                        </div>

                        <div class="muted small">
                            Periksa pasangan pertandingan sebelum membuat bracket.
                        </div>
                    </div>

                    <span class="status">
                        {{ count($preview) }} Peserta Diacak
                    </span>

                </div>


                <div class="row g-3">

                    @foreach(array_chunk($preview, 2) as $index => $pair)

                        <div class="col-xl-4 col-md-6">

                            <div class="match-card w-100 h-100">

                                <div class="muted small mb-3">
                                    MATCH {{ $index + 1 }}
                                </div>

                                @foreach($pair as $teamId)

                                    @php
                                        $participant = $participants->firstWhere('team_id', $teamId);
                                    @endphp

                                    @if($participant)

                                        <div class="match-team">

                                            <div class="fw-bold">
                                                @if($tournament->game === 'Magic Chess: Go Go')
                                                    {{ $participant['captain_name'] ?: $participant['team_name'] }}
                                                @else
                                                    {{ $participant['team_name'] }}
                                                @endif
                                            </div>

                                            @if($tournament->game !== 'Magic Chess: Go Go')
                                                <div class="muted small">
                                                    Kapten: {{ $participant['captain_name'] ?: '-' }}
                                                </div>
                                            @endif

                                        </div>

                                    @endif

                                @endforeach


                                @if(count($pair) === 1)
                                    <div class="mt-3">
                                        <span class="badge badge-bye">
                                            BYE - Lolos Otomatis
                                        </span>
                                    </div>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- GENERATE BRACKET --}}
                <div class="mt-4 pt-3" style="border-top:1px solid var(--border);">

                    <div class="muted small mb-3">
                        Jika hasil pengacakan sudah sesuai, simpan menjadi bracket turnamen.
                    </div>

                    <form action="{{ route('admin.matches.generate', $tournament) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menyimpan hasil shuffle menjadi bracket?')">

                        @csrf

                        <button type="submit" class="btn btn-purple">
                            <i class="bi bi-diagram-3 me-2"></i>
                            Generate Bracket
                        </button>

                    </form>

                </div>

            </div>

        @endif

    @endif


    {{-- TOURNAMENT BRACKET --}}
    @if($matches->isNotEmpty())

        <div class="panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <div class="section-heading mb-1">
                        <i class="bi bi-diagram-3 me-2" style="color:var(--purple)"></i>
                        Tournament Bracket
                    </div>

                    <div class="muted small">
                        Susunan pertandingan berdasarkan babak turnamen.
                    </div>
                </div>

                <span class="status">
                    {{ $matches->count() }} Babak
                </span>

            </div>


            <div class="d-flex gap-4 overflow-auto pb-3">

                @foreach($matches as $round => $roundMatches)

                    <div class="bracket-round">

                        <div class="section-heading text-center mb-3">
                            {{ $round }}
                        </div>

                        @foreach($roundMatches as $match)

                            <div class="match-card mb-3">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="muted small">
                                        Match #{{ $match->id }}
                                    </span>

                                    @if($match->status === 'Bye')
                                        <span class="badge badge-bye">BYE</span>
                                    @else
                                        <span class="badge badge-pending">
                                            {{ $match->status }}
                                        </span>
                                    @endif

                                </div>


                                {{-- TEAM ONE --}}
                                <div class="match-team">

                                    <div class="d-flex justify-content-between align-items-center gap-2">

                                        <span class="fw-semibold">
                                            @if($tournament->game === 'Magic Chess: Go Go')
                                                {{ $match->teamOne?->captain_name ?: $match->teamOne?->name ?: 'Belum ditentukan' }}
                                            @else
                                                {{ $match->teamOne?->name ?: 'Belum ditentukan' }}
                                            @endif
                                        </span>

                                        @if($match->teamOne)
                                            <strong>{{ $match->score_one }}</strong>
                                        @endif

                                    </div>

                                </div>


                                {{-- TEAM TWO --}}
                                <div class="match-team">

                                    <div class="d-flex justify-content-between align-items-center gap-2">

                                        <span class="fw-semibold">
                                            @if($tournament->game === 'Magic Chess: Go Go')
                                                {{ $match->teamTwo?->captain_name ?: $match->teamTwo?->name ?: 'BYE / Belum ditentukan' }}
                                            @else
                                                {{ $match->teamTwo?->name ?: 'BYE / Belum ditentukan' }}
                                            @endif
                                        </span>

                                        @if($match->teamTwo)
                                            <strong>{{ $match->score_two }}</strong>
                                        @endif

                                    </div>

                                </div>


                                @if($match->winner)

                                    <div class="small text-success mt-3">
                                        <i class="bi bi-trophy-fill me-1"></i>
                                        Pemenang:

                                        @if($tournament->game === 'Magic Chess: Go Go')
                                            {{ $match->winner->captain_name ?: $match->winner->name }}
                                        @else
                                            {{ $match->winner->name }}
                                        @endif
                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @endforeach

            </div>

        </div>

    @endif

@endsection
