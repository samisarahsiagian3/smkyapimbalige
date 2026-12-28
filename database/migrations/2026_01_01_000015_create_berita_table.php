<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ekstrakurikuler_id')->nullable()->constrained('ekstrakurikuler')->nullOnDelete();
            $t->string('judul');
            $t->date('tanggal');
            $t->text('isi');
            $t->string('gambar')->nullable();
            $t->enum('status', ['publish', 'draft'])->default('publish');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
