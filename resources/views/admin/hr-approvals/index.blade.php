@extends('layouts.app')

@section('title', 'Persetujuan Akun HR')

@section('content')
    <div class="t1-page">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-semibold">
                        <i class="bi bi-person-check me-2"></i>
                        Daftar Pendaftaran HR
                    </h5>

                    <p class="text-muted small mb-0">
                        Tinjau akun HR yang menunggu persetujuan Admin.
                    </p>
                </div>

                <span class="badge t1-count-badge">
                    {{ $pendingHrs->total() }} Menunggu Persetujuan
                </span>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 65px">No.</th>
                                <th>Nama HR</th>
                                <th>Email</th>
                                <th>Perusahaan</th>
                                <th class="text-center">Status Perusahaan</th>
                                <th class="text-center">Status Persetujuan</th>
                                <th class="text-center" style="width: 125px">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pendingHrs as $hr)
                                <tr>
                                    <td>
                                        {{ $pendingHrs->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $hr->name }}
                                    </td>

                                    <td>
                                        {{ $hr->email }}
                                    </td>

                                    <td>
                                        {{ $hr->nama_perusahaan }}
                                    </td>

                                    <td class="text-center">
                                        @if ($hr->status_perusahaan === 'Active')
                                            <span class="badge text-bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge text-bg-secondary">
                                                {{ $hr->status_perusahaan }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="badge text-bg-warning">
                                            {{ $hr->status_persetujuan_hr }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.hr-approvals.show', $hr->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">

                                        <i class="bi bi-check-circle fs-2 d-block mb-2 t1-empty-icon"></i>

                                        <span class="fw-semibold d-block">
                                            Semua pendaftaran sudah ditinjau
                                        </span>

                                        <span class="text-muted small">
                                            Tidak ada akun HR yang menunggu persetujuan.
                                        </span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            @if ($pendingHrs->hasPages())
                <div class="card-footer">
                    {{ $pendingHrs->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>

    </div>
@endsection
