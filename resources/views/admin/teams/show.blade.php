
@extends('admin.layouts.app')

@section('title', 'Detail Tim | ARKTOUR')
@section('activeMenu', 'teams')
@section('eyebrow', 'ARKTOUR / TEAM MANAGEMENT')
@section('page-title', 'Detail Tim')
@section('page-description', 'Informasi lengkap dan riwayat aktivitas tim.')

@section('content')

    {{-- HEADER DETAIL --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <a href="{{ route('admin.teams.index') }}"
               class="text-decoration-none muted small">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Team Management
            </a>

            <div class="section-heading mt-3 mb-1">
                {{ $team->name }}
            </div>

            <div class="muted small">
                Detail informasi tim yang terdaftar di ARKTOUR.
            </div>
        </div>

        <span class="status">
            <i class="bi bi-people me-1"></i>
            Team ID #{{ $team->id }}
        </span>

    </div>


    {{-- INFORMASI DAN RINGKASAN --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-7">

            <div class="panel">

                <div class="section-heading">
                    <i class="bi bi-people-fill me-2" style="color:var(--purple)"></i>
                    Informasi Tim
                </div>

                <div class="info-row">
                    <span class="muted">Nama Tim</span>
                    <strong>{{ $team->name }}</strong>
                </div>

                <div class="info-row">
                    <span class="muted">Tag Tim</span>
                    <strong>{{ $team->tag ?: '-' }}</strong>
                </div>

                <div class="info-row">
                    <span class="muted">Nama Kapten</span>
                    <strong>{{ $team->captain_name ?: '-' }}</strong>
                </div>

                <div class="info-row">
                    <span class="muted">Email Kontak</span>
                    <strong>{{ $team->contact_email ?: '-' }}</strong>
                </div>

                <div class="info-row">
                    <span class="muted">Dibuat Oleh</span>
                    <strong>{{ $team->creator->name ?? '-' }}</strong>
                </div>

                <div class="info-row">
                    <span class="muted">Tanggal Dibuat</span>
                    <strong>
                        {{ $team->created_at?->format('d M Y, H:i') ?? '-' }}
                    </strong>
                </div>

            </div>

        </div>


        <div class="col-lg-5">

            <div class="panel">

                <div class="section-heading">
                    <i class="bi bi-bar-chart-fill me-2" style="color:var(--purple)"></i>
                    Ringkasan Tim
                </div>

                <div class="row g-3">

                    <div class="col-12">
                        <div class="stat-card">
                            <div class="muted small mb-2">
                                TOTAL PENDAFTARAN
                            </div>

                            <div class="fs-2 fw-bold">
                                {{ $team->registrations->count() }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="stat-card">
                            <div class="muted small mb-2">
                                TOTAL PERTANDINGAN
                            </div>

                            <div class="fs-2 fw-bold">
                                {{ $team->matchesAsTeamOne->count() + $team->matchesAsTeamTwo->count() }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="stat-card">
                            <div class="muted small mb-2">
                                TOTAL TURNAMEN DIIKUTI
                            </div>

                            <div class="fs-2 fw-bold">
                                {{ $team->registrations->pluck('tournament_id')->unique()->count() }}
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- RIWAYAT PENDAFTARAN --}}
    <div class="panel mb-4">

        <div class="section-heading">
            <i class="bi bi-ticket-perforated me-2" style="color:var(--purple)"></i>
            Riwayat Pendaftaran Turnamen
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>TURNAMEN</th>
                        <th>STATUS PENDAFTARAN</th>
                        <th>STATUS PEMBAYARAN</th>
                        <th>TANGGAL</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($team->registrations as $registration)

                        @php
                            $paymentStatus = $registration->payment->status ?? 'Belum ada';
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $registration->tournament->name ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($registration->status ?? '-') }}
                                </span>
                            </td>

                            <td>
                                @if(strtolower($paymentStatus) === 'paid')
                                    <span class="badge bg-success">
                                        Paid
                                    </span>
                                @elseif(strtolower($paymentStatus) === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>
                                @else
                                    <span class="status">
                                        {{ ucfirst($paymentStatus) }}
                                    </span>
                                @endif
                            </td>

                            <td class="muted">
                                {{ $registration->registered_at?->format('d M Y') ?? $registration->created_at?->format('d M Y') ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-ticket-perforated fs-2 d-block mb-2"></i>
                                    Tim ini belum memiliki pendaftaran turnamen.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- RIWAYAT PERTANDINGAN --}}
    <div class="panel">

        <div class="section-heading">
            <i class="bi bi-controller me-2" style="color:var(--purple)"></i>
            Riwayat Pertandingan
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>TURNAMEN</th>
                        <th>BABAK</th>
                        <th>LAWAN</th>
                        <th>SKOR</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $allMatches = $team->matchesAsTeamOne
                            ->concat($team->matchesAsTeamTwo)
                            ->sortBy('id');
                    @endphp

                    @forelse($allMatches as $match)

                        @php
                            $isTeamOne = $match->team_one_id == $team->id;

                            $opponent = $isTeamOne
                                ? $match->teamTwo
                                : $match->teamOne;

                            $myScore = $isTeamOne
                                ? $match->score_one
                                : $match->score_two;

                            $opponentScore = $isTeamOne
                                ? $match->score_two
                                : $match->score_one;
                        @endphp

                        <tr>

                            <td>
                                {{ $match->tournament->name ?? '-' }}
                            </td>

                            <td>
                                {{ $match->round ?? '-' }}
                            </td>

                            <td>
                                {{ $opponent->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $myScore }} - {{ $opponentScore }}
                                </strong>
                            </td>

                            <td>
                                <span class="status">
                                    {{ $match->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-controller fs-2 d-block mb-2"></i>
                                    Belum ada pertandingan untuk tim ini.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
