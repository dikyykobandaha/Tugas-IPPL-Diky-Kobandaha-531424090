@extends('layouts.admin')

@section('title', 'Detail Menu')
@section('page-title', 'Kelola Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $menu->name }}</h1>
            <p>Kategori: {{ $menu->category->name ?? '-' }}</p>
        </div>
        <div class="page-head-actions">
            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-brand">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-12 col-lg-5">
            <div class="panel">
                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="detail-image">
            </div>
        </div>
        <div class="col-12 col-lg-7">
            <div class="panel">
                <div class="detail-row">
                    <span class="detail-label">Nama Menu</span>
                    <span class="detail-value">{{ $menu->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kategori</span>
                    <span class="detail-value">{{ $menu->category->name ?? '-' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Harga</span>
                    <span class="detail-value">{{ $menu->formatted_price }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status</span>
                    <span class="badge-status {{ $menu->isAvailable() ? 'is-available' : 'is-unavailable' }}">
                        {{ $menu->isAvailable() ? 'Tersedia' : 'Tidak tersedia' }}
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Deskripsi</span>
                    <span class="detail-value">{{ $menu->description }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Terakhir diperbarui</span>
                    <span class="detail-value">{{ $menu->updated_at?->format('d M Y, H:i') }} WIB</span>
                </div>

                <div class="detail-actions">
                    <form method="POST" action="{{ route('admin.menus.availability', $menu) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="availability"
                               value="{{ $menu->isAvailable() ? \App\Models\Menu::AVAILABILITY_UNAVAILABLE : \App\Models\Menu::AVAILABILITY_AVAILABLE }}">
                        <button type="submit" class="btn {{ $menu->isAvailable() ? 'btn-outline-warning' : 'btn-outline-success' }}">
                            {{ $menu->isAvailable() ? 'Tandai Tidak Tersedia' : 'Tandai Tersedia' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                          data-confirm-delete data-name="menu &quot;{{ $menu->name }}&quot;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i> Hapus Menu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
