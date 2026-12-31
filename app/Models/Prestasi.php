<?php

namespace App\Models;

use App\Support\Pecah;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    protected $guarded = [];

    public function setKategoriAttribute(?string $v): void
    {
        $this->attributes['kategori_id'] = Pecah::acuan('kategori_prestasi', $v);
    }

    public function getKategoriAttribute(): ?string
    {
        return DB::table('kategori_prestasi')->where('id', $this->kategori_id)->value('nama');
    }

    public function setTingkatAttribute(?string $v): void
    {
        $this->attributes['tingkat_id'] = Pecah::acuan('tingkat_prestasi', $v);
    }

    public function getTingkatAttribute(): ?string
    {
        return DB::table('tingkat_prestasi')->where('id', $this->tingkat_id)->value('nama');
    }
}
