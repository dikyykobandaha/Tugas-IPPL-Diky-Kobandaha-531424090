# QRMenu — Menu Digital Restoran Berbasis QR Code

**Judul proyek:** Rancang Bangun Aplikasi Menu Digital Berbasis Web Menggunakan QR Code pada Restoran

**Repositori GitHub:** <https://github.com/dikyykobandaha/Tugas-IPPL-Diky-Kobandaha-531424090>

QRMenu adalah aplikasi web untuk **satu** restoran atau kafe. Pelanggan memindai satu QR Code yang sama, lalu browser membuka halaman menu digital restoran. Pelanggan tidak perlu membuat akun, login, mengunduh aplikasi, atau memesan makanan lewat sistem. Admin masuk ke area pengelolaan untuk mengatur kategori, menu, foto, harga, dan status ketersediaan.

## Fitur utama

**Halaman pelanggan (`/menu`, tanpa login)**

- Menampilkan nama restoran, tagline, deskripsi singkat, jam buka, dan alamat.
- Seluruh kategori dan menu diambil langsung dari database.
- Setiap menu menampilkan foto, nama, harga (format Rupiah), deskripsi, dan status ketersediaan.
- Menu tidak tersedia tetap ditampilkan dengan label "Tidak tersedia" dan foto yang diredupkan.
- Filter kategori (chip di bagian atas) berfungsi tanpa JavaScript, yaitu lewat URL `?category=ID`.
- Tampilan responsif dengan prioritas ponsel (Bootstrap 5, kartu menu dengan rasio foto tetap).

**Area admin (butuh login)**

- Login admin dengan email dan password (Laravel Auth, password di-hash, CSRF protection).
- Dashboard berisi jumlah menu, jumlah kategori, jumlah menu tersedia, dan menu tidak tersedia — semuanya dihitung dinamis dari database.
- CRUD kategori: tambah, lihat, edit, hapus.
- CRUD menu: tambah, lihat, edit, hapus, termasuk unggah/ganti foto dan ubah status ketersediaan (langsung dari tabel menu).
- Pencarian dan filter menu berdasarkan kategori serta status.
- Notifikasi sukses/gagal untuk setiap aksi dan konfirmasi (modal) sebelum menghapus data.
- Halaman QR Code yang menampilkan QR Code halaman menu dan tombol **Unduh QR Code (PNG)**.

**QR Code**

- Satu QR Code untuk seluruh pelanggan. Isi QR Code adalah URL halaman menu, **bukan** data menu.
- QR Code dibuat dari library `endroid/qr-code` (renderer PNG memakai ekstensi GD).
- Ketika data menu berubah, QR Code tidak perlu dibuat ulang karena halaman menu membaca database setiap kali dibuka.

## Yang sengaja tidak dibuat

Sesuai ruang lingkup: tidak ada pemesanan, keranjang belanja, pembayaran, transaksi, laporan pendapatan, pengelolaan meja, akun pelanggan, dan multi-restoran.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 (MVC) |
| Database | MySQL 8 (`qrmenu`), Eloquent ORM + migration |
| Frontend | Blade, HTML, CSS, JavaScript, Bootstrap 5.3 (disimpan lokal di `public/assets`, tanpa CDN) |
| QR Code | `endroid/qr-code` v5 (butuh ekstensi GD, sudah aktif secara default di Laragon) |
| Lingkungan | Laragon (Apache/MySQL/PHP), VS Code, Google Chrome |
| Pengujian | PHPUnit / `php artisan test` |

## Persyaratan sistem

- PHP 8.1 atau lebih baru dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `xml`, `curl`.
- Composer 2.
- MySQL 8 (bawaan Laragon).
- Laragon, VS Code, dan Google Chrome (disarankan).

## Struktur proyek (bagian penting)

