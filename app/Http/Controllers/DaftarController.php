<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DaftarController extends Controller
{
    public function form()
    {
        return view('daftar');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'ends_with:@upi.edu,@student.upi.edu', 'unique:users,email'],
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
            'prodi' => ['required', 'in:Ilmu Komputer,Pendidikan Ilmu Komputer'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.ends_with' => 'Gunakan email kampus UPI.',
        ]);

        DB::transaction(function () use ($data) {
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'mahasiswa', // pendaftar tidak bisa memilih peran
            ]);
            $user->aktif = false; // menunggu persetujuan admin
            $user->save();

            $user->mahasiswa()->create([
                'nim' => $data['nim'],
                'angkatan' => $data['angkatan'],
                'prodi' => $data['prodi'],
            ]);
        });

        return redirect()->route('login')->with('sukses', 'Pendaftaran berhasil. Tunggu persetujuan admin.');
    }

    // Dipakai admin
    public function setujui(int $id)
    {
        $user = User::where('role', 'mahasiswa')->findOrFail($id);
        $user->aktif = true;
        $user->save();

        return back()->with('sukses', "Akun $user->name sudah diaktifkan.");
    }
}