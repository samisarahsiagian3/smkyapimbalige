<?php

use App\Support\Pecah;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Normalisasi database: buat tabel baru, pindahkan data lama, lalu hapus kolom lama.
 * BACKUP database sebelum menjalankan migration ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- 1. Tabel baru ----------
        Schema::create('misi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('profil_sekolah_id')->constrained('profil_sekolah')->cascadeOnDelete();
            $t->unsignedInteger('urutan');
            $t->text('isi');
        });
        Schema::create('struktur_organisasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('profil_sekolah_id')->constrained('profil_sekolah')->cascadeOnDelete();
            $t->unsignedInteger('urutan');
            $t->string('jabatan');
            $t->string('nama_pejabat')->nullable();
        });
        Schema::create('pembina', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
        });
        Schema::create('jadwal_ekskul', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikuler')->cascadeOnDelete();
            $t->string('hari', 150)->nullable();
            $t->time('jam_mulai')->nullable();
            $t->time('jam_selesai')->nullable();
            $t->string('keterangan', 150)->nullable();
        });
        Schema::create('program_studi', function (Blueprint $t) {
            $t->id();
            $t->string('jenjang', 10)->default('');
            $t->string('nama', 150);
            $t->unique(['jenjang', 'nama']);
        });
        foreach (['kategori_prestasi', 'tingkat_prestasi'] as $tabel) {
            Schema::create($tabel, function (Blueprint $t) {
                $t->id();
                $t->string('nama')->unique();
            });
        }

        // ---------- 2. Kolom relasi baru ----------
        Schema::table('kontak_sekolah', fn (Blueprint $t) => $t->foreignId('profil_sekolah_id')->nullable()->unique()->after('id')->constrained('profil_sekolah')->nullOnDelete());
        Schema::table('statistik_sekolah', function (Blueprint $t) {
            $t->foreignId('profil_sekolah_id')->nullable()->after('id')->constrained('profil_sekolah')->nullOnDelete();
            $t->string('tahun_ajaran', 50)->default('')->after('profil_sekolah_id');
            $t->string('semester', 50)->default('')->after('tahun_ajaran');
        });
        Schema::table('ekstrakurikuler', fn (Blueprint $t) => $t->foreignId('pembina_id')->nullable()->after('id')->constrained('pembina')->nullOnDelete());
        Schema::table('alumni', function (Blueprint $t) {
            $t->foreignId('program_studi_id')->nullable()->after('id')->constrained('program_studi')->nullOnDelete();
            $t->string('jalur_masuk', 100)->nullable()->after('angkatan');
        });
        Schema::table('prestasi', function (Blueprint $t) {
            $t->foreignId('kategori_id')->nullable()->after('id')->constrained('kategori_prestasi')->nullOnDelete();
            $t->foreignId('tingkat_id')->nullable()->after('kategori_id')->constrained('tingkat_prestasi')->nullOnDelete();
        });

        // ---------- 3. Pindahkan data lama ----------
        $profil = DB::table('profil_sekolah')->orderBy('id')->get();
        foreach ($profil as $p) {
            Pecah::simpanMisi($p->id, $p->misi);
            Pecah::simpanStruktur($p->id, $p->struktur_organisasi);
        }
        $profilId = $profil->first()?->id;

        if ($kontakId = DB::table('kontak_sekolah')->min('id')) {
            DB::table('kontak_sekolah')->where('id', $kontakId)->update(['profil_sekolah_id' => $profilId]);
        }
        foreach (DB::table('statistik_sekolah')->get() as $s) {
            DB::table('statistik_sekolah')->where('id', $s->id)->update(['profil_sekolah_id' => $profilId] + Pecah::periode($s->periode));
        }
        foreach (DB::table('ekstrakurikuler')->get() as $e) {
            DB::table('ekstrakurikuler')->where('id', $e->id)->update(['pembina_id' => Pecah::acuan('pembina', $e->pembina)]);
            Pecah::simpanJadwal($e->id, $e->jadwal);
        }
        foreach (DB::table('alumni')->get() as $a) {
            DB::table('alumni')->where('id', $a->id)->update(['program_studi_id' => Pecah::programStudi($a->pekerjaan)]);
        }
        foreach (DB::table('prestasi')->get() as $p) {
            DB::table('prestasi')->where('id', $p->id)->update([
                'kategori_id' => Pecah::acuan('kategori_prestasi', $p->kategori),
                'tingkat_id' => Pecah::acuan('tingkat_prestasi', $p->tingkat),
            ]);
        }

        // ---------- 4. Hapus kolom lama ----------
        Schema::table('profil_sekolah', fn (Blueprint $t) => $t->dropColumn(['misi', 'struktur_organisasi']));
        Schema::table('statistik_sekolah', fn (Blueprint $t) => $t->dropColumn('periode'));
        Schema::table('ekstrakurikuler', fn (Blueprint $t) => $t->dropColumn(['jadwal', 'pembina']));
        Schema::table('alumni', fn (Blueprint $t) => $t->dropColumn('pekerjaan'));
        Schema::table('prestasi', fn (Blueprint $t) => $t->dropColumn(['kategori', 'tingkat']));
    }

    public function down(): void
    {
        throw new RuntimeException('Normalisasi tidak bisa di-rollback. Pulihkan dari backup database.');
    }
};
