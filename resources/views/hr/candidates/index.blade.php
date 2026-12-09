<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Kandidat</title>
</head>
<body>

    <h1>Pencarian Kandidat</h1>

    <form method="GET" action="{{ route('hr.candidates.index') }}">
        <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari nama mahasiswa">

        <select name="skill_id">
            <option value="">-- Semua skill --</option>
            @foreach ($skills as $skill)
                <option value="{{ $skill->id }}" {{ (string) $skillId === (string) $skill->id ? 'selected' : '' }}>
                    {{ $skill->nama_skill }}
                </option>
            @endforeach
        </select>

        <label>
            <input type="checkbox" name="open" value="1" {{ $onlyOpen ? 'checked' : '' }}>
            Hanya Open to Opportunities
        </label>

        <button type="submit">Cari</button>
        <a href="{{ route('hr.candidates.index') }}">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Angkatan</th>
                <th>Skill</th>
                <th>Open to Opportunities</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($candidates as $c)
                <tr>
                    <td>{{ $candidates->firstItem() + $loop->index }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->angkatan }}</td>
                    <td>
                        @php $list = $skillsByStudent->get($c->user_id); @endphp
                        {{ $list ? $list->pluck('nama_skill')->implode(', ') : '-' }}
                    </td>
                    <td>{{ $c->is_available ? 'Ya' : 'Tidak' }}</td>
                    <td>
                        <a href="{{ route('hr.candidates.show', $c->id) }}">Lihat Profil</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada kandidat ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $candidates->links() }}

</body>
</html>