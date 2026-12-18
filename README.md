# Website SMKS Yapim Balige (Laravel + MySQL + Tailwind)

Paket ini adalah *overlay*: file-file yang ditempelkan ke proyek Laravel baru (Laravel 11/12, PHP 8.2+).

## Cara pasang (dari nol)
```bash
composer create-project laravel/laravel smks-yapim
cd smks-yapim
# salin isi folder paket ini (app, config, database, resources, routes) ke dalam smks-yapim, timpa jika diminta
```
Edit `.env`:
```
APP_NAME="SMKS Yapim Balige"
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smks_yapim
DB_USERNAME=root
DB_PASSWORD=
```
Buat database kosong `smks_yapim` di MySQL, lalu:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
- Website: http://127.0.0.1:8000
- Login admin: http://127.0.0.1:8000/login  → username `admin`, password `admin12345` (**segera ganti**).

## Keterlacakan fitur (KF pada Dokumen Analisis Kebutuhan)
| KF | Fitur | Lokasi |
|---|---|---|
| 01–03 | Login, logout, proteksi halaman admin | `AuthController`, middleware `auth` di `routes/web.php` |
| 04–06 | Profil, sejarah, visi-misi, struktur organisasi | menu *Profil Sekolah* |
| 07 | Fasilitas | menu *Fasilitas* |
| 08–10 | Berita (gambar wajib) + cari judul | menu *Berita*, `/berita?q=` |
| 11–12 | Pengumuman + lampiran wajib | menu *Pengumuman* |
| 13–14 | Galeri | menu *Galeri* |
| 15–16 | Prestasi | menu *Prestasi* |
| 17–18 | Ekskul + berita kegiatan | menu *Ekstrakurikuler*, `/berita?ekskul=ID` |
| 19–20 | Statistik jumlah siswa | menu *Statistik Siswa*, grafik di beranda |
| 21–22 | Alumni (hanya yang disetujui tampil) | menu *Alumni* |
| 23–24 | Kontak sekolah | menu *Kontak Sekolah*, `/kontak` |
| 25–26 | Form pesan kontak → disimpan → dibaca admin | `/kontak`, menu *Pesan Kontak* |
| 27–29 | Formulir pendaftaran PDF (unduh, isi manual, cetak) | menu *Formulir Pendaftaran*, `/pendaftaran` |

## Struktur
- `config/crud.php` – definisi semua menu admin (kolom, validasi, upload). Menambah menu baru cukup menambah entri di sini + model + migrasi.
- `app/Http/Controllers/CrudController.php` – satu controller untuk semua kelola data admin.
- `SiteController` – halaman Guest. Template: `layouts/guest.blade.php` dan `layouts/admin.blade.php` (2 template Tailwind sesuai ketentuan tugas).
- Password disimpan ter-hash (KNF-04); upload disimpan di `storage/app/public`.

## Catatan keputusan
- Desain HTML Anda memuat **PPDB Online** (form disimpan ke sistem). Dokumen analisis menyatakan pendaftaran berupa **PDF unduh-isi-cetak** tanpa penyimpanan data calon siswa, jadi yang diimplementasikan mengikuti dokumen analisis. Jika sekolah memang ingin online, tambahkan tabel `pendaftar`.
- Data seed (sejarah, prestasi, nama pembina, dll.) hanyalah contoh; ganti lewat panel admin dengan data resmi sekolah.
- Berita/pengumuman seed menunjuk file contoh yang belum ada; hapus atau ganti melalui admin.
