
@extends('admin.layouts.app')

@section('title', 'Team Management | ARKTOUR')
@section('activeMenu', 'teams')
@section('eyebrow', 'ARKTOUR / TOURNAMENT OPERATIONS')
@section('page-title', 'Team Management')
@section('page-description', 'Manage and monitor all registered tournament teams.')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <div class="section-heading mb-1">Registered Teams</div>
            <div class="muted small">
                Kelola dan pantau seluruh tim yang terdaftar di ARKTOUR.
            </div>
        </div>

        <div class="stat-card" style="padding:12px 18px; height:auto;">
            <div class="stat-label">TOTAL REGISTERED TEAMS</div>
            <div class="fs-4 fw-bold">{{ $teams->total() }}</div>
        </div>

    </div>

    <div class="panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <div class="section-heading mb-1">Team Database</div>
                <div class="muted small">
                    Daftar seluruh tim beserta informasi pendaftarannya.
                </div>
            </div>

            <span class="status">
                {{ $teams->count() }} Teams Displayed
            </span>
        </div>

        <div class="table-responsive">

            <table class="table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA TIM</th>
                        <th>KAPTEN</th>
                        <th>EMAIL KONTAK</th>
                        <th>PEMILIK AKUN</th>
                        <th>PENDAFTARAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($teams as $team)

                        <tr>

                            <td class="muted">
                                {{ $teams->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-bold">
                                    {{ $team->name }}
                                </div>

                                <div class="muted" style="font-size:11px">
                                    {{ $team->tag ?: 'Tanpa tag' }}
                                </div>
                            </td>

                            <td>
                                {{ $team->captain_name ?: '-' }}
                            </td>

                            <td>
                                {{ $team->contact_email ?: '-' }}
                            </td>

                            <td>
                                {{ $team->creator->name ?? 'Tidak diketahui' }}
                            </td>

                            <td>
                                <span class="status">
                                    {{ $team->registrations_count }} Pendaftaran
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.teams.show', $team) }}"
                                   class="btn btn-sm btn-purple">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Belum ada tim yang terdaftar.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <div class="muted small">
                Menampilkan {{ $teams->firstItem() ?? 0 }}
                - {{ $teams->lastItem() ?? 0 }}
                dari {{ $teams->total() }} tim.
            </div>

            <div>
                {{ $teams->links() }}
            </div>

        </div>

    </div>

@endsection
