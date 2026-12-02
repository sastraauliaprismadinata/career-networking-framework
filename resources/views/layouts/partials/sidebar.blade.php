{{--
    SEMENTARA: cara membaca role belum final (menunggu Authentication & RBAC dari Person 3).
    Ganti baris $role di bawah setelah auth jadi. Baris yang sama juga ada di navbar.blade.php.

    SEMENTARA: URL menu di bawah (admin/..., hr/..., mahasiswa/...) adalah placeholder.
    Sesuaikan dengan route yang sebenarnya. Pola di request()->is() harus sama dengan URL di href.
--}}
@php
    $role = 'admin'; // TODO: ganti dengan role user yang sedang login ('admin', 'hr', atau 'student')

    // Tujuan klik logo "UNAIR Talent IT" = dashboard milik role tersebut
    $dashboardUrl = [
        'admin'   => '/admin/dashboard',
        'hr'      => '/hr/dashboard',
        'student' => '/mahasiswa/dashboard',
    ][$role] ?? '/';
@endphp

<aside class="app-sidebar shadow">

    <div class="sidebar-brand">
        <a href="{{ $dashboardUrl }}" class="brand-link">
            <span class="brand-text">UNAIR Talent IT</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                {{-- ========================= ADMIN ========================= --}}
                @if ($role === 'admin')

                    <li class="nav-item">
                        <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>

                    {{-- Grup: MASTER DATA --}}
                    <li class="nav-item {{ request()->is('admin/master-keahlian*', 'admin/kategori-pengalaman*', 'admin/master-perusahaan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-database"></i>
                            <p>MASTER DATA <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/admin/master-keahlian" class="nav-link {{ request()->is('admin/master-keahlian*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tools"></i><p>Master Keahlian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/admin/kategori-pengalaman" class="nav-link {{ request()->is('admin/kategori-pengalaman*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tags"></i><p>Kategori Pengalaman</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/admin/master-perusahaan" class="nav-link {{ request()->is('admin/master-perusahaan*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-building"></i><p>Master Perusahaan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: MANAJEMEN --}}
                    <li class="nav-item {{ request()->is('admin/akun-user*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-gear"></i>
                            <p>MANAJEMEN <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/admin/akun-user" class="nav-link {{ request()->is('admin/akun-user*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-person-gear"></i><p>Manajemen Akun User</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                {{-- ========================= HR ========================= --}}
                @elseif ($role === 'hr')

                    <li class="nav-item">
                        <a href="/hr/dashboard" class="nav-link {{ request()->is('hr/dashboard*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard HR</p>
                        </a>
                    </li>

                    {{-- Grup: DATA PERUSAHAAN --}}
                    <li class="nav-item {{ request()->is('hr/profil-perusahaan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-building"></i>
                            <p>DATA PERUSAHAAN <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/hr/profil-perusahaan" class="nav-link {{ request()->is('hr/profil-perusahaan*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-building-gear"></i><p>Profil Perusahaan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: REFERENSI --}}
                    <li class="nav-item {{ request()->is('hr/referensi-keahlian*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>REFERENSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/hr/referensi-keahlian" class="nav-link {{ request()->is('hr/referensi-keahlian*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-list-check"></i><p>Daftar Keahlian &amp; Kategori</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: KANDIDAT --}}
                    <li class="nav-item {{ request()->is('hr/kandidat*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>KANDIDAT <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/hr/kandidat" class="nav-link {{ request()->is('hr/kandidat*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-search"></i><p>Cari &amp; Kelola Kandidat</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: WAWANCARA --}}
                    <li class="nav-item {{ request()->is('hr/undangan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-calendar-event"></i>
                            <p>WAWANCARA <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/hr/undangan" class="nav-link {{ request()->is('hr/undangan*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-send"></i><p>Undangan Wawancara</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                {{-- ========================= MAHASISWA ========================= --}}
                @elseif ($role === 'student')

                    <li class="nav-item">
                        <a href="/mahasiswa/dashboard" class="nav-link {{ request()->is('mahasiswa/dashboard*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Mahasiswa</p>
                        </a>
                    </li>

                    {{-- Grup: PORTOFOLIO --}}
                    <li class="nav-item {{ request()->is('mahasiswa/portofolio*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-folder"></i>
                            <p>PORTOFOLIO <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/mahasiswa/portofolio" class="nav-link {{ request()->is('mahasiswa/portofolio*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-briefcase"></i><p>Portofolio &amp; Skill Saya</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: REFERENSI --}}
                    <li class="nav-item {{ request()->is('mahasiswa/referensi-keahlian*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>REFERENSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/mahasiswa/referensi-keahlian" class="nav-link {{ request()->is('mahasiswa/referensi-keahlian*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-journal-code"></i><p>Referensi Keahlian IT</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: UNDANGAN --}}
                    <li class="nav-item {{ request()->is('mahasiswa/undangan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-envelope"></i>
                            <p>UNDANGAN <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/mahasiswa/undangan" class="nav-link {{ request()->is('mahasiswa/undangan*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-inbox"></i><p>Undangan Masuk</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: SELEKSI --}}
                    <li class="nav-item {{ request()->is('mahasiswa/hasil-seleksi*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>SELEKSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/mahasiswa/hasil-seleksi" class="nav-link {{ request()->is('mahasiswa/hasil-seleksi*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-clock-history"></i><p>Riwayat Hasil Seleksi</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                @endif

            </ul>
        </nav>
    </div>
</aside>
