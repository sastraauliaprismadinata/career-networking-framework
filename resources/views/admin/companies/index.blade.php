<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Perusahaan</title>
</head>

<body>

    @php
        $isAdmin = auth()->check() && auth()->user()->role?->nama_role === 'Admin';
    @endphp

    <h1>Daftar Perusahaan</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if ($isAdmin)
        <p>
            <a href="{{ route('admin.companies.create') }}">Tambah Perusahaan</a>
        </p>
    @endif

    <p>Daftar perusahaan yang terdaftar pada platform.</p>

    <!-- FORM PENCARIAN -->
    <form method="GET" action="{{ route('admin.companies.index') }}">
        <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari nama, industri, atau kota...">
        <button type="submit">Cari</button>
        <a href="{{ route('admin.companies.index') }}">Reset</a>
    </form>

    <br>

    <!-- TABEL PERUSAHAAN -->
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Logo</th>
                <th>Nama Perusahaan</th>
                <th>Industri</th>
                <th>Kota</th>
                <th>Website</th>
                <th>Status</th>
                <th>Jumlah HR</th>
                @if ($isAdmin)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($companies as $company)
                <tr>
                    <td>{{ $companies->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($company->logo)
                            <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" width="50">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $company->nama_perusahaan }}</td>
                    <td>{{ $company->industri }}</td>
                    <td>{{ $company->lokasi_kota ?? '-' }}</td>
                    <td>
                        @if ($company->website)
                            <a href="{{ $company->website }}" target="_blank" rel="noopener">
                                {{ $company->website }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $company->status_perusahaan }}</td>
                    <td>{{ $company->hr_profiles_count }}</td>

                    @if ($isAdmin)
                        <td>
                            <a href="{{ route('admin.companies.edit', $company->id) }}">Edit</a>

                            <form method="POST" action="{{ route('admin.companies.destroy', $company->id) }}"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 9 : 8 }}">Tidak ada perusahaan ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- PAGINATION -->
    {{ $companies->links() }}

</body>

</html>