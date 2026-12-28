<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistik_sekolah', function (Blueprint $t) {
            $t->id();
            $t->string('periode', 50);
            $t->unsignedInteger('jumlah_laki_laki')->default(0);
            $t->unsignedInteger('jumlah_perempuan')->default(0);
            $t->unsignedInteger('jumlah_guru')->default(0);
            $t->unsignedInteger('jumlah_rombel')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistik_sekolah');
    }
};
