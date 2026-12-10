@extends('layouts.app')

@section('title', 'Master Perusahaan')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Perusahaan</h5>

        <a href="{{ route('admin.companies.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Perusahaan
        </a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Logo</th>
                        <th>Nama Perusahaan</th>
                        <th>Industri</th>
                        <th>Kota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                         width="50" height="50"
                                         class="rounded object-fit-contain">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $company->nama_perusahaan }}</td>
                            <td>{{ $company->industri }}</td>
                            <td>{{ $company->lokasi_kota ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $company->status_perusahaan === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $company->status_perusahaan }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.companies.edit', $company->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.companies.destroy', $company->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data perusahaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $companies->links() }}
    </div>
</div>

@endsection
