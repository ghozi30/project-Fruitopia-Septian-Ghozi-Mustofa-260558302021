# Fruitopia — Fresh Fruit E-Commerce

**Fruitopia** adalah aplikasi web e-commerce penjualan buah segar lokal dan impor berbasis **Laravel 13** dan **Livewire 4**. Aplikasi ini menyediakan pengalaman belanja yang cepat dan responsif untuk pembeli (katalog interaktif, keranjang, checkout COD, pelacakan status pesanan dengan notifikasi persisten, wishlist, ulasan produk, dan asisten AI *Tanya Buah*) serta panel operasional lengkap untuk administrator (dashboard analitik, kelola produk & stok, kelola pesanan, dan kelola pengguna).

- **Live Demo**: [https://fruitopia.gezz.my.id](https://fruitopia.gezz.my.id/)

---

## Preview Tampilan

![Preview Halaman Utama Fruitopia](docs/preview-home.jpg)

---

## Fitur Utama

### 1. Storefront & Pembeli (`Buyer`)
- **Katalog Buah Interaktif**: Pencarian real-time di navbar, filter kategori cepat, pengurutan harga/nama/terbaru, filter *Stok Tersedia*, dan slider *Buah Terlaris* yang sinkron dengan data penjualan.
- **Detail Produk & Ulasan**: Menampilkan foto produk (dukungan WebP), harga, status stok, deskripsi, produk terkait, serta ulasan & rating bintang dari pembeli yang telah menyelesaikan pesanan.
- **Keranjang & Checkout COD**: Tambah/ubah jumlah item dengan validasi stok otomatis dan formulir checkout pembayaran tunai di tempat (**COD**).
- **Riwayat & Notifikasi Pesanan**: Pelacakan status pesanan (`Menunggu`, `Diproses`, `Dikirim`, `Selesai`, `Dibatalkan`), pembatalan pesanan otomatis mengembalikan stok, serta lencana notifikasi per status yang persisten dan hilang saat tab dilihat.
- **Wishlist & Profil Akun**: Simpan buah favorit dan kelola profil (nama, nomor HP, alamat pengiriman, serta ubah kata sandi).
- **Asisten AI *Tanya Buah***: Chat interaktif untuk membantu pembeli mencari rekomendasi buah, kisaran harga, dan informasi ketersediaan stok.

### 2. Panel Administrator (`Admin`)
- **Dashboard Analitik**: Ringkasan pesanan hari ini, total pendapatan selesai, antrean pesanan menunggu, peringatan stok menipis, grafik penjualan bulanan, dan daftar 5 buah terlaris.
- **Kelola Produk & Stok**: Tambah, ubah, hapus/nonaktifkan produk, unggah foto produk, serta penyesuaian stok cepat (set stok akhir atau tambah/kurangi stok).
- **Kelola Pesanan**: Filter status pesanan, lihat rincian pesanan dalam modal, perbarui status pesanan secara berurutan (`Menunggu → Diproses → Dikirim → Selesai`), atau batalkan pesanan dengan pengembalian stok otomatis.
- **Kelola Pengguna**: Pantau daftar akun pembeli beserta total pesanan dan total belanja.

### 3. Keamanan & Kualitas
- **Role-Based Access Control (RBAC)** memisahkan akses `guest`, `buyer`, dan `admin` (HTTP 403 untuk akses tidak sah).
- **Security Headers**: `Strict-Transport-Security` (HSTS), `Content-Security-Policy` (CSP), `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, dan `Permissions-Policy`.
- **Automated Testing**: 91 test case Pest (`824` assertions) mencakup alur katalog, keranjang, checkout, siklus pesanan, admin CRUD, autentikasi, dan optimasi halaman.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| **Backend** | PHP 8.3+, Laravel 13 (`laravel/framework ^13.17`) |
| **Frontend Reactive** | Livewire 4 (`livewire/livewire ^4.0`), Livewire Volt (`^1.7`), Alpine.js |
| **Styling & Build** | Tailwind CSS 3 (`tailwindcss ^3.1`), Vite 8 (`vite ^8.0`) |
| **Database** | PostgreSQL (Supabase untuk produksi) / SQLite / MySQL |
| **Testing & Quality** | Pest 5 (`pestphp/pest ^5.3`), Laravel Pint (`laravel/pint ^1.27`) |
| **Deployment** | Vercel (`vercel-php`) + Supabase PostgreSQL |

---

## Struktur Folder Project

```text
fruitopia/
├── api/                        # Entrypoint serverless Vercel (index.php)
├── app/
│   ├── Actions/                # Business logic terisolasi (Cart, Order, Review, Wishlist)
│   ├── Http/Middleware/        # Middleware keamanan & RBAC (RoleMiddleware, SecurityHeaders)
│   ├── Livewire/               # Komponen interaktif Storefront & Admin
│   │   ├── Admin/              # Dashboard, ProductManagement, OrderManagement, UserManagement
│   │   └── Storefront/         # ProductCatalog, ProductDetail, CartPage, OrderHistory, dll.
│   ├── Models/                 # Eloquent Models (User, Product, Cart, Order, OrderItem, Wishlist, Review)
│   ├── Providers/              # AppServiceProvider & konfigurasi Livewire
│   └── Support/                # Helper aplikasi (OrderStatusBadgeTracker, dll.)
├── bootstrap/                  # Bootstrap aplikasi & konfigurasi routing/middleware
├── config/                     # File konfigurasi Laravel
├── database/
│   ├── factories/              # Model factories untuk pengujian
│   ├── migrations/             # 14 skema tabel database
│   └── seeders/                # Seeder akun demo & katalog buah awal
├── docs/                       # Dokumentasi & gambar preview tampilan
├── public/                     # Aset publik, logo, dan hasil build Vite
├── resources/
│   ├── css/                    # Tailwind CSS & custom styling (app.css)
│   ├── js/                     # Entrypoint JavaScript (app.js)
│   └── views/                  # Template Blade (layouts, components, livewire)
├── routes/                     # Definisi rute publik, auth, user, dan admin
├── storage/                    # Media upload (storage/app/public) & log aplikasi
├── tests/                      # Automated Feature & Unit tests (Pest)
├── composer.json               # Dependensi & script PHP
├── package.json                # Dependensi & script Node.js/Vite
└── vercel.json                 # Konfigurasi deployment & routing Vercel
```

---

## Cara Instalasi

### Prasyarat
- PHP **8.3+** (dengan ekstensi `pdo_pgsql` / `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer**
- **Node.js 20+** & **NPM**
- Database **PostgreSQL** / **MySQL** / **SQLite**

### Langkah Instalasi
1. **Clone repository**
   ```bash
   git clone https://github.com/ghozi30/project-Fruitopia-Septian-Ghozi-Mustofa-260558302021.git
   cd project-Fruitopia-Septian-Ghozi-Mustofa-260558302021
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di file `.env`**
   Sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan database lokal Anda (atau gunakan `DB_CONNECTION=sqlite` untuk setup cepat).

5. **Buat symlink storage, jalankan migrasi, dan isi data awal (seeder)**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```

6. **Build aset frontend**
   ```bash
   npm run build
   ```

---

## Cara Menjalankan Project

### Mode Pengembangan (Development)
Jalankan server Laravel dan Vite secara bersamaan:
```bash
composer run dev
```
Atau jalankan secara terpisah pada dua terminal:
```bash
php artisan serve
npm run dev
```
Buka aplikasi di browser pada `http://127.0.0.1:8000` (atau `http://fruitopia.test` jika menggunakan Laravel Herd).

### Akun Demo (Hasil Seeder)

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@fruitopia.test` | `password` |
| **Pembeli 1** | `pembeli1@fruitopia.test` | `password` |
| **Pembeli 2** | `pembeli2@fruitopia.test` | `password` |

### Menjalankan Automated Test
```bash
php artisan test
```
