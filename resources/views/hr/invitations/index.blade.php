<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Undangan Wawancara</title>
</head>
<body>

    <h1>Undangan Wawancara</h1>

    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    <p>Untuk mengirim undangan, buka profil kandidat lalu klik "Undang Wawancara".</p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th><th>Mahasiswa</th><th>Posisi</th><th>Jadwal</th>
                <th>Metode</th><th>Batas Respons</th><th>Status</th><th>Hasil Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invitations as $i)
                <tr>
                    <td>{{ $invitations->firstItem() + $loop->index }}</td>
                    <td>{{ $i->nama_mahasiswa }}</td>
                    <td>{{ $i->posisi_magang }}</td>
                    <td>{{ \Carbon\Carbon::parse($i->jadwal_wawancara)->format('d M Y H:i') }}</td>
                    <td>{{ $i->metode_wawancara }}</td>
                    <td>{{ \Carbon\Carbon::parse($i->batas_respons)->format('d M Y H:i') }}</td>
                    <td>{{ $i->status_undangan }}</td>
                    <td>{{ $i->hasil_akhir }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada undangan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $invitations->links() }}

</body>
</html>