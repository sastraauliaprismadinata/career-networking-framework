@extends('layouts.app')
@section('title', 'Dashboard HR')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard HR</li>
@endsection

@section('content')

    @php
        // Kalau nama route belum ada, link jadi '#' (tidak error)
        $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

        // ====== STATISTIK (diisi dari controller lewat $stats) ======
        $statCards = [
            ['bi-send',            'Undangan Terkirim',         $stats['invitations_total']   ?? 0, 'hr.invitations.index'],
            ['bi-hourglass-split', 'Menunggu Respons Kandidat', $stats['invitations_pending'] ?? 0, 'hr.invitations.index'],
            ['bi-arrow-repeat',    'Reschedule Perlu Ditinjau', $stats['reschedule_pending']  ?? 0, 'hr.reschedules'],
            ['bi-clipboard-check', 'Menunggu Keputusan Akhir',  $stats['selection_pending']   ?? 0, 'hr.selections'],
        ];

        // ====== MENU CEPAT (sama dengan sidebar HR) ======
        $menus = [
            [
                'icon'  => 'bi-list-check',
                'title' => 'Daftar Keahlian',
                'desc'  => 'Lihat daftar keahlian IT sebagai acuan mencari kandidat.',
                'route' => 'skills.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-search',
                'title' => 'Cari Kandidat',
                'desc'  => 'Temukan mahasiswa berdasarkan keahlian dan portofolio.',
                'route' => 'hr.candidates.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-bookmark-star',
                'title' => 'Shortlist Kandidat',
                'desc'  => 'Kelola kandidat yang sudah kamu simpan.',
                'route' => 'hr.shortlists.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-send',
                'title' => 'Undangan Wawancara',
                'desc'  => 'Kirim dan pantau undangan wawancara ke kandidat.',
                'route' => 'hr.invitations.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-arrow-repeat',
                'title' => 'Tinjau Reschedule',
                'desc'  => 'Setujui atau tolak pengajuan perubahan jadwal dari kandidat.',
                'route' => 'hr.reschedules',
                'badge' => $stats['reschedule_pending'] ?? null,
            ],
            [
                'icon'  => 'bi-clipboard-check',
                'title' => 'Hasil Akhir Seleksi',
                'desc'  => 'Catat keputusan akhir (diterima / ditolak) untuk kandidat.',
                'route' => 'hr.selections',
                'badge' => $stats['selection_pending'] ?? null,
            ],
            [
                'icon'  => 'bi-file-earmark-bar-graph',
                'title' => 'Laporan',
                'desc'  => 'Lihat laporan aktivitas rekrutmen.',
                'route' => 'laporan.index',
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
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .st-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(47, 58, 51, .10);
            border-color: var(--sage-300);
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
            .st-menu, .st-stat { transition: none; }
            .st-menu:hover, .st-stat:hover { transform: none; }
        }
    </style>

    <p class="mb-4">
        Halo, <strong>{{ Auth::user()->name }}</strong>.
        Berikut ringkasan aktivitas rekrutmenmu dan menu yang bisa kamu akses.
    </p>

    {{-- A. Ringkasan --}}
    <h5 class="mb-3">Ringkasan Aktivitas</h5>
    <div class="row g-3 mb-4">
        @foreach ($statCards as [$icon, $label, $value, $routeName])
            <div class="col-6 col-lg-3">
                <a href="{{ $go($routeName) }}" class="st-stat">
                    <div class="ico"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <div class="num">{{ number_format($value, 0, ',', '.') }}</div>
                        <div class="lbl">{{ $label }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- B. Menu Cepat (sama dengan menu sidebar HR) --}}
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
