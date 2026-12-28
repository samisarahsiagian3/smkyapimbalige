# Panduan pemasangan perbaikan

## 1. Salin file
Backup proyek dan `database/database.sqlite`, lalu ekstrak zip perbaikan ke root proyek (timpa file lama).

## 2. Tambahkan ke `.env`
    APP_URL=http://127.0.0.1:8000
    ADMIN_DEFAULT_PASSWORD="ganti-dengan-password-kuat-minimal-12-karakter"

Jika memakai cache konfigurasi: `php artisan config:clear`.

## 3. Folder storage dan symlink
Struktur yang benar:

    storage/
    ├── app/
    │   ├── private/
    │   └── public/        <- semua unggahan admin
    │       ├── berita/  pengumuman/  galeri/  fasilitas/
    │       └── prestasi/  alumni/  ekskul/  formulir/
    ├── framework/ (cache/data, sessions, views)
    └── logs/

Subfolder unggahan dibuat otomatis. Lalu jalankan:

    php artisan storage:link

Jika muncul "link already exists" tetapi gambar tetap tidak tampil, hapus `public/storage` (hanya link-nya) lalu ulangi.

## 4. Database, pilih SALAH SATU

A. Pertahankan data (disarankan):

    php artisan db:seed --class=BersihkanDuplikatSeeder
    php artisan db:seed

B. Mulai dari nol. PERINGATAN: semua data terhapus, termasuk data yang Anda input.

    php artisan migrate:fresh --seed

## 5. Build tampilan
    npm install
    npm run build

`vite.config.js` harus memakai plugin Tailwind v4 dengan input `resources/css/app.css` dan `resources/js/app.js` (bawaan Laravel).
Selama aset belum di-build, halaman otomatis memakai CDN.

## 6. Cek manual
- Beranda, Berita, Galeri, Pengumuman (unduh lampiran).
- Login salah 6 kali dalam semenit: muncul halaman "Terlalu banyak percobaan".
- Kirim 4 pesan kontak dalam semenit: kiriman ke-4 ditolak.
