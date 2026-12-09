@extends('layouts.app')

@section('title', 'Master Perusahaan')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->role?->nama_role === 'Admin';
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
        <form method="GET" action="{{ route('admin.companies.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $keyword ?? request('q') }}"
                   class="form-control" placeholder="Cari nama, industri, atau kota...">
            <button class="btn btn-outline-primary" type="submit" title="Cari">
                <i class="bi bi-search"></i>
            </button>
            @if (!empty($keyword ?? request('q')))
                <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        @if ($isAdmin)
            <a href="{{ route('admin.companies.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Perusahaan
            </a>
        @endif
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th style="width: 70px">Logo</th>
                        <th>Nama Perusahaan</th>
                        <th>Industri</th>
                        <th>Kota</th>
                        <th>Website</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Jumlah HR</th>
                        @if ($isAdmin)
                            <th style="width: 140px" class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td>{{ $companies->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                         alt="Logo {{ $company->nama_perusahaan }}"
                                         class="rounded border object-fit-contain"
                                         width="42" height="42">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $company->nama_perusahaan }}</td>
                            <td>{{ $company->industri }}</td>
                            <td>{{ $company->lokasi_kota ?? '-' }}</td>
                            <td>
                                @if ($company->website)
                                    <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-secondary">{{ $company->status_perusahaan }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-info">{{ $company->hr_profiles_count }} HR</span>
                            </td>

                            @if ($isAdmin)
                                <td class="text-center">
                                    <a href="{{ route('admin.companies.edit', $company->id) }}"
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.companies.destroy', $company->id) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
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
                            <td colspan="{{ $isAdmin ? 9 : 8 }}" class="text-center text-muted py-4">
                                Tidak ada perusahaan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($companies->hasPages())
        <div class="card-footer">
            {{ $companies->links() }}
        </div>
    @endif
</div>
@endsection
