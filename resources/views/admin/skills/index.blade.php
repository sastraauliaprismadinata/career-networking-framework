@extends('layouts.app')

@section('title', 'Master Keahlian')

@section('content')
@php
    $role = strtolower(auth()->user()?->role?->nama_role ?? '');
    $isAdmin = $role === 'admin';
    $isStudent = $role === 'student';
@endphp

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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" action="{{ route('skills.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search', request('q')) }}"
                   class="form-control" placeholder="Cari nama keahlian atau kategori...">
            <button class="btn btn-outline-primary" type="submit" title="Cari">
                <i class="bi bi-search"></i>
            </button>
            @if (request('search') || request('q'))
                <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="d-flex gap-2">
            @if ($isStudent)
                <a href="{{ route('student.skill-suggestions.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-lightbulb"></i> Usulkan Keahlian
                </a>
            @endif

            @if ($isAdmin)
                <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Keahlian
                </a>
            @endif
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama Keahlian</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        @if ($isAdmin)
                            <th style="width: 140px" class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($skills as $skill)
                        <tr>
                            <td>{{ method_exists($skills, 'firstItem') ? $skills->firstItem() + $loop->index : $loop->iteration }}</td>
                            <td class="fw-medium">{{ $skill->nama_skill ?? $skill->name }}</td>
                            <td>
                                @if ($skill->kategori ?? $skill->category)
                                    <span class="badge text-bg-secondary">{{ $skill->kategori ?? $skill->category }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $skill->deskripsi ?? $skill->description ?? '-' }}</td>

                            @if ($isAdmin)
                                <td class="text-center">
                                    <a href="{{ route('admin.skills.edit', $skill->id) }}"
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.skills.destroy', $skill->id) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-center text-muted py-4">
                                Data keahlian tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($skills, 'hasPages') && $skills->hasPages())
        <div class="card-footer">
            {{ $skills->links() }}
        </div>
    @endif
</div>
@endsection
