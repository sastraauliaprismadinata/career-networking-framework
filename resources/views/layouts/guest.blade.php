<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') | UNAIR Talent IT</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/unair.css') }}">
    @stack('styles')
</head>

{{-- Latar penuh satu layar, isi di tengah (horizontal dan vertikal) --}}
<body class="d-flex justify-content-center align-items-center min-vh-100 p-3">

    <div class="card shadow-sm w-100" style="max-width: 420px;">
        <div class="card-header guest-card-header text-center">
            <h4 class="mb-0">UNAIR Talent IT</h4>
        </div>
        <div class="card-body">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
