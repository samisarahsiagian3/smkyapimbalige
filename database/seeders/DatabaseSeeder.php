<?php

namespace Database\Seeders;

use App\Models\{Berita, Ekstrakurikuler, KontakSekolah, Pengumuman, Prestasi, ProfilSekolah, StatistikSekolah, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@yapimbalige.test'])->forceFill(['name' => 'Administrator', 'username' => 'admin', 'password' => Hash::make('admin12345')])->save();

        ProfilSekolah::create([
            'nama_sekolah' => 'SMKS YAPIM BALIGE', 'npsn' => '10261979',
            'visi' => 'Menjadi Sekolah Menengah Kejuruan unggul di bidang layanan kesehatan dan teknologi yang menghasilkan lulusan berkarakter, kompeten, serta siap kerja di tingkat nasional maupun global.',
            'misi' => "Menyelenggarakan pembelajaran vokasi berbasis Kurikulum SMK Merdeka Layanan Kesehatan.\nMeningkatkan kualitas tenaga pendidik melalui pengembangan profesional berkelanjutan.\nMenyediakan sarana dan prasarana praktik yang memadai.\nMembangun karakter siswa melalui kegiatan ekstrakurikuler.",
            'sejarah' => 'SMKS YAPIM BALIGE (NPSN: 10261979) berdiri di JL. Lintas Balige, Kec. Balige, Kabupaten Toba, Sumatera Utara di bawah pembinaan Yayasan Perguruan Indonesia Membangun Taruna. (Data contoh — mohon diganti dengan sejarah resmi dari sekolah.)',
            'struktur_organisasi' => "Ketua Yayasan: (isi)\nKepala Sekolah: (isi)\nWakil Kepala Sekolah: (isi)",
        ]);
        KontakSekolah::create(['alamat' => 'JL. Lintas Balige, Kec. Balige, Kab. Toba, Sumatera Utara', 'telepon' => '0632322003', 'email' => 'yapimbalige@rocketmail.com', 'website' => 'http://www.yapimbalige.sch.id/']);
        StatistikSekolah::create(['periode' => '2026/2027 Gasal', 'jumlah_laki_laki' => 284, 'jumlah_perempuan' => 181, 'jumlah_guru' => 20, 'jumlah_rombel' => 14]);

        foreach ([['Pramuka', 'Jumat, 15.00 WIB', 'fa-campground'], ['PMR', 'Rabu, 15.00 WIB', 'fa-kit-medical'], ['Paskibra', 'Selasa & Kamis, 15.30 WIB', 'fa-flag'], ['Futsal', 'Sabtu, 08.00 WIB', 'fa-futbol'], ['Paduan Suara', 'Jumat, 14.30 WIB', 'fa-music'], ['Klub IT', 'Kamis, 15.00 WIB', 'fa-laptop-code']] as [$n, $j, $i]) {
            Ekstrakurikuler::create(['nama' => $n, 'jadwal' => $j, 'icon' => $i, 'deskripsi' => "Kegiatan $n SMKS Yapim Balige."]);
        }
        foreach ([['Juara 1 LKS Layanan Kesehatan', 'Kabupaten Toba', '2026', 'Contoh Siswa'], ['Juara 2 Turnamen Futsal Antar SMK', 'Kabupaten Toba', '2025', 'Tim Futsal YAPIM']] as [$j, $t, $y, $p]) {
            Prestasi::create(['judul' => $j, 'tingkat' => $t, 'tahun' => $y, 'peraih' => $p, 'kategori' => 'Umum']);
        }
        Pengumuman::create(['judul' => 'Contoh Pengumuman', 'tanggal' => now(), 'isi' => 'Ganti dengan pengumuman asli melalui panel admin.', 'file' => 'pengumuman/contoh.pdf']);
        Berita::create(['judul' => 'Contoh Berita Sekolah', 'tanggal' => now(), 'isi' => 'Ganti dengan berita asli melalui panel admin. Setiap berita wajib memiliki gambar.', 'gambar' => 'berita/contoh.jpg', 'status' => 'publish']);
    }
}
