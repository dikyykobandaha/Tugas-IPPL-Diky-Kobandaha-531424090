@extends('layouts.admin')

@section('title', 'QR Code')
@section('page-title', 'QR Code')

@section('content')
    <div class="page-head">
        <div>
            <h1>QR Code Menu</h1>
            <p>Satu QR Code untuk seluruh pelanggan. Arahkan ke halaman menu digital restoran.</p>
        </div>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-12 col-lg-6">
            <div class="panel qr-panel">
                <span class="qr-label"><i class="bi bi-qr-code"></i> QR Code Halaman Menu</span>
                <div class="qr-frame">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code menu {{ config('restaurant.name') }}">
                </div>
                <p class="qr-restaurant">{{ config('restaurant.name') }}</p>
                <a href="{{ route('admin.qrcode.download') }}" class="btn btn-brand qr-download">
                    <i class="bi bi-download"></i> Unduh QR Code (PNG)
                </a>
                <p class="qr-hint">Simpan file PNG, lalu cetak dan tempelkan di meja atau pintu masuk restoran.</p>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="panel">
                <h2 class="panel-form-title">Alamat Halaman Menu</h2>
                <p class="text-muted">QR Code ini berisi alamat halaman menu, bukan data menu. Data menu diambil langsung dari database.</p>

                <label for="menuUrl" class="form-label">URL tujuan QR Code</label>
                <div class="input-group mb-3">
                    <input type="text" id="menuUrl" class="form-control" value="{{ $menuUrl }}" readonly>
                    <button type="button" class="btn btn-light" data-copy-target="#menuUrl">
                        <i class="bi bi-clipboard"></i> Salin
                    </button>
                </div>

                <ul class="info-list">
                    <li>
                        <i class="bi bi-check2-circle"></i>
                        <span>Perubahan menu, harga, foto, atau status ketersediaan langsung tampil pada halaman ini. QR Code tidak perlu dibuat ulang.</span>
                    </li>
                    <li>
                        <i class="bi bi-wifi"></i>
                        <span>Pada mode lokal, alamat <code>127.0.0.1</code> hanya bisa dibuka dari komputer ini. Untuk menguji lewat ponsel, jalankan server dengan perintah berikut, lalu buka alamat IP lokal komputer dari ponsel (jaringan Wi-Fi yang sama).
                            <span class="info-code">php artisan serve --host=0.0.0.0 --port=8000</span>
                        </span>
                    </li>
                    <li>
                        <i class="bi bi-globe2"></i>
                        <span>Setelah aplikasi dipasang di hosting atau domain publik, buka halaman ini kembali dan unduh QR Code baru agar berisi alamat domain yang benar.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
