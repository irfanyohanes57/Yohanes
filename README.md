# crud_uas_nim — Kuliner Tangsel (UAS Rekayasa Web, NIM akhir 7)

Aplikasi Laravel 12 untuk kategori **Data Tempat Kuliner**
(ID Tempat, Gambar, Nama Tempat, Alamat, Jenis Makanan, Jam Operasional).

## Cara menjalankan (Laragon / XAMPP)
1. Pastikan PHP 8.2+ (disarankan 8.3), Composer, dan MySQL aktif.
2. Buat database kosong bernama `db_uas_nim` (ganti `nim` dengan NIM kamu, lalu samakan `DB_DATABASE` di `.env`).
3. Di folder project:
   ```
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
4. Buka http://localhost:8000
   - Halaman publik: `/`
   - Login admin: `/login` → username `admin`, password `admin123`

## Fitur
- Frontend publik (Bootstrap 5): pencarian, filter jenis makanan, halaman detail.
- Backend (wajib login): dashboard, CRUD lengkap, upload gambar, DataTables, export Excel (DataTables) dan **export PDF** (barryvdh/laravel-dompdf).
- Validasi input di controller dengan pesan berbahasa Indonesia.
- Login memakai tabel `users` dengan kolom `username` dan `password`.
