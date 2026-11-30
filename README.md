# Walkthrough: Implementasi SisaRasa (Laravel + MySQL)

Platform **SisaRasa** telah berhasil dibangun secara penuh sesuai dengan spesifikasi blueprint, mencakup seluruh **Tahap 1 s.d. Tahap 4** berbasis Laravel 12, MySQL 8.0, Blade, Tailwind CSS, Leaflet Maps, dan BaconQrCode SVG.

---

## Ringkasan Pencapaian Berdasarkan Tahapan

### Tahap 1: Setup Proyek, Skema MySQL, Model Eloquent, Seeder & RBAC
- **Database & Koneksi**: Menggunakan MySQL 8.0 di `127.0.0.1:3306` database `sisarasa` (dan `sisarasa_test`).
- **Migrasi Tabel Utama**:
  1. [`users`](file:///c:/SISARASA/database/migrations/0001_01_01_000000_create_users_table.php): `role` (`buyer`, `merchant`, `admin`), `status` (`active`, `suspended`), `phone`.
  2. [`merchants`](file:///c:/SISARASA/database/migrations/2026_01_01_000010_create_merchants_table.php): `user_id`, `store_name`, `address`, `latitude` & `longitude` (`DECIMAL(10,7)`), `operating_hours`, `verification_status` (`pending`, `approved`, `rejected`, `needs_revision`).
  3. [`categories`](file:///c:/SISARASA/database/migrations/2026_01_01_000020_create_categories_table.php): `name`, `slug`, `icon`, `is_active`.
  4. [`surplus_offers`](file:///c:/SISARASA/database/migrations/2026_01_01_000030_create_surplus_offers_table.php): `merchant_id`, `category_id`, `title`, `offer_type` (`surprise_bag`, `specific_item`), `original_price`, `discounted_price`, `total_qty`, `remaining_qty`, `pickup_start_at`, `pickup_end_at`, `allergen_notes`, `status` (`draft`, `active`, `sold_out`, `expired`, `paused`).
  5. [`orders`](file:///c:/SISARASA/database/migrations/2026_01_01_000040_create_orders_table.php): `order_code` (unik), `qr_token` (unik), `user_id`, `surplus_offer_id`, `quantity`, `total_amount`, `status` (`pending_payment`, `paid_ready_for_pickup`, `picked_up`, `no_show`, `cancelled`, `disputed`), `picked_up_at`.
  6. [`disputes`](file:///c:/SISARASA/database/migrations/2026_01_01_000050_create_disputes_table.php): `order_id`, `user_id`, `reason_category`, `description`, `resolution_status` (`open`, `in_review`, `resolved_refund`, `resolved_rejected`), `admin_notes`.
  7. [`reviews`](file:///c:/SISARASA/database/migrations/2026_01_01_000060_create_reviews_table.php): `order_id`, `user_id`, `merchant_id`, `rating`, `comment`.
- **RBAC Middleware**:
  - [`RoleMiddleware`](file:///c:/SISARASA/app/Http/Middleware/RoleMiddleware.php): Mengatur hak akses rute berdasarkan role pengguna.
  - [`CheckActiveUser`](file:///c:/SISARASA/app/Http/Middleware/CheckActiveUser.php): Menolak dan me-logout pengguna berstatus `suspended`.
  - [`CheckMerchantApproved`](file:///c:/SISARASA/app/Http/Middleware/CheckMerchantApproved.php): Mencegah toko yang belum berstatus `approved` untuk mempublikasikan tawaran.
- **Seeder Lengkap**: Akun pembeli, beberapa mitra toko terverifikasi dengan koordinat Jakarta (Tebet, Menteng, Senopati), toko status `pending` (Tanah Abang), penawaran makanan aktif hari ini, pesanan siap ambil, pesanan selesai berulasan, dan pesanan sengketa contoh.

---

### Tahap 2: Fitur Pembeli
- **Pencarian Terdekat dengan Formula Haversine MySQL**:
  - Implementasi `scopeNearLocation` pada [`SurplusOffer`](file:///c:/SISARASA/app/Models/SurplusOffer.php#L68) yang menghitung jarak $km$ langsung di database MySQL:
    $$(6371 \times \arccos(\cos(\text{radians}(\text{lat})) \times \cos(\text{radians}(\text{merchant.lat})) \times \cos(\text{radians}(\text{merchant.lng}) - \text{radians}(\text{lng})) + \sin(\text{radians}(\text{lat})) \times \sin(\text{radians}(\text{merchant.lat}))))$$
  - Filter otomatis berdasarkan radius jarak, kategori makanan, dan tipe penawaran (*Surprise Bag* / *Item Spesifik*).
- **Deteksi Lokasi GPS & Fallback Manual**:
  - Tombol "GPS Saya" menggunakan HTML5 Geolocation API.
  - Pilihan cepat area preset: Jakarta Pusat (Monas), Jakarta Selatan (Blok M), Jakarta Selatan (Tebet), Jakarta Barat (Tomang), Bandung, Surabaya.
- **Peta Interaktif Leaflet.js**:
  - Penanda posisi pembeli (pin biru) dan pin toko surplus (pin hijau).
  - Popup interaktif dengan ringkasan harga, sisa kuota, jam pickup, tombol detail, dan tautan rute eksternal Google Maps.
- **Detail Paket & Checkout Anti-Overselling**:
  - Menggunakan `DB::transaction()` dan baris terkunci `lockForUpdate()` pada [`OrderController@checkout`](file:///c:/SISARASA/app/Http/Controllers/Buyer/OrderController.php#L45).
  - Validasi stok dan jam ambil. Pengurangan kuota porsi secara atomik dan otomatis mengubah status menjadi `sold_out` saat kuota 0.
- **Tiket Pickup Digital Pass**:
  - Menampilkan QR Code SVG beresolusi tinggi menggunakan [`QrCodeService`](file:///c:/SISARASA/app/Services/QrCodeService.php) berbasis `qr_token` unik.
  - Menampilkan kode cadangan kasir manual (`order_code`) dengan tombol 1-klik salin.
  - Form ulasan bintang 1-5 setelah pesanan selesai (`picked_up`).
  - Form pembukaan tiket sengketa jika toko tutup atau ada kendala kelayakan makanan.

---

### Tahap 3: Fitur Pemilik Toko (Merchant Portal)
- **Profil & Pemetik Koordinat GPS Peta**:
  - Pemetik lokasi interaktif dengan Leaflet: mengklik peta atau menyeret marker secara dinamis memperbarui nilai `latitude` dan `longitude` toko.
  - Penanda status verifikasi toko (`approved`, `pending`, `needs_revision` beserta catatan revisi dari admin).
- **CRUD Penawaran Surplus Food**:
  - Pembuatan dan pengeditan penawaran (*Surprise Bag* atau *Item Spesifik*), harga normal vs diskon SisaRasa, kuota stok porsi, rentang waktu pengambilan (*pickup window*), catatan alergen, dan pengaturan status (*active*, *draft*, *paused*).
- **Terminal Verifikasi Pengambilan Kasir**:
  - Input manual pencarian `order_code` atau `qr_token`.
  - Scanner kamera terintegrasi (`html5-qrcode`) untuk memindai QR code dari HP pembeli secara *real-time*.
  - Rincian konfirmasi pelanggan sebelum menyerahkan makanan.
  - Tombol "Konfirmasi Pengambilan" (mengubah status menjadi `picked_up` dan mencatat waktu `picked_up_at`) serta tombol "Tandai Tidak Hadir (No-Show)".
- **Rekap Pendapatan & Dampak Lingkungan**:
  - Statistik total pendapatan dari pesanan selesai, jumlah porsi terselamatkan (*rescued meals*), dan daftar pesanan pelanggan berfilter.

---

### Tahap 4: Fitur Admin
- **Dashboard Metrik Utama**:
  - Statistik porsi makanan terselamatkan, toko mitra aktif, total perputaran transaksi, antrean verifikasi, dan tiket sengketa terbuka.
- **Pusat Verifikasi Toko**:
  - Peninjauan data toko baru, alamat, jam operasional, dan lokasi koordinat peta.
  - Aksi verifikasi: **Setujui (Approved)**, **Minta Revisi (Needs Revision)** dengan catatan revisi, atau **Tolak (Rejected)** dengan alasan.
- **Manajemen Pengguna**:
  - Tabel pengguna dengan filter peran (`buyer`, `merchant`, `admin`) dan status (`active`, `suspended`).
  - Tombol penonaktifan akun (*suspend*) dan pengaktifan kembali, dengan proteksi keamanan agar admin tidak men-suspend dirinya sendiri.
- **Pusat Resolusi Sengketa Transaksi**:
  - Mediasi komplain pembeli: status *open* $\rightarrow$ *in_review* $\rightarrow$ *resolved_refund* / *resolved_rejected* beserta catatan resmi administrator.
- **Pengelolaan Kategori & Konfigurasi Platform**:
  - Tambah/edit kategori makanan dan toggle status aktif/nonaktif.
  - Konfigurasi radius pencarian default ($km$), toleransi waktu ambil (*grace period*), dan biaya platform.

---

## Hasil Pengujian Otomatis

Seluruh 6 skenario inti diuji menggunakan test suite [`SisaRasaCoreTest`](file:///c:/SISARASA/tests/Feature/SisaRasaCoreTest.php) di database MySQL:

```bash
php artisan test --filter=SisaRasaCoreTest
```

**Hasil Eksekusi:**
- `✓ haversine distance calculation in mysql` (0.22s) — Pengurutan jarak toko terdekat valid dengan Haversine MySQL.
- `✓ transaction prevents overselling when stock is limited` (0.15s) — Mencegah overselling saat stok sisa 1 diperebutkan secara simultan.
- `✓ qr code svg generation` (0.11s) — Generator QR SVG merender token dengan benar.
- `✓ merchant pickup verification flow` (0.11s) — Verifikasi token oleh toko mengubah status pesanan menjadi `picked_up`.
- `✓ suspended user is prevented` (0.09s) — Middleware RBAC menolak dan mengeluarkan akun berstatus `suspended`.
- `✓ admin dispute refund resolution` (0.07s) — Resolusi sengketa oleh admin membatalkan pesanan dan mengembalikan dana.

**Status: 6 passed (26 assertions), Duration: 2.20s.**

---

## Akun Demo untuk Pengujian Cepat

Halaman login (`/login`) menyediakan tombol 1-klik untuk langsung mengisi kredensial berikut:

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Pembeli (Buyer)** | `buyer@sisarasa.id` | `password` | Eksplorasi terdekat, pemesanan, tiket QR, riwayat, ulasan, sengketa |
| **Pemilik Toko (Approved)** | `baker@sisarasa.id` | `password` | Toko Roti Berkah (Tebet), kelola stok penawaran & terminal verifikasi pickup |
| **Pemilik Toko (Pending)** | `newtoko@sisarasa.id` | `password` | Kedai Kopi Senja (Tanah Abang), menunggu verifikasi admin |
| **Administrator** | `admin@sisarasa.id` | `password` | Verifikasi toko, mediasi sengketa, kelola pengguna & kategori |
| **Akun Suspended** | `troublemaker@sisarasa.id` | `password` | Menguji proteksi akun dinonaktifkan oleh admin |

---

## Cara Menjalankan Aplikasi

Untuk menjalankan server pengembangan lokal:

```bash
# Jalankan web server Laravel
php artisan serve
```

Buka peramban di [http://localhost:8000](http://localhost:8000).
Aset Tailwind CSS dan Vite telah dikompilasi siap pakai di folder `public/build`.
