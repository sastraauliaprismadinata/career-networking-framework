@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <p class="text-muted mb-0">
                Ringkasan penguasaan keahlian mahasiswa dan progres seleksi magang per perusahaan.
            </p>
        </div>

        {{-- TABEL 1: REKAP TALENTA PER KEAHLIAN --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title fw-bold mb-0">1. Rekapitulasi Talenta Mahasiswa per Keahlian</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Keahlian</th>
                            <th>Kategori Teknis</th>
                            <th class="text-center">Jumlah Mahasiswa</th>
                            <th class="text-center">Total Portofolio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($skillReport as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->nama_skill }}</td>
                                <td>{{ $row->kategori_teknis ?? '-' }}</td>
                                <td class="text-center">{{ $row->total_students }}</td>
                                <td class="text-center">{{ $row->total_portfolios }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data keahlian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TABEL 2: REKAP REKRUTMEN PER PERUSAHAAN --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title fw-bold mb-0">
                    2. Rekapitulasi Rekrutmen {{ $isHr ? '(Perusahaan Anda)' : 'Seluruh Perusahaan' }}
                </h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Perusahaan</th>
                            <th>Industri</th>
                            <th class="text-center">Undangan Terkirim</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Accepted</th>
                            <th class="text-center">Rejected</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recruitmentReport as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->nama_perusahaan }}</td>
                                <td>{{ $row->industri ?? '-' }}</td>
                                <td class="text-center">{{ $row->total_invited }}</td>
                                <td class="text-center text-warning">{{ $row->total_pending }}</td>
                                <td class="text-center text-success fw-bold">{{ $row->total_accepted }}</td>
                                <td class="text-center text-danger">{{ $row->total_rejected }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data rekrutmen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
