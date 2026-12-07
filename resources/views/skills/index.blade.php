<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Keahlian</title>
</head>

<body>

    <h1>Daftar Keahlian</h1>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @auth
        @if (auth()->user()->role?->nama_role === 'Admin')
            <p>
                <a href="{{ route('admin.skills.create') }}">
                    Tambah Keahlian
                </a>
            </p>
            <p>
                <a href="{{ route('admin.skill-suggestions.index') }}">
                    Review Usulan Keahlian
                </a>
            </p>
        @endif
    @endauth

    <p>Daftar keahlian yang tersedia pada platform.</p>

    <!-- FORM PENCARIAN -->
    <form method="GET" action="{{ route('skills.index') }}">
        <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari keahlian...">

        <button type="submit">Cari</button>

        <a href="{{ route('skills.index') }}">Reset</a>
    </form>

    <br>

    <!-- TABEL SKILL -->
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Keahlian</th>
                <th>Kategori Teknis</th>
                @auth
                    @if (auth()->user()->role?->nama_role === 'Admin')
                        <th>Aksi</th>
                    @endif
                @endauth
            </tr>
        </thead>

        <tbody>
            @forelse ($skills as $skill)
                <tr>
                    <td>
                        {{ $skills->firstItem() + $loop->index }}
                    </td>

                    <td>{{ $skill->nama_skill }}</td>

                    <td>{{ $skill->kategori_teknis ?? '-' }}</td>

                    @auth
                        @if (auth()->user()->role?->nama_role === 'Admin')
                            <td>
                                <a href="{{ route('admin.skills.edit', $skill->id) }}">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('admin.skills.destroy', $skill->id) }}"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        @endif
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->check() && auth()->user()->role?->nama_role === 'Admin' ? 4 : 3 }}">
                        Tidak ada keahlian ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- PAGINATION -->
    {{ $skills->links() }}

</body>

</html>
