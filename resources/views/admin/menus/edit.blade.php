@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page-title', 'Kelola Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Menu</h1>
            <p>Perbarui data menu "{{ $menu->name }}".</p>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.menus._form', ['menu' => $menu])
        <div class="form-actions form-actions-floating">
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
@endsection