```
qrmenu/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── MenuController.php            # halaman menu pelanggan (publik)
│   │   │   └── Admin/
│   │   │       ├── AuthController.php        # login & logout
│   │   │       ├── DashboardController.php   # statistik dashboard
│   │   │       ├── CategoryController.php    # CRUD kategori
│   │   │       ├── MenuController.php        # CRUD menu + foto + status
│   │   │       └── QrCodeController.php      # tampil & unduh QR PNG
│   │   └── Requests/
│   │       ├── CategoryRequest.php           # validasi kategori
│   │       └── MenuRequest.php               # validasi menu + foto
│   └── Models/
│       ├── Category.php
│       ├── Menu.php
│       └── User.php
├── config/restaurant.php                     # nama & info restoran (dari .env)
├── docs/
│   └── riwayat-percakapan-freebuff.md        # hasil ekspor percakapan pengembangan (dokumentasi)
├── database/
│   ├── migrations/                           # users, categories, menus
│   ├── seeders/                              # AdminSeeder, CategorySeeder, MenuSeeder
│   └── seeders/images/                       # foto menu demo (gambar placeholder)
├── public/assets/                            # Bootstrap 5, ikon, CSS & JS aplikasi
├── resources/views/
│   ├── layouts/app.blade.php                 # layout halaman pelanggan
│   ├── layouts/admin.blade.php               # layout admin (sidebar + topbar)
│   ├── menu/index.blade.php                  # halaman menu digital
│   └── admin/                                # login, dashboard, kategori, menu, qrcode
├── routes/web.php                            # semua route publik & admin
└── tests/Feature/                            # 36 pengujian otomatis
```

## Struktur database

**users** — autentikasi admin: `id`, `name`, `email`, `password`, `timestamps`.

**categories** — `id`, `name` (unik, maks. 100), `description` (nullable, maks. 255), `timestamps`.

**menus** — `id`, `category_id` (foreign key ke `categories.id`), `name`, `description`, `price` (`DECIMAL(10,2)` agar aman untuk nilai mata uang), `image` (path di disk `public`), `availability` (`ENUM('tersedia','tidak_tersedia')`, default `tersedia`), `timestamps`.

Relasi: satu kategori punya banyak menu (`Category hasMany Menu`), satu menu milik satu kategori (`Menu belongsTo Category`). Foreign key memakai aturan **RESTRICT**: kategori yang masih memiliki menu tidak bisa dihapus, sehingga tidak ada data menu yang menggantung. Controller juga memeriksa hal ini dan menampilkan pesan yang jelas.

## Instalasi dan menjalankan (Laragon + VS Code + Chrome)

### 1. Buka proyek di VS Code

1. Buka **Laragon**, klik **Start All** (Apache/MySQL harus berjalan).
2. Letakkan folder `qrmenu` di `C:\laragon\www\`.
3. Buka VS Code → **File → Open Folder** → pilih `C:\laragon\www\qrmenu`.
4. Buka terminal terintegrasi: **Terminal → New Terminal** (PowerShell, CMD, atau Git Bash).

### 2. Pasang dependensi PHP (bila folder `vendor` belum ada)

```bash
composer install
```

### 3. Siapkan file `.env` dan application key

```bash
copy .env.example .env
php artisan key:generate
```

> Di Git Bash/macOS/Linux gunakan `cp .env.example .env`.

### 4. Buat database `qrmenu`

Pilih salah satu cara:

- **phpMyAdmin:** buka `http://localhost/phpmyadmin` → tab **Databases** → nama `qrmenu` → **Create**.
- **Laragon:** menu **Database** → buat database baru dengan nama `qrmenu`.
- **Terminal MySQL:** `mysql -u root -e "CREATE DATABASE qrmenu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`

### 5. Atur koneksi database di `.env`

```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qrmenu
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME`/`DB_PASSWORD` dengan pengaturan MySQL Anda (Laragon default: `root` tanpa password). Jangan pernah mengunggah file `.env` ke GitHub.

### 6. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel `users`, `categories`, `menus`, data admin demo, 3 kategori, dan 8 menu contoh.

### 7. Buat tautan penyimpanan gambar

