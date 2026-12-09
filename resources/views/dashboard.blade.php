@extends('layouts.app')
@section('title', 'Dashboard HR')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')

    @php
        // Helper kecil: kalau nama route belum ada, link jadi '#' (tidak error)
        $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

        // ====== STATISTIK UNDANGAN (diisi dari controller lewat $stats) ======
        $statCards = [
            ['bi-send',           'Total Undangan',       $stats['invitations_total']    ?? 0],
            ['bi-hourglass-split','Menunggu Respons',     $stats['invitations_pending']  ?? 0],
            ['bi-check-circle',   'Undangan Diterima',    $stats['invitations_accepted'] ?? 0],
            ['bi-x-circle',       'Undangan Ditolak',     $stats['invitations_declined'] ?? 0],
        ];

        // ====== MENU SIDEBAR (ganti nama route sesuai web.php kamu) ======
        $menus = [
            [
                'icon'  => 'bi-search',
                'title' => 'Cari Kandidat',
                'desc'  => 'Telusuri talenta berdasarkan keahlian dan lihat profil lengkapnya.',
                'route' => 'hr.candidates.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-bookmark-star',
                'title' => 'Shortlist Kandidat',
                'desc'  => 'Kelola daftar kandidat potensial yang sudah kamu simpan.',
                'route' => 'hr.shortlists.index',
                'badge' => $stats['shortlist_total'] ?? null,
            ],
            [
                'icon'  => 'bi-calendar-event',
                'title' => 'Undangan Wawancara',
                'desc'  => 'Kirim undangan dan pantau respons kandidat.',
                'route' => 'hr.invitations.index',
                'badge' => $stats['invitations_pending'] ?? null,
            ],
            [
                'icon'  => 'bi-calendar2-week',
                'title' => 'Reschedule',
                'desc'  => 'Tinjau usulan jadwal baru dari mahasiswa.',
                'route' => 'hr.reschedules.index',
                'badge' => $stats['reschedule_pending'] ?? null,
            ],
            [
                'icon'  => 'bi-clipboard-check',
                'title' => 'Hasil Seleksi',
                'desc'  => 'Catat dan tinjau hasil akhir seleksi kandidat.',
                'route' => 'hr.results.index',
                'badge' => null,
            ],
            [
                'icon'  => 'bi-building',
                'title' => 'Profil Perusahaan',
                'desc'  => 'Lengkapi informasi perusahaanmu agar lebih dipercaya kandidat.',
                'route' => 'hr.company.edit',
                'badge' => null,
            ],
        ];
    @endphp

    <style>
        .hr-stat {
            background: #fff;
            border: 1px solid var(--sage-100);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .hr-stat .ico {
            width: 52px; height: 52px; flex: none;
            display: grid; place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--sage-900), var(--sage-500));
            color: #fff; font-size: 1.4rem;
        }
        .hr-stat .num { font-size: 1.9rem; font-weight: 700; line-height: 1; color: var(--sage-900); }
        .hr-stat .lbl { font-size: .85rem; color: var(--sage-500); margin-top: 4px; }

        .hr-menu {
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
        .hr-menu:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(47, 58, 51, .10);
            border-color: var(--sage-300);
            color: var(--sage-900);
        }
        .hr-menu .ico {
            width: 46px; height: 46px;
            display: grid; place-items: center;
            border-radius: 12px;
            background: var(--sage-100);
            color: var(--sage-900);
            font-size: 1.3rem;
            margin-bottom: 14px;
        }
        .hr-menu h5 { font-size: 1.05rem; font-weight: 700; margin-bottom: 6px; }
        .hr-menu p  { font-size: .88rem; color: var(--sage-500); margin: 0 0 12px; }
        .hr-menu .go { font-size: .85rem; font-weight: 600; color: var(--sage-500); }
        .hr-menu:hover .go { color: var(--sage-900); }
        .hr-menu .count {
            position: absolute; top: 18px; right: 18px;
            min-width: 28px; padding: 3px 9px;
            border-radius: 999px;
            background: var(--sage-900); color: #fff;
            font-size: .78rem; font-weight: 700; text-align: center;
        }
        @media (prefers-reduced-motion: reduce) {
            .hr-menu { transition: none; }
            .hr-menu:hover { transform: none; }
        }
    </style>

    <p class="mb-4">
        Halo, <strong>{{ Auth::user()->name }}</strong>.
        Berikut ringkasan rekrutmen dan menu yang bisa kamu akses.
    </p>

    {{-- A. Ringkasan Undangan --}}
    <h5 class="mb-3">Ringkasan Undangan</h5>
    <div class="row g-3 mb-4">
        @foreach ($statCards as [$icon, $label, $value])
            <div class="col-6 col-lg-3">
                <div class="hr-stat">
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
                <a href="{{ $go($m['route']) }}" class="hr-menu">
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
