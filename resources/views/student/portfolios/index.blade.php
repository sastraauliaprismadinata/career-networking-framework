@extends('layouts.app')

@section('title', 'Portofolio & Skill Saya')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari judul...">
            <select name="kategori" class="form-select" style="width: auto">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->nama_kategori }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
            @if (request('search') || request('kategori'))
                <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('mahasiswa.portofolio.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Portofolio
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Skill</th>
                        <th class="text-center">Lampiran</th>
                        <th style="width: 130px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($portfolios as $p)
                        <tr>
                            <td>{{ $portfolios->firstItem() + $loop->index }}</td>
                            <td>{{ $p->judul }}</td>
                            <td>{{ $p->category->nama_kategori ?? '-' }}</td>
                            <td>{{ $p->tahun ?? '-' }}</td>
                            <td>
                                @forelse ($p->skills as $s)
                                    <span class="badge text-bg-info">{{ $s->nama_skill }}</span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td class="text-center">{{ $p->attachments_count }}</td>
                            <td class="text-center">
                                <a href="{{ route('mahasiswa.portofolio.edit', $p) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('mahasiswa.portofolio.destroy', $p) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Hapus portofolio ini beserta lampirannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada portofolio.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer">
        {{ $portfolios->links() }}
    </div>
</div>
@endsection
