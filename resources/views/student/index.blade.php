@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    @if (!$profile)
        <div class="alert alert-warning">Profil mahasiswa untuk akun ini belum ditemukan. Hubungi Admin.</div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-calendar3 fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Angkatan</div>
                            <div class="fs-3 fw-semibold">{{ $profile->angkatan }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-toggle-on fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Open to Opportunities</div>
                            <span class="badge {{ $profile->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $profile->is_available ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-card-text fs-1 me-3"></i>
                        <div>
                            <div class="text-muted small">Bio</div>
                            <span class="badge {{ $profile->bio ? 'text-bg-success' : 'text-bg-warning' }}">
                                {{ $profile->bio ? 'Sudah diisi' : 'Belum diisi' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profil Saya</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nama</dt>
                    <dd class="col-sm-9">{{ Auth::user()->name }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ Auth::user()->email }}</dd>
                    <dt class="col-sm-3">Bio</dt>
                    <dd class="col-sm-9 mb-0">{{ $profile->bio ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    @endif
@endsection
