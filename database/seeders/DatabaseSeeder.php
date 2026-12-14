<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\Prestasi;
use App\Models\Tingkat;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data contoh (fiktif) untuk uji coba
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin Prodi', 'email' => 'adminprodi@gmail.com', 'password' => 'password', 'role' => 'admin']);

        $userDosen = User::create(['name' => 'Dosen', 'email' => 'dosenpilkom@gmail.com', 'password' => 'password', 'role' => 'dosen']);
        Dosen::create(['user_id' => $userDosen->id, 'nip' => '23567524521', 'prodi' => 'Pendidikan Ilmu Komputer']);
        
        $userDosen = User::create(['name' => 'Dosen', 'email' => 'dosenilkom@gmail.com', 'password' => 'password', 'role' => 'dosen']);
        Dosen::create(['user_id' => $userDosen->id, 'nip' => '1156758921', 'prodi' => 'Ilmu Komputer']);

        $userMhs = User::create(['name' => 'Mahasiswa Contoh', 'email' => 'mahasiswa@gmail.com', 'password' => 'password', 'role' => 'mahasiswa']);
        $mhs = Mahasiswa::create(['user_id' => $userMhs->id, 'nim' => '0000001', 'angkatan' => 2025, 'prodi' => 'Pendidikan Ilmu Komputer']);

        foreach (['Akademik', 'Nonakademik', 'Olahraga', 'Seni', 'Lainnya'] as $nama) {
            Kategori::create(['nama' => $nama]);
        }

        foreach (['Program Studi', 'Universitas', 'Regional', 'Nasional', 'Internasional'] as $nama) {
            Tingkat::create(['nama' => $nama]);
        }

        Prestasi::create([
            'mahasiswa_id' => $mhs->id,
            'kategori_id' => Kategori::where('nama', 'Akademik')->value('id'),
            'tingkat_id' => Tingkat::where('nama', 'Nasional')->value('id'),
            'nama_prestasi' => 'Juara 2 (contoh)',
            'nama_kegiatan' => 'Lomba Pemrograman Contoh',
            'tanggal_perolehan' => '2026-10-10',
            'status' => 'disetujui',
            'dipublikasikan' => true,
        ]);
    }
}