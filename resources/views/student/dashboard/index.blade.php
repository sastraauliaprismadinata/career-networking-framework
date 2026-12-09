@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard Mahasiswa</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Konten dashboard Mahasiswa dibuat di Tahap 6.
        </div>
    </div>
@endsection
