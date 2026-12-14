<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Data Pengguna: tabel users bawaan Laravel, ditambah kolom role
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('mahasiswa');
        });

        // 2. Data Mahasiswa (nama diambil dari tabel users)
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nim', 20)->unique();
            $table->unsignedSmallInteger('angkatan');
            $table->enum('prodi', ['Ilmu Komputer', 'Pendidikan Ilmu Komputer']);
            $table->timestamps();
        });

        // 3. Data Dosen
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nip', 30)->unique();
            $table->enum('prodi', ['Ilmu Komputer', 'Pendidikan Ilmu Komputer']);
            $table->timestamps();
        });

        // 4. Data Kategori Prestasi
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // 5. Data Tingkat Prestasi
        Schema::create('tingkat', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // 6. Data Prestasi
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('tingkat_id')->constrained('tingkat')->restrictOnDelete();
            $table->string('nama_prestasi');
            $table->string('nama_kegiatan');
            $table->date('tanggal_perolehan');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'perbaikan'])->default('menunggu');
            $table->boolean('dipublikasikan')->default(false);
            $table->timestamps();
        });

        // 7. Data Bukti Prestasi (satu prestasi boleh punya beberapa file)
        Schema::create('bukti_prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestasi_id')->constrained('prestasi')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path');
            $table->timestamps();
        });

        // 8. Data Verifikasi (riwayat pemeriksaan oleh dosen)
        Schema::create('verifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestasi_id')->constrained('prestasi')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->restrictOnDelete();
            $table->enum('status', ['disetujui', 'perbaikan']);
            $table->text('catatan')->nullable();
            $table->date('tanggal_pemeriksaan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['verifikasi', 'bukti_prestasi', 'prestasi', 'tingkat', 'kategori', 'dosen', 'mahasiswa'] as $tabel) {
            Schema::dropIfExists($tabel);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};