<?php

namespace App\Models;

use App\Support\Pecah;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';
    protected $guarded = [];

    private bool $adaJadwal = false;
    private ?string $jadwalBaru = null;

    protected static function booted(): void
    {
        static::saved(function (self $m) {
            if ($m->adaJadwal) {
                Pecah::simpanJadwal($m->id, $m->jadwalBaru);
                $m->adaJadwal = false;
            }
        });
    }

    public function setJadwalAttribute(?string $v): void
    {
        [$this->adaJadwal, $this->jadwalBaru] = [true, $v];
    }

    public function getJadwalAttribute(): string
    {
        $baris = DB::table('jadwal_ekskul')->where('ekstrakurikuler_id', $this->id)->orderBy('id')->get();
        if ($baris->first()?->keterangan) {
            return $baris->first()->keterangan;
        }
        $jam = fn ($j) => str_replace(':', '.', substr($j, 0, 5));

        return $baris->groupBy(fn ($b) => $b->jam_mulai ? $jam($b->jam_mulai) . ($b->jam_selesai ? '-' . $jam($b->jam_selesai) : '') . ' WIB' : '')
            ->map(fn ($grup, $waktu) => $grup->pluck('hari')->implode(' & ') . ($waktu ? ", $waktu" : ''))->implode('; ');
    }

    public function setPembinaAttribute(?string $v): void
    {
        $this->attributes['pembina_id'] = Pecah::acuan('pembina', $v);
    }

    public function getPembinaAttribute(): ?string
    {
        return DB::table('pembina')->where('id', $this->pembina_id)->value('nama');
    }
}
