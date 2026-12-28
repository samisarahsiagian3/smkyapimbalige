<?php

namespace Database\Seeders;

use App\Models\{KontakSekolah, ProfilSekolah, StatistikSekolah};
use Illuminate\Database\Seeder;

class SekolahSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate([]) = tepat 1 baris, dan editan admin tidak tertimpa.
        ProfilSekolah::firstOrCreate([], [
            'nama_sekolah' => 'SMKS YAPIM BALIGE', 'npsn' => '10261979',
            'visi' => 'Menjadi Sekolah Menengah Kejuruan unggul di bidang layanan kesehatan dan teknologi yang menghasilkan lulusan berkarakter, kompeten, serta siap kerja di tingkat nasional maupun global.',
            'misi' => "Menyelenggarakan pembelajaran vokasi berbasis Kurikulum SMK Merdeka Layanan Kesehatan.\nMeningkatkan kualitas tenaga pendidik melalui pengembangan profesional berkelanjutan.\nMenyediakan sarana dan prasarana praktik yang memadai.\nMembangun karakter siswa melalui kegiatan ekstrakurikuler.",
            'sejarah' => 'SMKS YAPIM BALIGE (NPSN: 10261979) berdiri di JL. Lintas Balige, Kec. Balige, Kabupaten Toba, Sumatera Utara di bawah pembinaan Yayasan Perguruan Indonesia Membangun Taruna. (Data contoh — mohon diganti dengan sejarah resmi dari sekolah.)',
            'struktur_organisasi' => "Ketua Yayasan: (isi)\nKepala Sekolah: (isi)\nWakil Kepala Sekolah: (isi)",
        ]);

        KontakSekolah::firstOrCreate([], [
            'alamat' => 'JL. Lintas Balige, Kec. Balige, Kab. Toba, Sumatera Utara',
            'telepon' => '0632322003',
            'email' => 'yapimbalige@rocketmail.com',
            'website' => 'http://www.yapimbalige.sch.id/',
        ]);

        StatistikSekolah::firstOrCreate([], [
            'periode' => '2026/2027 Gasal', 'jumlah_laki_laki' => 284, 'jumlah_perempuan' => 181,
            'jumlah_guru' => 20, 'jumlah_rombel' => 14,
        ]);
    }
}
