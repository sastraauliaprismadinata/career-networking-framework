@extends('layouts.app')

@section('title', 'Profil Kandidat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.candidates.index') }}">Pencarian Kandidat</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $candidate->name }}</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Profil Kandidat</h1>
            <p class="text-muted mb-0">Detail informasi mahasiswa, shortlist, undangan wawancara, dan portofolio.</p>
        </div>
        <a href="{{ route('hr.candidates.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke pencarian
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

    <div class="row g-4">
        {{-- Kolom Kiri: Info Kandidat & Aksi --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0 fw-semibold">Informasi Kandidat</h5>
                </div>
                <div class="card-body">
                    <h4 class="fw-bold mb-2">{{ $candidate->name }}</h4>

                    <div class="mb-3">
                        @if ($candidate->is_available)
                            <span class="badge text-bg-success">Open to Opportunities</span>
                        @else
                            <span class="badge text-bg-secondary">Tidak Open to Opportunities</span>
                        @endif
                    </div>

                    <div class="mb-2">
                        <small class="text-muted d-block">Angkatan</small>
                        <span class="fw-semibold">{{ $candidate->angkatan }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Bio</small>
                        <span>{{ $candidate->bio ?? '-' }}</span>
                    </div>

                    <div class="d-grid">
                        <a href="{{ route('hr.invitations.create', ['student_id' => $candidate->id]) }}" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Undang Wawancara
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0 fw-semibold">Tambah ke Shortlist</h5>
                </div>
                <div class="card-body">
                    @if ($lists->isNotEmpty())
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($lists as $l)
                                <form method="POST" action="{{ route('hr.shortlists.candidates.add', $l->id) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $candidate->id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        + {{ $l->nama_shortlist }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">
                            Belum ada daftar. <a href="{{ route('hr.shortlists.index') }}">Buat daftar dulu</a>.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Portofolio --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Portofolio</h5>
                    <span class="badge text-bg-secondary">{{ $portfolios->count() }} Item</span>
                </div>
                <div class="card-body">
                    @forelse ($portfolios as $p)
                        @php
                            $skills = $skillsByPortfolio->get($p->id);
                            $attachments = $attachmentsByPortfolio->get($p->id);
                        @endphp

                        <div class="card mb-3 {{ $loop->last ? 'mb-0' : '' }}">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h6 class="mb-0 fw-bold">{{ $p->judul }}</h6>
                                <span class="badge text-bg-secondary">{{ $p->tahun ?? '-' }}</span>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small class="text-muted">Kategori:</small>
                                    <span class="badge text-bg-secondary ms-1">{{ $p->nama_kategori }}</span>
                                </div>

                                <p class="mb-3">{{ $p->deskripsi ?? '-' }}</p>

                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">Skill</small>
                                    @if ($skills && $skills->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($skills as $s)
                                                <span class="badge text-bg-secondary">{{ $s->nama_skill }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>

                                <div>
                                    <small class="text-muted d-block mb-1">Lampiran</small>
                                    @if ($attachments && $attachments->count())
                                        <ul class="list-group list-group-flush">
                                            @foreach ($attachments as $a)
                                                <li class="list-group-item px-0 py-1 border-0">
                                                    <i class="bi bi-paperclip me-1"></i>
                                                    @if ($a->path_file)
                                                        <a href="{{ asset('storage/' . $a->path_file) }}" target="_blank" rel="noopener">
                                                            {{ $a->nama_file ?? 'File' }}
                                                        </a>
                                                    @elseif ($a->url)
                                                        <a href="{{ $a->url }}" target="_blank" rel="noopener">{{ $a->url }}</a>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada portofolio.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection