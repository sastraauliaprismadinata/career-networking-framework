@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')

    <p class="mb-4">Halo, <strong>{{ Auth::user()->name }}</strong>. Berikut ringkasan platform.</p>

    {{-- A. Account Overview --}}
    <h5 class="mb-3">Account Overview</h5>
    <div class="row">
        @if ($accounts['error'])
            @include('admin.dashboard.partials._error')
        @else
            @include('admin.dashboard.partials._stat', [
                'label' => 'Mahasiswa Aktif', 'icon' => 'bi-mortarboard',
                'value' => $accounts['data']['students'],
            ])
            @include('admin.dashboard.partials._stat', [
                'label' => 'HR Aktif', 'icon' => 'bi-person-badge',
                'value' => $accounts['data']['hr'],
            ])
        @endif
    </div>

    {{-- B. Master Data Overview --}}
    <h5 class="mb-3 mt-3">Master Data Overview</h5>
    <div class="row">
        @if ($masterData['error'])
            @include('admin.dashboard.partials._error')
        @else
            @include('admin.dashboard.partials._stat', [
                'label' => 'Master Keahlian', 'icon' => 'bi-tools',
                'value' => $masterData['data']['skills'],
                'href'  => route('skills.index'),
            ])
            @include('admin.dashboard.partials._stat', [
                'label' => 'Kategori Pengalaman', 'icon' => 'bi-tags',
                'value' => $masterData['data']['categories'],
                'href'  => route('admin.kategori-pengalaman.index'),
            ])
            @include('admin.dashboard.partials._stat', [
                'label' => 'Master Perusahaan', 'icon' => 'bi-building',
                'value' => $masterData['data']['companies'],
                'href'  => route('admin.companies.index'),
            ])
        @endif
    </div>

    {{-- D. Recruitment Overview (sebagian; Accepted/Rejected/Pending menyusul) --}}
    <h5 class="mb-3 mt-3">Recruitment Overview</h5>
    <div class="row">
        @if ($invitations['error'])
            @include('admin.dashboard.partials._error')
        @else
            @include('admin.dashboard.partials._stat', [
                'label' => 'Total Undangan Wawancara', 'icon' => 'bi-send',
                'value' => $invitations['data'],
            ])
        @endif
    </div>

@endsection
