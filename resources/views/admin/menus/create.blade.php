@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Kelola Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Menu</h1>
            <p>Lengkapi data menu, lalu simpan untuk menampilkannya ke pelanggan.</p>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.menus._form', ['menu' => null])
        <div class="form-actions form-actions-floating">
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-save"></i> Simpan Menu
            </button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
@endsection
