<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('kategori')->nullable();
            $t->string('tingkat')->nullable();
            $t->string('tahun', 4);
            $t->string('peraih');
            $t->text('keterangan')->nullable();
            $t->string('foto')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
