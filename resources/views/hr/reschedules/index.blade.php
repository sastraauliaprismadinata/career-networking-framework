@extends('layouts.app')

@section('title', 'Peninjauan Reschedule Wawancara')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.invitations.index') }}">Undangan Wawancara</a></li>
    <li class="breadcrumb-item active" aria-current="page">Peninjauan Reschedule</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Peninjauan Reschedule Wawancara</h1>
            <p class="text-muted mb-0">
                Tinjau permintaan perubahan jadwal wawancara dari kandidat. Penolakan pada pengajuan ke-2 otomatis
                mengakhiri undangan.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-bold mb-0">Daftar Pengajuan Perubahan Jadwal (Reschedule)</h5>
            <span class="badge text-bg-secondary">
                {{ $reschedules->count() }} Pengajuan
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Kandidat &amp; Posisi</th>
                            <th class="text-center">Pengajuan</th>
                            <th>Jadwal Awal</th>
                            <th>Jadwal Usulan</th>
                            <th>Alasan Mahasiswa</th>
                            <th>Status</th>
                            <th style="width: 28%;">Aksi Keputusan HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reschedules as $item)
                            @php
                                $statusBadge = match ($item->status_reschedule) {
                                    'Approved' => 'text-bg-success',
                                    'Rejected' => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->nama_mahasiswa }}</div>
                                    <small class="text-muted">{{ $item->posisi_magang }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-secondary">Ke-{{ $item->urutan_pengajuan }} / 2</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->jadwal_awal)->format('d M Y, H:i') }}</td>
                                <td class="fw-bold" style="color: var(--sage-500);">
                                    {{ \Carbon\Carbon::parse($item->jadwal_usulan)->format('d M Y, H:i') }}
                                </td>
                                <td>{{ $item->catatan_mahasiswa ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $statusBadge }}">
                                        {{ $item->status_reschedule }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->status_reschedule === 'Pending')
                                        <form action="{{ route('reschedules.review', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <input
                                                    type="text"
                                                    name="catatan_hr"
                                                    class="form-control form-control-sm"
                                                    placeholder="Catatan HR (opsional)"
                                                >
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button
                                                    type="submit"
                                                    name="status_reschedule"
                                                    value="Approved"
                                                    class="btn btn-sm btn-primary w-50"
                                                >
                                                    Approve
                                                </button>
                                                <button
                                                    type="submit"
                                                    name="status_reschedule"
                                                    value="Rejected"
                                                    class="btn btn-sm btn-danger w-50"
                                                    onclick="return confirm('Tolak usulan jadwal ini?')"
                                                >
                                                    Reject
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <small class="text-muted">
                                            Catatan: {{ $item->catatan_hr ?? '-' }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada pengajuan reschedule dari kandidat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection