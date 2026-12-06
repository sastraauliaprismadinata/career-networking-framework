<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usulan Keahlian</title>
</head>

<body>

    <h1>Usulan Keahlian Baru</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h2>Ajukan Keahlian</h2>

    <form method="POST" action="{{ route('student.skill-suggestions.store') }}">
        @csrf

        <div>
            <label>Nama Keahlian</label>
            <input type="text" name="nama_skill" value="{{ old('nama_skill') }}" maxlength="80" required>
        </div>

        <div>
            <label>Kategori Teknis</label>
            <input type="text" name="kategori_teknis" value="{{ old('kategori_teknis') }}" maxlength="60" required>
        </div>

        <div>
            <label>Alasan Pengajuan</label>
            <textarea name="alasan">{{ old('alasan') }}</textarea>
        </div>

        <button type="submit">Kirim Usulan</button>
    </form>

    <h2>Riwayat Usulan Saya</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Keahlian</th>
                <th>Kategori Teknis</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($suggestions as $suggestion)
                <tr>
                    <td>
                        {{ $suggestions->firstItem() + $loop->index }}
                    </td>
                    <td>{{ $suggestion->nama_skill }}</td>
                    <td>{{ $suggestion->kategori_teknis }}</td>
                    <td>{{ $suggestion->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        Belum ada usulan keahlian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $suggestions->links() }}

    <p>
        <a href="{{ route('skills.index') }}">
            Kembali ke Daftar Keahlian
        </a>
    </p>

</body>

</html>
