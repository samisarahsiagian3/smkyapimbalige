-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Des 2026 pada 10.27
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `smks_yapim_balige`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alumni`
--

CREATE TABLE `alumni` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `angkatan` varchar(4) NOT NULL,
  `pekerjaan` varchar(255) DEFAULT NULL,
  `testimoni` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `disetujui` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `alumni`
--

INSERT INTO `alumni` (`id`, `nama`, `angkatan`, `pekerjaan`, `testimoni`, `foto`, `disetujui`, `created_at`, `updated_at`) VALUES
(1, 'SAMI SARAH SIAGIAN', '2026', 'DIII TEKNOLOGI INFORMASI', '• Kesan: Masuk IT Del itu rasanya campur aduk antara bangga dan kaget sama ritme kuliah serta kehidupan asramanya. Dari yang awalnya belum terbiasa dengan jadwal padat, peraturan rapi, dan tugas-tugas ngoding atau praktikum, lama-lama jadi sadar kalau semua itu ngebentuk mental biar lebih tangguh dan teratur. Lingkungan belajarnya suportif banget, dosen-dosennya ramah, dan teman-teman sekamar cepat berasa kayak saudara sendiri.\r\n• Pesan: Buat adik-adik SMA/SMK yang pengen masuk IT Del, jangan takut sama cerita soal ketatnya aturan—justru di situ serunya dan manfaatnya bakal kerasa banget ke depannya. Siapkan fisik, mental, dan manajemen waktu dari sekarang. Buat IT Del, semoga makin jaya dan makin banyak beasiswa serta inovasi keren ke depannya!', 'alumni/dhPPB62p22eoi2J69pQOahKrKTBaRlv1jwFjSw2i.jpg', 1, '2026-12-20 06:40:19', '2026-12-20 06:40:19'),
(2, 'REIHAN GUSTIAWAN', '2025', 'DIII TEKNOLOGI KOMPUTER', 'Kesan:\r\nMasuk ke IT Del adalah salah satu pengalaman paling berkesan dalam hidup saya. Lingkungan belajar yang kondusif, dosen yang suportif, serta kebersamaan di asrama membuat setiap proses belajar—meski penuh tantangan dan deadline—terasa sangat bermakna.\r\nPesan:\r\nTeruslah jaga kekompakan dan budaya disiplin yang sudah dibangun. Semoga IT Del semakin jaya dan terus memberikan dampak positif bagi kemajuan teknologi dan pendidikan di Indonesia.', 'alumni/imZd2wLBBFdH47qVWNhacd4p8EwtYPpv4eP8JFkT.jpg', 1, '2026-12-20 07:17:11', '2026-12-20 07:25:03'),
(3, 'KESYA PASARIBU', '2026', 'DIV Teknologi Rekayasa Perangkat Lunak (TRPL)', 'Jika anda ingin sukses maka harga yang anda bayar adalah kesendirian jadi anda wajib memiliki mental yang kuat dalam menghadapi segala badai dalam cerita kesuksesan anda', 'alumni/sHpJ7HQnQtiPhmZpYItGUqI3syyhZOLDQkAa70Xt.jpg', 1, '2026-12-20 07:19:34', '2026-12-20 07:19:34'),
(5, 'ADELIMA RAJAGUKGUK', '2026', 'S1 SISTEM INFORMASI', NULL, 'alumni/OwjRdt1XyVpTSTf8FCwN8qYKbo0xsz8Jn5CkuarV.jpg', 1, '2026-12-20 07:24:06', '2026-12-22 23:13:58'),
(6, 'JUNDHY SITUMORANG', '2025', 'DIII TEKNOLOGI INFORMASI', 'Kesan:\r\nJujur, awalnya kaget dengan ritme kuliah, aturan asrama, dan tugas-tugas praktikum di IT Del yang padat. Tapi dari situlah saya belajar arti manajemen waktu, tanggung jawab, dan solidaritas bareng teman-teman satu angkatan. Rasanya bangga banget bisa jadi bagian dari keluarga besar IT Del!\r\nPesan:\r\nBuat teman-teman sesama mahasiswa, jangan gampang menyerah kalau ketemu error atau tugas numpuk—nikmati prosesnya karena semua pasti terlewati. Sukses terus untuk kita semua dan jaya selalu IT Del!', 'alumni/sNGMwhV3qC0OL9BBh5FlLonVFSxGaIFfI704OptI.jpg', 1, '2026-12-20 07:26:06', '2026-12-20 07:29:33'),
(7, 'MICHAEL MANURUNG', '2025', 'DIII TEKNOLOGI INFORMASI', 'Saya memilih IT Del karena tidak hanya ingin unggul secara akademis di bidang teknologi, tetapi juga ingin ditempa menjadi pribadi yang berkarakter. Budaya disiplin, kehidupan berasrama, dan nilai MarTuhan, Marroha, dan Marbisuk di IT Del adalah lingkungan terbaik untuk melatih kemandirian, integritas, dan tanggung jawab saya sebelum terjun ke dunia profesional.', 'alumni/pmBbceFNZo2cIQZOus52mhWrUzypxEWL9j6EZW7C.jpg', 1, '2026-12-20 07:28:16', '2026-12-20 07:32:49'),
(8, 'RAHEL NAPITUPULU', '2023', 'DIII TEKNOLOGI KOMPUTER', NULL, NULL, 1, '2026-12-20 07:34:01', '2026-12-20 07:34:01'),
(9, 'SOFIAH SIANIPAR', '2023', 'DIII TEKNOLOGI KOMPUTER', NULL, NULL, 1, '2026-12-20 07:34:50', '2026-12-20 07:34:50'),
(10, 'SAMUEL PANGARIBUAN', '2023', 'DIII TEKNOLOGI KOMPUTER', NULL, 'alumni/Ye43fsNng4MT6fnm4BNJlHjZzcGkXG71J2202JMB.jpg', 0, '2026-12-22 23:15:14', '2026-12-22 23:15:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ekstrakurikuler_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('publish','draft') NOT NULL DEFAULT 'publish',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `ekstrakurikuler_id`, `judul`, `tanggal`, `isi`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
(4, NULL, 'Kebersamaan dan Semangat Belajar Siswa-Siswi SMKS YAPIM Balige', '2023-02-02', 'Balige, 2 Februari 2023 – Potret kebersamaan seluruh siswa dan siswi SMKS YAPIM Balige di halaman sekolah menjadi cerminan kuatnya rasa kekeluargaan di lingkungan pendidikan ini. Dengan mengenakan seragam putih abu-abu, para pelajar tampak antusias dan kompak mengabadikan momen kebersamaan mereka di sela-sela aktivitas sekolah.\r\n\r\nDi SMKS YAPIM Balige, kegiatan belajar mengajar tidak hanya berfokus pada penguasaan keterampilan kejuruan, tetapi juga pada pembentukan karakter, rasa saling menghargai, dan kerja sama antarpeserta didik. Suasana sekolah yang hangat serta bimbingan penuh perhatian dari para guru menjadikan lingkungan sekolah terasa seperti rumah kedua bagi para siswa.\r\n\r\nMelalui kebersamaan yang terjalin erat ini, SMKS YAPIM Balige berharap seluruh siswa-siswi dapat terus saling mendukung, menjaga kekompakan, dan bersama-sama meraih cita-cita serta prestasi terbaik di masa depan.', 'berita/FTby0owH4dEyJKi7wh8Hij9d4dbBN562zRvesLbU.jpg', 'publish', '2026-12-23 03:49:35', '2026-12-27 21:41:34'),
(6, NULL, 'Peninjauan Fasilitas Asrama dan Lingkungan Belajar SMKS YAPIM Balige', '2026-06-23', 'Balige, 23 Juni 2026 – Pimpinan yayasan bersama para guru SMKS YAPIM Balige meninjau langsung fasilitas asrama dan lingkungan belajar siswa. Kegiatan ini dilakukan untuk memastikan seluruh tempat tinggal siswa—mulai dari kamar tidur, kamar mandi, ketersediaan air bersih, hingga ruang belajar—berada dalam keadaan bersih, aman, dan nyaman.\r\n\r\nPeninjauan ini menjadi bukti nyata kepedulian pihak yayasan, kepala sekolah, dan seluruh staf dalam merawat fasilitas sekolah. Lingkungan asrama dan sekolah yang bersih serta tertata rapi diharapkan membuat siswa merasa betah, terbiasa hidup disiplin, dan lebih semangat dalam belajar setiap hari.\r\n\r\nMelalui pengecekan rutin ini, SMKS YAPIM Balige berkomitmen untuk terus menyediakan tempat belajar dan tinggal yang layak agar para siswa dapat meraih prestasi terbaiknya.', 'berita/X6WYhmh2MG3Kc5fds2K5Kd0USRRiDsjQhopUXqkC.jpg', 'publish', '2026-12-23 04:37:09', '2026-12-27 21:39:09'),
(8, NULL, 'Sosialisasi KPU', '2026-05-07', 'KPU Kabupaten Toba Lakukan Sosialisasi dan Pendidikan Pemilih Berkelanjutan Tahun 2026 di SMK Yapim Taruna Jaya Balige. Kamis (7/5/2026).\r\n\r\nKPU Kabupaten Toba Kembali ke sekolah-sekolah untuk menyampaikan edukasi tentang kepemiluan.Kali ini KPU Kabupaten Toba melaksanakan kegiatan Sosialisasi dan Pendidikan Pemilih Berkelanjutan Tahun 2026 kepada Pemilih Pemula yang ada di SMK Yapim Taruna Jaya Balige, pada hari Kamis 7 Mei 2026 Pukul 10.00 Wib s.d Selesai.\r\n\r\nDisambut dengan hangat dan antusias, Ketua KPU Kabupaten Toba Sugar Fernando Sibarani dan anggota KPU Kabupaten Toba membidangi Divisi Sosdiklih, Parhubmas dan SDM Helderia Purba beserta Posman Naiborhu selaku Divisi Perencanaan, Data, dan Informasi mengedukasi 100 orang peserta atau para siswa/i pada Kelas 10 agar menjadi pemilih yang cerdas dalam menghadapi Pemilu dan Pemilihan selanjutnya. \r\n\r\nDalam laporan kegiatan yang dibawakan oleh Kepala Sub Bagian yang membidangi Parhubmas dan SDM Frans L. Sitinjak menyampaikan bahwa tujuan dilaksanakannya Sosialisasi dan Pendidikan Pemilih Berkelanjutan ke Pemilih Pemula adalah untuk membangun generasi pemilih yang cerdas, rasional, bertanggung jawab, dan partisipatif dalam menentukan masa depan bangsa serta mengedukasi dan membekali siswa dengan literasi politik agar tidak mudah terprovokasi oleh kampanye politik (black campaign) dan tidak terpengaruh oleh politik indentitas berbasis hoaks di media sosial.\r\n\r\nDalam pembukaan kegiatan, Sugar menyampaikan terimakasih kepada Jenri Sitorus, S.Kom, Gr, selaku Kepala Sekolah SMK Yapim Taruna Jaya Balige yang telah memberikan tempat untuk melaksanakan Sosialisasi dan Pendidikan Pemilih kepada siswanya selaku Pemilih Pemula.\r\n\r\nPada sambutan, Jenri menyampaikan sangat berterimakasih karena KPU Kabupaten Toba memilih sekolah SMK Yapim untuk tempat melaksanakan Sosialisasi dan Pendidikan Pemilih karena pada Pemilu dan Pemilihan berikutnya mereka sudah berumur 17 Tahun serta dapat menggunakan hak pilihnya pada Pemilu dan Pemilihan yang akan datang.\r\n\r\nDalam kegiatan tersebut, siswa/i memperoleh 2 materi pokok yang langsung disampaikan oleh Helderia sebagai pemateri pertama terkait Demokrasi, Sejarah Pemilu, Pelaksanaan Pemilu, Penyelenggara Pemilu, Sistem Kerja KPU (Visi dan Misi), Simulasi Tata Cara Memilih di TPS, dan Peran Anak Muda dalam Pemilu. Kemudian Materi kedua dibawakan Posman dengan judul Pemilu dan Peran Serta Pemilih Pemula.\r\n\r\nDikesempatan berikutnya selain menjadi moderator, Sugar juga menyampaikan beberapa materi pokok penting dalam Pemilu dan Pemilihan seperti pentingnya kesadaran demokrasi sejak dini, partisipasi politik dalam Pemilu dan Pemilihan serta bagaimana mewujudkan Pemilih cerdas dan bertanggung jawab.\r\n\r\nPada saat paparan yang dibawakan Sugar, beliau juga menyampaikan beberapa pertanyaan kepada siswa/i dan memberikan waktu untuk memberikan pertanyaan maupun jawaban.\r\nPada sesi tanya jawab, ada 6 siswa/i yang berperan aktif.\r\n\r\nUntuk itu, KPU Kabupaten Toba memberikan apresiasi dalam bentuk piagam penghargaan sebagai ucapan terimakasih atas partisipasi aktif siswa/i yang memberikan jawaban dan/atau pertanyaan selama kegiatan berlangsung. Ke enam orang siswa itu adalah Monalisa Pardosi, Aretha Tambunan, Yohana E. Sitohang, Chika Hutapea, Paian J. Situmorang, dan Nur Shindy Manalu.\r\n\r\nSelain memberikan piagam penghargaan kepada enam siswa/i tersebut, melalui Ketua KPU Kabupaten Toba juga memberikan Piagam Penghargaan kepada SMK Yapim yang diterima langsung oleh Kepala Sekolah atas Partisipasi dan Dukungannya Sebagai Fasilitator Tempat/Tuan Rumah Pelaksanaan Sosialisasi dan Pendidikan Pemilih Berkelanjutan Kepada Pemilih Pemula.\r\n\r\nSelesai penyerahan Piagam Penghargaan, acarapun dilanjutkan dengan sesi foto bersama sampai dengan ditutupnya secara resmi oleh Ketua KPU Kabupaten Toba dengan harapan agar generasi muda menjadi pemilih yang cerdas dan bijak.', 'berita/CRQn8B5HSHcSfHqeWo1gwjRRz9U7RuCdCxdI6yEK.png', 'publish', '2026-12-26 05:58:34', '2026-12-26 06:33:38'),
(9, NULL, 'Kejari Toba Terima 3 Siswa PKL SMKS Yapim Taruna Balige', '2026-02-02', 'Kejaksaan Negeri Toba menerima tiga orang siswa Praktik Kerja Lapangan (PKL) dari SMK Swasta Yapim Taruna Balige yang berasal dari jurusan Administrasi Perkantoran dan Teknik Komputer dan Jaringan (TKJ) untuk melaksanakan PKL selama kurang lebih empat bulan. Kegiatan ini merupakan bagian dari program pendidikan vokasi yang bertujuan memberikan pengalaman langsung kepada pelajar mengenai dunia kerja.\r\n\r\nKepala Sub Bagian Pembinaan Kejaksaan Negeri Toba, Verawaty Manalu, S.H., menyampaikan bahwa pelaksanaan PKL ini merupakan bentuk dukungan Kejaksaan Negeri Toba terhadap dunia pendidikan. Kejaksaan Negeri Toba senantiasa terbuka terhadap kegiatan positif yang memberikan ruang bagi pelajar untuk mengenal lingkungan kerja, khususnya di lingkungan instansi penegak hukum.\r\n\r\n“Melalui praktik kerja lapangan ini, kami berharap para siswa dapat memperoleh wawasan, kedisiplinan, serta pengalaman yang bermanfaat sebagai bekal dalam menghadapi dunia kerja ke depan,” ujarnya.\r\n\r\nSelama pelaksanaan PKL, para siswa akan dibimbing langsung oleh staf Kejaksaan Negeri Toba serta dilibatkan dalam berbagai kegiatan administrasi, pengelolaan data, dan dukungan teknis sederhana sesuai dengan jurusan yang mereka tekuni.', 'berita/vkox18u0hPSEa65E9GQDpCIJfRpJgVRpfYkshP9z.jpg', 'publish', '2026-12-26 06:01:56', '2026-12-26 06:01:56'),
(10, NULL, 'KPU Kabupaten Toba Terima 5 siswa/I PKL dari smk swasta yapim taruna balige', '2026-01-30', 'KPU KABUPATEN TOBA TERIMA 5 SISWA/I PKL DARI SMK SWASTA YAPIM TARUNA BALIGE.\r\n\r\nKomisi Pemilihan Umum Kabupaten Toba secara resmi menerima sejumlah siswa/i dari SMK Swasta Yapim Taruna Balige dalam rangka pelaksanaan Praktik Kerja Lapang (PKL) di lingkungan KPU Kabupaten Toba, Senin (30/1/2026).\r\n\r\nKegiatan ini merupakan bagian dari program pendidikan kejuruan yang bertujuan memberikan pengalaman secara langsung kepada siswa/i dalam dunia kerja, khususnya di bidang administrasi perkantoran, tata kelola lembaga pemerintahan, dan bidang lainnya sesuai dengan kebutuhan siswa/i PKL.\r\n\r\nPenerimaan siswa/i PKL dilakukan secara simbolis oleh Kepala Subbagian Parhubmas dan SDM, Frans L. Sitinjak, didampingi staf SDM, menyampaikan harapannya agar para siswa/i dapat memanfaatkan kesempatan ini untuk belajar dan memahami sistem kerja lembaga penyelenggara pemilu.\r\n\r\n\"Kami menyambut baik kehadiran adik-adik dari SMK Yapim. Semoga masa praktik ini dapat memberikan pengalaman yang berharga, terutama tentang administrasi pemerintahan, dokumentasi pemilu, dan pelayanan publik, serta tentunya selama melaksanakan PKL mematuhi aturan dan tata tertib ataupun disiplin kerja selama pelaksanaan PKL\", ujar Frans.\r\n\r\nSebanyak lima siswa/i yaitu Alisa Amelia Sibarani, Ester Melinda Gulo, Reza Francisco Purba Tanjung, Rey Pangaribuan, dan Jhoel Hutapea, diterima untuk menjalani masa PKL selama 4 bulan, dan akan ditempatkan di beberapa Sub Bagian secara bergantian seperti Sub Bagian Parhubmas dan SDM, Sub Bagian Teknis Penyelenggaraan Pemilu dan Hukum, Sub Bagian Perencanaan, Data, dan Informasi, Sub Bagian Keuangan, Umum, dan Logistik maupun administrasi kesekretariatan.\r\n\r\nMay Rosa Simangunsong, S.Pd, sebagai Guru Pembimbing dari SMK Swasta Yapim Taruna Balige menyampaikan apresiasi kepada KPU Kabupaten Toba atas kesempatan yang diberikan kepada siswanya. Ia berharap kerja sama yang sudah terjalin lama ini dapat terus terjalin di masa mendatang.\r\n\r\n\"Kegiatan ini sangat penting bagi siswa/i kami, karena bisa langsung belajar dari praktik nyata di instansi pemerintahan, dan nantinya juga sebagai Guru Pembimbing mewakili Sekolah akan melakukan monitoring sekali dalam sebulan untuk memantau kehadiran, kedisiplinan, serta perkembangan kompetensi dan sikap kerja siswa/i secara langsung,\" ungkapnya.\r\n\r\nFrans menambahkan, melalui program PKL ini, KPU Kabupaten Toba juga berharap dapat ikut berkontribusi dalam memberikan pengalaman praktis mengenai sistem kerja kelembagaan, tata kelola pemerintahan, dan kepemiluan, pembinaan generasi muda yang berintegritas serta bertujuan mendidik sehingga generasi muda lebih melek dan paham akan proses demokrasi di Indonesia serta mengenalkan dunia kerja secara nyata.\r\n\r\nDiakhir pertemuan, ditutup dengan sesi foto bersama Sub Bagian SDM beserta Guru Pembimbing dan para siswa.', 'berita/01OvI8aH8xUt6c55aAzza0RDPYcmK71urIGniUku.jpg', 'publish', '2026-12-26 06:07:09', '2026-12-26 06:07:09'),
(11, NULL, 'SMKS Yapim Balige Jajaki Kerja Sama Pelatihan Bahasa Korea dengan LPK Hosanna', '2026-09-09', 'SMKS Yapim Balige menjajaki kerja sama dengan Lembaga Pelatihan Kerja (LPK) Hosanna Balige terkait pelatihan bahasa Korea dan persiapan lulusan untuk bekerja di luar negeri.\r\n\r\nPenjajakan tersebut dibahas saat rombongan SMKS Yapim Balige mengunjungi Sekretariat LPK Hosanna di Jalan Sisingamangaraja Nomor 82, Kecamatan Balige, Kabupaten Toba, Sabtu (19/9/2026).\r\n\r\nRombongan dipimpin Kepala SMKS Yapim Balige Manusun Edianto Pane, S.S., M.Pd. Turut hadir Pembina Kurikulum Miranda Sitorus, S.Pd., Kepala Tata Usaha Hendra Pardede, Kepala Jurusan Teknik Kendaraan Ringan (TKR) Daniel Sirait, S.T., Kepala Jurusan Teknik Komputer dan Jaringan (TKJ) Madison Pardede, S.Kom., serta bagian kesiswaan Bona Sitorus, S.E.\r\n\r\nManusun mengatakan, kunjungan tersebut bertujuan memperoleh informasi mengenai program pelatihan bahasa Korea yang selama ini dijalankan LPK Hosanna. Program tersebut dinilai berpotensi menjadi kegiatan ekstrakurikuler tambahan bagi para siswa.\r\n\r\n“Kami ingin mendapatkan informasi mengenai pelatihan bahasa Korea di LPK Hosanna Balige, yang sudah cukup lama berjalan dan telah mengantarkan siswa-siswinya bekerja di luar negeri. Hal ini penting untuk mendukung kegiatan ekstrakurikuler tambahan bagi siswa-siswi kami,” ujar Manusun.\r\n\r\nMenurut dia, SMKS Yapim Balige dan LPK Hosanna selanjutnya akan membahas kemungkinan kerja sama yang dituangkan dalam nota kesepahaman atau memorandum of understanding (MoU).\r\n\r\nKerja sama tersebut diharapkan dapat memperkuat dan memodernisasi layanan Bursa Kerja Khusus (BKK) SMKS Yapim Balige, terutama dalam mempersiapkan serta menyalurkan lulusan ke dunia usaha, dunia industri, maupun pasar kerja luar negeri.\r\n\r\nSMKS Yapim Balige merupakan sekolah kejuruan swasta yang berlokasi di Jalan Lintas Porsea, Desa Lumban Pea Timur, Kecamatan Balige. Sekolah tersebut memiliki sejumlah program keahlian, antara lain Teknik Komputer dan Jaringan, Farmasi, serta Teknik Kendaraan Ringan.\r\n\r\nPimpinan LPK Hosanna Balige, Koko Siagian, S.T., menyambut baik kunjungan dan rencana kerja sama tersebut. Menurutnya, pelatihan bahasa Korea dapat menjadi bekal tambahan bagi siswa yang ingin mencari peluang kerja di luar negeri.\r\n\r\n“Kami sangat antusias menerima kunjungan rombongan SMKS Yapim Balige. Sebagai lembaga pelatihan bahasa Korea di Tapanuli Raya, kami berharap dapat memberikan pilihan dan peluang baru bagi para siswa apabila kerja sama ini disepakati,” kata Koko.\r\n\r\nIa juga menekankan pentingnya kesiapan data untuk mendukung pengelolaan BKK di lingkungan sekolah. SMKS Yapim Balige disarankan mulai membangun basis data siswa dan lulusan secara digital, akurat, serta diperbarui secara berkala.\r\n\r\n“BKK merupakan unit layanan penempatan kerja yang menghubungkan lulusan dengan dunia usaha dan dunia industri. Karena itu, sekolah perlu terlebih dahulu menyiapkan basis data siswa dan lulusan yang valid secara digital agar proses pemetaan dan penempatan kerja, termasuk ke luar negeri, dapat dilakukan dengan lebih mudah,” ujarnya.\r\n\r\nLPK Hosanna Balige, yang juga dikenal sebagai Hosanna Home Private Korea, merupakan lembaga pelatihan kerja swasta yang berfokus pada pembelajaran bahasa Korea dan persiapan calon tenaga kerja untuk memperoleh peluang kerja di luar negeri. (Bee)', 'berita/x4FPNyiYKCErnWxWBvFfJITU7VtCinO4ECby290N.jpg', 'publish', '2026-12-26 06:22:06', '2026-12-26 06:22:06'),
(12, NULL, 'Bukan Sekadar Apel, kapolsek Balige bekali pelajar SMKS Yapim', '2026-10-07', 'TOBA – Masa depan tidak ditentukan hanya oleh seberapa tinggi nilai di sekolah, tetapi juga oleh pilihan yang dibuat setiap hari. Pesan itu disampaikan Kapolsek Balige AKP Libertius Siahaan, S.H., saat menjadi Pembina Apel Pagi di SMK YAPIM Balige, Rabu (7/10/2026).\r\n\r\nDi hadapan para siswa dan siswi, Kapolsek Balige memberikan pembinaan mengenai pentingnya menjaga diri dari kenakalan remaja, penyalahgunaan narkoba dan aksi balap liar, sekaligus mengajak para pelajar membangun karakter disiplin dan bertanggung jawab.\r\n\r\n“Jangan sampai masa depan kalian gagal dikarenakan oleh satu kesalahan. Jauhi narkoba, jangan terlibat balap liar, dan jadilah pelajar yang mampu membanggakan keluarga serta sekolah,” pesan AKP Libertius.\r\n\r\nSelain itu, para siswa diingatkan untuk menjaga sopan santun, saling menghargai, menghormati guru dan sesama, serta membiasakan diri tertib berlalu lintas.\r\n\r\nKapolsek Balige menegaskan bahwa pembinaan kepada pelajar merupakan bagian dari langkah preventif Polri untuk membangun komunikasi dengan generasi muda sekaligus mencegah mereka terjerumus dalam berbagai perilaku yang dapat merusak masa depan.\r\n\r\nMelalui kegiatan ini, Polsek Balige berharap para pelajar semakin sadar bahwa menjaga diri hari ini adalah bagian dari mempersiapkan masa depan yang lebih baik.', 'berita/y83DeyojSp3YSBfJYJcieu9vVsvgoGV47likIvly.png', 'publish', '2026-12-26 06:29:14', '2026-12-26 06:29:14'),
(13, NULL, 'Aksi bergizi sekolah', '2023-05-09', 'BALIGE – SMKS YAPIM Balige melaksanakan kegiatan Aksi Bergizi Sekolah yang diikuti dengan penuh antusias oleh para peserta didik. Kegiatan ini merupakan bagian dari upaya mendukung Gerakan Masyarakat Hidup Sehat (GERMAS) bekerja sama dengan pihak UPT Puskesmas setempat dalam menanamkan pola hidup sehat di lingkungan sekolah.\r\n\r\nDalam rangkaian kegiatan ini, para siswa bersama-sama mengikuti sesi makan bersama dengan membawa bekal menu gizi seimbang di lapangan sekolah. Melalui suasana kebersamaan tersebut, para siswa diajak untuk memahami pentingnya sarapan sehat, pemenuhan nutrisi harian, serta pencegahan anemia sejak usia remaja.\r\n\r\nPihak sekolah berharap kegiatan Aksi Bergizi ini tidak hanya menjadi agenda sesaat, tetapi mampu membentuk kebiasaan positif bagi seluruh siswa-siswi SMKS YAPIM Balige agar tumbuh menjadi generasi muda yang sehat, cerdas, dan berprestasi.', 'berita/2vWjcp1LW74WFYrOnV4etTCdsP1DbASVY6aJ1Nah.jpg', 'publish', '2026-12-26 06:57:14', '2026-12-26 07:44:52'),
(14, NULL, 'Penyuluhan Upaya Kesehatan Sekolah (UKS)', '2023-04-18', 'Keluarga besar SMK Swasta YAPIM Balige menyambut dengan penuh sukacita pelaksanaan kegiatan Penyuluhan Upaya Kesehatan Sekolah (UKS) bersama para petugas kesehatan. Kegiatan edukasi ini diikuti dengan antusias oleh para peserta didik dalam suasana yang akrab dan penuh kekeluargaan.\r\nMeskipun informasi kesehatan saat ini dapat diperoleh melalui media cetak maupun media sosial, pertemuan tatap muka secara langsung menghadirkan kehangatan tersendiri. Melalui interaksi tersebut, para peserta didik dapat merasakan secara nyata perhatian dan kepedulian pemerintah melalui para petugas kesehatan yang hadir, sekaligus meneguhkan kesadaran bahwa generasi muda adalah harta paling berharga bagi bangsa dan negara.\r\nSalam Sehat, Salam Batak Na Raja. Horas!', 'berita/Yfo71StCQsyG0kJI8OI0vaDxp89TM9cumIAAvj4V.jpg', 'publish', '2026-12-26 07:40:40', '2026-12-26 07:42:37'),
(15, NULL, 'Penandatanganan Kerja Sama (MoU) SMK Swasta YAPIM Balige dan UPT Puskesmas Tandang Buhit Balige', '2023-04-18', 'Balige, 18 April 2023 – SMK Swasta YAPIM Balige resmi menjalin kerja sama melalui penandatanganan  Memorandum of Understanding (MoU) dengan UPT Puskesmas Tandang Buhit Balige. Kesepakatan ini dibuat untuk menjaga dan meningkatkan kesehatan seluruh siswa di lingkungan sekolah.\r\n\r\nLewat kerja sama ini, petugas kesehatan dari Puskesmas Tandang Buhit akan rutin mendampingi sekolah dalam berbagai kegiatan, mulai dari pemeriksaan kesehatan siswa, penyuluhan gizi, hingga pembiasaan pola hidup bersih dan sehat. Dengan tubuh yang sehat, para siswa diharapkan bisa belajar dengan lebih fokus dan semangat setiap hari.\r\n\r\nKolaborasi antara sekolah dan puskesmas ini menjadi langkah nyata bersama dalam menyiapkan generasi muda yang sehat, cerdas, dan siap meraih prestasi di masa depan. Salam Sehat, Salam Batak Na Raja, Horas!', 'berita/ypueMTbs4A8SGiwQzLytqnF0X9TclfDsrq1oPNNm.png', 'publish', '2026-12-27 22:02:49', '2026-12-27 22:04:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `jadwal` varchar(255) DEFAULT NULL,
  `pembina` varchar(255) DEFAULT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fa-star',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id`, `nama`, `deskripsi`, `jadwal`, `pembina`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Pramuka', 'Kegiatan Pramuka SMKS Yapim Balige.', 'Jumat, 15.00 WIB', NULL, 'fa-campground', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(2, 'PMR', 'Kegiatan PMR SMKS Yapim Balige.', 'Rabu, 15.00 WIB', NULL, 'fa-kit-medical', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(3, 'Paskibra', 'Kegiatan Paskibra SMKS Yapim Balige.', 'Selasa & Kamis, 15.30 WIB', NULL, 'fa-flag', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(4, 'Futsal', 'Kegiatan Futsal SMKS Yapim Balige.', 'Sabtu, 08.00 WIB', NULL, 'fa-futbol', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(5, 'Paduan Suara', 'Kegiatan Paduan Suara SMKS Yapim Balige.', 'Jumat, 14.30 WIB', NULL, 'fa-music', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(19, 'english club', 'Ruang latihan ngomong bahasa Inggris tanpa takut salah—dari basic conversation sampai public speaking.', 'pada hari jumat', 'desy tambunan', 'fa-star', '2026-12-18 00:46:43', '2026-12-18 00:46:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `nama`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Ruang Kelas', 'Ruangan yang digunakan untuk melaksanakan kegiatan belajar mengajar siswa.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(2, 'Laboratorium Komputer', 'Ruangan untuk mendukung kegiatan praktik komputer dan pembelajaran teknologi informasi.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(3, 'Perpustakaan', 'Tempat bagi siswa untuk membaca buku dan mencari berbagai sumber belajar.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(4, 'Ruang Guru', 'Ruangan yang digunakan oleh guru untuk melaksanakan kegiatan administrasi dan persiapan pembelajaran.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(5, 'Ruang Tata Usaha', 'Ruangan untuk melaksanakan pelayanan administrasi sekolah.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(6, 'Toilet', 'Fasilitas sanitasi yang digunakan oleh warga sekolah.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17'),
(7, 'Lapangan Sekolah', 'Area yang digunakan untuk kegiatan olahraga dan aktivitas sekolah.', NULL, '2026-12-29 19:44:17', '2026-12-29 19:44:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `formulir_pendaftaran`
--

CREATE TABLE `formulir_pendaftaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `petunjuk` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `formulir_pendaftaran`
--

INSERT INTO `formulir_pendaftaran` (`id`, `judul`, `petunjuk`, `file`, `created_at`, `updated_at`) VALUES
(1, 'pendaftaran murid baru SMKS YAPIM BALIGE', 'Isi berkas berikut dan serahkan kepada pihak sekolah', 'formulir/wFX4t6xeMfQHMCWad5PUjxZS20zQjhEP7BbW2bSK.pdf', '2026-12-20 06:25:24', '2026-12-20 06:25:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `tanggal`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Gedung Utama dan Lapangan Olahraga SMKS YAPIM Balige', '2010-08-20', 'galeri/2tKPJyqzWvVAehNwi3OJcClB64nKUKRAIysnBBuO.png', '2026-12-18 00:51:26', '2026-12-27 22:18:46'),
(2, 'Doa Bersama Siswa Kelas XII Asrama SMKS YAPIM Balige Menjelang Ujian', '2023-03-31', 'galeri/oWYybgcceBm5haqTtyQBJSFQ5UFOohrtbYusXzU5.jpg', '2026-12-27 22:23:56', '2026-12-27 22:23:56'),
(3, 'Upacara Bendera Bersama Guru dan Siswa-Siswi SMKS YAPIM Balige untuk Menumbuhkan Kedisiplinan dan Nasionalisme', '2023-05-22', 'galeri/wUXlT7BlRGWHSCi42lzZGhwpU3ayIjWTNMtimBhD.jpg', '2026-12-27 22:35:40', '2026-12-27 22:35:40'),
(4, 'Kegiatan Ibadah Malam Rutin Siswa Asrama SMKS YAPIM Balige', '2022-03-09', 'galeri/2bNQ6XEZVOGQdHMB4pwAnbnrOzNOvvSswysHQ8Aq.jpg', '2026-12-27 22:40:26', '2026-12-27 22:40:26'),
(5, 'Ibadah Kebaktian Awal Tahun 2022 Bersama Guru dan Siswa SMKS YAPIM Balige untuk Memulai Kegiatan Belajar dengan Penuh Syukur', '2022-01-28', 'galeri/yyOOxnpbbeVd1aJh9QnTBZzQxcFvzCZzpTYrZyin.png', '2026-12-27 22:50:09', '2026-12-27 22:51:26'),
(6, 'Tim Paduan Suara SMKS YAPIM Balige Bersama Guru Pembina', '2021-12-06', 'galeri/YtITFP6dGASsXkogfMIMU16ERdGT8QmHhwpJ8EY5.jpg', '2026-12-27 22:53:22', '2026-12-27 22:53:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak_sekolah`
--

CREATE TABLE `kontak_sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kontak_sekolah`
--

INSERT INTO `kontak_sekolah` (`id`, `alamat`, `telepon`, `email`, `website`, `created_at`, `updated_at`) VALUES
(1, 'JL. LINTAS BALIGE Tambunan Lumban Pea, Kec. Balige Kab. Toba, Prov. Sumatera Utara Kode Pos: 22312', '0632322003', 'yapimbalige@rocketmail.com', 'http://www.yapimbalige.sch.id/', '2026-12-17 19:20:00', '2026-12-20 06:09:35'),
(2, 'JL. Lintas Balige, Kec. Balige, Kab. Toba, Sumatera Utara', '0632322003', 'yapimbalige@rocketmail.com', 'http://www.yapimbalige.sch.id/', '2026-12-17 19:25:39', '2026-12-17 19:25:39'),
(3, 'JL. Lintas Balige, Kec. Balige, Kab. Toba, Sumatera Utara', '0632322003', 'yapimbalige@rocketmail.com', 'http://www.yapimbalige.sch.id/', '2026-12-17 19:43:38', '2026-12-17 19:43:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000002_create_password_reset_tokens_table', 1),
(5, '2026_01_01_000003_create_sessions_table', 1),
(6, '2026_01_01_000004_create_cache_table', 1),
(7, '2026_01_01_000005_create_cache_locks_table', 1),
(8, '2026_01_01_000006_create_jobs_table', 1),
(9, '2026_01_01_000007_create_job_batches_table', 1),
(10, '2026_01_01_000008_create_failed_jobs_table', 1),
(11, '2026_01_01_000009_create_profil_sekolah_table', 2),
(12, '2026_01_01_000010_create_kontak_sekolah_table', 2),
(13, '2026_01_01_000011_create_statistik_sekolah_table', 2),
(14, '2026_01_01_000012_create_formulir_pendaftaran_table', 2),
(15, '2026_01_01_000013_create_fasilitas_table', 2),
(16, '2026_01_01_000014_create_ekstrakurikuler_table', 2),
(17, '2026_01_01_000015_create_berita_table', 2),
(18, '2026_01_01_000016_create_pengumuman_table', 2),
(19, '2026_01_01_000017_create_galeri_table', 2),
(20, '2026_01_01_000018_create_prestasi_table', 2),
(21, '2026_01_01_000019_create_alumni_table', 2),
(22, '2026_01_01_000020_create_pesan_kontak_table', 2),
(23, '2026_12_18_000001_create_smks_tables', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `tanggal`, `isi`, `file`, `created_at`, `updated_at`) VALUES
(1, 'Jadwal Ujian Akhir Semester Genap Tahun Ajaran 2025/2026', '2026-03-31', 'Diberitahukan kepada seluruh siswa bahwa Ujian Akhir Semester (UAS) Genap Tahun Ajaran 2025/2026 akan segera dilaksanakan. Ujian ini merupakan bagian penting dalam evaluasi hasil belajar siswa selama satu semester terakhir.\r\n\r\nPelaksanaan UAS akan dimulai pada tanggal 10 Juni hingga 17 Juni 2026. Seluruh siswa diwajibkan untuk mengikuti ujian sesuai dengan jadwal yang telah ditentukan. Jadwal lengkap ujian akan dibagikan melalui wali kelas dan juga dapat diakses melalui website sekolah.\r\n\r\nSelama pelaksanaan ujian, siswa diharapkan untuk mematuhi tata tertib yang berlaku. Beberapa hal yang perlu diperhatikan antara lain:\r\n\r\n- Hadir 15 menit sebelum ujian dimulai.', 'pengumuman/uas-genap.jpg', '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(2, 'Pengumuman Kegiatan Bakti Sosial dan Pengabdian Masyarakat', '2026-03-17', 'Sekolah akan mengadakan kegiatan bakti sosial sebagai bentuk kepedulian terhadap masyarakat sekitar. Kegiatan ini merupakan bagian dari program pendidikan karakter yang bertujuan untuk menanamkan nilai empati dan kepedulian sosial kepada siswa.\r\n\r\nKegiatan akan dilaksanakan pada:\r\n\r\n- Tanggal: 25 Agustus 2026\r\n- Lokasi: Desa Mitra Sekolah\r\n\r\nBentuk kegiatan yang akan dilakukan:\r\n\r\n- Pembagian bantuan sembako\r\n- Kegiatan bersih lingkungan\r\n- Edukasi kesehatan\r\n- Interaksi sosial dengan masyarakat.', 'pengumuman/bakti-sosial.jpg', '2026-12-17 19:25:39', '2026-12-17 19:25:39'),
(3, 'Pengumuman Jadwal Kegiatan Masa Pengenalan Lingkungan Sekolah (MPLS) 2026', '2026-02-15', 'Dalam rangka menyambut peserta didik baru Tahun Ajaran 2026/2027, sekolah akan menyelenggarakan kegiatan Masa Pengenalan Lingkungan Sekolah (MPLS). Kegiatan ini bertujuan untuk membantu siswa baru beradaptasi dengan lingkungan sekolah, mengenal budaya belajar, serta memahami aturan yang berlaku.\r\n\r\nMPLS akan dilaksanakan selama 3 hari, yaitu pada tanggal 18–20 Juli 2026. Seluruh peserta didik baru diwajibkan mengikuti kegiatan ini secara penuh.\r\n\r\nAdapun tujuan utama MPLS antara lain:\r\n\r\n- Mengenalkan lingkungan sekolah secara menyeluruh\r\n- Menanamkan nilai disiplin dan tanggung jawab.', 'pengumuman/mpls.jpg', '2026-12-17 19:43:38', '2026-12-17 19:43:38'),
(4, 'Pengumuman Peringatan HUT ke-81 Kemerdekaan Republik Indonesia', '2026-08-17', 'Dalam rangka memperingati HUT ke-81 Kemerdekaan Republik Indonesia, SMKS YAPIM Balige akan mengadakan upacara bendera, lomba tradisional, pentas seni, dan penghargaan siswa berprestasi pada tanggal 17 Agustus 2026 di Lingkungan Sekolah.', 'pengumuman/hut-ri.jpg', '2026-12-30 03:23:50', '2026-12-30 03:23:50'),
(5, 'Pengumuman Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027', '2026-03-25', 'Sekolah dengan bangga mengumumkan dibukanya Penerimaan Peserta Didik Baru (PPDB) untuk Tahun Ajaran 2026/2027. Program ini ditujukan bagi calon siswa yang ingin mendapatkan pendidikan berkualitas dengan lingkungan belajar modern dan berbasis kompetensi.\n\nPPDB tahun ini dibuka untuk beberapa jalur pendaftaran, yaitu jalur reguler, jalur prestasi, dan jalur afirmasi. Setiap jalur memiliki persyaratan yang berbeda, sehingga calon peserta didik diharapkan untuk membaca informasi dengan seksama sebelum melakukan pendaftaran.\n\nProses pendaftaran dilakukan secara online melalui website resmi sekolah. Calon siswa hanya perlu mengisi formulir pendaftaran, mengunggah dokumen yang diperlukan, dan mengikuti tahapan seleksi yang telah ditentukan.', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41'),
(6, 'Pengumuman Kegiatan Study Tour dan Kunjungan Industri', '2026-03-20', 'Dalam rangka menambah wawasan dan pengalaman belajar siswa, sekolah akan menyelenggarakan kegiatan study tour dan kunjungan industri. Kegiatan ini bertujuan untuk memberikan pengalaman belajar di luar kelas yang lebih nyata dan kontekstual.\n\nRencana kegiatan:\n- Tanggal: 10-12 September 2026\n- Tujuan: Perusahaan industri dan pusat edukasi\n\nAgenda kegiatan:\n- Kunjungan ke perusahaan mitra\n- Observasi proses kerja\n- Diskusi dengan praktisi\n- Wisata edukasi', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41'),
(7, 'Pengumuman Lomba Kreativitas Siswa Tingkat Sekolah Tahun 2026', '2026-02-27', 'Dalam rangka mengembangkan kreativitas dan bakat siswa, sekolah akan menyelenggarakan Lomba Kreativitas Siswa Tingkat Sekolah Tahun 2026. Kegiatan ini terbuka untuk seluruh siswa dari berbagai jenjang.\n\nAdapun jenis lomba yang akan diselenggarakan:\n- Lomba desain grafis\n- Lomba video kreatif\n- Lomba pidato\n- Lomba poster edukasi\n- Lomba karya tulis ilmiah\n\nJadwal kegiatan:\n- Pendaftaran: 1-10 Agustus 2026\n- Pelaksanaan lomba: 15-18 Agustus 2026\n- Pengumuman pemenang: 20 Agustus 2026\n\nKetentuan umum:\n- Peserta dapat mengikuti lebih dari satu lomba\n- Karya harus orisinal\n- Mengikuti tema yang telah ditentukan\n- Mengumpulkan karya sesuai deadline', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41'),
(8, 'Pengumuman Kegiatan Seminar Karier dan Dunia Kerja 2026', '2026-02-25', 'Dalam upaya memberikan wawasan kepada siswa mengenai dunia kerja dan peluang karier di masa depan, sekolah akan mengadakan kegiatan Seminar Karier dan Dunia Kerja Tahun 2026.\n\nKegiatan ini akan menghadirkan narasumber dari berbagai bidang industri yang akan berbagi pengalaman dan pengetahuan kepada siswa. Seminar ini diharapkan dapat membantu siswa dalam merencanakan masa depan secara lebih terarah.\n\nDetail kegiatan:\n- Tanggal: 5 Agustus 2026\n- Tempat: Aula Sekolah\n- Peserta: Seluruh siswa kelas XI dan XII\n\nMateri yang akan dibahas dalam seminar:\n- Tren dunia kerja saat ini\n- Keterampilan yang dibutuhkan industri\n- Tips menghadapi wawancara kerja\n- Strategi membangun karier sejak dini', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41'),
(9, 'Pengumuman Pembagian Rapor Semester Genap', '2026-02-11', 'Diberitahukan kepada seluruh siswa dan orang tua bahwa pembagian rapor Semester Genap Tahun Ajaran 2025/2026 akan dilaksanakan pada tanggal 30 Juni 2026.\n\nPembagian rapor akan dilakukan secara langsung di sekolah dan diharapkan orang tua/wali siswa dapat hadir untuk menerima rapor. Kehadiran orang tua sangat penting untuk mengetahui perkembangan belajar siswa.\n\nSelain pembagian rapor, akan dilakukan sesi konsultasi antara orang tua dan wali kelas. Hal ini bertujuan untuk memberikan informasi terkait perkembangan akademik maupun sikap siswa.', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41'),
(10, 'Pengumuman Kegiatan Class Meeting dan Lomba Antar Kelas', '2026-02-02', 'Setelah pelaksanaan Ujian Akhir Semester, sekolah akan mengadakan kegiatan Class Meeting yang diisi dengan berbagai lomba antar kelas. Kegiatan ini bertujuan untuk memberikan hiburan sekaligus mempererat kebersamaan antar siswa.\n\nClass Meeting akan dilaksanakan pada tanggal 20 hingga 25 Juni 2026. Berbagai lomba yang akan diselenggarakan antara lain lomba olahraga, seni, dan kreativitas.\n\nSeluruh siswa diharapkan dapat berpartisipasi aktif dalam kegiatan ini. Selain sebagai ajang hiburan, kegiatan ini juga menjadi kesempatan untuk mengembangkan bakat dan kerja sama tim.', NULL, '2026-12-30 09:25:41', '2026-12-30 09:25:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subjek` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--

CREATE TABLE `prestasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `tingkat` varchar(255) DEFAULT NULL,
  `tahun` varchar(4) NOT NULL,
  `peraih` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `prestasi`
--

INSERT INTO `prestasi` (`id`, `judul`, `kategori`, `tingkat`, `tahun`, `peraih`, `keterangan`, `foto`, `created_at`, `updated_at`) VALUES
(2, 'Juara 2 Turnamen Futsal Antar SMK', 'Umum', 'Kabupaten Toba', '2025', 'Tim Futsal YAPIM', NULL, NULL, '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(3, 'Juara 1 LKS Layanan Kesehatan', 'Umum', 'Kabupaten Toba', '2026', 'Contoh Siswa', NULL, NULL, '2026-12-17 19:25:39', '2026-12-17 19:25:39'),
(7, 'Juara 3 Paduan Suara Mars YAPIM', 'Seni', 'kabupaten', '2021', 'TIM', 'Prestasi Juara 3 Lomba Paduan Suara Mars YAPIM ini diraih dalam rangka memeriahkan peringatan Hari Ulang Tahun (HUT) YAPIM Se-Sumatera Utara dan Riau. Keberhasilan ini merupakan wujud nyata dari dedikasi, kedisiplinan latihan, serta kekompakan tim dalam membawakan lagu kebanggaan yayasan dengan penuh penghayatan dan harmoni.\r\n\r\nPencapaian ini merupakan hasil kerja keras dan kekompakan tim di bawah bimbingan pelatih Bapak/Ibu Pukka Pardede dan Masda Samosir, serta pendampingan Guru PPL dari IAKN Tarutung (Sofian Rifai Panggabean, Sudirman Sitorus, dan Lespri Sitorus), dengan dukungan penuh dari Bapak Kepala Sekolah, KTU Bapak Hendra Pardede, panitia, dewan guru, staf pegawai, dan seluruh siswa.Bapak/Ibu Pelatih', 'prestasi/AJW3knJlBijNQFPTiPmJqTOVqlXcIITsDpFuEY0t.jpg', '2026-12-26 07:35:26', '2026-12-26 07:47:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_sekolah`
--

CREATE TABLE `profil_sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `sejarah` text DEFAULT NULL,
  `struktur_organisasi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`id`, `nama_sekolah`, `npsn`, `visi`, `misi`, `sejarah`, `struktur_organisasi`, `created_at`, `updated_at`) VALUES
(1, 'SMKS YAPIM BALIGE', '10261979', 'Menjadi Sekolah Menengah Kejuruan unggul di bidang layanan kesehatan dan teknologi yang menghasilkan lulusan berkarakter, kompeten, serta siap kerja di tingkat nasional maupun global.', '- Menyelenggarakan pembelajaran vokasi berbasis Kurikulum SMK Merdeka Layanan Kesehatan.\r\n- Meningkatkan kualitas tenaga pendidik melalui pengembangan profesional berkelanjutan.\r\n- Menyediakan sarana dan prasarana praktik yang memadai.\r\n- Membangun karakter siswa melalui kegiatan ekstrakurikuler.', 'SMKS YAPIM Balige merupakan sekolah menengah kejuruan swasta ber-NPSN 10261979 yang beralamat di Jl. Lintas Balige, Desa Lumban Pea Timur, Kecamatan Balige, Kabupaten Toba, Provinsi Sumatera Utara. Sekolah ini berada di bawah naungan Yayasan Perguruan Indonesia Membangun Taruna (YAPIM), jaringan lembaga pendidikan di Sumatera Utara dan Riau yang dirintis oleh Dr. Sutan Raja Darianus Lungguk Sitorus (DL Sitorus). Secara administratif, SMKS YAPIM Balige resmi didirikan pada 20 Agustus 2010 berdasarkan SK Pendirian Nomor 421.5/2639.A/KUR/2010, dan izin penyelenggaraan pendidikannya dikukuhkan pada 3 Desember 2013 melalui SK Operasional Nomor 503/101/PS/BPPTPM/2013.\r\n\r\nDalam penyelenggaraan pendidikannya, sekolah ini mengelola kompetensi keahlian Teknik Komputer dan Jaringan (TKJ), Farmasi, serta Teknik Kendaraan Ringan Otomotif (TKR) dengan penerapan Kurikulum SMK Merdeka (Layanan Kesehatan). Status mutu sekolah ini tercatat telah meraih peringkat Akreditasi A sejak 15 Januari 2019 (SK No. 032/BAN-SM/SK/2019), yang kemudian dipertahankan pada penilaian tahun 2021 (SK No. 1347/BAN-SM/SK/2021) serta diperbarui pada 21 Oktober 2022 melalui SK No. 1466/BAN-SM/SK/2022 yang berlaku hingga 21 Oktober 2027.', 'Ketua Yayasan: Dr. Sutan Raja Darianus Lungguk Sitorus\r\nKepala Sekolah: Edianto Sitorus, S.S., M.Pd.\r\nWakil Kepala Sekolah: Josep Lumbantoruan, S.Th., M.Pd.', '2026-12-17 19:20:00', '2026-12-26 05:51:09'),
(2, 'SMKS YAPIM BALIGE', '10261979', 'Menjadi Sekolah Menengah Kejuruan unggul di bidang layanan kesehatan dan teknologi yang menghasilkan lulusan berkarakter, kompeten, serta siap kerja di tingkat nasional maupun global.', 'Menyelenggarakan pembelajaran vokasi berbasis Kurikulum SMK Merdeka Layanan Kesehatan.\r\nMeningkatkan kualitas tenaga pendidik melalui pengembangan profesional berkelanjutan.\r\nMenyediakan sarana dan prasarana praktik yang memadai.\r\nMembangun karakter siswa melalui kegiatan ekstrakurikuler.', 'SMKS YAPIM BALIGE (NPSN: 10261979) berdiri di JL. Lintas Balige, Kec. Balige, Kabupaten Toba, Sumatera Utara di bawah pembinaan Yayasan Perguruan Indonesia Membangun Taruna. (Data contoh — mohon diganti dengan sejarah resmi dari sekolah.)', 'Ketua Yayasan: (isi)\r\nKepala Sekolah: (isi)\r\nWakil Kepala Sekolah: (isi)', '2026-12-17 19:25:39', '2026-12-17 19:25:39'),
(3, 'SMKS YAPIM BALIGE', '10261979', 'Menjadi Sekolah Menengah Kejuruan unggul di bidang layanan kesehatan dan teknologi yang menghasilkan lulusan berkarakter, kompeten, serta siap kerja di tingkat nasional maupun global.', 'Menyelenggarakan pembelajaran vokasi berbasis Kurikulum SMK Merdeka Layanan Kesehatan.\r\nMeningkatkan kualitas tenaga pendidik melalui pengembangan profesional berkelanjutan.\r\nMenyediakan sarana dan prasarana praktik yang memadai.\r\nMembangun karakter siswa melalui kegiatan ekstrakurikuler.', 'SMKS YAPIM BALIGE (NPSN: 10261979) berdiri di JL. Lintas Balige, Kec. Balige, Kabupaten Toba, Sumatera Utara di bawah pembinaan Yayasan Perguruan Indonesia Membangun Taruna. (Data contoh — mohon diganti dengan sejarah resmi dari sekolah.)', 'Ketua Yayasan: (isi)\r\nKepala Sekolah: (isi)\r\nWakil Kepala Sekolah: (isi)', '2026-12-17 19:43:38', '2026-12-17 19:43:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('98br5W6GUN9o1rxdXHaZYdnikfLyy9SHQdGmQgnC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ2bE1zaDVvTU1pbzNINGN1MVRjdzZaR21tRkRXeWUySzBvQWZmWmJUIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Blbmd1bXVtYW4iLCJyb3V0ZSI6InBlbmd1bXVtYW4ifX0=', 1798622753),
('I6ah1YI0MibDgOry8J7XMXUPkd7u0tJwNSF3jIOi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJQODcwOFgzTTdHZ2VJMUNMNENmZXBoVjFOZ0NzWWJWblBiR2JZVjFHIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FsdW1uaSIsInJvdXRlIjoiYWx1bW5pIn19', 1798622249);

-- --------------------------------------------------------

--
-- Struktur dari tabel `statistik_sekolah`
--

CREATE TABLE `statistik_sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(50) NOT NULL,
  `jumlah_laki_laki` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_perempuan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_guru` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_rombel` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `statistik_sekolah`
--

INSERT INTO `statistik_sekolah` (`id`, `periode`, `jumlah_laki_laki`, `jumlah_perempuan`, `jumlah_guru`, `jumlah_rombel`, `created_at`, `updated_at`) VALUES
(1, '2026/2027 Gasal', 284, 181, 20, 14, '2026-12-17 19:20:00', '2026-12-17 19:20:00'),
(2, '2026/2027 Gasal', 284, 181, 20, 14, '2026-12-17 19:25:39', '2026-12-17 19:25:39'),
(3, '2026/2027 Gasal', 284, 181, 20, 14, '2026-12-17 19:43:38', '2026-12-17 19:43:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@sekolah.sch.id', NULL, '$2y$12$bjKwq1vZZk9i09LQTTEiHOHVSnWCv3j4RC5uhImXfemsXYotnM5I.', 'mHaICk53Art7PNFkzowdMr8K4eNptzFGVC72AgnIlEakhwf4xZycmtYxMFju', '2026-12-18 00:28:28', '2026-12-18 00:28:28');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD KEY `berita_ekstrakurikuler_id_foreign` (`ekstrakurikuler_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `formulir_pendaftaran`
--
ALTER TABLE `formulir_pendaftaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontak_sekolah`
--
ALTER TABLE `kontak_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `statistik_sekolah`
--
ALTER TABLE `statistik_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `formulir_pendaftaran`
--
ALTER TABLE `formulir_pendaftaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontak_sekolah`
--
ALTER TABLE `kontak_sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `statistik_sekolah`
--
ALTER TABLE `statistik_sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ekstrakurikuler_id_foreign` FOREIGN KEY (`ekstrakurikuler_id`) REFERENCES `ekstrakurikuler` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
