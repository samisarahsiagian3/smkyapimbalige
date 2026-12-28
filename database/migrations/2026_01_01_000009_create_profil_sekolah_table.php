<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_sekolah', function (Blueprint $t) {
            $t->id();
            $t->string('nama_sekolah');
            $t->string('npsn', 20)->nullable();
            $t->text('visi')->nullable();
            $t->text('misi')->nullable();
            $t->text('sejarah')->nullable();
            $t->text('struktur_organisasi')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_sekolah');
    }
};
