<?php

namespace App\Models;

use App\Support\Pecah;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';
    protected $guarded = [];

    // Kolom "misi" dan "struktur_organisasi" di form kini disimpan di tabel anak.
    private array $anak = [];

    protected static function booted(): void
    {
        static::saved(function (self $m) {
            if (array_key_exists('misi', $m->anak)) {
                Pecah::simpanMisi($m->id, $m->anak['misi']);
            }
            if (array_key_exists('struktur', $m->anak)) {
                Pecah::simpanStruktur($m->id, $m->anak['struktur']);
            }
            $m->anak = [];
        });
    }

    public function setMisiAttribute(?string $v): void
    {
        $this->anak['misi'] = $v;
    }

    public function setStrukturOrganisasiAttribute(?string $v): void
    {
        $this->anak['struktur'] = $v;
    }

    public function getMisiAttribute(): string
    {
        return DB::table('misi')->where('profil_sekolah_id', $this->id)->orderBy('urutan')->pluck('isi')->implode("\n");
    }

    public function getStrukturOrganisasiAttribute(): string
    {
        return DB::table('struktur_organisasi')->where('profil_sekolah_id', $this->id)->orderBy('urutan')->get()
            ->map(fn ($s) => $s->nama_pejabat === null ? $s->jabatan : "$s->jabatan: $s->nama_pejabat")->implode("\n");
    }
}
