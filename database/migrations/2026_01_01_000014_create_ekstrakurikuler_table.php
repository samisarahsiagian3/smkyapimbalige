<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikuler', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->string('jadwal')->nullable();
            $t->string('pembina')->nullable();
            $t->string('icon', 50)->default('fa-star');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler');
    }
};
