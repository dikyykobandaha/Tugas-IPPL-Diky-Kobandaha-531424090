@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('page-title', 'Kategori Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $category->name }}</h1>
            <p>{{ $category->description ?: 'Tanpa deskripsi.' }}</p>
        </div>
        <div class="page-head-actions">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-brand">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Menu pada kategori ini ({{ $category->menus->count() }})</h2>
            <a href="{{ route('admin.menus.create') }}" class="panel-link">Tambah menu</a>
        </div>

        @if ($category->menus->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Belum ada menu pada kategori ini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category->menus as $menu)
                            <tr>
                                <td>
                                    <div class="menu-cell">
                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb">
                                        <a href="{{ route('admin.menus.show', $menu) }}" class="menu-cell-name">{{ $menu->name }}</a>
                                    </div>
                                </td>
                                <td class="text-nowrap">{{ $menu->formatted_price }}</td>
                                <td>
                                    <span class="badge-status {{ $menu->isAvailable() ? 'is-available' : 'is-unavailable' }}">
                                        {{ $menu->isAvailable() ? 'Tersedia' : 'Tidak tersedia' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-light" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
