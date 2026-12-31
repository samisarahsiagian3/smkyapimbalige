<?php

namespace App\Models;

use App\Support\Pecah;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    protected $guarded = [];

    public function setPekerjaanAttribute(?string $v): void
    {
        $this->attributes['program_studi_id'] = Pecah::programStudi($v);
    }

    public function getPekerjaanAttribute(): string
    {
        $p = DB::table('program_studi')->where('id', $this->program_studi_id)->first();

        return $p ? trim("$p->jenjang $p->nama") : '';
    }
}
