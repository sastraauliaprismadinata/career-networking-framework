<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Usulan Keahlian</title>
</head>

<body>

    <h1>Review Usulan Keahlian</h1>

    <p>Daftar usulan keahlian yang menunggu persetujuan Admin.</p>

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

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Mahasiswa</th>
                <th>Nama Keahlian</th>
                <th>Kategori Teknis</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($suggestions as $suggestion)
                <tr>
                    <td>
                        {{ $suggestions->firstItem() + $loop->index }}
                    </td>

                    <td>{{ $suggestion->nama_mahasiswa }}</td>

                    <td>{{ $suggestion->nama_skill }}</td>

                    <td>{{ $suggestion->kategori_teknis }}</td>

                    <td>{{ $suggestion->alasan ?? '-' }}</td>

                    <td>{{ $suggestion->status }}</td>

                    <td>
                        <!-- APPROVE -->
                        <form method="POST" action="{{ route('admin.skill-suggestions.approve', $suggestion->id) }}"
                            onsubmit="return confirm('Setujui usulan keahlian ini?')">
                            @csrf

                            <button type="submit">
                                Approve
                            </button>
                        </form>

                        <!-- REJECT -->
                        <form method="POST" action="{{ route('admin.skill-suggestions.reject', $suggestion->id) }}"
                            onsubmit="return confirm('Tolak usulan keahlian ini?')">
                            @csrf

                            <div>
                                <label>Catatan Admin (Opsional)</label>
                                <textarea name="catatan_admin"></textarea>
                            </div>

                            <button type="submit">
                                Reject
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Tidak ada usulan keahlian yang menunggu persetujuan.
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
