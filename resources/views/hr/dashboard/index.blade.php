@extends('layouts.app')
@section('title', 'Dashboard HR')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard HR</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Konten dashboard HR dibuat di Tahap 5.
        </div>
    </div>
@endsection
