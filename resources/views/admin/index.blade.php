@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        @foreach ($stats as [$label, $value, $icon])
            <div class="col-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi {{ $icon }} fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="fs-3 fw-semibold">{{ $value }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Ringkasan undangan wawancara --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Hasil Seleksi</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            @foreach (['Pending', 'Accepted', 'Rejected'] as $hasil)
                                <tr>
                                    <td>{{ $hasil }}</td>
                                    <td class="text-end fw-semibold">{{ $hasilSeleksi[$hasil] ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Status Undangan</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            @forelse ($statusUndangan as $row)
                                <tr>
                                    <td>{{ $row->status_undangan }}</td>
                                    <td class="text-end fw-semibold">{{ $row->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-muted py-3">Belum ada undangan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Pendaftar HR yang menunggu persetujuan --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Pendaftar HR Menunggu Persetujuan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Perusahaan</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hrPending as $hr)
                            <tr>
                                <td>{{ $hr->name }}</td>
                                <td>{{ $hr->email }}</td>
                                <td>{{ $hr->nama_perusahaan }}</td>
                                <td>{{ \Carbon\Carbon::parse($hr->created_at)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Tidak ada pendaftar HR yang menunggu persetujuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
