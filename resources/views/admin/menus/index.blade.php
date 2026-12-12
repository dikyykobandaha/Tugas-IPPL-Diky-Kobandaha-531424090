@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kelola Menu</h1>
            <p>Semua perubahan langsung tampil di halaman menu pelanggan.</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Tambah Menu
        </a>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.menus.index') }}" class="filter-bar">
            <div class="filter-field">
                <label for="search" class="form-label">Cari menu</label>
                <input type="search" id="search" name="search" value="{{ $filters['search'] }}"
                       class="form-control" placeholder="Nama menu...">
            </div>
            <div class="filter-field">
                <label for="category" class="form-label">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($filters['category'] === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="availability" class="form-label">Status</label>
                <select id="availability" name="availability" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Menu::AVAILABILITY_OPTIONS as $value => $label)
                        <option value="{{ $value }}" @selected($filters['availability'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-brand"><i class="bi bi-search"></i> Terapkan</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>
    </div>

    <div class="panel">
        @if ($menus->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Tidak ada menu yang cocok dengan pencarian atau filter Anda.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="d-none d-md-table-cell">Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 300px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $menu)
                            <tr>
                                <td>
                                    <div class="menu-cell">
                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb">
                                        <div>
                                            <a href="{{ route('admin.menus.show', $menu) }}" class="menu-cell-name">{{ $menu->name }}</a>
                                            <div class="menu-cell-desc">{{ \Illuminate\Support\Str::limit($menu->description, 45) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $menu->category->name ?? '-' }}</td>
                                <td class="text-nowrap">{{ $menu->formatted_price }}</td>
                                <td>
                                    <span class="badge-status {{ $menu->isAvailable() ? 'is-available' : 'is-unavailable' }}">
                                        {{ $menu->isAvailable() ? 'Tersedia' : 'Tidak tersedia' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="action-group">
                                        <form method="POST" action="{{ route('admin.menus.availability', $menu) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="availability"
                                                   value="{{ $menu->isAvailable() ? \App\Models\Menu::AVAILABILITY_UNAVAILABLE : \App\Models\Menu::AVAILABILITY_AVAILABLE }}">
                                            <button type="submit"
                                                    class="btn btn-sm {{ $menu->isAvailable() ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $menu->isAvailable() ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-sm btn-light" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-light" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                              data-confirm-delete data-name="menu &quot;{{ $menu->name }}&quot;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($menus->hasPages())
            <div class="panel-footer">
                {{ $menus->links() }}
            </div>
        @endif
    </div>
@endsection
