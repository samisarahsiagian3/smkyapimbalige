# ERD SMKS Yapim Balige

```mermaid
erDiagram
    EKSTRAKURIKULER |o--o{ BERITA : "memiliki"
    USERS |o..o{ SESSIONS : "punya sesi (tanpa FK)"

    USERS {
        bigint id PK
        string name
        string username UK "nullable"
        string email UK
        datetime email_verified_at "nullable"
        string password
        string remember_token "nullable"
        datetime created_at
        datetime updated_at
    }
    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        datetime created_at "nullable"
    }
    SESSIONS {
        string id PK
        bigint user_id "nullable, index"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity
    }
    PROFIL_SEKOLAH {
        bigint id PK
        string nama_sekolah
        string npsn "nullable"
        text visi "nullable"
        text misi "nullable"
        text sejarah "nullable"
        text struktur_organisasi "nullable"
        datetime created_at
        datetime updated_at
    }
    KONTAK_SEKOLAH {
        bigint id PK
        string alamat
        string telepon "nullable"
        string email "nullable"
        string website "nullable"
        datetime created_at
        datetime updated_at
    }
    STATISTIK_SEKOLAH {
        bigint id PK
        string periode
        int jumlah_laki_laki
        int jumlah_perempuan
        int jumlah_guru
        int jumlah_rombel
        datetime created_at
        datetime updated_at
    }
    FORMULIR_PENDAFTARAN {
        bigint id PK
        string judul
        text petunjuk "nullable"
        string file
        datetime created_at
        datetime updated_at
    }
    FASILITAS {
        bigint id PK
        string nama
        text deskripsi "nullable"
        string foto "nullable"
        datetime created_at
        datetime updated_at
    }
    EKSTRAKURIKULER {
        bigint id PK
        string nama
        text deskripsi "nullable"
        string jadwal "nullable"
        string pembina "nullable"
        string icon
        datetime created_at
        datetime updated_at
    }
    BERITA {
        bigint id PK
        bigint ekstrakurikuler_id FK "nullable, null on delete"
        string judul
        date tanggal
        text isi
        string gambar
        string status "publish atau draft"
        datetime created_at
        datetime updated_at
    }
    PENGUMUMAN {
        bigint id PK
        string judul
        date tanggal
        text isi
        string file
        datetime created_at
        datetime updated_at
    }
    GALERI {
        bigint id PK
        string judul
        date tanggal "nullable"
        string foto
        datetime created_at
        datetime updated_at
    }
    PRESTASI {
        bigint id PK
        string judul
        string kategori "nullable"
        string tingkat "nullable"
        string tahun
        string peraih
        text keterangan "nullable"
        string foto "nullable"
        datetime created_at
        datetime updated_at
    }
    ALUMNI {
        bigint id PK
        string nama
        string angkatan
        string pekerjaan "nullable"
        text testimoni "nullable"
        string foto "nullable"
        boolean disetujui
        datetime created_at
        datetime updated_at
    }
    PESAN_KONTAK {
        bigint id PK
        string nama
        string email "nullable"
        string subjek
        text isi
        datetime created_at
        datetime updated_at
    }
    CACHE {
        string key PK
        mediumtext value
        bigint expiration
    }
    CACHE_LOCKS {
        string key PK
        string owner
        bigint expiration
    }
    JOBS {
        bigint id PK
        string queue
        longtext payload
        int attempts
        int reserved_at "nullable"
        int available_at
        int created_at
    }
    JOB_BATCHES {
        string id PK
        string name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options "nullable"
        int cancelled_at "nullable"
        int created_at
        int finished_at "nullable"
    }
    FAILED_JOBS {
        bigint id PK
        string uuid UK
        string connection
        string queue
        longtext payload
        longtext exception
        datetime failed_at
    }
```
