@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Kategori Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Kategori</h1>
            <p>Perbarui data kategori "{{ $category->name }}".</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="panel panel-form">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
            @csrf
            @method('PUT')
            @include('admin.categories._form', ['category' => $category])
            <div class="form-actions">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
