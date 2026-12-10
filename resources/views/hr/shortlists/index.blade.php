@extends('layouts.app')

@section('title', 'Shortlist Kandidat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.candidates.index') }}">Pencarian Kandidat</a></li>
    <li class="breadcrumb-item active" aria-current="page">Shortlist Kandidat</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Shortlist Kandidat</h1>
            <p class="text-muted mb-0">Kelola daftar shortlist untuk mengelompokkan kandidat mahasiswa pilihan.</p>
        </div>
    </div>

    {{-- Alert Notifikasi & Validasi --}}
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
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Card Form Buat Daftar Baru --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0 fw-semibold">Buat Daftar Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('hr.shortlists.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label for="nama_shortlist" class="form-label">Nama Daftar</label>
                    <input
                        type="text"
                        id="nama_shortlist"
                        name="nama_shortlist"
                        maxlength="100"
                        value="{{ old('nama_shortlist') }}"
                        class="form-control @error('nama_shortlist') is-invalid @enderror"
                        placeholder="Nama daftar"
                    >
                    @error('nama_shortlist')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <input
                        type="text"
                        id="deskripsi"
                        name="deskripsi"
                        value="{{ old('deskripsi') }}"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Deskripsi (opsional)"
                    >
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Buat
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Card Tabel Daftar Shortlist --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-semibold">Daftar Shortlist</h5>
            <span class="badge text-bg-secondary">
                {{ $lists->count() }} Daftar
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Daftar</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Kandidat</th>
                            <th style="width: 190px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lists as $l)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $l->nama_shortlist }}</td>
                                <td>{{ $l->deskripsi ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge text-bg-secondary">{{ $l->jumlah_kandidat }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('hr.shortlists.show', $l->id) }}" class="btn btn-sm btn-outline-primary">
                                            Buka
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('hr.shortlists.destroy', $l->id) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus daftar ini beserta isinya?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada daftar shortlist.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection