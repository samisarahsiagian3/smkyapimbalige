<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulir_pendaftaran', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->text('petunjuk')->nullable();
            $t->string('file')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulir_pendaftaran');
    }
};
