<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Autentikasi') | UNAIR Talent IT</title>

    {{-- CSS autentikasi melalui public, tanpa Vite --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="auth-page">

    <div class="auth-layout">

        {{-- ===================================== --}}
        {{-- PANEL KIRI - BRANDING --}}
        {{-- ===================================== --}}

        <aside class="auth-brand-panel">

            {{-- Logo dapat diklik ke Landing Page --}}
            <a href="{{ url('/') }}" class="auth-brand" aria-label="Kembali ke beranda UNAIR Talent IT">

                <span class="auth-logo" aria-hidden="true">
                    UT
                </span>

                <span>
                    UNAIR <strong>Talent IT</strong>
                </span>
            </a>

            <div class="auth-brand-content">

                <span class="auth-eyebrow">
                    TALENT SCOUTING &amp; INTERNSHIP RECRUITMENT
                </span>

                <h1>
                    @yield('hero_title', 'Hubungkan potensi dengan peluang.')
                </h1>

                <p>
                    @yield('hero_description', 'Platform yang menghubungkan mahasiswa TI dengan perusahaan melalui profil, portofolio, dan proses rekrutmen.')
                </p>

                <div class="auth-benefits">

                    <div>
                        <span>01</span>
                        <p>
                            Bangun profil dan portofolio profesional.
                        </p>
                    </div>

                    <div>
                        <span>02</span>
                        <p>
                            Temukan peluang magang dan talenta TI.
                        </p>
                    </div>

                    <div>
                        <span>03</span>
                        <p>
                            Kelola proses rekrutmen secara terarah.
                        </p>
                    </div>

                </div>
            </div>

            <p class="auth-brand-footer">
                Career Networking Platform · Universitas Airlangga
            </p>

        </aside>

        {{-- ===================================== --}}
        {{-- PANEL KANAN - LOGIN / REGISTER --}}
        {{-- ===================================== --}}

        <main class="auth-main">

            <div class="auth-container @yield('container_class')">

                {{-- Logo khusus mobile, juga bisa diklik --}}
                <a href="{{ url('/') }}" class="auth-mobile-logo" aria-label="Kembali ke beranda UNAIR Talent IT">

                    <span class="auth-logo" aria-hidden="true">
                        UT
                    </span>

                    <strong>
                        UNAIR Talent IT
                    </strong>
                </a>

                @yield('content')

                <p class="auth-footer">
                    &copy; {{ date('Y') }} UNAIR Talent IT
                </p>

            </div>

        </main>

    </div>

    {{-- ===================================== --}}
    {{-- TOGGLE PASSWORD --}}
    {{-- ===================================== --}}

    <script>
        document.querySelectorAll('[data-toggle-password]')
            .forEach(function(button) {

                button.addEventListener('click', function() {

                    const input = document.getElementById(
                        button.dataset.togglePassword
                    );

                    if (!input) return;

                    const show = input.type === 'password';

                    input.type = show ? 'text' : 'password';

                    button.textContent = show ?
                        'Sembunyikan' :
                        'Tampilkan';

                    button.setAttribute(
                        'aria-pressed',
                        String(show)
                    );

                    button.setAttribute(
                        'aria-label',
                        show ?
                        'Sembunyikan password' :
                        'Tampilkan password'
                    );

                });

            });
    </script>

    @stack('scripts')

</body>

</html>
