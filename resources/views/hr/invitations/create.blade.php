@extends('layouts.app')

@section('title', 'Undang Wawancara')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('hr.candidates.index') }}">Pencarian Kandidat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('hr.candidates.show', $student->id) }}">{{ $student->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Undang Wawancara</li>
@endsection

@section('content')
<div class="m1-page container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h3 mb-1" style="color: var(--sage-900); font-weight: 700;">Undang Wawancara</h1>
            <p class="text-muted mb-0">Kirim undangan wawancara magang untuk <strong>{{ $student->name }}</strong>.</p>
        </div>
        <a href="{{ route('hr.candidates.show', $student->id) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke profil
        </a>
    </div>

    {{-- Error Session & Validasi --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0 fw-semibold">Form Undangan Wawancara — {{ $student->name }}</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.invitations.store') }}">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="hidden" name="candidate_shortlist_id" value="{{ $candidateShortlistId }}">

                        <div class="mb-3">
                            <label for="posisi_magang" class="form-label">Posisi Magang *</label>
                            <input
                                type="text"
                                id="posisi_magang"
                                name="posisi_magang"
                                maxlength="100"
                                value="{{ old('posisi_magang') }}"
                                class="form-control @error('posisi_magang') is-invalid @enderror"
                                placeholder="Contoh: Backend Developer Intern"
                            >
                            @error('posisi_magang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="jadwal_wawancara" class="form-label">Jadwal Wawancara *</label>
                                <input
                                    type="datetime-local"
                                    id="jadwal_wawancara"
                                    name="jadwal_wawancara"
                                    value="{{ old('jadwal_wawancara') }}"
                                    class="form-control @error('jadwal_wawancara') is-invalid @enderror"
                                >
                                @error('jadwal_wawancara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="metode_wawancara" class="form-label">Metode *</label>
                                <select
                                    id="metode_wawancara"
                                    name="metode_wawancara"
                                    class="form-select @error('metode_wawancara') is-invalid @enderror"
                                >
                                    <option value="">-- Pilih metode --</option>
                                    @foreach (['Online', 'Offline'] as $m)
                                        <option value="{{ $m }}" {{ old('metode_wawancara') === $m ? 'selected' : '' }}>
                                            {{ $m }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('metode_wawancara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="lokasi_atau_link" class="form-label">Link Meeting (online) atau Lokasi (offline) *</label>
                            <input
                                type="text"
                                id="lokasi_atau_link"
                                name="lokasi_atau_link"
                                maxlength="500"
                                value="{{ old('lokasi_atau_link') }}"
                                class="form-control @error('lokasi_atau_link') is-invalid @enderror"
                                placeholder="Contoh: https://meet.google.com/... atau Gedung Fakultas Sains dan Teknologi UNAIR"
                            >
                            @error('lokasi_atau_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="batas_respons" class="form-label">Batas Respons *</label>
                            <input
                                type="datetime-local"
                                id="batas_respons"
                                name="batas_respons"
                                value="{{ old('batas_respons') }}"
                                class="form-control @error('batas_respons') is-invalid @enderror"
                            >
                            @error('batas_respons')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pesan_hr" class="form-label">Pesan HR</label>
                            <textarea
                                id="pesan_hr"
                                name="pesan_hr"
                                rows="4"
                                class="form-control @error('pesan_hr') is-invalid @enderror"
                                placeholder="Tuliskan catatan atau instruksi tambahan untuk kandidat (opsional)"
                            >{{ old('pesan_hr') }}</textarea>
                            @error('pesan_hr')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i> Kirim Undangan
                            </button>
                            <a href="{{ route('hr.candidates.show', $student->id) }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection