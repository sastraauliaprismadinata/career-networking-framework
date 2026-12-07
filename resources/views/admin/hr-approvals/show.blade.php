<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran HR</title>
</head>

<body>

    <h1>Detail Pendaftaran HR</h1>

    <h2>Informasi Akun</h2>

    <p>Nama HR: {{ $hr->name }}</p>
    <p>Email: {{ $hr->email }}</p>
    <p>Status Akun: {{ $hr->status_akun }}</p>
    <p>Status Persetujuan: {{ $hr->status_persetujuan_hr }}</p>
    <p>Tanggal Pendaftaran: {{ $hr->created_at }}</p>

    <h2>Informasi Perusahaan</h2>

    <p>Nama Perusahaan: {{ $hr->nama_perusahaan }}</p>
    <p>Industri: {{ $hr->industri }}</p>
    <p>Kota: {{ $hr->lokasi_kota ?? '-' }}</p>
    <p>Deskripsi: {{ $hr->deskripsi ?? '-' }}</p>
    <p>Website: {{ $hr->website ?? '-' }}</p>
    <p>Alamat: {{ $hr->alamat ?? '-' }}</p>
    <p>Status Perusahaan: {{ $hr->status_perusahaan }}</p>

    <h2>Keputusan Admin</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <!-- FORM APPROVE -->
    <form method="POST" action="{{ route('admin.hr-approvals.approve', $hr->id) }}">
        @csrf

        @if ($hr->status_perusahaan === 'Inactive')
            <p>
                Perusahaan masih Inactive.
                Pastikan perusahaan baru ini benar-benar valid
                dan bukan perusahaan lama yang dinonaktifkan.
            </p>

            <label>
                <input type="checkbox" name="verify_company" value="1" required>
                Saya sudah memverifikasi perusahaan ini.
            </label>
        @endif

        <p>
            <button type="submit">Approve HR</button>
        </p>
    </form>

    <!-- FORM REJECT -->
    <form method="POST" action="{{ route('admin.hr-approvals.reject', $hr->id) }}"
        onsubmit="return confirm('Yakin menolak pendaftaran HR ini?')">
        @csrf

        <button type="submit">Reject HR</button>
    </form>

    <p>
        <a href="{{ route('admin.hr-approvals.index') }}">
            Kembali ke Daftar HR
        </a>
    </p>

</body>

</html>
