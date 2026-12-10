<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNAIR Talent IT | Career Networking Framework</title>
    <meta name="description"
        content="Platform yang menghubungkan mahasiswa dengan HR perusahaan: cari kandidat, shortlist, undangan wawancara, hingga pengumuman seleksi.">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>

<body class="landing">

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="navbar navbar-expand-lg sticky-top lp-nav" id="lpNav">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-diagram-3-fill me-1"></i> UNAIR Talent IT
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#lpMenu"
                aria-controls="lpMenu" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="lpMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Cara Kerja</a></li>
                    <li class="nav-item"><a class="nav-link" href="#peran">Untuk Siapa</a></li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    @auth
                        <a href="{{ route('auth.home') }}" class="btn btn-lp btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-lp-outline btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-lp btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ===================== HERO ===================== --}}
    <header class="hero">
        <span class="blob b1"></span>
        <span class="blob b2"></span>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow"><i class="bi bi-stars"></i> Career Networking Framework</span>
                    <h1>Temukan talenta IT, <span class="accent">wujudkan magang</span> impian.</h1>
                    <p class="lead fs-5">
                        Satu platform untuk menghubungkan mahasiswa UNAIR dengan HR perusahaan:
                        dari portofolio, shortlist, undangan wawancara, sampai pengumuman hasil seleksi.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        @auth
                            <a href="{{ route('auth.home') }}" class="btn btn-lp btn-lg">
                                Buka Dashboard <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-lp btn-lg">
                                Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-lp-outline btn-lg">Saya sudah punya akun</a>
                        @endauth
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-4 small fw-semibold">
                        <span><i class="bi bi-patch-check-fill me-1" style="color:var(--sage-500)"></i> Akun HR
                            diverifikasi Admin</span>
                        <span><i class="bi bi-shield-lock-fill me-1" style="color:var(--sage-500)"></i> Akses sesuai
                            peran</span>
                    </div>

                    {{-- Statistik publik (aman: hanya agregat). Hilang otomatis jika query gagal. --}}
                    @if (!empty($stats))
                        <div class="d-flex flex-wrap gap-4 mt-3 small fw-semibold">
                            <span><i class="bi bi-tools me-1" style="color:var(--sage-500)"></i>
                                {{ number_format($stats['skills'], 0, ',', '.') }} keahlian IT</span>
                            <span><i class="bi bi-building me-1" style="color:var(--sage-500)"></i>
                                {{ number_format($stats['companies'], 0, ',', '.') }} perusahaan mitra</span>
                        </div>
                    @endif
                </div>

                {{-- Mockup dekoratif (contoh tampilan, bukan data nyata) --}}
                <div class="col-lg-6" aria-hidden="true">
                    <div class="mock">
                        <div class="mock-card m1">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar">AR</div>
                                <div>
                                    <div class="fw-bold">Contoh Kandidat</div>
                                    <div class="small opacity-75">Sistem Informasi, UNAIR</div>
                                </div>
                                <i class="bi bi-bookmark-star-fill ms-auto fs-4" style="color:var(--sage-500)"></i>
                            </div>
                            <div class="mt-2">
                                <span class="chip ok">Laravel</span>
                                <span class="chip ok">UI/UX</span>
                                <span class="chip">SQL</span>
                                <span class="chip">Python</span>
                            </div>
                        </div>

                        <div class="mock-card m2">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-calendar-event fs-2" style="color:var(--sage-500)"></i>
                                <div>
                                    <div class="fw-bold">Undangan Wawancara</div>
                                    <div class="small opacity-75">Metode online &bull; Link meeting</div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="chip">Menunggu respons</span>
                            </div>
                        </div>

                        <div class="mock-card m3">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-trophy-fill fs-2" style="color:var(--sage-500)"></i>
                                <div>
                                    <div class="fw-bold">Hasil Seleksi</div>
                                    <span class="chip ok">Accepted</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ===================== FITUR ===================== --}}
    <section class="section alt" id="fitur">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Semua yang dibutuhkan proses rekrutmen</h2>
                <p class="section-sub">Dirancang agar mahasiswa tampil maksimal dan HR bekerja lebih cepat.</p>
            </div>
            <div class="row g-4">
                @php
                    $features = [
                        [
                            'bi-folder2-open',
                            'Portofolio & Skill',
                            'Mahasiswa menampilkan keahlian, pengalaman, dan portofolio yang sudah tervalidasi.',
                        ],
                        [
                            'bi-search',
                            'Cari Kandidat',
                            'HR menelusuri talenta berdasarkan keahlian dan melihat profil lengkapnya.',
                        ],
                        [
                            'bi-bookmark-star',
                            'Shortlist Kandidat',
                            'Simpan kandidat potensial dalam daftar shortlist yang rapi dan terorganisir.',
                        ],
                        [
                            'bi-calendar-event',
                            'Undangan Wawancara',
                            'Kirim undangan dengan jadwal, metode, dan lokasi atau tautan meeting.',
                        ],
                        [
                            'bi-calendar2-week',
                            'Reschedule Terkelola',
                            'Mahasiswa dapat mengusulkan jadwal baru, HR meninjau dan memutuskan.',
                        ],
                        [
                            'bi-clipboard-check',
                            'Hasil Seleksi',
                            'Pengumuman hasil seleksi tercatat jelas dan bisa ditinjau kembali kapan saja.',
                        ],
                    ];
                @endphp
                @foreach ($features as [$icon, $title, $desc])
                    <div class="col-md-6 col-lg-4 reveal">
                        <div class="feature">
                            <div class="ico"><i class="bi {{ $icon }}"></i></div>
                            <h5>{{ $title }}</h5>
                            <p>{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== CARA KERJA ===================== --}}
    <section class="section" id="alur">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Empat langkah menuju kesempatan</h2>
                <p class="section-sub">Alur sederhana dari pendaftaran sampai pengumuman.</p>
            </div>
            <div class="row g-4 steps">
                @php
                    $steps = [
                        ['Daftar & Verifikasi', 'Buat akun. Akun HR diverifikasi Admin demi keamanan platform.'],
                        [
                            'Lengkapi Profil',
                            'Mahasiswa menyusun skill dan portofolio. HR melengkapi profil perusahaan.',
                        ],
                        [
                            'Temukan & Undang',
                            'HR menyeleksi kandidat, membuat shortlist, lalu mengirim undangan wawancara.',
                        ],
                        [
                            'Wawancara & Hasil',
                            'Jadwalkan wawancara, lalu pantau hasil seleksi langsung dari dashboard.',
                        ],
                    ];
                @endphp
                @foreach ($steps as $i => [$title, $desc])
                    <div class="col-md-6 col-lg-3 step reveal">
                        <div class="num">{{ $i + 1 }}</div>
                        <h6>{{ $title }}</h6>
                        <p>{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== PERAN ===================== --}}
    <section class="section alt" id="peran">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Satu platform, tiga peran</h2>
                <p class="section-sub">Setiap pengguna mendapat dashboard dan menu yang sesuai kebutuhannya.</p>
            </div>
            <div class="row g-4">
                @php
                    $roles = [
                        [
                            'bi-mortarboard-fill',
                            'Mahasiswa',
                            [
                                'Kelola portofolio, pengalaman, dan skill',
                                'Ajukan skill baru yang belum tersedia',
                                'Terima undangan dan atur reschedule',
                                'Pantau riwayat hasil seleksi',
                            ],
                        ],
                        [
                            'bi-person-badge-fill',
                            'HR Perusahaan',
                            [
                                'Cari kandidat dan lihat profil lengkap',
                                'Susun shortlist kandidat',
                                'Kirim undangan dan tinjau reschedule',
                                'Catat hasil akhir seleksi',
                            ],
                        ],
                        [
                            'bi-shield-check',
                            'Admin',
                            [
                                'Verifikasi akun HR',
                                'Kelola master keahlian, kategori, dan perusahaan',
                                'Tinjau pengajuan skill mahasiswa',
                                'Pantau ringkasan rekrutmen',
                            ],
                        ],
                    ];
                @endphp
                @foreach ($roles as [$icon, $name, $points])
                    <div class="col-md-6 col-lg-4 reveal">
                        <div class="role-card">
                            <div class="head"><i class="bi {{ $icon }}"></i>
                                <h5>{{ $name }}</h5>
                            </div>
                            <ul>
                                @foreach ($points as $p)
                                    <li><i class="bi bi-check-circle-fill"></i><span>{{ $p }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section class="section">
        <div class="container">
            <div class="cta text-center reveal">
                <h2 class="fw-bold mb-2">Siap memulai langkah karier berikutnya?</h2>
                <p class="mb-4 opacity-75">Bergabunglah sekarang dan hubungkan bakat dengan peluang.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    @auth
                        <a href="{{ route('auth.home') }}" class="btn btn-lp-light btn-lg">Buka Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lp-light btn-lg">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="lp-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div><strong>&copy; {{ date('Y') }} UNAIR Talent IT.</strong> Hak cipta dilindungi.</div>
            <div class="d-flex gap-3">
                <a href="#fitur">Fitur</a>
                <a href="#alur">Cara Kerja</a>
                <a href="{{ route('skills.index') }}">Daftar Keahlian</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Bayangan navbar saat halaman di-scroll
        const nav = document.getElementById('lpNav');
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
        window.addEventListener('scroll', onScroll, {
            passive: true
        });
        onScroll();

        // Animasi muncul saat elemen terlihat
        const items = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        e.target.classList.add('show');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.15
            });
            items.forEach((el, i) => {
                el.style.transitionDelay = (i % 3) * 80 + 'ms';
                io.observe(el);
            });
        } else {
            items.forEach((el) => el.classList.add('show'));
        }
    </script>
</body>

</html>
