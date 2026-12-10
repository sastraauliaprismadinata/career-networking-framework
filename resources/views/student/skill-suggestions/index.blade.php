@extends('layouts.app')

@section('title', 'Usulan Keahlian')

@section('content')
    <div class="m1-page">
        <div class="row g-4">

            {{-- =====================================
         FORM PENGAJUAN
    ===================================== --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-lightbulb me-2"></i>
                            Ajukan Keahlian Baru
                        </h5>

                        <p class="text-muted small mb-0">
                            Usulkan keahlian yang belum tersedia dalam master.
                        </p>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('student.skill-suggestions.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_skill" class="form-label">
                                    Nama Keahlian
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="nama_skill" name="nama_skill" value="{{ old('nama_skill') }}"
                                    class="form-control @error('nama_skill') is-invalid @enderror" maxlength="80"
                                    placeholder="Contoh: Kubernetes" required>

                                @error('nama_skill')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kategori_teknis" class="form-label">
                                    Kategori Teknis
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="kategori_teknis" name="kategori_teknis"
                                    value="{{ old('kategori_teknis') }}"
                                    class="form-control @error('kategori_teknis') is-invalid @enderror" maxlength="60"
                                    placeholder="Contoh: DevOps" required>

                                @error('kategori_teknis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="alasan" class="form-label">
                                    Alasan Pengajuan
                                </label>

                                <textarea id="alasan" name="alasan" rows="4" class="form-control @error('alasan') is-invalid @enderror"
                                    placeholder="Jelaskan alasan mengusulkan keahlian ini...">{{ old('alasan') }}</textarea>

                                @error('alasan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i>
                                    Kirim Usulan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- =====================================
         RIWAYAT USULAN
    ===================================== --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Usulan Saya
                        </h5>

                        <p class="text-muted small mb-0">
                            Pantau status keahlian yang pernah kamu ajukan.
                        </p>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Keahlian</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($suggestions as $suggestion)
                                        <tr>
                                            <td>
                                                {{ $suggestions->firstItem() + $loop->index }}
                                            </td>

                                            <td class="fw-semibold">
                                                {{ $suggestion->nama_skill }}
                                            </td>

                                            <td>
                                                {{ $suggestion->kategori_teknis }}
                                            </td>

                                            <td>
                                                @if ($suggestion->status === 'Approved')
                                                    <span class="badge text-bg-success">
                                                        Approved
                                                    </span>
                                                @elseif ($suggestion->status === 'Rejected')
                                                    <span class="badge text-bg-danger">
                                                        Rejected
                                                    </span>
                                                @else
                                                    <span class="badge text-bg-warning">
                                                        Pending
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                Belum ada usulan keahlian.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if ($suggestions->hasPages())
                        <div class="card-footer">
                            {{ $suggestions->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="mt-3">
            <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Daftar Keahlian
            </a>
        </div>
    @endsection
