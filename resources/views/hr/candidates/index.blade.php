@extends('layouts.app')

@section('title', 'Pencarian Kandidat')

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Pencarian Kandidat</h1>
            <p class="text-muted mb-0">Filter kandidat mahasiswa berdasarkan nama, keahlian, dan status ketersediaan.</p>
        </div>
    </div>

    {{-- Card Filter Pencarian --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0 fw-semibold">Filter Kandidat</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.candidates.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="q" class="form-label">Nama Mahasiswa</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $keyword }}"
                        class="form-control"
                        placeholder="Cari nama mahasiswa"
                    >
                </div>

                <div class="col-md-4">
                    <label for="skill_id" class="form-label">Keahlian (Skill)</label>
                    <select id="skill_id" name="skill_id" class="form-select">
                        <option value="">-- Semua skill --</option>
                        @foreach ($skills as $skill)
                            <option value="{{ $skill->id }}" {{ (string) $skillId === (string) $skill->id ? 'selected' : '' }}>
                                {{ $skill->nama_skill }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <div class="form-check mb-2">
                        <input
                            type="checkbox"
                            id="open"
                            name="open"
                            value="1"
                            class="form-check-input"
                            {{ $onlyOpen ? 'checked' : '' }}
                        >
                        <label for="open" class="form-check-label">
                            Hanya Open to Opportunities
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="{{ route('hr.candidates.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Card Tabel Hasil Kandidat --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-semibold">Daftar Kandidat</h5>
            <span class="badge text-bg-secondary">
                {{ $candidates->total() }} Kandidat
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
                            <th>Skill</th>
                            <th>Open to Opportunities</th>
                            <th style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidates as $c)
                            <tr>
                                <td>{{ $candidates->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $c->name }}</td>
                                <td>{{ $c->angkatan }}</td>
                                <td>
                                    @php $list = $skillsByStudent->get($c->user_id); @endphp
                                    @if ($list && $list->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($list as $s)
                                                <span class="badge text-bg-secondary">{{ $s->nama_skill }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($c->is_available)
                                        <span class="badge text-bg-success">Ya</span>
                                    @else
                                        <span class="badge text-bg-secondary">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('hr.candidates.show', $c->id) }}" class="btn btn-sm btn-outline-primary">
                                        Lihat Profil
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada kandidat ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($candidates->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $candidates->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection