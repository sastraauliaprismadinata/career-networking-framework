<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan HR</title>
</head>

<body>

    <h1>Daftar Pendaftaran HR</h1>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <p>Daftar akun HR yang menunggu persetujuan Admin.</p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama HR</th>
                <th>Email</th>
                <th>Perusahaan</th>
                <th>Status Perusahaan</th>
                <th>Status Persetujuan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pendingHrs as $hr)
                <tr>
                    <td>{{ $pendingHrs->firstItem() + $loop->index }}</td>
                    <td>{{ $hr->name }}</td>
                    <td>{{ $hr->email }}</td>
                    <td>{{ $hr->nama_perusahaan }}</td>
                    <td>{{ $hr->status_perusahaan }}</td>
                    <td>{{ $hr->status_persetujuan_hr }}</td>
                    <td>
                        <a href="{{ route('admin.hr-approvals.show', $hr->id) }}">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Tidak ada pendaftaran HR yang menunggu persetujuan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $pendingHrs->links() }}

</body>

</html>
