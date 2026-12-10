@extends('layouts.app')

@section('title', 'Review Usulan Keahlian')

@section('content')
    <div class="m1-page">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-semibold">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Review Usulan Keahlian
                    </h5>

                    <p class="text-muted small mb-0">
                        Tinjau usulan keahlian baru dari mahasiswa.
                    </p>
                </div>

                <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Mahasiswa</th>
                                <th>Nama Keahlian</th>
                                <th>Kategori Teknis</th>
                                <th>Alasan Pengajuan</th>
                                <th>Status</th>
                                <th style="min-width: 230px">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($suggestions as $suggestion)
                                <tr>
                                    <td>
                                        {{ $suggestions->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $suggestion->nama_mahasiswa ?? '-' }}
                                    </td>

                                    <td>{{ $suggestion->nama_skill }}</td>

                                    <td>
                                        <span class="badge text-bg-secondary">
                                            {{ $suggestion->kategori_teknis }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $suggestion->alasan ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge text-bg-warning">
                                            {{ $suggestion->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column gap-2">

                                            {{-- APPROVE --}}
                                            <form method="POST"
                                                action="{{ route('admin.skill-suggestions.approve', $suggestion->id) }}"
                                                onsubmit="return confirm('Setujui usulan keahlian ini?')">
                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                                    <i class="bi bi-check-circle"></i>
                                                    Approve
                                                </button>
                                            </form>

                                            {{-- REJECT --}}
                                            <form method="POST"
                                                action="{{ route('admin.skill-suggestions.reject', $suggestion->id) }}"
                                                onsubmit="return confirm('Tolak usulan keahlian ini?')">
                                                @csrf

                                                <label for="catatan_{{ $suggestion->id }}" class="form-label small">
                                                    Catatan Admin (Opsional)
                                                </label>

                                                <textarea id="catatan_{{ $suggestion->id }}" name="catatan_admin" rows="2" maxlength="1000"
                                                    class="form-control form-control-sm mb-2" placeholder="Alasan penolakan..."></textarea>

                                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                                    <i class="bi bi-x-circle"></i>
                                                    Reject
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                                        Tidak ada usulan yang menunggu review.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($suggestions->hasPages())
                <div class="card-footer">
                    {{ $suggestions->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    @endsection
