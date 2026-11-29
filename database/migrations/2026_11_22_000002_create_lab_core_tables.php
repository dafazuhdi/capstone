<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mata_praktikum', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama');
            $t->timestamps();
        });

        Schema::create('kelas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mata_praktikum_id')->constrained('mata_praktikum')->cascadeOnDelete();
            $t->string('nama', 20); // A, B, C
            $t->foreignId('dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('asisten_id')->nullable()->constrained('users')->nullOnDelete();
            $t->unsignedTinyInteger('hari'); // 1=Senin ... 7=Minggu
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->string('ruang', 60);
            $t->string('semester', 30);
            $t->timestamps();
            $t->unique(['mata_praktikum_id', 'nama', 'semester']);
        });

        Schema::create('kelas_mahasiswa', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['kelas_id', 'user_id']);
        });

        Schema::create('modul', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mata_praktikum_id')->constrained('mata_praktikum')->cascadeOnDelete();
            $t->unsignedTinyInteger('nomor');
            $t->string('judul');
            $t->timestamps();
            $t->unique(['mata_praktikum_id', 'nomor']);
        });

        Schema::create('pertemuan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->unsignedTinyInteger('nomor');
            $t->date('tanggal');
            $t->foreignId('modul_id')->nullable()->constrained('modul')->nullOnDelete();
            $t->string('materi');
            $t->string('token', 10)->nullable();
            $t->timestamp('token_expires_at')->nullable();
            $t->timestamps();
            $t->unique(['kelas_id', 'nomor']);
        });

        Schema::create('presensi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pertemuan_id')->constrained('pertemuan')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('status', 10); // hadir | izin | sakit | alpha
            $t->timestamp('checkin_at')->nullable();
            $t->string('catatan')->nullable();
            $t->foreignId('verifikator_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['pertemuan_id', 'user_id']);
        });

        Schema::create('tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->foreignId('modul_id')->nullable()->constrained('modul')->nullOnDelete();
            $t->string('judul');
            $t->text('deskripsi');
            $t->dateTime('deadline');
            $t->unsignedSmallInteger('max_size_mb')->default(10);
            $t->json('allowed_formats');
            $t->string('lampiran_path')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('pengumpulan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('file_path');
            $t->string('file_name');
            $t->string('repo_link')->nullable();
            $t->text('catatan')->nullable();
            $t->timestamp('submitted_at');
            $t->decimal('nilai', 5, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->timestamp('dinilai_at')->nullable();
            $t->foreignId('penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['tugas_id', 'user_id']);
        });

        Schema::create('nilai_komponen', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('komponen', 20); // kuis | proyek | ujian
            $t->decimal('nilai', 5, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->foreignId('penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['kelas_id', 'user_id', 'komponen']);
        });

        // Evaluasi anonim: jawaban TIDAK menyimpan user_id. Siapa yang sudah mengisi dicatat terpisah.
        Schema::create('evaluasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->unsignedTinyInteger('rating_materi');
            $t->unsignedTinyInteger('rating_waktu');
            $t->unsignedTinyInteger('rating_asisten');
            $t->unsignedTinyInteger('rating_feedback');
            $t->text('pengalaman')->nullable();
            $t->text('saran')->nullable();
            $t->timestamps();
        });

        Schema::create('evaluasi_peserta', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['kelas_id', 'user_id']);
        });

        Schema::create('kendala', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('judul');
            $t->string('ruang', 60);
            $t->string('kategori', 30);
            $t->string('perangkat', 60)->nullable();
            $t->text('deskripsi');
            $t->string('foto_path')->nullable();
            $t->string('status', 10)->default('baru'); // baru | diproses | selesai
            $t->string('tindak_lanjut')->nullable();
            $t->foreignId('ditangani_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('status');
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $t->string('tipe', 20); // presensi | penilaian | tugas | data
            $t->string('judul');
            $t->text('deskripsi')->nullable();
            $t->timestamps();
            $t->index(['tipe', 'created_at']);
        });

        Schema::create('laporan_arsip', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $t->string('jenis', 20);
            $t->string('nama');
            $t->string('format', 10);
            $t->string('rentang', 10)->default('full');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['laporan_arsip', 'activity_logs', 'kendala', 'evaluasi_peserta', 'evaluasi', 'nilai_komponen', 'pengumpulan', 'tugas', 'presensi', 'pertemuan', 'modul', 'kelas_mahasiswa', 'kelas', 'mata_praktikum'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
