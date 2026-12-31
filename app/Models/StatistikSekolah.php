<?php

namespace App\Models;

use App\Support\Pecah;
use Illuminate\Database\Eloquent\Model;

class StatistikSekolah extends Model
{
    protected $table = 'statistik_sekolah';
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(fn (self $m) => $m->profil_sekolah_id ??= ProfilSekolah::min('id'));
    }

    public function setPeriodeAttribute(?string $v): void
    {
        $this->attributes = array_merge($this->attributes, Pecah::periode($v));
    }

    public function getPeriodeAttribute(): string
    {
        return trim("$this->tahun_ajaran $this->semester");
    }
}
