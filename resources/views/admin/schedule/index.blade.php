
@extends('admin.layouts.app')

@section('title', 'Match Schedule | ARKTOUR')
@section('activeMenu', 'schedule')
@section('eyebrow', 'ARKTOUR / TOURNAMENT OPERATIONS')
@section('page-title', 'Match Schedule')
@section('page-description', 'Atur tanggal dan waktu pertandingan setiap turnamen.')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="muted small">Total Matches</div>
            <div class="fs-3 fw-bold">{{ $matches->total() }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="muted small">Belum Dijadwalkan</div>
            <div class="fs-3 fw-bold">
                {{ \App\Models\MatchGame::whereNull('scheduled_at')->where('status', '!=', 'Bye')->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="muted small">Sudah Dijadwalkan</div>
            <div class="fs-3 fw-bold">
                {{ \App\Models\MatchGame::whereNotNull('scheduled_at')->count() }}
            </div>
        </div>
    </div>

</div>

<div class="panel">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="section-heading mb-1">Match Schedule Management</div>
            <div class="muted small">Atur jadwal pertandingan yang sudah terbentuk di bracket.</div>
        </div>

        <span class="status">
            {{ $matches->total() }} MATCHES
        </span>
    </div>

    <div class="table-responsive">

        <table class="table">

            <thead>
                <tr>
                    <th>TOURNAMENT</th>
                    <th>ROUND</th>
                    <th>TEAM ONE</th>
                    <th>TEAM TWO</th>
                    <th>STATUS</th>
                    <th>JADWAL</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($matches as $match)

                    <tr>

                        <td>
                            <div class="fw-bold">
                                {{ $match->tournament->name ?? 'Tournament Deleted' }}
                            </div>
                            <div class="muted" style="font-size:10px">
                                Match #{{ $match->id }}
                            </div>
                        </td>

                        <td>
                            <span class="status">
                                {{ $match->round }}
                            </span>
                        </td>

                        <td>
                            {{ $match->teamOne->name ?? 'BYE' }}
                        </td>

                        <td>
                            {{ $match->teamTwo->name ?? 'BYE' }}
                        </td>

                        <td>
                            @if($match->status === 'Bye')
                                <span class="status">BYE</span>
                            @elseif($match->scheduled_at)
                                <span class="status paid">Scheduled</span>
                            @else
                                <span class="status pending">Pending</span>
                            @endif
                        </td>

                        <td>
                            @if($match->scheduled_at)
                                <div class="fw-semibold">
                                    {{ $match->scheduled_at->format('d M Y') }}
                                </div>
                                <div class="muted small">
                                    {{ $match->scheduled_at->format('H:i') }} WIB
                                </div>
                            @else
                                <span class="muted">Belum diatur</span>
                            @endif
                        </td>

                        <td>
                            @if($match->status !== 'Bye')

                                <button
                                    type="button"
                                    class="btn btn-purple btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#scheduleModal{{ $match->id }}">
                                    <i class="bi bi-calendar-plus me-1"></i>
                                    {{ $match->scheduled_at ? 'Edit Jadwal' : 'Atur Jadwal' }}
                                </button>

                            @else
                                <span class="muted small">Tidak perlu jadwal</span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                Belum ada pertandingan.
                                Buat bracket terlebih dahulu melalui Match & Bracket.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">
        {{ $matches->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- MODAL ATUR JADWAL --}}
@foreach($matches as $match)

    @if($match->status !== 'Bye')

        <div class="modal fade" id="scheduleModal{{ $match->id }}" tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content"
                    style="background:#12121d;color:#f5f3ff;border:1px solid rgba(255,255,255,.1);">

                    <form action="{{ route('admin.schedule.update', $match) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header border-secondary">

                            <div>
                                <h5 class="modal-title fw-bold">Atur Jadwal Match</h5>
                                <div class="muted small">
                                    Match #{{ $match->id }} · {{ $match->round }}
                                </div>
                            </div>

                            <button type="button" class="btn-close btn-close-white"
                                data-bs-dismiss="modal"></button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label small muted">Tournament</label>
                                <div class="fw-semibold">
                                    {{ $match->tournament->name ?? 'Tournament Deleted' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small muted">Pertandingan</label>
                                <div class="fw-semibold">
                                    {{ $match->teamOne->name ?? 'BYE' }}
                                    <span class="muted mx-2">VS</span>
                                    {{ $match->teamTwo->name ?? 'BYE' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal dan Jam</label>

                                <input
                                    type="datetime-local"
                                    name="scheduled_at"
                                    class="form-control"
                                    style="background:#191927;color:white;border:1px solid rgba(255,255,255,.1);"
                                    value="{{ $match->scheduled_at ? $match->scheduled_at->format('Y-m-d\TH:i') : '' }}"
                                    min="{{ now()->format('Y-m-d\TH:i') }}"
                                    required>

                                @error('scheduled_at')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="modal-footer border-secondary">

                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-purple">
                                <i class="bi bi-save me-1"></i>
                                Simpan Jadwal
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    @endif

@endforeach

@endsection

@section('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection