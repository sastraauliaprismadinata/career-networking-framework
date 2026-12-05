@extends('layouts.app')

@section('title', 'Dashboard HR')

@section('content')
    @if (!$company)
        <div class="alert alert-warning">Data perusahaan untuk akun ini belum ditemukan. Hubungi Admin.</div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-building fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Perusahaan</div>
                            <div class="fs-5 fw-semibold">{{ $company->nama_perusahaan }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-patch-check fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Status Perusahaan</div>
                            <span class="badge {{ $company->status_perusahaan === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $company->status_perusahaan === 'Active' ? 'Aktif' : 'Belum Aktif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-mortarboard fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Kandidat Open to Opportunities</div>
                            <div class="fs-3 fw-semibold">{{ $mahasiswaTersedia }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profil Perusahaan</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nama</dt>
                    <dd class="col-sm-9">{{ $company->nama_perusahaan }}</dd>
                    <dt class="col-sm-3">Industri</dt>
                    <dd class="col-sm-9">{{ $company->industri ?? '-' }}</dd>
                    <dt class="col-sm-3">Kota</dt>
                    <dd class="col-sm-9 mb-0">{{ $company->lokasi_kota ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    @endif
@endsection
