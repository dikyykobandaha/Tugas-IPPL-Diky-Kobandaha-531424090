@extends('layouts.app')

@section('title', 'Menu Digital')

@section('content')
    <header class="menu-hero">
        <div class="container">
            <span class="hero-eyebrow"><i class="bi bi-qr-code"></i> Menu Digital</span>
            <h1 class="hero-title">{{ config('restaurant.name') }}</h1>
            <p class="hero-tagline">{{ config('restaurant.tagline') }}</p>
            <p class="hero-desc">{{ config('restaurant.description') }}</p>
            <div class="hero-meta">
                <span><i class="bi bi-clock"></i> {{ config('restaurant.hours') }}</span>
                <span><i class="bi bi-geo-alt"></i> {{ config('restaurant.address') }}</span>
            </div>
        </div>
    </header>

    <nav class="category-nav sticky-top" aria-label="Filter kategori">
        <div class="container">
            <div class="category-scroll">
                <a href="{{ route('menu.index') }}"
                   class="category-chip {{ $selectedCategory ? '' : 'active' }}">
                    <i class="bi bi-grid"></i> Semua Menu
                </a>
                @foreach ($allCategories as $category)
                    <a href="{{ route('menu.index', ['category' => $category->id]) }}"
                       class="category-chip {{ $selectedCategory && $selectedCategory->id === $category->id ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    <main class="container menu-content">
        @if ($selectedCategory)
            <p class="filter-note">
                Menampilkan kategori <strong>{{ $selectedCategory->name }}</strong>.
                <a href="{{ route('menu.index') }}">Lihat semua menu</a>
            </p>
        @endif

        @forelse ($categories as $category)
            <section class="menu-section" id="kategori-{{ $category->id }}">
                <div class="section-heading">
                    <div>
                        <h2>{{ $category->name }}</h2>
                        @if ($category->description)
                            <p>{{ $category->description }}</p>
                        @endif
                    </div>
                    <span class="section-count">{{ $category->menus->count() }} menu</span>
                </div>

                @if ($category->menus->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada menu pada kategori ini.</p>
                    </div>
                @else
                    <div class="row g-3 g-md-4">
                        @foreach ($category->menus as $menu)
                            <div class="col-12 col-sm-6 col-lg-4">
                                <article class="menu-card {{ $menu->isAvailable() ? '' : 'is-unavailable' }}">
                                    <div class="menu-card-media">
                                        <img src="{{ $menu->image_url }}" alt="Foto {{ $menu->name }}" loading="lazy">
                                        @unless ($menu->isAvailable())
                                            <span class="badge-unavailable">
                                                <i class="bi bi-x-circle"></i> Tidak tersedia
                                            </span>
                                        @endunless
                                    </div>
                                    <div class="menu-card-body">
                                        <div class="menu-card-top">
                                            <h3>{{ $menu->name }}</h3>
                                            <span class="menu-price">{{ $menu->formatted_price }}</span>
                                        </div>
                                        <p class="menu-desc">{{ $menu->description }}</p>
                                        <span class="menu-status {{ $menu->isAvailable() ? 'status-available' : 'status-unavailable' }}">
                                            <i class="bi {{ $menu->isAvailable() ? 'bi-check-circle' : 'bi-clock-history' }}"></i>
                                            {{ $menu->isAvailable() ? 'Tersedia' : 'Sedang tidak tersedia' }}
                                        </span>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @empty
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Belum ada menu yang tersimpan di database.</p>
            </div>
        @endforelse
    </main>

    <footer class="menu-footer">
        <div class="container">
            <p class="footer-name">{{ config('restaurant.name') }}</p>
            <p class="footer-text">Menu digital ini diperbarui langsung oleh pengelola restoran.</p>
            <p class="footer-copy">&copy; {{ date('Y') }} {{ config('restaurant.name') }}. Semua hak dilindungi.</p>
        </div>
    </footer>
@endsection
