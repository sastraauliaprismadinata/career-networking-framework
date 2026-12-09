<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Shortlist</title>
</head>
<body>

    <h1>Shortlist</h1>

    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

    <h3>Buat Daftar Baru</h3>
    <form method="POST" action="{{ route('hr.shortlists.store') }}">
        @csrf
        <input type="text" name="nama_shortlist" maxlength="100" value="{{ old('nama_shortlist') }}" placeholder="Nama daftar">
        <input type="text" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi (opsional)">
        <button type="submit">Buat</button>
    </form>

    <br>

    <table border="1" cellpadding="8">
        <thead>
            <tr><th>No.</th><th>Nama Daftar</th><th>Deskripsi</th><th>Jumlah Kandidat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($lists as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $l->nama_shortlist }}</td>
                    <td>{{ $l->deskripsi ?? '-' }}</td>
                    <td>{{ $l->jumlah_kandidat }}</td>
                    <td>
                        <a href="{{ route('hr.shortlists.show', $l->id) }}">Buka</a>
                        <form method="POST" action="{{ route('hr.shortlists.destroy', $l->id) }}" style="display:inline"
                              onsubmit="return confirm('Hapus daftar ini beserta isinya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada daftar shortlist.</td></tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>