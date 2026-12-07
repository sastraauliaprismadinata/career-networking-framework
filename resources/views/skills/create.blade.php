<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Keahlian</title>
</head>

<body>

    <h1>Tambah Keahlian</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.skills.store') }}">
        @csrf

        <div>
            <label>Nama Keahlian</label>
            <input type="text" name="nama_skill" value="{{ old('nama_skill') }}" maxlength="80" required>
        </div>

        <div>
            <label>Kategori Teknis</label>
            <input type="text" name="kategori_teknis" value="{{ old('kategori_teknis') }}" maxlength="60">
        </div>

        <div>
            <button type="submit">Simpan</button>
        </div>
    </form>

    <p>
        <a href="{{ route('skills.index') }}">
            Kembali ke Daftar Keahlian
        </a>
    </p>

</body>

</html>
