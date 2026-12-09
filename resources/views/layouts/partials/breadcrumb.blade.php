{{-- Breadcrumb. Isi diisi oleh halaman lewat @section('breadcrumb').
     Item "Beranda" ditambahkan otomatis. --}}
@php
    $role = strtolower(Auth::user()?->role?->nama_role ?? '');
    $homeRoute = [
        'admin'   => 'admin.dashboard',
        'hr'      => 'hr.dashboard',
        'student' => 'student.dashboard',
    ][$role] ?? null;
    $homeUrl = ($homeRoute && Route::has($homeRoute)) ? route($homeRoute) : url('/');
@endphp

<nav aria-label="breadcrumb">
    <ol class="breadcrumb float-sm-end">
        <li class="breadcrumb-item">
            <a href="{{ $homeUrl }}"><i class="bi bi-house-door"></i> Beranda</a>
        </li>
        @yield('breadcrumb')
    </ol>
</nav>
