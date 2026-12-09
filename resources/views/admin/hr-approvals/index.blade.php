@extends('layouts.app')

@section('title', 'Persetujuan HR')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="fw-semibold">Daftar Pendaftaran HR</span>
            <small class="text-muted d-block">Daftar akun HR yang menunggu persetujuan Admin.</small>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama HR</th>
                        <th>Email</th>
                        <th>Perusahaan</th>
                        <th class="text-center">Status Perusahaan</th>
                        <th class="text-center">Status Persetujuan</th>
                        <th style="width: 130px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingHrs as $hr)
                        <tr>
                            <td>{{ $pendingHrs->firstItem() + $loop->index }}</td>
                            <td class="fw-medium">{{ $hr->name }}</td>
                            <td>{{ $hr->email }}</td>
                            <td>{{ $hr->nama_perusahaan }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-secondary">{{ $hr->status_perusahaan }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-info">{{ $hr->status_persetujuan_hr }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.hr-approvals.show', $hr->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada pendaftaran HR yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pendingHrs->hasPages())
        <div class="card-footer">
            {{ $pendingHrs->links() }}
        </div>
    @endif
</div>
@endsection
