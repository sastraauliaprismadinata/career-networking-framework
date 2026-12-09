@extends('layouts.app')

@section('title', 'Tambah Kategori Pengalaman')

@section('content')
<div class="card">
    <form action="{{ route('admin.kategori-pengalaman.store') }}" method="POST">
        @csrf
        <div class="card-body">
            @include('admin.experience-categories._form')
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.kategori-pengalaman.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
