@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard Mahasiswa</li>
@endsection

@section('content')

    @php
        // Helper kecil: kalau nama route belum ada, link jadi '#' (tidak error)
        $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

        // ====== STATISTIK (diisi dari controller lewat $stats) ======
        $statCards = [
            ['bi-envelope-paper',  'Undangan Diterima',   $stats['invitations_total']    ?? 0],
            ['bi-hourglass-split', 'Menunggu Responsmu',  $stats['invitations_pending']  ?? 0],
            ['bi-calendar2-week',  'Reschedule Diajukan', $stats['reschedule_total']     ?? 0],
            ['bi-clipboard-check', 'Hasil Seleksi',       $stats['results_total']        ?? 0],
        ];

        // ====== MENU SIDEBAR (ganti nama route sesuai web.php kamu) ======
        $menus = [
            [
                'icon'  => 'bi-folder2-open',
                'title' => 'Portofolio',
                'desc'  => 'Tampilkan karya dan proyek terbaikmu agar dilihat HR.',
                'route' => 'mahasiswa.portfolios.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-briefcase',
                'title' => 'Pengalaman',
                'desc'  => 'Catat pengalaman organisasi, magang, dan kepanitiaan.',
                'route' => 'mahasiswa.experiences.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-tools',
                'title' => 'Skill Saya',
                'desc'  => 'Kelola keahlian IT yang kamu kuasai.',
                'route' => 'mahasiswa.skills.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-plus-circle',
                'title' => 'Ajukan Skill Baru',
                'desc'  => 'Skill yang kamu cari belum ada? Ajukan ke Admin.',
                'route' => 'mahasiswa.skill-requests.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-calendar-event',
                'title' => 'Undangan Wawancara',
                'desc'  => 'Lihat undangan dari HR, terima atau ajukan jadwal baru.',
                'route' => 'mahasiswa.invitations.index',
                'badge' => $stats['invitations_pending'] ?? null,
            ],
            [
                'icon'  => 'bi-trophy',
                'title' => 'Hasil Seleksi',
                'desc'  => 'Pantau riwayat hasil seleksi dari perusahaan.',
                'route' => 'mahasiswa.results.index',
                'badge' => null,
            ],
        ];
    @endphp

    <style>
        .st-stat {
            background: #fff;
            border: 1px solid var(--sage-100);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .st-stat .ico {
            width: 52px; height: 52px; flex: none;
            display: grid; place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--sage-900), var(--sage-500));
            color: #fff; font-size: 1.4rem;
        }
        .st-stat .num { font-size: 1.9rem; font-weight: 700; line-height: 1; color: var(--sage-900); }
        .st-stat .lbl { font-size: .85rem; color: var(--sage-500); margin-top: 4px; }

        .st-menu {
            position: relative;
            display: block;
            height: 100%;
            background: #fff;
            border: 1px solid var(--sage-100);
            border-radius: 16px;
            padding: 22px;
            text-decoration: none;
            color: var(--sage-900);
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .st-menu:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(47, 58, 51, .10);
            border-color: var(--sage-300);
            color: var(--sage-900);
        }
        .st-menu .ico {
            width: 46px; height: 46px;
            display: grid; place-items: center;
            border-radius: 12px;
            background: var(--sage-100);
            color: var(--sage-900);
            font-size: 1.3rem;
            margin-bottom: 14px;
        }
        .st-menu h5 { font-size: 1.05rem; font-weight: 700; margin-bottom: 6px; }
        .st-menu p  { font-size: .88rem; color: var(--sage-500); margin: 0 0 12px; }
        .st-menu .go { font-size: .85rem; font-weight: 600; color: var(--sage-500); }
        .st-menu:hover .go { color: var(--sage-900); }
        .st-menu .count {
            position: absolute; top: 18px; right: 18px;
            min-width: 28px; padding: 3px 9px;
            border-radius: 999px;
            background: var(--sage-900); color: #fff;
            font-size: .78rem; font-weight: 700; text-align: center;
        }
        @media (prefers-reduced-motion: reduce) {
            .st-menu { transition: none; }
            .st-menu:hover { transform: none; }
        }
    </style>

    <p class="mb-4">
        Halo, <strong>{{ Auth::user()->name }}</strong>.
        Berikut ringkasan aktivitasmu dan menu yang bisa kamu akses.
    </p>

    {{-- A. Ringkasan --}}
    <h5 class="mb-3">Ringkasan Aktivitas</h5>
    <div class="row g-3 mb-4">
        @foreach ($statCards as [$icon, $label, $value])
            <div class="col-6 col-lg-3">
                <div class="st-stat">
                    <div class="ico"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <div class="num">{{ number_format($value, 0, ',', '.') }}</div>
                        <div class="lbl">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- B. Menu Cepat (sama dengan menu sidebar) --}}
    <h5 class="mb-3">Menu Cepat</h5>
    <div class="row g-3">
        @foreach ($menus as $m)
            <div class="col-md-6 col-xl-4">
                <a href="{{ $go($m['route']) }}" class="st-menu">
                    @if (!empty($m['badge']))
                        <span class="count">{{ $m['badge'] }}</span>
                    @endif
                    <div class="ico"><i class="bi {{ $m['icon'] }}"></i></div>
                    <h5>{{ $m['title'] }}</h5>
                    <p>{{ $m['desc'] }}</p>
                    <span class="go">Buka <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>
        @endforeach
    </div>

@endsection
