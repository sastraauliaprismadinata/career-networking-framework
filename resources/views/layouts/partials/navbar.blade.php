{{--
    SEMENTARA: cara membaca role belum final (menunggu Authentication & RBAC dari Person 3).
    Ganti baris $role di bawah setelah auth jadi. Baris yang sama juga ada di sidebar.blade.php.
--}}
@php
    $role = 'admin'; // TODO: ganti dengan role user yang sedang login ('admin', 'hr', atau 'student')

    $roleLabels = [
        'admin'   => 'ADMIN',
        'hr'      => 'HR',
        'student' => 'MAHASISWA',
    ];
@endphp

<nav class="app-header navbar navbar-expand">
    <div class="container-fluid">

        {{-- Kiri: tombol buka/tutup sidebar --}}
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list fs-5"></i>
                </a>
            </li>
        </ul>

        {{-- Kanan: info user dan menu --}}
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button">
                    <i class="bi bi-person-circle me-1"></i>
                    <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                    <span class="badge text-bg-dark ms-1">{{ $roleLabels[$role] ?? strtoupper($role) }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/profil">
                            <i class="bi bi-person me-2"></i>Profil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>

    </div>
</nav>
