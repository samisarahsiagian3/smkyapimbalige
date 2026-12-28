<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak_sekolah', function (Blueprint $t) {
            $t->id();
            $t->string('alamat');
            $t->string('telepon', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('website')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_sekolah');
    }
};
