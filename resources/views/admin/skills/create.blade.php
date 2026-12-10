@extends('layouts.app')

@section('title', 'Tambah Keahlian')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="m1-page">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-plus-circle me-2"></i>
                            Tambah Keahlian Baru
                        </h5>
                        <p class="text-muted small mb-0">
                            Tambahkan keahlian ke dalam master data platform.
                        </p>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.skills.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_skill" class="form-label">
                                    Nama Keahlian
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="nama_skill" name="nama_skill" value="{{ old('nama_skill') }}"
                                    class="form-control @error('nama_skill') is-invalid @enderror" maxlength="80"
                                    placeholder="Contoh: Laravel" required>

                                @error('nama_skill')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-text">
                                    Maksimal 80 karakter. Nama keahlian tidak boleh duplikat.
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="kategori_teknis" class="form-label">
                                    Kategori Teknis
                                </label>

                                <input type="text" id="kategori_teknis" name="kategori_teknis"
                                    value="{{ old('kategori_teknis') }}"
                                    class="form-control @error('kategori_teknis') is-invalid @enderror" maxlength="60"
                                    placeholder="Contoh: Web Development">

                                @error('kategori_teknis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-text">
                                    Opsional, maksimal 60 karakter.
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i>
                                    Simpan Keahlian
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    @endsection