```bash
php artisan storage:link
```

Tanpa langkah ini foto menu tidak akan tampil di browser.

### 8. Jalankan server Laravel

```bash
php artisan serve
```

Server berjalan di `http://127.0.0.1:8000`.

### 9. Buka di Google Chrome

| Halaman | URL |
| --- | --- |
| Menu pelanggan | `http://127.0.0.1:8000/menu` |
| Login admin | `http://127.0.0.1:8000/admin/login` |
| Dashboard admin | `http://127.0.0.1:8000/admin/dashboard` |
| QR Code | `http://127.0.0.1:8000/admin/qr-code` |

Alamat `http://127.0.0.1:8000/` otomatis dialihkan ke halaman menu pelanggan.

### Akun admin demo

| Email | Password |
| --- | --- |
| `admin@qrmenu.test` | `admin12345` |

Password disimpan sebagai hash (bcrypt). Ganti password dengan aman untuk pemakaian nyata. Contoh membuat admin baru:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin Baru',
    'email' => 'adminbaru@qrmenu.test',
    'password' => \Illuminate\Support\Facades\Hash::make('password-kuat-anda'),
]);
```

## Foto menu demo dan cara menggantinya

Foto demo disimpan di `database/seeders/images/` dan disalin oleh `MenuSeeder` ke `storage/app/public/menus/`. Gambar tersebut adalah **foto placeholder yang dibuat khusus untuk demonstrasi**, bukan foto berhak cipta milik pihak lain.

Cara mengganti dengan foto milik sendiri:

1. Login ke area admin → **Kelola Menu** → pilih menu → **Edit**.
2. Pada bagian **Foto Menu**, klik **Pilih Foto** dan ambil foto dari perangkat Anda.
3. Format yang diterima: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB. Pratinjau foto langsung terlihat sebelum disimpan.
4. Klik **Simpan Perubahan**. Foto lama otomatis dihapus dari `storage/app/public/menus/` agar tidak menumpuk.

Jika sebuah menu belum punya foto, halaman publik memakai `public/assets/img/menu-placeholder.jpg`. Data demo (kategori dan menu contoh) boleh diubah atau dihapus kapan saja lewat panel admin.

## QR Code: cara kerja dan pengujian

- Isi QR Code adalah `route('menu.index')`, yaitu `http://127.0.0.1:8000/menu` saat berjalan lokal.
- Halaman QR menampilkan kode tersebut dan tombol **Unduh QR Code (PNG)** (nama file `qrmenu-qr-code.png`, 1000 × 1000 piksel, error correction level H).
- Simpan PNG, cetak, lalu tempelkan di meja atau pintu masuk.

**Menyiapkan QR Code untuk domain asli:** buka `.env`, ubah `APP_URL` menjadi domain/hosting Anda (mis. `https://menu.restoranku.com`), jalankan `php artisan config:clear`, lalu buka halaman QR Code dan unduh ulang. QR Code tetap satu alamat tetap; perubahan isi menu tidak memengaruhi QR Code.

### Menguji lewat ponsel (jaringan Wi-Fi yang sama)

`127.0.0.1` hanya bisa dibuka dari komputer yang menjalankan server. Langkah untuk ponsel:

1. Cari alamat IP lokal komputer: jalankan `ipconfig` (Windows) dan catat **IPv4 Address**, mis. `192.168.1.10`.
2. Hentikan server, lalu jalankan ulang agar menerima koneksi dari perangkat lain:

   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. Ubah `APP_URL=http://192.168.1.10:8000` di `.env`, lalu `php artisan config:clear`.
4. Buka `http://192.168.1.10:8000/admin/qr-code` di komputer dan unduh QR Code baru (QR Code lama masih berisi `127.0.0.1`).
5. Buka kamera ponsel atau aplikasi pemindai QR, pindai kode, lalu buka hasilnya di browser ponsel. Pastikan ponsel dan komputer berada di Wi-Fi yang sama dan Windows Firewall mengizinkan PHP.
6. Jika halaman tidak terbuka, periksa firewall Windows (izinkan `php.exe`) dan pastikan PHP tidak memblokir port 8000.

