@extends('layouts.app')

@section('title', 'Tambah Perusahaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Tambah Perusahaan</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.companies.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.companies.form', ['company' => null])

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.companies.index') }}"
                   class="btn btn-outline-secondary">Kembali</a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
