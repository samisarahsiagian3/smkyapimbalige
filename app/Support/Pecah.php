<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Memecah teks gabungan menjadi data atomik (1NF). Dipakai migration dan model. */
class Pecah
{
    private static function baris(?string $teks): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $teks)), 'strlen'));
    }

    public static function simpanMisi(int $profilId, ?string $teks): void
    {
        DB::table('misi')->where('profil_sekolah_id', $profilId)->delete();
        foreach (self::baris($teks) as $i => $isi) {
            DB::table('misi')->insert(['profil_sekolah_id' => $profilId, 'urutan' => $i + 1, 'isi' => $isi]);
        }
    }

    public static function simpanStruktur(int $profilId, ?string $teks): void
    {
        DB::table('struktur_organisasi')->where('profil_sekolah_id', $profilId)->delete();
        foreach (self::baris($teks) as $i => $b) {
            [$jabatan, $nama] = array_pad(array_map('trim', explode(':', $b, 2)), 2, null);
            DB::table('struktur_organisasi')->insert(['profil_sekolah_id' => $profilId, 'urutan' => $i + 1, 'jabatan' => $jabatan, 'nama_pejabat' => $nama]);
        }
    }

    /** "Selasa & Kamis, 15.30 WIB" menjadi dua baris jadwal. Teks lain disimpan di keterangan. */
    public static function simpanJadwal(int $ekskulId, ?string $teks): void
    {
        DB::table('jadwal_ekskul')->where('ekstrakurikuler_id', $ekskulId)->delete();
        $teks = trim((string) $teks);
        if ($teks === '') {
            return;
        }
        $polaHari = '/\b(senin|selasa|rabu|kamis|jum\'?at|sabtu|minggu)\b/i';
        $polaJam = '/\b([01]?\d|2[0-3])[.:]([0-5]\d)\b/';
        preg_match_all($polaHari, $teks, $hari);
        preg_match_all($polaJam, $teks, $jam, PREG_SET_ORDER);

        $sisa = preg_replace([$polaHari, $polaJam, '/\b(pada|setiap|tiap|hari|dan|pukul|jam|wib)\b/i'], '', $teks);
        // Jika ada kata lain atau lebih dari dua jam, teks asli ikut disimpan agar tidak hilang.
        $lengkap = preg_match('/[\p{L}\p{N}]/u', $sisa) || count($jam) > 2 || ! $hari[0] ? $teks : null;
        $format = fn (?array $j) => $j ? sprintf('%02d:%s:00', $j[1], $j[2]) : null;

        foreach ($hari[0] ?: [null] as $h) {
            DB::table('jadwal_ekskul')->insert([
                'ekstrakurikuler_id' => $ekskulId,
                'hari' => $h ? ucfirst(strtolower($h)) : null,
                'jam_mulai' => $format($jam[0] ?? null),
                'jam_selesai' => $format($jam[1] ?? null),
                'keterangan' => $lengkap,
            ]);
        }
    }

    /** Cari atau buat baris di tabel acuan (pembina, kategori, tingkat). */
    public static function acuan(string $tabel, ?string $nama): ?int
    {
        $nama = trim((string) $nama);
        if ($nama === '') {
            return null;
        }
        return DB::table($tabel)->where('nama', $nama)->value('id') ?? DB::table($tabel)->insertGetId(['nama' => $nama]);
    }

    public static function programStudi(?string $teks): ?int
    {
        $teks = trim((string) $teks);
        if ($teks === '') {
            return null;
        }
        preg_match('/^(?:(DIII|DIV|D3|D4|S1)\s+)?(.+)$/i', $teks, $m);
        $data = ['jenjang' => strtoupper($m[1] ?? ''), 'nama' => trim($m[2] ?? $teks)];

        return DB::table('program_studi')->where($data)->value('id') ?? DB::table('program_studi')->insertGetId($data);
    }

    public static function periode(?string $teks): array
    {
        $teks = trim((string) $teks);
        preg_match('/^(\d{4}\s*\/\s*\d{4})\s*(.*)$/', $teks, $m);

        return $m ? ['tahun_ajaran' => $m[1], 'semester' => $m[2]] : ['tahun_ajaran' => $teks, 'semester' => ''];
    }
}
