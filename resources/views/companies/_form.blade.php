{{-- Form bersama untuk create dan edit. Variabel $company bernilai null saat create. --}}
<p>
    <label>Nama Perusahaan *</label><br>
    <input type="text" name="nama_perusahaan" maxlength="150"
        value="{{ old('nama_perusahaan', $company?->nama_perusahaan) }}">
    @error('nama_perusahaan')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Industri *</label><br>
    <input type="text" name="industri" maxlength="100" value="{{ old('industri', $company?->industri) }}">
    @error('industri')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Kota</label><br>
    <input type="text" name="lokasi_kota" maxlength="100" value="{{ old('lokasi_kota', $company?->lokasi_kota) }}">
    @error('lokasi_kota')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Deskripsi</label><br>
    <textarea name="deskripsi" rows="4" cols="50">{{ old('deskripsi', $company?->deskripsi) }}</textarea>
    @error('deskripsi')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Website</label><br>
    <input type="text" name="website" maxlength="255" placeholder="https://contoh.com"
        value="{{ old('website', $company?->website) }}">
    @error('website')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Alamat</label><br>
    <textarea name="alamat" rows="3" cols="50">{{ old('alamat', $company?->alamat) }}</textarea>
    @error('alamat')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Logo (jpg, png, webp, maks. 2 MB)</label><br>
    @if ($company?->logo)
        <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" width="80"><br>
        <small>Pilih file baru hanya jika ingin mengganti logo.</small><br>
    @endif
    <input type="file" name="logo" accept="image/*">
    @error('logo')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>

<p>
    <label>Status *</label><br>
    <select name="status_perusahaan">
        <option value="">-- Pilih status --</option>
        @foreach (\App\Models\Company::STATUS_OPTIONS as $status)
            <option value="{{ $status }}"
                {{ old('status_perusahaan', $company?->status_perusahaan ?? 'Active') === $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status_perusahaan')
        <br><small style="color:red">{{ $message }}</small>
    @enderror
</p>