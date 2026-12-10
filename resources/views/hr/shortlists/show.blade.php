@extends('layouts.app')

@section('title', 'Shortlist Kandidat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.shortlists.index') }}">Shortlist Kandidat</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $list->nama_shortlist }}</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">{{ $list->nama_shortlist }}</h1>
            <p class="text-muted mb-0">{{ $list->deskripsi ?? '-' }}</p>
        </div>
        <a href="{{ route('hr.shortlists.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar shortlist
        </a>
    </div>

    {{-- Alert Notifikasi --}}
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

    {{-- Card Tabel Kandidat dalam Shortlist --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-semibold">Kandidat Terdaftar</h5>
            <span class="badge text-bg-secondary">
                {{ $candidates->count() }} Kandidat
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama</th>
                            <th>Angkatan</th>
                            <th>Catatan HR</th>
                            <th style="width: 260px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidates as $c)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $c->name }}</td>
                                <td>{{ $c->angkatan }}</td>
                                <td>{{ $c->catatan_hr ?? '-' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('hr.candidates.show', $c->student_id) }}" class="btn btn-sm btn-outline-secondary">
                                            Lihat Profil
                                        </a>
                                        <a
                                            href="{{ route('hr.invitations.create', ['student_id' => $c->student_id, 'candidate_shortlist_id' => $c->candidate_shortlist_id]) }}"
                                            class="btn btn-sm btn-primary"
                                        >
                                            Undang
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('hr.shortlists.candidates.remove', [$list->id, $c->student_id]) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus dari daftar?')"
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
                                    Belum ada kandidat di daftar ini.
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