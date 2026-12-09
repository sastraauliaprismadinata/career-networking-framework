@extends('layouts.app')

@section('title', 'Review Usulan Keahlian')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="fw-semibold">Daftar Usulan Keahlian</span>
            <small class="text-muted d-block">Usulan keahlian yang menunggu persetujuan Admin.</small>
        </div>

        <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Keahlian
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Mahasiswa</th>
                        <th>Nama Keahlian</th>
                        <th>Kategori Teknis</th>
                        <th>Alasan</th>
                        <th class="text-center">Status</th>
                        <th style="width: 260px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suggestions as $suggestion)
                        <tr>
                            <td>{{ $suggestions->firstItem() + $loop->index }}</td>
                            <td class="fw-medium">{{ $suggestion->nama_mahasiswa }}</td>
                            <td>{{ $suggestion->nama_skill }}</td>
                            <td>
                                <span class="badge text-bg-secondary">{{ $suggestion->kategori_teknis }}</span>
                            </td>
                            <td>{{ $suggestion->alasan ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-info">{{ $suggestion->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-2">
                                    {{-- APPROVE --}}
                                    <form method="POST"
                                          action="{{ route('admin.skill-suggestions.approve', $suggestion->id) }}"
                                          onsubmit="return confirm('Setujui usulan keahlian ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary w-100">
                                            <i class="bi bi-check-lg"></i> Approve
                                        </button>
                                    </form>

                                    {{-- REJECT --}}
                                    <form method="POST"
                                          action="{{ route('admin.skill-suggestions.reject', $suggestion->id) }}"
                                          onsubmit="return confirm('Tolak usulan keahlian ini?')">
                                        @csrf
                                        <div class="mb-2">
                                            <label class="form-label small mb-1">Catatan Admin (Opsional)</label>
                                            <textarea name="catatan_admin" rows="2"
                                                      class="form-control form-control-sm"
                                                      placeholder="Tulis alasan penolakan jika ada...">{{ old('catatan_admin') }}</textarea>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                            <i class="bi bi-x-lg"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada usulan keahlian yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($suggestions->hasPages())
        <div class="card-footer">
            {{ $suggestions->links() }}
        </div>
    @endif
</div>
@endsection
