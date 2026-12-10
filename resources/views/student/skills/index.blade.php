@extends('layouts.app')

@section('title', 'Daftar Keahlian')

@section('content')
    @php
        $keyword = $keyword ?? request('q', '');
        $isStudent = auth()->user()?->role?->nama_role === 'Student';
    @endphp
    <div class="m1-page">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-semibold">
                        <i class="bi bi-book me-2"></i>
                        Daftar Keahlian
                    </h5>
                    <p class="text-muted small mb-0">
                        Jelajahi keahlian yang tersedia pada platform.
                    </p>
                </div>

                @if ($isStudent)
                    <a href="{{ route('student.skill-suggestions.index') }}" class="btn btn-primary">
                        <i class="bi bi-lightbulb"></i>
                        Usulkan Keahlian
                    </a>
                @endif
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('skills.index') }}" class="row g-2 align-items-end mb-3">

                    <div class="col-md-8 col-lg-6">
                        <label for="q" class="form-label">
                            Cari Keahlian
                        </label>

                        <input id="q" type="text" name="q" class="form-control" value="{{ $keyword }}"
                            placeholder="Cari nama atau kategori keahlian...">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                            Reset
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Tidak ada keahlian ditemukan.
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
