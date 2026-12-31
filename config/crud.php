<?php

use App\Models as M;


return [
    // ===== Data tunggal (satu baris) =====
    'profil' => ['model' => M\ProfilSekolah::class, 'label' => 'Profil Sekolah', 'icon' => 'fa-school', 'single' => true, 'kf' => 'KF-04–06', 'fields' => [
        ['n' => 'nama_sekolah', 'l' => 'Nama Sekolah', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'npsn', 'l' => 'NPSN', 't' => 'text', 'r' => 'nullable|max:20'],
        ['n' => 'visi', 'l' => 'Visi', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'misi', 'l' => 'Misi (satu poin per baris)', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'sejarah', 'l' => 'Sejarah Sekolah', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'struktur_organisasi', 'l' => 'Struktur Organisasi', 't' => 'textarea', 'r' => 'nullable'],
    ]],
    'kontak' => ['model' => M\KontakSekolah::class, 'label' => 'Kontak Sekolah', 'icon' => 'fa-address-book', 'single' => true, 'kf' => 'KF-23', 'fields' => [
        ['n' => 'alamat', 'l' => 'Alamat', 't' => 'text', 'r' => 'required|max:255'],
        ['n' => 'telepon', 'l' => 'Telepon', 't' => 'text', 'r' => 'nullable|max:30'],
        ['n' => 'email', 'l' => 'Email', 't' => 'email', 'r' => 'nullable|email'],
        ['n' => 'website', 'l' => 'Website', 't' => 'text', 'r' => 'nullable|max:255'],
    ]],
    'statistik' => ['model' => M\StatistikSekolah::class, 'label' => 'Statistik Siswa', 'icon' => 'fa-chart-pie', 'single' => true, 'kf' => 'KF-19', 'fields' => [
        ['n' => 'periode', 'l' => 'Periode (mis. 2026/2027 Gasal)', 't' => 'text', 'r' => 'required|max:50'],
        ['n' => 'jumlah_laki_laki', 'l' => 'Jumlah Siswa Laki-laki', 't' => 'number', 'r' => 'required|integer|min:0'],
        ['n' => 'jumlah_perempuan', 'l' => 'Jumlah Siswa Perempuan', 't' => 'number', 'r' => 'required|integer|min:0'],
        ['n' => 'jumlah_guru', 'l' => 'Jumlah Guru', 't' => 'number', 'r' => 'required|integer|min:0'],
        ['n' => 'jumlah_rombel', 'l' => 'Jumlah Rombel', 't' => 'number', 'r' => 'required|integer|min:0'],
    ]],
    'formulir' => ['model' => M\FormulirPendaftaran::class, 'label' => 'Formulir Pendaftaran (PDF)', 'icon' => 'fa-file-pdf', 'single' => true, 'kf' => 'KF-27', 'fields' => [
        ['n' => 'judul', 'l' => 'Judul Formulir', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'petunjuk', 'l' => 'Petunjuk Pengisian & Penyerahan', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'file', 'l' => 'File Formulir (PDF)', 't' => 'file', 'r' => 'file|mimes:pdf|max:5120', 'req' => true],
    ]],

    // ===== Data banyak (CRUD) =====
    'berita' => ['model' => M\Berita::class, 'label' => 'Berita', 'icon' => 'fa-newspaper', 'kf' => 'KF-08', 'columns' => ['judul', 'tanggal', 'status'], 'fields' => [
        ['n' => 'judul', 'l' => 'Judul', 't' => 'text', 'r' => 'required|max:200'],
        ['n' => 'tanggal', 'l' => 'Tanggal', 't' => 'date', 'r' => 'required|date'],
        ['n' => 'ekstrakurikuler_id', 'l' => 'Berita Ekstrakurikuler (opsional)', 't' => 'ekskul', 'r' => 'nullable|exists:ekstrakurikuler,id'],
        ['n' => 'status', 'l' => 'Status', 't' => 'select', 'r' => 'required|in:publish,draft', 'o' => ['publish' => 'Publish', 'draft' => 'Draft']],
        ['n' => 'isi', 'l' => 'Isi Berita', 't' => 'textarea', 'r' => 'required'],
        ['n' => 'gambar', 'l' => 'Gambar (wajib)', 't' => 'image', 'r' => 'image|max:2048', 'req' => true],
    ]],
    'pengumuman' => ['model' => M\Pengumuman::class, 'label' => 'Pengumuman', 'icon' => 'fa-bullhorn', 'kf' => 'KF-11', 'columns' => ['judul', 'tanggal'], 'fields' => [
        ['n' => 'judul', 'l' => 'Judul', 't' => 'text', 'r' => 'required|max:200'],
        ['n' => 'tanggal', 'l' => 'Tanggal', 't' => 'date', 'r' => 'required|date'],
        ['n' => 'isi', 'l' => 'Isi Pengumuman', 't' => 'textarea', 'r' => 'required'],
        ['n' => 'file', 'l' => 'File Lampiran (wajib)', 't' => 'file', 'r' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', 'req' => true],
    ]],
    'galeri' => ['model' => M\Galeri::class, 'label' => 'Galeri', 'icon' => 'fa-images', 'kf' => 'KF-13', 'columns' => ['judul', 'tanggal'], 'fields' => [
        ['n' => 'judul', 'l' => 'Keterangan Foto', 't' => 'text', 'r' => 'required|max:200'],
        ['n' => 'tanggal', 'l' => 'Tanggal', 't' => 'date', 'r' => 'nullable|date'],
        ['n' => 'foto', 'l' => 'Foto', 't' => 'image', 'r' => 'image|max:2048', 'req' => true],
    ]],
    'prestasi' => ['model' => M\Prestasi::class, 'label' => 'Prestasi', 'icon' => 'fa-trophy', 'kf' => 'KF-15', 'columns' => ['judul', 'tingkat', 'tahun', 'peraih'], 'fields' => [
        ['n' => 'judul', 'l' => 'Nama Prestasi', 't' => 'text', 'r' => 'required|max:200'],
        ['n' => 'kategori', 'l' => 'Kategori (Akademik/Olahraga/Seni)', 't' => 'text', 'r' => 'nullable|max:100'],
        ['n' => 'tingkat', 'l' => 'Tingkat (Kabupaten/Provinsi/Nasional)', 't' => 'text', 'r' => 'nullable|max:100'],
        ['n' => 'tahun', 'l' => 'Tahun', 't' => 'text', 'r' => 'required|digits:4'],
        ['n' => 'peraih', 'l' => 'Peraih (Siswa/Tim)', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'keterangan', 'l' => 'Keterangan', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'foto', 'l' => 'Dokumentasi (opsional)', 't' => 'image', 'r' => 'image|max:2048'],
    ]],
    'ekskul' => ['model' => M\Ekstrakurikuler::class, 'label' => 'Ekstrakurikuler', 'icon' => 'fa-futbol', 'kf' => 'KF-17', 'columns' => ['nama', 'jadwal', 'pembina'], 'fields' => [
        ['n' => 'nama', 'l' => 'Nama Kegiatan', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'deskripsi', 'l' => 'Deskripsi', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'jadwal', 'l' => 'Jadwal', 't' => 'text', 'r' => 'nullable|max:150'],
        ['n' => 'pembina', 'l' => 'Pembina', 't' => 'text', 'r' => 'nullable|max:150'],
        ['n' => 'icon', 'l' => 'Ikon Font Awesome (mis. fa-futbol)', 't' => 'text', 'r' => 'required|max:50', 'd' => 'fa-star'],
    ]],
    'fasilitas' => ['model' => M\Fasilitas::class, 'label' => 'Fasilitas', 'icon' => 'fa-layer-group', 'kf' => 'KF-07', 'columns' => ['nama'], 'fields' => [
        ['n' => 'nama', 'l' => 'Nama Fasilitas', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'deskripsi', 'l' => 'Deskripsi', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'foto', 'l' => 'Foto (opsional)', 't' => 'image', 'r' => 'image|max:2048'],
    ]],
    'alumni' => ['model' => M\Alumni::class, 'label' => 'Alumni Masuk di IT Del', 'icon' => 'fa-user-graduate', 'kf' => 'KF-21', 'columns' => ['nama', 'angkatan', 'pekerjaan', 'disetujui'], 'fields' => [
        ['n' => 'nama', 'l' => 'Nama Alumni', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'angkatan', 'l' => 'Angkatan (Tahun Lulus SMK)', 't' => 'text', 'r' => 'required|digits:4'],
        ['n' => 'pekerjaan', 'l' => 'Program Studi IT Del (mis. DIII Teknologi Informasi)', 't' => 'text', 'r' => 'required|max:150'],
        ['n' => 'jalur_masuk', 'l' => 'Jalur Masuk (opsional)', 't' => 'text', 'r' => 'nullable|max:100'],
        ['n' => 'testimoni', 'l' => 'Testimoni / Pesan Kesan di IT Del', 't' => 'textarea', 'r' => 'nullable'],
        ['n' => 'foto', 'l' => 'Foto Alumni (opsional)', 't' => 'image', 'r' => 'image|max:2048'],
        ['n' => 'disetujui', 'l' => 'Izin publikasi dari alumni/sekolah?', 't' => 'select', 'r' => 'required|boolean', 'o' => ['0' => 'Belum (tidak ditampilkan)', '1' => 'Sudah disetujui (ditampilkan)']],
    ]],
    'pesan' => ['model' => M\PesanKontak::class, 'label' => 'Pesan Kontak', 'icon' => 'fa-envelope', 'kf' => 'KF-26', 'readonly' => true, 'columns' => ['nama', 'email', 'subjek', 'isi', 'created_at'], 'fields' => []],
];