QR Code lokal **tidak dapat** diakses lewat internet. Untuk itu aplikasi harus dipasang di hosting/domain publik.

## Pengujian otomatis

```bash
php artisan test
```

Hasil terakhir di lingkungan pengembangan: **36 tes lulus, 160 assertion**, mencakup:

- halaman menu publik (isi database, filter kategori, ID kategori tidak valid);
- login/logout admin, perlindungan route, password ter-hash;
- CRUD kategori termasuk aturan kategori tidak boleh dihapus saat masih punya menu;
- CRUD menu, validasi (nama/kategori/deskripsi/harga/foto), harga negatif, file bukan gambar, foto > 2 MB;
- ganti foto (file lama terhapus), update tanpa ganti foto, ubah status ketersediaan;
- dashboard menghitung statistik dari database;
- halaman QR Code dan unduhan PNG (header `image/png` + tanda tangan PNG valid).

Tes memakai database terpisah `qrmenu_test` (lihat `phpunit.xml`), jadi data `qrmenu` tetap aman. Buat database itu sekali:

```bash
mysql -u root -e "CREATE DATABASE qrmenu_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## Checklist pengujian manual di Chrome

1. **Login admin** — buka `/admin/login`, coba password salah (muncul pesan "Email atau password salah."), lalu masuk dengan akun demo. Anda diarahkan ke dashboard.
2. **Proteksi halaman** — keluar (Logout), lalu buka `/admin/dashboard`. Anda harus dialihkan ke halaman login.
3. **Dashboard dinamis** — catat angka Total Menu, Total Kategori, Menu Tersedia. Tambahkan/hapus satu menu, lalu lihat angka berubah.
4. **Tambah kategori** — Kategori Menu → Tambah Kategori → isi nama & deskripsi → Simpan. Muncul notifikasi hijau, kategori tampil di tabel.
5. **Validasi kategori** — simpan nama kosong atau nama yang sudah ada; pesan kesalahan berbahasa Indonesia tampil.
6. **Edit kategori** — ubah nama/deskripsi → Simpan. Perubahan terlihat di tabel.
7. **Hapus kategori** — klik ikon hapus; modal konfirmasi muncul. Batalkan (data tetap). Lalu coba hapus kategori yang masih punya menu: sistem menolak dengan pesan yang jelas.
8. **Tambah menu** — Kelola Menu → Tambah Menu → isi nama, kategori, harga, deskripsi, status, unggah foto JPG/PNG → Simpan. Menu muncul di daftar dan di `/menu`.
9. **Validasi menu** — coba harga `-1000`, harga kosong, nama kosong, foto kosong, dan file PDF. Semua ditolak dengan pesan jelas.
10. **Edit menu & harga** — ubah harga (mis. 25000 → 30000) → Simpan. Buka `/menu` (refresh) dan pastikan harga berubah.
11. **Ganti foto** — edit menu, pilih foto baru, simpan. Foto baru tampil, file lama hilang dari `storage/app/public/menus`.
12. **Ubah status ketersediaan** — di daftar menu klik **Nonaktifkan**. Buka `/menu`; menu tetap tampil dengan label merah "Tidak tersedia". Klik **Aktifkan** untuk mengembalikan.
13. **Hapus menu** — klik ikon hapus, konfirmasi. Menu hilang dari admin dan `/menu`; file fotonya juga terhapus.
14. **Halaman publik tanpa login** — buka jendela Incognito dan kunjungi `/menu`. Halaman tampil tanpa login.
15. **Filter kategori** — klik chip kategori (mis. "Minuman"). URL berubah menjadi `/menu?category=3` dan hanya menu kategori itu yang tampil. Klik "Semua Menu" untuk kembali.
16. **Responsif** — buka DevTools (F12) → mode perangkat, pilih iPhone/Android dan lebar 320 px, 768 px, juga tampilan desktop. Tidak boleh ada kartu atau tabel yang berantakan.
17. **QR Code tampil** — buka `/admin/qr-code`. QR Code tampil beserta URL `http://127.0.0.1:8000/menu`.
18. **Unduh QR Code** — klik **Unduh QR Code (PNG)**; file `qrmenu-qr-code.png` tersimpan dan bisa dibuka. Pindai dengan kamera ponsel: hasilnya harus membuka halaman menu digital (untuk ponsel, ikuti langkah IP lokal di atas).

