@extends('layouts.app')

@section('title', 'Edit Kategori Pengalaman')

@section('content')
<div class="card">
    <form action="{{ route('admin.kategori-pengalaman.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.experience-categories._form', ['kategori' => $kategori])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.kategori-pengalaman.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
