@extends('layouts.app')

@section('title', 'Detail Pendaftaran HR')

@section('content')
    <div class="t1-page">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <div>
                <h5 class="fw-semibold mb-1">
                    Detail Pendaftaran HR
                </h5>

                <p class="text-muted small mb-0">
                    Periksa informasi pendaftar sebelum memberikan keputusan.
                </p>
            </div>

            <a href="{{ route('admin.hr-approvals.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

        </div>

        <div class="row g-3">

            {{-- ================================= --}}
            {{-- INFORMASI AKUN --}}
            {{-- ================================= --}}

            <div class="col-lg-5">
                <div class="card h-100">

                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-person-vcard me-2"></i>
                            Informasi Akun
                        </h5>
                        <p class="text-muted small mb-0">
                            Data akun HR yang mengajukan pendaftaran.
                        </p>
                    </div>

                    <div class="card-body">

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Nama HR
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->name }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Email
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->email }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Status Akun
                            </span>
                            <span>
                                @if ($hr->status_akun === 'Active')
                                    <span class="badge text-bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        {{ $hr->status_akun }}
                                    </span>
                                @endif
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Status Persetujuan
                            </span>
                            <span>
                                <span class="badge text-bg-warning">
                                    {{ $hr->status_persetujuan_hr }}
                                </span>
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Tanggal Pendaftaran
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->created_at }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ================================= --}}
            {{-- INFORMASI PERUSAHAAN --}}
            {{-- ================================= --}}

            <div class="col-lg-7">
                <div class="card h-100">

                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-building me-2"></i>
                            Informasi Perusahaan
                        </h5>

                        <p class="text-muted small mb-0">
                            Data perusahaan yang terhubung dengan akun HR.
                        </p>
                    </div>

                    <div class="card-body">

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Nama Perusahaan
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->nama_perusahaan }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Industri
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->industri }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Kota
                            </span>
                            <span class="t1-detail-value">
                                {{ $hr->lokasi_kota ?? '-' }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Deskripsi Perusahaan
                            </span>
                            <span class="t1-detail-value t1-long-text">
                                {{ $hr->deskripsi ?? '-' }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Website
                            </span>
                            <span class="t1-detail-value">
                                @if ($hr->website)
                                    <a href="{{ $hr->website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $hr->website }}
                                    </a>
                                @else
                                    -
                                @endif
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Alamat
                            </span>
                            <span class="t1-detail-value t1-long-text">
                                {{ $hr->alamat ?? '-' }}
                            </span>
                        </div>

                        <div class="t1-detail-item">
                            <span class="t1-detail-label">
                                Status Perusahaan
                            </span>
                            <span>
                                @if ($hr->status_perusahaan === 'Active')
                                    <span class="badge text-bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        {{ $hr->status_perusahaan }}
                                    </span>
                                @endif
                            </span>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- ================================= --}}
        {{-- KEPUTUSAN ADMIN --}}
        {{-- ================================= --}}

        <div class="card mt-3">

            <div class="card-header">
                <h5 class="mb-1 fw-semibold">
                    <i class="bi bi-shield-check me-2"></i>
                    Keputusan Admin
                </h5>

                <p class="text-muted small mb-0">
                    Setujui atau tolak pendaftaran setelah memeriksa data akun dan perusahaan.
                </p>
            </div>

            <div class="card-body">

                {{-- PERUSAHAAN INACTIVE --}}
                @if ($hr->status_perusahaan === 'Inactive')
                    <div class="t1-verification-notice mb-4">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle fs-5"></i>

                            <div>
                                <strong>
                                    Perusahaan memerlukan verifikasi
                                </strong>

                                <p class="mb-0 mt-1">
                                    Status perusahaan masih Inactive.
                                    Pastikan perusahaan ini valid dan bukan
                                    perusahaan lama yang sengaja dinonaktifkan.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row g-3">

                    {{-- APPROVE --}}
                    <div class="col-md-6">
                        <div class="t1-decision-box h-100">

                            <h6 class="fw-semibold mb-2">
                                <i class="bi bi-check-circle me-1"></i>
                                Setujui Pendaftaran
                            </h6>

                            <p class="text-muted small">
                                Menyetujui pendaftaran dan mengaktifkan akun HR
                                sesuai aturan verifikasi perusahaan.
                            </p>

                            <form method="POST" action="{{ route('admin.hr-approvals.approve', $hr->id) }}"
                                onsubmit="return confirm('Yakin ingin menyetujui pendaftaran HR ini?')">
                                @csrf

                                @if ($hr->status_perusahaan === 'Inactive')
                                    <div class="form-check mb-3">
                                        <input type="checkbox" name="verify_company" value="1" id="verify_company"
                                            class="form-check-input @error('verify_company') is-invalid @enderror" required>

                                        <label for="verify_company" class="form-check-label">
                                            Saya sudah memverifikasi
                                            perusahaan ini.
                                        </label>
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-lg me-1"></i>
                                    Approve HR
                                </button>
                            </form>

                        </div>
                    </div>

                    {{-- REJECT --}}
                    <div class="col-md-6">
                        <div class="t1-decision-box h-100">

                            <h6 class="fw-semibold mb-2">
                                <i class="bi bi-x-circle me-1"></i>
                                Tolak Pendaftaran
                            </h6>

                            <p class="text-muted small">
                                Menolak pendaftaran HR. Akun tetap Inactive
                                dan status perusahaan tidak diubah.
                            </p>

                            <form method="POST" action="{{ route('admin.hr-approvals.reject', $hr->id) }}"
                                onsubmit="return confirm('Yakin ingin menolak pendaftaran HR ini?')">
                                @csrf

                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-x-lg me-1"></i>
                                    Reject HR
                                </button>
                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
