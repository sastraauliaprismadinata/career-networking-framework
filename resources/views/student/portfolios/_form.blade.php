@php
    $selectedSkills = old('skill_ids', isset($portfolio) ? $portfolio->skills->pluck('id')->all() : []);
@endphp

<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Judul <span class="text-danger">*</span></label>
        <input type="text" name="judul" maxlength="150"
               value="{{ old('judul', $portfolio->judul ?? '') }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun"
               value="{{ old('tahun', $portfolio->tahun ?? '') }}"
               class="form-control @error('tahun') is-invalid @enderror">
        @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Kategori Pengalaman <span class="text-danger">*</span></label>
    <select name="experience_category_id"
            class="form-select @error('experience_category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}"
                @selected(old('experience_category_id', $portfolio->experience_category_id ?? '') == $c->id)>
                {{ $c->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('experience_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $portfolio->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- Skill --}}
<div class="mb-4">
    <label class="form-label">Skill yang digunakan</label>
    <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
        <div class="row">
            @forelse ($skills as $s)
                <div class="col-md-4 col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="skill_ids[]"
                               id="skill{{ $s->id }}" value="{{ $s->id }}"
                               @checked(in_array($s->id, $selectedSkills))>
                        <label class="form-check-label" for="skill{{ $s->id }}">{{ $s->nama_skill }}</label>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada skill di master.</p>
            @endforelse
        </div>
    </div>
    @error('skill_ids.*') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

{{-- Lampiran yang sudah ada (edit) --}}
@if (isset($portfolio) && $portfolio->attachments->isNotEmpty())
    <div class="mb-4">
        <label class="form-label">Lampiran saat ini</label>
        <ul class="list-group">
            @foreach ($portfolio->attachments as $att)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        @if ($att->tipe_lampiran === 'file')
                            <i class="bi bi-file-earmark me-1"></i>
                            <a href="{{ Storage::disk('public')->url($att->path_file) }}" target="_blank">{{ $att->nama_file }}</a>
                        @else
                            <i class="bi bi-link-45deg me-1"></i>
                            <a href="{{ $att->url }}" target="_blank" rel="noopener">{{ $att->nama_file }}</a>
                        @endif
                    </span>
                    <span class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="hapus_lampiran[]"
                               id="hapus{{ $att->id }}" value="{{ $att->id }}">
                        <label class="form-check-label text-danger" for="hapus{{ $att->id }}">Hapus</label>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Lampiran baru --}}
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label mb-0">Tambah lampiran (PDF/gambar atau tautan GitHub/deployed link)</label>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddRow">
            <i class="bi bi-plus-lg"></i> Tambah
        </button>
    </div>
    @error('lampiran.*.nama_file') <div class="text-danger small">{{ $message }}</div> @enderror
    @error('lampiran.*.url') <div class="text-danger small">{{ $message }}</div> @enderror
    @error('lampiran.*.file') <div class="text-danger small">{{ $message }}</div> @enderror
    <div id="lampiranRows"></div>
</div>

@push('scripts')
<script>
    (function () {
        const container = document.getElementById('lampiranRows');
        const oldRows = @json(old('lampiran', []));
        let idx = 0;

        function addRow(data = {}) {
            const i = idx++;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-start mb-2 lampiran-row';
            row.innerHTML = `
                <div class="col-md-2">
                    <select name="lampiran[${i}][tipe]" class="form-select tipe">
                        <option value="link">Tautan</option>
                        <option value="file">File</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="lampiran[${i}][nama_file]" class="form-control nama" placeholder="Nama lampiran" maxlength="255">
                </div>
                <div class="col-md-6">
                    <input type="url" name="lampiran[${i}][url]" class="form-control url-input" placeholder="https://github.com/...">
                    <input type="file" name="lampiran[${i}][file]" class="form-control file-input d-none" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-outline-danger w-100 btn-remove"><i class="bi bi-x-lg"></i></button>
                </div>`;

            const tipe = row.querySelector('.tipe');
            const urlInput = row.querySelector('.url-input');
            const fileInput = row.querySelector('.file-input');

            function toggle() {
                const isFile = tipe.value === 'file';
                urlInput.classList.toggle('d-none', isFile);
                fileInput.classList.toggle('d-none', !isFile);
                urlInput.disabled = isFile;
                fileInput.disabled = !isFile;
            }

            tipe.value = data.tipe || 'link';
            row.querySelector('.nama').value = data.nama_file || '';
            urlInput.value = data.url || '';
            tipe.addEventListener('change', toggle);
            row.querySelector('.btn-remove').addEventListener('click', () => row.remove());
            toggle();

            container.appendChild(row);
        }

        document.getElementById('btnAddRow').addEventListener('click', () => addRow());
        Object.values(oldRows).forEach(r => addRow(r));
    })();
</script>
@endpush
