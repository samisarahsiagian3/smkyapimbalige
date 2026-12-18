<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username')->nullable()->unique()->after('name');
        });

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
        Schema::create('kontak_sekolah', function (Blueprint $t) {
            $t->id();
            $t->string('alamat');
            $t->string('telepon', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('website')->nullable();
            $t->timestamps();
        });
        Schema::create('statistik_sekolah', function (Blueprint $t) {
            $t->id();
            $t->string('periode', 50);
            $t->unsignedInteger('jumlah_laki_laki')->default(0);
            $t->unsignedInteger('jumlah_perempuan')->default(0);
            $t->unsignedInteger('jumlah_guru')->default(0);
            $t->unsignedInteger('jumlah_rombel')->default(0);
            $t->timestamps();
        });
        Schema::create('formulir_pendaftaran', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->text('petunjuk')->nullable();
            $t->string('file');
            $t->timestamps();
        });
        Schema::create('fasilitas', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->string('foto')->nullable();
            $t->timestamps();
        });
        Schema::create('ekstrakurikuler', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->string('jadwal')->nullable();
            $t->string('pembina')->nullable();
            $t->string('icon')->default('fa-star');
            $t->timestamps();
        });
        Schema::create('berita', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->date('tanggal');
            $t->text('isi');
            $t->string('gambar');
            $t->enum('status', ['publish', 'draft'])->default('publish');
            $t->foreignId('ekstrakurikuler_id')->nullable()->constrained('ekstrakurikuler')->nullOnDelete();
            $t->timestamps();
        });
        Schema::create('pengumuman', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->date('tanggal');
            $t->text('isi');
            $t->string('file');
            $t->timestamps();
        });
        Schema::create('galeri', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->date('tanggal')->nullable();
            $t->string('foto');
            $t->timestamps();
        });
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
        Schema::create('pesan_kontak', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('email')->nullable();
            $t->string('subjek');
            $t->text('isi');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pesan_kontak','alumni','prestasi','galeri','pengumuman','berita','ekstrakurikuler','fasilitas','formulir_pendaftaran','statistik_sekolah','kontak_sekolah','profil_sekolah'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('username'));
    }
};
