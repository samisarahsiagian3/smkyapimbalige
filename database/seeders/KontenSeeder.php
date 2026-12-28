<?php

namespace Database\Seeders;

use App\Models\{Berita, Pengumuman, Prestasi};
use Illuminate\Database\Seeder;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Juara 1 LKS Layanan Kesehatan', '2026', 'Contoh Siswa'],
            ['Juara 2 Turnamen Futsal Antar SMK', '2025', 'Tim Futsal YAPIM'],
        ] as [$judul, $tahun, $peraih]) {
            Prestasi::firstOrCreate(
                ['judul' => $judul],
                ['tingkat' => 'Kabupaten Toba', 'tahun' => $tahun, 'peraih' => $peraih, 'kategori' => 'Umum'],
            );
        }

        // Tanpa path file: tampilan memakai placeholder sampai admin mengunggah.
        Pengumuman::firstOrCreate(
            ['judul' => 'Contoh Pengumuman'],
            ['tanggal' => now(), 'isi' => 'Ganti dengan pengumuman asli melalui panel admin.'],
        );
        Berita::firstOrCreate(
            ['judul' => 'Contoh Berita Sekolah'],
            ['tanggal' => now(), 'isi' => 'Ganti dengan berita asli melalui panel admin.', 'status' => 'publish'],
        );
    }
}
