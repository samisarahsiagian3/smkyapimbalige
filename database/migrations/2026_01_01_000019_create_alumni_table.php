<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('angkatan', 4);
            $t->string('pekerjaan')->nullable();
            $t->text('testimoni')->nullable();
            $t->string('foto')->nullable();
            $t->boolean('disetujui')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
