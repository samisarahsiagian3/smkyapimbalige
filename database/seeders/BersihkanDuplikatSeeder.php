<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Membersihkan data dobel TANPA migrate:fresh. Jalankan sekali, setelah backup:
 * php artisan db:seed --class=BersihkanDuplikatSeeder
 */
class BersihkanDuplikatSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Baris tertua dipertahankan karena itulah yang tampil dan diedit admin.
            foreach (['profil_sekolah', 'kontak_sekolah', 'statistik_sekolah'] as $tabel) {
                $pertama = DB::table($tabel)->orderBy('id')->value('id');
                if ($pertama) {
                    DB::table($tabel)->where('id', '!=', $pertama)->delete();
                }
            }

            // Hanya baris yang isinya sama persis yang dianggap dobel.
            foreach (['ekstrakurikuler', 'prestasi', 'berita', 'pengumuman'] as $tabel) {
                $simpan = [];
                foreach (DB::table($tabel)->orderBy('id')->get() as $baris) {
                    $data = (array) $baris;
                    unset($data['id'], $data['created_at'], $data['updated_at']);
                    if (isset($data['tanggal'])) {
                        $data['tanggal'] = substr($data['tanggal'], 0, 10);
                    }
                    if ($tabel === 'ekstrakurikuler') {
                        $data['jadwal'] = DB::table('jadwal_ekskul')->where('ekstrakurikuler_id', $baris->id)
                            ->orderBy('id')->get(['hari', 'jam_mulai', 'jam_selesai', 'keterangan'])->all();
                    }
                    $kunci = json_encode($data);

                    if (! isset($simpan[$kunci])) {
                        $simpan[$kunci] = $baris->id;
                        continue;
                    }
                    if ($tabel === 'ekstrakurikuler') {
                        DB::table('berita')->where('ekstrakurikuler_id', $baris->id)
                            ->update(['ekstrakurikuler_id' => $simpan[$kunci]]);
                    }
                    DB::table($tabel)->where('id', $baris->id)->delete();
                }
            }
        });
    }
}
