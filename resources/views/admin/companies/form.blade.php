
<div class="mb-3">
    <label for="nama_perusahaan" class="form-label">
        Nama Perusahaan <span class="text-danger">*</span>
    </label>
    <input type="text" name="nama_perusahaan" id="nama_perusahaan"
           maxlength="150"
           class="form-control @error('nama_perusahaan') is-invalid @enderror"
           value="{{ old('nama_perusahaan', $company?->nama_perusahaan) }}">

    @error('nama_perusahaan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="industri" class="form-label">
        Industri <span class="text-danger">*</span>
    </label>
    <input type="text" name="industri" id="industri"
           maxlength="100"
           class="form-control @error('industri') is-invalid @enderror"
           value="{{ old('industri', $company?->industri) }}">

    @error('industri')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="lokasi_kota" class="form-label">Kota</label>
    <input type="text" name="lokasi_kota" id="lokasi_kota"
           maxlength="100"
           class="form-control @error('lokasi_kota') is-invalid @enderror"
           value="{{ old('lokasi_kota', $company?->lokasi_kota) }}">

    @error('lokasi_kota')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $company?->deskripsi) }}</textarea>

    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="website" class="form-label">Website</label>
    <input type="text" name="website" id="website"
           maxlength="255"
           class="form-control @error('website') is-invalid @enderror"
           value="{{ old('website', $company?->website) }}"
           placeholder="https://contoh.com">

    @error('website')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea name="alamat" id="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $company?->alamat) }}</textarea>

    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status_perusahaan" class="form-label">
        Status <span class="text-danger">*</span>
    </label>

    <select name="status_perusahaan" id="status_perusahaan"
            class="form-select @error('status_perusahaan') is-invalid @enderror">
        <option value="">-- Pilih Status --</option>

        @foreach (\App\Models\Company::STATUS_OPTIONS as $status)
            <option value="{{ $status }}"
                {{ old('status_perusahaan', $company?->status_perusahaan ?? 'Active') === $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>

    @error('status_perusahaan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
