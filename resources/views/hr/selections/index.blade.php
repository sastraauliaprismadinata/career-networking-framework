@extends('layouts.app')

@section('title', 'Pencatatan Hasil Seleksi Magang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.invitations.index') }}">Undangan Wawancara</a></li>
    <li class="breadcrumb-item active" aria-current="page">Hasil Akhir Seleksi</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Pencatatan Hasil Seleksi Magang</h1>
            <p class="text-muted mb-0">
                Tetapkan keputusan akhir seleksi kandidat (Accepted atau Rejected) setelah proses wawancara selesai.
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
            <h5 class="card-title fw-bold mb-0">Daftar Kandidat Wawancara</h5>
            <span class="badge text-bg-secondary">
                {{ $candidates->count() }} Kandidat
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Kandidat</th>
                            <th>Posisi Magang</th>
                            <th>Jadwal Wawancara</th>
                            <th>Status Undangan</th>
                            <th>Hasil Akhir</th>
                            <th style="width: 30%;">Keputusan HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidates as $item)
                            @php
                                $statusBadge = $item->status_undangan === 'Offer Accepted'
                                    ? 'text-bg-success'
                                    : 'text-bg-secondary';

                                $hasilBadge = match ($item->hasil_akhir) {
                                    'Accepted' => 'text-bg-success',
                                    'Rejected' => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->nama_mahasiswa }}</div>
                                    <small class="text-muted">Angkatan {{ $item->angkatan }} &bull; {{ $item->email_mahasiswa }}</small>
                                </td>
                                <td>{{ $item->posisi_magang }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->jadwal_wawancara)->format('d M Y, H:i') }} WIB</td>
                                <td>
                                    <span class="badge {{ $statusBadge }}">
                                        {{ $item->status_undangan }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $hasilBadge }}">{{ $item->hasil_akhir }}</span>
                                </td>
                                <td>
                                    @if (
                                        $item->hasil_akhir === 'Pending' &&
                                            !in_array($item->status_undangan, ['Declined', 'Berakhir', 'Closed by Candidate']))
                                        <form action="{{ route('hr.selections.decide', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <input
                                                    type="text"
                                                    name="pesan_hr"
                                                    class="form-control form-control-sm"
                                                    placeholder="Pesan/evaluasi akhir (opsional)"
                                                >
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button
                                                    type="submit"
                                                    name="hasil_akhir"
                                                    value="Accepted"
                                                    class="btn btn-sm btn-primary w-50"
                                                >
                                                    Accept (Lolos)
                                                </button>
                                                <button
                                                    type="submit"
                                                    name="hasil_akhir"
                                                    value="Rejected"
                                                    class="btn btn-sm btn-danger w-50"
                                                    onclick="return confirm('Tetapkan hasil kandidat ini sebagai Rejected?')"
                                                >
                                                    Reject
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <small class="text-muted">
                                            Diputuskan:
                                            <strong>{{ $item->decided_at ? \Carbon\Carbon::parse($item->decided_at)->format('d M Y, H:i') : '-' }}</strong><br>
                                            Pesan: {{ $item->pesan_hr ?? '-' }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data kandidat wawancara.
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