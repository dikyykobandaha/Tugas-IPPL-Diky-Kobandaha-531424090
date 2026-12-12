@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ringkasan</h1>
            <p>Angka di bawah ini diambil langsung dari database.</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Tambah Menu
        </a>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-menu"><i class="bi bi-card-list"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['menus']) }}</div>
                    <div class="stat-label">Total Menu</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-category"><i class="bi bi-tags"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['categories']) }}</div>
                    <div class="stat-label">Total Kategori</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-available"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['available']) }}</div>
                    <div class="stat-label">Menu Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-unavailable"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['unavailable']) }}</div>
                    <div class="stat-label">Menu Tidak Tersedia</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mt-1">
        <div class="col-12 col-xl-7">
            <div class="panel">
                <div class="panel-head">
                    <h2>Menu Terbaru</h2>
                    <a href="{{ route('admin.menus.index') }}" class="panel-link">Lihat semua</a>
                </div>

                @if ($latestMenus->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada menu. Tambahkan menu pertama Anda.</p>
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestMenus as $menu)
                                    <tr>
                                        <td>
                                            <div class="menu-cell">
                                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb">
                                                <a href="{{ route('admin.menus.show', $menu) }}" class="menu-cell-name">
                                                    {{ $menu->name }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">{{ $menu->category->name ?? '-' }}</td>
                                        <td class="text-nowrap">{{ $menu->formatted_price }}</td>
                                        <td>
                                            <span class="badge-status {{ $menu->isAvailable() ? 'is-available' : 'is-unavailable' }}">
                                                {{ $menu->isAvailable() ? 'Tersedia' : 'Tidak tersedia' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="panel">
                <div class="panel-head">
                    <h2>Aksi Cepat</h2>
                </div>
                <div class="quick-actions">
                    <a href="{{ route('admin.menus.create') }}" class="quick-action">
                        <i class="bi bi-plus-circle"></i>
                        <div>
                            <strong>Tambah Menu</strong>
                            <span>Unggah foto dan isi detail menu baru.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="quick-action">
                        <i class="bi bi-tag"></i>
                        <div>
                            <strong>Tambah Kategori</strong>
                            <span>Kelompokkan menu agar mudah dicari.</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.qrcode.index') }}" class="quick-action">
                        <i class="bi bi-qr-code"></i>
                        <div>
                            <strong>QR Code Menu</strong>
                            <span>Tampilkan dan unduh QR Code dalam format PNG.</span>
                        </div>
                    </a>
                    <a href="{{ route('menu.index') }}" target="_blank" rel="noopener" class="quick-action">
                        <i class="bi bi-phone"></i>
                        <div>
                            <strong>Halaman Menu Pelanggan</strong>
                            <span>Buka tampilan menu yang dilihat pelanggan.</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
