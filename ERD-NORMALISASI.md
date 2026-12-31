# ERD Ternormalisasi (3NF) - SMKS Yapim Balige

Diterapkan oleh migration `2026_12_29_000001_normalisasi_database.php`.

## Masalah pada struktur lama

| Tabel.kolom | Masalah | Perbaikan |
|---|---|---|
| profil_sekolah.misi | 1NF: beberapa misi dalam satu kolom | tabel MISI |
| profil_sekolah.struktur_organisasi | 1NF: beberapa "jabatan: nama" dalam satu kolom | tabel STRUKTUR_ORGANISASI |
| ekstrakurikuler.jadwal | 1NF: hari dan jam digabung, bisa lebih dari satu hari | tabel JADWAL_EKSKUL |
| alumni.pekerjaan | 1NF: berisi program studi dan jalur masuk | tabel PROGRAM_STUDI + kolom jalur_masuk |
| statistik_sekolah.periode | 1NF: "2026/2027 Gasal" berisi dua data | tahun_ajaran + semester |

## Perapian tambahan (tidak wajib untuk 3NF)
- PEMBINA dipisah agar nama pembina tidak diketik berulang.
- KATEGORI_PRESTASI dan TINGKAT_PRESTASI menjadi tabel acuan agar ejaan seragam.
- KONTAK_SEKOLAH dan STATISTIK_SEKOLAH dihubungkan ke PROFIL_SEKOLAH.

## Alasan memenuhi 2NF dan 3NF
- 2NF: semua primary key satu kolom, jadi tidak ada ketergantungan parsial.
- 3NF: tidak ada kolom non-key yang bergantung pada kolom non-key lain.

## Batasan unik gabungan
- PROGRAM_STUDI (jenjang, nama)

Tabel sistem Laravel (cache, jobs, password_reset_tokens, dll.) tidak digambar.

## Diagram

```mermaid
erDiagram
    PROFIL_SEKOLAH ||--o{ MISI : memiliki
    PROFIL_SEKOLAH ||--o{ STRUKTUR_ORGANISASI : memiliki
    PROFIL_SEKOLAH ||--o| KONTAK_SEKOLAH : memiliki
    PROFIL_SEKOLAH ||--o{ STATISTIK_SEKOLAH : mencatat
    PEMBINA |o--o{ EKSTRAKURIKULER : membina
    EKSTRAKURIKULER ||--o{ JADWAL_EKSKUL : punya
    EKSTRAKURIKULER |o--o{ BERITA : diberitakan
    PROGRAM_STUDI ||--o{ ALUMNI : menerima
    KATEGORI_PRESTASI |o--o{ PRESTASI : mengelompokkan
    TINGKAT_PRESTASI |o--o{ PRESTASI : menentukan
    USERS |o..o{ SESSIONS : "punya sesi"

    PROFIL_SEKOLAH {
        bigint id PK
        string nama_sekolah
        string npsn UK
        text visi
        text sejarah
    }
    MISI {
        bigint id PK
        bigint profil_sekolah_id FK
        int urutan
        text isi
    }
    STRUKTUR_ORGANISASI {
        bigint id PK
        bigint profil_sekolah_id FK
        string jabatan
        string nama_pejabat
        int urutan
    }
    KONTAK_SEKOLAH {
        bigint id PK
        bigint profil_sekolah_id FK,UK
        string alamat
        string telepon
        string email
        string website
    }
    STATISTIK_SEKOLAH {
        bigint id PK
        bigint profil_sekolah_id FK
        string tahun_ajaran
        string semester
        int jumlah_laki_laki
        int jumlah_perempuan
        int jumlah_guru
        int jumlah_rombel
    }
    PEMBINA {
        bigint id PK
        string nama
    }
    EKSTRAKURIKULER {
        bigint id PK
        bigint pembina_id FK
        string nama
        text deskripsi
        string icon
    }
    JADWAL_EKSKUL {
        bigint id PK
        bigint ekstrakurikuler_id FK
        string hari
        time jam_mulai
        time jam_selesai
        string keterangan
    }
    BERITA {
        bigint id PK
        bigint ekstrakurikuler_id FK
        string judul
        date tanggal
        text isi
        string gambar
        string status
    }
    PROGRAM_STUDI {
        bigint id PK
        string jenjang
        string nama
    }
    ALUMNI {
        bigint id PK
        bigint program_studi_id FK
        string nama
        year angkatan
        string jalur_masuk
        text testimoni
        string foto
        boolean disetujui
    }
    KATEGORI_PRESTASI {
        bigint id PK
        string nama UK
    }
    TINGKAT_PRESTASI {
        bigint id PK
        string nama UK
    }
    PRESTASI {
        bigint id PK
        bigint kategori_id FK
        bigint tingkat_id FK
        string judul
        year tahun
        string peraih
        text keterangan
        string foto
    }
    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
    }
    SESSIONS {
        string id PK
        bigint user_id
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }
    PENGUMUMAN {
        bigint id PK
        string judul
        date tanggal
        text isi
        string file
    }
    GALERI {
        bigint id PK
        string judul
        date tanggal
        string foto
    }
    FASILITAS {
        bigint id PK
        string nama
        text deskripsi
        string foto
    }
    FORMULIR_PENDAFTARAN {
        bigint id PK
        string judul
        text petunjuk
        string file
    }
    PESAN_KONTAK {
        bigint id PK
        string nama
        string email
        string subjek
        text isi
    }
```
