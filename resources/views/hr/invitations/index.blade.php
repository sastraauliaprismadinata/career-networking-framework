@extends('layouts.app')

@section('title', 'Undangan Wawancara')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.candidates.index') }}">Pencarian Kandidat</a></li>
    <li class="breadcrumb-item active" aria-current="page">Undangan Wawancara</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Undangan Wawancara</h1>
            <p class="text-muted mb-0">
                Pantau status undangan wawancara yang telah dikirim. Untuk mengirim undangan baru, buka profil kandidat lalu klik <strong>"Undang Wawancara"</strong>.
            </p>
        </div>
        <a href="{{ route('hr.candidates.index') }}" class="btn btn-primary">
            <i class="bi bi-search me-1"></i> Cari Kandidat
        </a>
    </div>

    {{-- Alert Notifikasi --}}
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

    {{-- Card Tabel Undangan --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-semibold">Daftar Undangan Wawancara</h5>
            <span class="badge text-bg-secondary">
                {{ $invitations->total() }} Undangan
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Mahasiswa</th>
                            <th>Posisi</th>
                            <th>Jadwal</th>
                            <th>Metode</th>
                            <th>Batas Respons</th>
                            <th>Status</th>
                            <th>Hasil Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invitations as $i)
                            @php
                                $statusLower = strtolower((string) $i->status_undangan);
                                $statusBadge = match (true) {
                                    str_contains($statusLower, 'terima'), str_contains($statusLower, 'setuju'), str_contains($statusLower, 'accept') => 'text-bg-success',
                                    str_contains($statusLower, 'tolak'), str_contains($statusLower, 'batal'), str_contains($statusLower, 'decline'), str_contains($statusLower, 'reject') => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };

                                $hasilLower = strtolower((string) $i->hasil_akhir);
                                $hasilBadge = match (true) {
                                    str_contains($hasilLower, 'diterima'), str_contains($hasilLower, 'lolos'), str_contains($hasilLower, 'accept') => 'text-bg-success',
                                    str_contains($hasilLower, 'ditolak'), str_contains($hasilLower, 'tidak'), str_contains($hasilLower, 'reject') => 'text-bg-danger',
                                    blank($i->hasil_akhir) || str_contains($hasilLower, 'menunggu') || str_contains($hasilLower, 'pending') || str_contains($hasilLower, 'proses') => 'text-bg-warning',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $invitations->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $i->nama_mahasiswa }}</td>
                                <td>{{ $i->posisi_magang }}</td>
                                <td>{{ \Carbon\Carbon::parse($i->jadwal_wawancara)->format('d M Y H:i') }}</td>
                                <td>
                                    <span class="badge text-bg-secondary">{{ $i->metode_wawancara }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($i->batas_respons)->format('d M Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ $statusBadge }}">{{ $i->status_undangan }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $hasilBadge }}">{{ $i->hasil_akhir ?: '-' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada undangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($invitations->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $invitations->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection