
@extends('admin.layouts.app')

@section('title', 'Match & Bracket | ARKTOUR')
@section('activeMenu', 'matches')
@section('eyebrow', 'ARKTOUR / TOURNAMENT OPERATIONS')
@section('page-title', 'Match & Bracket')
@section('page-description', 'Kelola peserta, acak pertandingan, dan buat bracket turnamen.')

@section('content')

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">TOTAL TURNAMEN</div>
                <div class="fs-2 fw-bold">{{ $tournaments->count() }}</div>
                <div class="muted small mt-1">Turnamen terdaftar</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">TOTAL PESERTA LUNAS</div>
                <div class="fs-2 fw-bold">
                    {{ $tournaments->sum('registrations_count') }}
                </div>
                <div class="muted small mt-1">Pembayaran simulasi berstatus paid</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="muted small mb-2">TURNAMEN TERSEDIA</div>
                <div class="fs-2 fw-bold">
                    {{ $tournaments->where('registrations_count', '>=', 2)->count() }}
                </div>
                <div class="muted small mt-1">Minimal dua peserta lunas</div>
            </div>
        </div>

    </div>


    {{-- TOURNAMENT LIST --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

        <div>
            <div class="section-heading mb-1">Tournament List</div>
            <div class="muted small">
                Pilih turnamen untuk mengatur peserta dan bracket pertandingan.
            </div>
        </div>

        <span class="status">
            {{ $tournaments->count() }} Turnamen
        </span>

    </div>


    <div class="row g-4">

        @forelse($tournaments as $tournament)

            <div class="col-xl-4 col-md-6">

                <div class="stat-card d-flex flex-column">

                    {{-- CARD HEADER --}}
                    <div class="d-flex justify-content-between align-items-start mb-4">

                        <div class="game-icon">
                            <i class="bi bi-controller"></i>
                        </div>

                        <span class="status">
                            {{ $tournament->status }}
                        </span>

                    </div>


                    {{-- TOURNAMENT INFO --}}
                    <div class="mb-4">

                        <h5 class="fw-bold mb-1">
                            {{ $tournament->name }}
                        </h5>

                        <div class="muted small">
                            <i class="bi bi-controller me-1"></i>
                            {{ $tournament->game }}
                        </div>

                    </div>


                    {{-- PARTICIPANT STATISTICS --}}
                    <div class="row g-3 mb-4">

                        <div class="col-6">

                            <div class="panel p-3">

                                <div class="muted small mb-1">
                                    PESERTA LUNAS
                                </div>

                                <div class="fs-3 fw-bold">
                                    {{ $tournament->registrations_count }}
                                </div>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="panel p-3">

                                <div class="muted small mb-1">
                                    MAKS. PESERTA
                                </div>

                                <div class="fs-3 fw-bold">
                                    {{ $tournament->max_teams ?? '-' }}
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ACTION --}}
                    <div class="mt-auto">

                        <a href="{{ route('admin.matches.show', $tournament) }}"
                           class="btn btn-purple w-100">

                            <i class="bi bi-diagram-3 me-2"></i>
                            Kelola Match

                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="panel text-center py-5">

                    <i class="bi bi-trophy display-4 muted"></i>

                    <h5 class="fw-bold mt-3">
                        Belum Ada Turnamen
                    </h5>

                    <p class="muted mb-0">
                        Turnamen yang tersedia akan muncul di halaman ini.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

@endsection
