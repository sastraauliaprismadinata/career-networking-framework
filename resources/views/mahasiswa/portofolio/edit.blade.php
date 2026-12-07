@extends('layouts.app')

@section('title', 'Edit Portofolio')

@section('content')
<div class="card">
    <form action="{{ route('mahasiswa.portofolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('mahasiswa.portofolio._form', ['portfolio' => $portfolio])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
