@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kategori Menu</h1>
            <p>Kelompokkan menu agar pelanggan mudah menemukan pilihan.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    <div class="panel">
        @if ($categories->isEmpty())
            <div class="empty-state">
                <i class="bi bi-tags"></i>
                <p>Belum ada kategori. Tambahkan kategori pertama Anda.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Kategori</th>
                            <th class="d-none d-md-table-cell">Deskripsi</th>
                            <th style="width: 130px;">Jumlah Menu</th>
                            <th style="width: 220px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $index => $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $index }}</td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td class="d-none d-md-table-cell text-muted">
                                    {{ \Illuminate\Support\Str::limit($category->description ?: '-', 70) }}
                                </td>
                                <td><span class="count-pill">{{ $category->menus_count }} menu</span></td>
                                <td class="text-end">
                                    <div class="action-group">
                                        <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-light" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-light" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                              data-confirm-delete data-name="kategori &quot;{{ $category->name }}&quot;">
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

        @if ($categories->hasPages())
            <div class="panel-footer">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
