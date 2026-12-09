<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $list->nama_shortlist }}</title>
</head>
<body>

    <p><a href="{{ route('hr.shortlists.index') }}">&larr; Kembali ke daftar shortlist</a></p>

    <h1>{{ $list->nama_shortlist }}</h1>
    <p>{{ $list->deskripsi ?? '-' }}</p>

    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr><th>No.</th><th>Nama</th><th>Angkatan</th><th>Catatan HR</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($candidates as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->angkatan }}</td>
                    <td>{{ $c->catatan_hr ?? '-' }}</td>
                    <td>
                        <a href="{{ route('hr.candidates.show', $c->student_id) }}">Lihat Profil</a>
                        <a href="{{ route('hr.invitations.create', ['student_id' => $c->student_id, 'candidate_shortlist_id' => $c->candidate_shortlist_id]) }}">Undang</a>
                        <form method="POST"
                              action="{{ route('hr.shortlists.candidates.remove', [$list->id, $c->student_id]) }}"
                              style="display:inline" onsubmit="return confirm('Hapus dari daftar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada kandidat di daftar ini.</td></tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>