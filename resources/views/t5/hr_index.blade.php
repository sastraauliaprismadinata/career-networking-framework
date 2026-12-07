@extends('layouts.app')

@section('title', 'Pencatatan Hasil Seleksi Magang')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <p class="text-muted mb-0">
                Tetapkan keputusan akhir seleksi kandidat (Accepted atau Rejected) setelah proses wawancara selesai.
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
                <h5 class="card-title fw-bold mb-0">Daftar Kandidat Wawancara</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Kandidat</th>
                            <th>Posisi Magang</th>
                            <th>Jadwal Wawancara</th>
                            <th>Status Undangan</th>
                            <th>Hasil Akhir</th>
                            <th style="width: 30%">Keputusan HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidates as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nama_mahasiswa }}</strong> (Angkatan {{ $item->angkatan }})<br>
                                    <small class="text-muted">{{ $item->email_mahasiswa }}</small>
                                </td>
                                <td>{{ $item->posisi_magang }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->jadwal_wawancara)->format('d M Y, H:i') }} WIB</td>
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
                                <td>
                                    @if (
                                        $item->hasil_akhir === 'Pending' &&
                                            !in_array($item->status_undangan, ['Declined', 'Berakhir', 'Closed by Candidate']))
                                        <form action="{{ route('hr.selections.decide', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <input type="text" name="pesan_hr" class="form-control form-control-sm"
                                                    placeholder="Pesan/evaluasi akhir (opsional)">
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="submit" name="hasil_akhir" value="Accepted"
                                                    class="btn btn-sm btn-success w-50">
                                                    Accept (Lolos)
                                                </button>
                                                <button type="submit" name="hasil_akhir" value="Rejected"
                                                    class="btn btn-sm btn-danger w-50"
                                                    onclick="return confirm('Tetapkan hasil kandidat ini sebagai Rejected?')">
                                                    Reject
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <small class="text-muted">
                                            Diputuskan:
                                            {{ $item->decided_at ? \Carbon\Carbon::parse($item->decided_at)->format('d M Y, H:i') : '-' }}<br>
                                            Pesan: {{ $item->pesan_hr ?? '-' }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data kandidat wawancara.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
