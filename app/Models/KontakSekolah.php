<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontakSekolah extends Model
{
    protected $table = 'kontak_sekolah';
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            $id = ProfilSekolah::min('id');
            if (! static::where('profil_sekolah_id', $id)->exists()) {
                $m->profil_sekolah_id ??= $id;
            }
        });
    }
}