## Keamanan

- Autentikasi memakai guard Laravel; semua route `/admin/*` dilindungi middleware `auth`.
- Password di-hash bcrypt dan tidak pernah disimpan sebagai teks biasa.
- Semua formulir memakai CSRF token (`@csrf`); login dibatasi 5 percobaan per menit.
- Validasi dilakukan di server melalui Form Request, bukan hanya di browser.
- Foto menu dibatasi tipe dan ukurannya; file disimpan di `storage/app/public/menus`, bukan di folder publik langsung.
- Halaman publik tidak menampilkan tautan, email admin, atau informasi sensitif.

## Dokumentasi

Folder `docs/` berisi hasil ekspor percakapan pengembangan aplikasi ini dengan asisten Freebuff:

- [`docs/riwayat-percakapan-freebuff.md`](docs/riwayat-percakapan-freebuff.md) — catatan lengkap proses perancangan, pembuatan kode, dan pengujian aplikasi.

Nilai rahasia seperti `APP_KEY` pada berkas ekspor sudah disamarkan sebelum diunggah.

## Unggah ke GitHub

Repositori: <https://github.com/dikyykobandaha/Tugas-IPPL-Diky-Kobandaha-531424090> (branch `main`).

File `.env`, `vendor/`, `node_modules/`, `public/storage`, `serve.log`, dan file unggahan pengguna tidak ikut diunggah karena sudah dikecualikan oleh `.gitignore`. Hanya `.env.example` yang disertakan sebagai contoh konfigurasi.

Untuk mengirim perubahan berikutnya:

```bash
git add .
git status                     # pastikan .env tidak terdaftar
git commit -m "pesan perubahan"
git push origin main
```

File yang wajib ada di repository: `composer.json`, `composer.lock`, `.env.example`, `app/`, `bootstrap/`, `config/`, `database/`, `docs/`, `public/`, `resources/`, `routes/`, `storage/` (struktur & `.gitignore`), `tests/`, `README.md`, `.gitignore`.

## Troubleshooting

| Masalah | Solusi |
| --- | --- |
| `SQLSTATE[HY000] [2002]` saat migrate | MySQL Laragon belum berjalan; klik **Start All**, cek `DB_HOST`/`DB_PORT` di `.env`. |
| Halaman 419 Page Expired | Sesi kedaluwarsa; muat ulang halaman login. Pastikan `SESSION_DRIVER=file` dan folder `storage/framework` dapat ditulis. |
| Foto menu tidak muncul | Jalankan `php artisan storage:link`, lalu pastikan `.env` `APP_URL` sesuai alamat yang dibuka. |
| Tampilan tanpa CSS | Pastikan folder `public/assets` ada dan server dijalankan dari folder proyek (`php artisan serve`). |
| Error "You need to install the imagick extension" | Proyek ini memakai `endroid/qr-code` dengan GD, bukan Imagick. Aktifkan `extension=gd` di `php.ini` lalu restart terminal/PHP. |
| Perubahan `.env` tidak terpakai | Jalankan `php artisan config:clear`. |
| QR tidak terbuka di ponsel | Gunakan `--host=0.0.0.0`, alamat IP lokal, dan Wi-Fi yang sama; izinkan PHP di Windows Firewall. |

## Lisensi

Kode aplikasi dibuat untuk keperluan akademik dan dapat dikembangkan lebih lanjut. Data menu dan foto pada seeder adalah data demonstrasi.
