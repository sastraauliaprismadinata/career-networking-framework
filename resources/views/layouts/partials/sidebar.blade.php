@php
    $role = strtolower(Auth::user()?->role?->nama_role ?? '');

    // Tujuan klik logo "UNAIR Talent IT" = dashboard milik role tersebut
    $dashboardUrl = [
        'admin'   => route('admin.dashboard'),
        'hr'      => route('hr.dashboard'),
        'student' => route('student.dashboard'),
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
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>

                    {{-- Grup: MASTER DATA --}}
                    <li class="nav-item {{ request()->routeIs('skills.*', 'admin.skills.*', 'admin.kategori-pengalaman.*', 'admin.companies.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-database"></i>
                            <p>MASTER DATA <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('skills.index') }}" class="nav-link {{ request()->routeIs('skills.*', 'admin.skills.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tools"></i><p>Master Keahlian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.kategori-pengalaman.index') }}" class="nav-link {{ request()->routeIs('admin.kategori-pengalaman.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-tags"></i><p>Kategori Pengalaman</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.companies.index') }}" class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-building"></i><p>Master Perusahaan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: VERIFIKASI & USULAN --}}
                    <li class="nav-item {{ request()->routeIs('admin.hr-approvals.*', 'admin.skill-suggestions.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-check2-square"></i>
                            <p>VERIFIKASI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.hr-approvals.index') }}" class="nav-link {{ request()->routeIs('admin.hr-approvals.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-person-check"></i><p>Persetujuan Akun HR</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.skill-suggestions.index') }}" class="nav-link {{ request()->routeIs('admin.skill-suggestions.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-lightbulb"></i><p>Usulan Keahlian</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Laporan --}}
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-bar-graph"></i><p>Laporan</p>
                        </a>
                    </li>

                {{-- ========================= HR ========================= --}}
                @elseif ($role === 'hr')

                    <li class="nav-item">
                        <a href="{{ route('hr.dashboard') }}" class="nav-link {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard HR</p>
                        </a>
                    </li>

                    {{-- Grup: REFERENSI --}}
                    <li class="nav-item {{ request()->routeIs('skills.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>REFERENSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('skills.index') }}" class="nav-link {{ request()->routeIs('skills.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-list-check"></i><p>Daftar Keahlian</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: KANDIDAT --}}
                    <li class="nav-item {{ request()->routeIs('hr.candidates.*', 'hr.shortlists.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>KANDIDAT <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('hr.candidates.index') }}" class="nav-link {{ request()->routeIs('hr.candidates.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-search"></i><p>Cari Kandidat</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('hr.shortlists.index') }}" class="nav-link {{ request()->routeIs('hr.shortlists.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-bookmark-star"></i><p>Shortlist Kandidat</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: WAWANCARA & SELEKSI --}}
                    <li class="nav-item {{ request()->routeIs('hr.invitations.*', 'hr.reschedules', 'hr.selections') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-calendar-event"></i>
                            <p>REKRUTMEN <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('hr.invitations.index') }}" class="nav-link {{ request()->routeIs('hr.invitations.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-send"></i><p>Undangan Wawancara</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('hr.reschedules') }}" class="nav-link {{ request()->routeIs('hr.reschedules') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-arrow-repeat"></i><p>Tinjau Reschedule</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('hr.selections') }}" class="nav-link {{ request()->routeIs('hr.selections') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-clipboard-check"></i><p>Hasil Akhir Seleksi</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Laporan --}}
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-bar-graph"></i><p>Laporan</p>
                        </a>
                    </li>

                {{-- ========================= MAHASISWA ========================= --}}
                @elseif ($role === 'student')

                    <li class="nav-item">
                        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Mahasiswa</p>
                        </a>
                    </li>

                    {{-- Grup: PORTOFOLIO --}}
                    <li class="nav-item {{ request()->routeIs('mahasiswa.portofolio.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-folder"></i>
                            <p>PORTOFOLIO <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('mahasiswa.portofolio.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-briefcase"></i><p>Portofolio &amp; Skill Saya</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: REFERENSI --}}
                    <li class="nav-item {{ request()->routeIs('skills.*', 'student.skill-suggestions.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>REFERENSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('skills.index') }}" class="nav-link {{ request()->routeIs('skills.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-journal-code"></i><p>Referensi Keahlian IT</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('student.skill-suggestions.index') }}" class="nav-link {{ request()->routeIs('student.skill-suggestions.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-plus-circle"></i><p>Usulkan Keahlian</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: UNDANGAN --}}
                    <li class="nav-item {{ request()->routeIs('student.invitations') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-envelope"></i>
                            <p>UNDANGAN <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('student.invitations') }}" class="nav-link {{ request()->routeIs('student.invitations') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-inbox"></i><p>Undangan Masuk</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Grup: SELEKSI --}}
                    <li class="nav-item {{ request()->routeIs('student.selections') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>SELEKSI <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('student.selections') }}" class="nav-link {{ request()->routeIs('student.selections') ? 'active' : '' }}">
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
