<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perusahaan</title>
</head>

<body>

    <h1>Edit Perusahaan</h1>

    <form method="POST" action="{{ route('admin.companies.update', $company->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.companies._form', ['company' => $company])

        <button type="submit">Perbarui</button>
        <a href="{{ route('admin.companies.index') }}">Batal</a>
    </form>

</body>

</html>