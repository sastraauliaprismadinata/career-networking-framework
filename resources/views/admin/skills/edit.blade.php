@extends('layouts.app')

@section('title', 'Edit Keahlian')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="m1-page">
                <div class="card">

                    <div class="card-header">
                        <h5 class="mb-1 fw-semibold">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Data Keahlian
                        </h5>

                        <p class="text-muted small mb-0">
                            Perbarui informasi keahlian yang dipilih.
                        </p>
                    </div>

                    <div class="card-body">

                        <form method="POST" action="{{ route('admin.skills.update', $skill->id) }}">

                            @csrf
                            @method('PUT')

                            {{-- NAMA KEAHLIAN --}}
                            <div class="mb-3">
                                <label for="nama_skill" class="form-label">
                                    Nama Keahlian
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="nama_skill" name="nama_skill"
                                    value="{{ old('nama_skill', $skill->nama_skill) }}" maxlength="80"
                                    class="form-control @error('nama_skill') is-invalid @enderror" required>

                                @error('nama_skill')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- KATEGORI TEKNIS --}}
                            <div class="mb-4">
                                <label for="kategori_teknis" class="form-label">
                                    Kategori Teknis
                                </label>

                                <input type="text" id="kategori_teknis" name="kategori_teknis"
                                    value="{{ old('kategori_teknis', $skill->kategori_teknis) }}" maxlength="60"
                                    class="form-control @error('kategori_teknis') is-invalid @enderror">

                                @error('kategori_teknis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i>
                                    Simpan Perubahan
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    @endsection
