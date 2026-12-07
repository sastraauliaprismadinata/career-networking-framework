@extends('layouts.app')

@section('title', 'Tambah Portofolio')

@section('content')
<div class="card">
    <form action="{{ route('mahasiswa.portofolio.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            @include('mahasiswa.portofolio._form')
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
