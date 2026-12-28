<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use Illuminate\Database\Seeder;

class EkstrakurikulerSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pramuka', 'Jumat, 15.00 WIB', 'fa-campground'],
            ['PMR', 'Rabu, 15.00 WIB', 'fa-kit-medical'],
            ['Paskibra', 'Selasa & Kamis, 15.30 WIB', 'fa-flag'],
            ['Futsal', 'Sabtu, 08.00 WIB', 'fa-futbol'],
            ['Paduan Suara', 'Jumat, 14.30 WIB', 'fa-music'],
            ['Klub IT', 'Kamis, 15.00 WIB', 'fa-laptop-code'],
        ] as [$nama, $jadwal, $icon]) {
            Ekstrakurikuler::firstOrCreate(
                ['nama' => $nama],
                ['jadwal' => $jadwal, 'icon' => $icon, 'deskripsi' => "Kegiatan $nama SMKS Yapim Balige."],
            );
        }
    }
}
