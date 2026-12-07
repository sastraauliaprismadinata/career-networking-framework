@extends('layouts.app')

@section('title', 'Hasil Seleksi & Pilihan Magang')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <p class="text-muted mb-0">
                Pantau hasil akhir seleksi magang Anda. Anda hanya dapat memilih <strong>satu perusahaan</strong> untuk
                menjalani magang.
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

        @if ($selectedOffer)
            <div class="alert alert-info border-info">
                <strong>Status Magang Terkunci:</strong> Anda telah memilih menjalani magang di
                <strong>{{ $selectedOffer->nama_perusahaan }}</strong> (Posisi:
                <strong>{{ $selectedOffer->posisi_magang }}</strong>).
                Seluruh tawaran lain otomatis ditutup dan status <em>Open to Opportunities</em> Anda dinonaktifkan.
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="card-title fw-bold mb-0">Daftar Hasil Seleksi Magang</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Perusahaan & Industri</th>
                            <th>Posisi Magang</th>
                            <th>Status Proses</th>
                            <th>Hasil Seleksi</th>
                            <th>Pesan HR</th>
                            <th>Aksi Pilihan Magang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nama_perusahaan }}</strong><br>
                                    <small class="text-muted">{{ $item->industri }} • HR: {{ $item->nama_hr }}</small>
                                </td>
                                <td>{{ $item->posisi_magang }}</td>
                                <td>
                                    <span
                                        class="badge {{ $item->status_undangan === 'Offer Accepted' ? 'bg-primary' : 'bg-secondary' }}">
                                        {{ $item->status_undangan }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $hasilBadge = match ($item->hasil_akhir) {
                                            'Accepted' => 'bg-success',
                                            'Rejected' => 'bg-danger',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $hasilBadge }}">{{ $item->hasil_akhir }}</span>
                                </td>
                                <td>{{ $item->pesan_hr ?? '-' }}</td>
                                <td>
                                    @if ($item->status_undangan === 'Offer Accepted')
                                        <span class="badge bg-primary">Pilihan Magang Aktif</span>
                                    @elseif ($item->hasil_akhir === 'Accepted' && !$selectedOffer && $item->status_undangan !== 'Closed by Candidate')
                                        <form action="{{ route('student.selections.accept', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('Pilih {{ $item->nama_perusahaan }} sebagai tempat magang? Semua tawaran dari perusahaan lain akan otomatis ditutup.')">
                                                Pilih Perusahaan Ini
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data hasil seleksi magang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
