@extends('layouts.app')

@section('title', 'Undangan Wawancara & Penjadwalan')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <p class="text-muted mb-0">
                Kelola respons undangan wawancara masuk dan ajukan perubahan jadwal (maksimal 2 kali per undangan).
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

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @forelse ($invitations as $inv)
            @php
                $riwayatReschedule = $reschedules->get($inv->id, collect());
                $jumlahReschedule = $riwayatReschedule->count();
                $reschedulePertama = $riwayatReschedule->first();

                // Aturan bisnis: Boleh reschedule jika belum berakhir/ditolak, kuota < 2,
                // dan jika sudah 1x, pengajuan ke-1 harus berstatus Rejected
                $bisaReschedule =
                    !in_array($inv->status_undangan, ['Berakhir', 'Declined']) &&
                    ($jumlahReschedule === 0 ||
                        ($jumlahReschedule === 1 && $reschedulePertama->status_reschedule === 'Rejected'));
            @endphp

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title fw-bold mb-0">{{ $inv->posisi_magang }} — {{ $inv->nama_perusahaan }}</h5>
                        <small class="text-muted">Pengundang: {{ $inv->nama_hr }}</small>
                    </div>
                    <div>
                        @php
                            $badgeClass = match ($inv->status_undangan) {
                                'Accepted' => 'bg-success',
                                'Declined', 'Berakhir' => 'bg-danger',
                                'Reschedule Requested' => 'bg-info text-dark',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $inv->status_undangan }}</span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Jadwal Wawancara:</strong>
                                {{ \Carbon\Carbon::parse($inv->jadwal_wawancara)->format('d M Y, H:i') }} WIB</p>
                            <p class="mb-1"><strong>Metode:</strong> {{ $inv->metode_wawancara }}</p>
                            <p class="mb-1"><strong>Lokasi / Link Meeting:</strong> {{ $inv->lokasi_atau_link ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Batas Respons:</strong>
                                {{ \Carbon\Carbon::parse($inv->batas_respons)->format('d M Y, H:i') }} WIB</p>
                            <p class="mb-1"><strong>Pesan HR:</strong> {{ $inv->pesan_hr ?? '-' }}</p>
                            @if ($inv->catatan_mahasiswa)
                                <p class="mb-1"><strong>Catatan Anda:</strong> {{ $inv->catatan_mahasiswa }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($riwayatReschedule->isNotEmpty())
                        <div class="mb-3">
                            <h6 class="fw-bold">Riwayat Pengajuan Reschedule ({{ $jumlahReschedule }}/2):</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Pengajuan Ke-</th>
                                            <th>Jadwal Usulan</th>
                                            <th>Alasan Mahasiswa</th>
                                            <th>Status</th>
                                            <th>Catatan HR</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($riwayatReschedule as $res)
                                            <tr>
                                                <td>{{ $res->urutan_pengajuan }}</td>
                                                <td>{{ \Carbon\Carbon::parse($res->jadwal_usulan)->format('d M Y, H:i') }}
                                                </td>
                                                <td>{{ $res->catatan_mahasiswa ?? '-' }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $res->status_reschedule === 'Approved' ? 'bg-success' : ($res->status_reschedule === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                        {{ $res->status_reschedule }}
                                                    </span>
                                                </td>
                                                <td>{{ $res->catatan_hr ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if (in_array($inv->status_undangan, ['Pending', 'Menunggu Respons']))
                        <hr>
                        <form action="{{ route('invitations.respond', $inv->id) }}" method="POST"
                            class="row g-2 align-items-end mb-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label">Catatan Balasan (Opsional)</label>
                                <input type="text" name="catatan_mahasiswa" class="form-control"
                                    placeholder="Contoh: Siap hadir sesuai jadwal">
                            </div>
                            <div class="col-md-6 d-flex gap-2">
                                <button type="submit" name="status_undangan" value="Accepted" class="btn btn-success">
                                    Terima Undangan
                                </button>
                                <button type="submit" name="status_undangan" value="Declined" class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menolak undangan wawancara ini?')">
                                    Tolak Undangan
                                </button>
                            </div>
                        </form>
                    @endif

                    @if ($bisaReschedule)
                        <div class="bg-light p-3 rounded border">
                            <h6 class="fw-bold mb-2">Ajukan Perubahan Jadwal (Pengajuan ke-{{ $jumlahReschedule + 1 }} dari
                                2)</h6>
                            <form action="{{ route('invitations.reschedule', $inv->id) }}" method="POST"
                                class="row g-2 align-items-end">
                                @csrf
                                <div class="col-md-4">
                                    <label class="form-label">Jadwal Usulan Baru</label>
                                    <input type="datetime-local" name="jadwal_usulan" class="form-control" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Alasan Reschedule</label>
                                    <input type="text" name="catatan_mahasiswa" class="form-control"
                                        placeholder="Contoh: Jadwal bentrok dengan ujian praktikum" required>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">Kirim Usulan Jadwal</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center text-muted py-4">
                    Belum ada undangan wawancara masuk.
                </div>
            </div>
        @endforelse
    </div>
@endsection
