@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Kategori Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Kategori</h1>
            <p>Isi nama dan deskripsi singkat kategori menu.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="panel panel-form">
        <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
            @csrf
            @include('admin.categories._form', ['category' => null])
            <div class="form-actions">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-save"></i> Simpan Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
