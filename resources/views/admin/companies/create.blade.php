<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Perusahaan</title>
</head>

<body>

    <h1>Tambah Perusahaan</h1>

    <form method="POST" action="{{ route('admin.companies.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.companies._form', ['company' => null])

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.companies.index') }}">Batal</a>
    </form>

</body>

</html>