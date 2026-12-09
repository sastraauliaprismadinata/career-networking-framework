<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Keahlian</title>
</head>

<body>

    <h1>Edit Keahlian</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.skills.update', $skill->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Keahlian</label>
            <input type="text" name="nama_skill" value="{{ old('nama_skill', $skill->nama_skill) }}" maxlength="80"
                required>
        </div>

        <div>
            <label>Kategori Teknis</label>
            <input type="text" name="kategori_teknis" value="{{ old('kategori_teknis', $skill->kategori_teknis) }}"
                maxlength="60">
        </div>

        <div>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>

    <p>
        <a href="{{ route('skills.index') }}">
            Kembali ke Daftar Keahlian
        </a>
    </p>

</body>

</html>
