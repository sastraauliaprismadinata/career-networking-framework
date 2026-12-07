@extends('layouts.app')

@section('title', 'Peninjauan Reschedule Wawancara')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <p class="text-muted mb-0">
                Tinjau permintaan perubahan jadwal wawancara dari kandidat. Penolakan pada pengajuan ke-2 otomatis
                mengakhiri undangan.
            </p>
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
            <div class="card-header">
                <h5 class="card-title fw-bold mb-0">Daftar Pengajuan Perubahan Jadwal (Reschedule)</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Kandidat & Posisi</th>
                            <th>Pengajuan</th>
                            <th>Jadwal Awal</th>
                            <th>Jadwal Usulan</th>
                            <th>Alasan Mahasiswa</th>
                            <th>Status</th>
                            <th style="width: 28%">Aksi Keputusan HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reschedules as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nama_mahasiswa }}</strong><br>
                                    <small class="text-muted">{{ $item->posisi_magang }}</small>
                                </td>
                                <td class="text-center">Ke-{{ $item->urutan_pengajuan }} / 2</td>
                                <td>{{ \Carbon\Carbon::parse($item->jadwal_awal)->format('d M Y, H:i') }}</td>
                                <td class="fw-bold text-primary">
                                    {{ \Carbon\Carbon::parse($item->jadwal_usulan)->format('d M Y, H:i') }}</td>
                                <td>{{ $item->catatan_mahasiswa ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge {{ $item->status_reschedule === 'Approved' ? 'bg-success' : ($item->status_reschedule === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ $item->status_reschedule }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->status_reschedule === 'Pending')
                                        <form action="{{ route('reschedules.review', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <input type="text" name="catatan_hr" class="form-control form-control-sm"
                                                    placeholder="Catatan HR (opsional)">
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="submit" name="status_reschedule" value="Approved"
                                                    class="btn btn-sm btn-success w-50">
                                                    Approve
                                                </button>
                                                <button type="submit" name="status_reschedule" value="Rejected"
                                                    class="btn btn-sm btn-danger w-50"
                                                    onclick="return confirm('Tolak usulan jadwal ini?')">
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
                                <td colspan="7" class="text-center text-muted">Belum ada pengajuan reschedule dari
                                    kandidat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
