@extends('layouts.app')

@section('title', 'Master Keahlian')

@section('content')
    @php
        $role = strtolower(auth()->user()?->role?->nama_role ?? '');
        $isAdmin = $role === 'admin';
        $isStudent = $role === 'student';
        $keyword = $keyword ?? request('q', '');
    @endphp
    <div class="m1-page">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h5 class="mb-1 fw-semibold">Daftar Keahlian</h5>
                        <p class="text-muted small mb-0">
                            Kelola keahlian yang tersedia pada platform.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($isStudent)
                            <a href="{{ route('student.skill-suggestions.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-lightbulb"></i>
                                Usulkan Keahlian
                            </a>
                        @endif

                        @if ($isAdmin)
                            <a href="{{ route('admin.skill-suggestions.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-clipboard-check"></i>
                                Review Usulan
                            </a>

                            <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                Tambah Keahlian
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('skills.index') }}" class="row g-2 align-items-end mb-3">

                    <div class="col-md-8 col-lg-6">
                        <label for="q" class="form-label">
                            Cari Keahlian
                        </label>

                        <input type="text" id="q" name="q" class="form-control" value="{{ $keyword }}"
                            placeholder="Cari nama atau kategori keahlian...">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 70px">No.</th>
                                <th>Nama Keahlian</th>
                                <th>Kategori Teknis</th>

                                @if ($isAdmin)
                                    <th class="text-center" style="width: 160px">
                                        Aksi
                                    </th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($skills as $skill)
                                <tr>
                                    <td>
                                        {{ $skills->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $skill->nama_skill }}
                                    </td>

                                    <td>
                                        @if ($skill->kategori_teknis)
                                            <span class="badge text-bg-secondary">
                                                {{ $skill->kategori_teknis }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    @if ($isAdmin)
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="{{ route('admin.skills.edit', $skill->id) }}"
                                                    class="btn btn-sm btn-warning" title="Edit Keahlian">
                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                    action="{{ route('admin.skills.destroy', $skill->id) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        title="Hapus Keahlian">
                                                        <i class="bi bi-trash"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 4 : 3 }}" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Tidak ada data keahlian ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($skills->hasPages())
                <div class="card-footer">
                    {{ $skills->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    @endsection
