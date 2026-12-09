@php
    $role = strtolower(Auth::user()?->role?->nama_role ?? '');

    // Mengubah nama route menjadi URL. Jika route belum dibuat, hasilnya '#'
    // supaya halaman tidak error selama pengerjaan bertahap.
    $url = fn (string $name) => Route::has($name) ? route($name) : '#';

    // Dashboard tiap role
    $dashboardRoute = [
        'admin'   => 'admin.dashboard',
        'hr'      => 'hr.dashboard',
        'student' => 'student.dashboard',
    ][$role] ?? null;

    $dashboardUrl = $dashboardRoute ? $url($dashboardRoute) : url('/');

    // Definisi menu per role.
    // 'active' = pola nama route yang membuat menu tampil aktif.
    $menus = [

        'admin' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2',
             'route' => 'admin.dashboard', 'active' => ['admin.dashboard']],

            ['group' => 'MASTER DATA', 'icon' => 'bi-database', 'items' => [
                ['label' => 'Master Keahlian', 'icon' => 'bi-tools',
                 'route' => 'skills.index', 'active' => ['skills.*', 'admin.skills.*']],
                ['label' => 'Kategori Pengalaman', 'icon' => 'bi-tags',
                 'route' => 'admin.kategori-pengalaman.index', 'active' => ['admin.kategori-pengalaman.*']],
                ['label' => 'Master Perusahaan', 'icon' => 'bi-building',
                 'route' => 'admin.companies.index', 'active' => ['admin.companies.*']],
                ['label' => 'Skill Suggestions', 'icon' => 'bi-lightbulb',
                 'route' => 'admin.skill-suggestions.index', 'active' => ['admin.skill-suggestions.*']],
            ]],

            ['group' => 'MANAJEMEN', 'icon' => 'bi-gear', 'items' => [
                ['label' => 'Manajemen Akun User', 'icon' => 'bi-person-gear',
                 'route' => 'admin.users.index', 'active' => ['admin.users.*']],
            ]],
        ],

        'hr' => [
            ['label' => 'Dashboard HR', 'icon' => 'bi-speedometer2',
             'route' => 'hr.dashboard', 'active' => ['hr.dashboard']],

            ['group' => 'DATA PERUSAHAAN', 'icon' => 'bi-building', 'items' => [
                ['label' => 'Profil Perusahaan', 'icon' => 'bi-building-gear',
                 'route' => 'hr.company-profile', 'active' => ['hr.company-profile*']],
            ]],

            ['group' => 'REFERENSI', 'icon' => 'bi-book', 'items' => [
                ['label' => 'Daftar Keahlian & Kategori', 'icon' => 'bi-list-check',
                 'route' => 'skills.index', 'active' => ['skills.*']],
            ]],

            ['group' => 'KANDIDAT', 'icon' => 'bi-people', 'items' => [
                ['label' => 'Cari & Kelola Kandidat', 'icon' => 'bi-search',
                 'route' => 'hr.candidates.index', 'active' => ['hr.candidates.*']],
                ['label' => 'Shortlist Kandidat', 'icon' => 'bi-bookmark-star',
                 'route' => 'hr.shortlists.index', 'active' => ['hr.shortlists.*']],
            ]],

            ['group' => 'WAWANCARA', 'icon' => 'bi-calendar-event', 'items' => [
                ['label' => 'Undangan Wawancara', 'icon' => 'bi-send',
                 'route' => 'hr.invitations.index', 'active' => ['hr.invitations.*']],
                ['label' => 'Permintaan Reschedule', 'icon' => 'bi-calendar2-week',
                 'route' => 'hr.reschedules', 'active' => ['hr.reschedules'],
                 'badge' => $pendingRescheduleCount ?? null],
            ]],

            ['group' => 'SELEKSI', 'icon' => 'bi-clipboard-check', 'items' => [
                ['label' => 'Hasil Seleksi', 'icon' => 'bi-award',
                 'route' => 'hr.selections', 'active' => ['hr.selections*']],
            ]],
        ],

        'student' => [
            ['label' => 'Dashboard Mahasiswa', 'icon' => 'bi-speedometer2',
             'route' => 'student.dashboard', 'active' => ['student.dashboard']],

            ['group' => 'PORTOFOLIO', 'icon' => 'bi-folder', 'items' => [
                ['label' => 'Portofolio & Skill Saya', 'icon' => 'bi-briefcase',
                 'route' => 'mahasiswa.portofolio.index', 'active' => ['mahasiswa.portofolio.*']],
            ]],

            ['group' => 'REFERENSI', 'icon' => 'bi-book', 'items' => [
                ['label' => 'Referensi Keahlian IT', 'icon' => 'bi-journal-code',
                 'route' => 'skills.index', 'active' => ['skills.*']],
            ]],

            ['group' => 'PENGAJUAN', 'icon' => 'bi-lightbulb', 'items' => [
                ['label' => 'Pengajuan Skill', 'icon' => 'bi-plus-circle',
                 'route' => 'student.skill-suggestions.index', 'active' => ['student.skill-suggestions.*']],
            ]],

            ['group' => 'UNDANGAN', 'icon' => 'bi-envelope', 'items' => [
                ['label' => 'Undangan Masuk', 'icon' => 'bi-inbox',
                 'route' => 'student.invitations', 'active' => ['student.invitations']],
            ]],

            ['group' => 'SELEKSI', 'icon' => 'bi-clipboard-check', 'items' => [
                ['label' => 'Riwayat Hasil Seleksi', 'icon' => 'bi-clock-history',
                 'route' => 'student.selections', 'active' => ['student.selections*']],
            ]],
        ],
    ];

    $menu = $menus[$role] ?? [];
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

                @foreach ($menu as $entry)

                    @if (isset($entry['group']))
                        {{-- Menu berkelompok: menu-open jika salah satu anak sedang aktif --}}
                        @php
                            $groupActive = collect($entry['items'])
                                ->contains(fn ($i) => request()->routeIs(...$i['active']));
                        @endphp
                        <li class="nav-item {{ $groupActive ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi {{ $entry['icon'] }}"></i>
                                <p>{{ $entry['group'] }} <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                @foreach ($entry['items'] as $item)
                                    <li class="nav-item">
                                        <a href="{{ $url($item['route']) }}"
                                           class="nav-link {{ request()->routeIs(...$item['active']) ? 'active' : '' }}">
                                            <i class="nav-icon bi {{ $item['icon'] }}"></i>
                                            <p>
                                                {{ $item['label'] }}
                                                @if (!empty($item['badge']))
                                                    <span class="badge text-bg-danger ms-1">{{ $item['badge'] }}</span>
                                                @endif
                                            </p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        {{-- Menu tunggal (Dashboard) --}}
                        <li class="nav-item">
                            <a href="{{ $url($entry['route']) }}"
                               class="nav-link {{ request()->routeIs(...$entry['active']) ? 'active' : '' }}">
                                <i class="nav-icon bi {{ $entry['icon'] }}"></i>
                                <p>{{ $entry['label'] }}</p>
                            </a>
                        </li>
                    @endif

                @endforeach

            </ul>
        </nav>
    </div>
</aside>
